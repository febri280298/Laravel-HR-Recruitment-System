<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\PsikotestAnswer;
use App\Models\PsikotestSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PsikotestController extends Controller
{
    // Halaman soal psikotest
    public function show(PsikotestSession $session)
    {
        // Pastikan session milik user yang login
        if ($session->application->user_id !== auth()->id()) {
            abort(403);
        }

        if ($session->status === 'completed') {
            return redirect()->route('applicant.psikotest.result', $session);
        }

        // Set started_at jika belum
        if (!$session->started_at) {
            $session->update([
                'started_at' => now(),
                'status'     => 'in_progress',
            ]);
        }

        $session->load('package.questions');
        $questions = $session->package->questions()->orderBy('order')->get();

        // Jawaban yang sudah diisi sebelumnya
        $answered = collect($session->answers ?? []);

        return view('applicant.psikotest.exam', compact('session', 'questions', 'answered'));
    }

    // Submit jawaban — auto-grade tapi TIDAK update status app & TIDAK kasih lihat hasil ke kandidat.
    // Kandidat akan tahu hasilnya setelah HRD release (lewat email).
    public function submit(Request $request, PsikotestSession $session)
    {
        if ($session->application->user_id !== auth()->id()) {
            abort(403);
        }

        if ($session->status === 'completed') {
            return redirect()->route('applicant.psikotest.result', $session);
        }

        $answers   = $request->input('answers', []);
        $questions = $session->package->questions()->get();

        // Hitung skor + sekaligus siapkan rows untuk psikotest_answers
        $totalPoints  = 0;
        $earnedPoints = 0;
        $correct      = 0;
        $answerRows   = [];
        $now          = now();

        foreach ($questions as $q) {
            $isGradable = in_array($q->type, ['multiple_choice', 'true_false']);
            $userAns    = $answers[$q->id] ?? null;
            $points     = $q->points ?? 1;

            if ($isGradable) $totalPoints += $points;

            $isCorrect    = null;
            $pointsEarned = 0;
            if ($isGradable && $userAns !== null && $userAns !== '') {
                $isCorrect = $this->isAnswerCorrect($q, $userAns);
                if ($isCorrect) {
                    $earnedPoints += $points;
                    $pointsEarned = $points;
                    $correct++;
                }
            }
            // Save SETIAP soal (termasuk yang tidak dijawab) supaya HRD detail page
            // tetap menampilkan list pertanyaan lengkap dengan kunci jawaban.
            $answerRows[] = [
                'session_id'    => $session->id,
                'question_id'   => $q->id,
                'answer'        => $userAns !== null ? (string) $userAns : null,
                'is_correct'    => $isGradable ? $isCorrect : null,
                'points_earned' => $pointsEarned,
                'created_at'    => $now,
                'updated_at'    => $now,
            ];
        }

        $score        = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100) : null;
        $passingScore = $session->package->passing_score ?? 60;
        $result       = $score !== null ? ($score >= $passingScore ? 'pass' : 'fail') : 'pending';

        DB::transaction(function () use ($session, $answerRows, $score, $correct, $questions, $result) {
            // Bersihkan answers lama (kalau ada — defensive untuk kasus retry submit)
            PsikotestAnswer::where('session_id', $session->id)->delete();
            // Bulk insert per-question answer
            if (!empty($answerRows)) {
                PsikotestAnswer::insert($answerRows);
            }
            $session->update([
                'status'          => 'completed',
                'completed_at'    => now(),
                'score'           => $score,
                'total_questions' => $questions->count(),
                'total_correct'   => $correct,
                'result'          => $result,
                // result_released_at tetap NULL — menunggu HRD release.
            ]);
        });

        // Status aplikasi BELUM diubah di sini — HRD akan release manual setelah review.

        return redirect()->route('applicant.psikotest.result', $session);
    }

    /**
     * Match jawaban kandidat ke correct_answer.
     * - Kalau correct_answer == userAns langsung (key A/B/C/D atau text) → benar
     * - Kalau options[userAns] (text untuk key tsb) match correct_answer → benar
     * - Case-insensitive utk fleksibilitas
     */
    private function isAnswerCorrect($question, $userAns): bool
    {
        $correct = trim((string) $question->correct_answer);
        $user    = trim((string) $userAns);
        if ($correct === '' || $user === '') return false;

        if (strcasecmp($user, $correct) === 0) return true;

        // Fallback — kalau user submit key tapi correct_answer disimpan sebagai value text
        $opts = $question->options;
        if (is_array($opts) && isset($opts[$user]) && strcasecmp(trim((string)$opts[$user]), $correct) === 0) {
            return true;
        }
        return false;
    }

    // Halaman hasil
    public function result(PsikotestSession $session)
    {
        if ($session->application->user_id !== auth()->id()) {
            abort(403);
        }

        $session->load('package');
        return view('applicant.psikotest.result', compact('session'));
    }
}