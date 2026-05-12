<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\PsikotestSession;
use Illuminate\Http\Request;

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

        // Hitung skor otomatis (pilihan ganda & true/false)
        // Robust matching: bandingkan answer langsung ke correct_answer (key A/B/C/D atau text),
        // dan juga coba match ke value teks options[answer] (kalau admin isi correct_answer dgn text lengkap)
        $totalPoints  = 0;
        $earnedPoints = 0;
        $correct      = 0;

        foreach ($questions as $q) {
            if (in_array($q->type, ['multiple_choice', 'true_false'])) {
                $totalPoints += $q->points ?? 1;
                $userAns = $answers[$q->id] ?? null;
                if ($userAns !== null && $this->isAnswerCorrect($q, $userAns)) {
                    $earnedPoints += $q->points ?? 1;
                    $correct++;
                }
            }
        }

        $score = $totalPoints > 0 ? round(($earnedPoints / $totalPoints) * 100) : null;
        $passingScore = $session->package->passing_score ?? 60;
        $result = $score !== null ? ($score >= $passingScore ? 'pass' : 'fail') : 'pending';

        $session->update([
            'answers'         => $answers,
            'status'          => 'completed',
            'completed_at'    => now(),
            'score'           => $score,
            'total_questions' => $questions->count(),
            'total_correct'   => $correct,
            'result'          => $result,
            // result_released_at tetap NULL — menunggu HRD release.
        ]);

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