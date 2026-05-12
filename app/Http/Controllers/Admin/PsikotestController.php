<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PsikotestPackage;
use App\Models\PsikotestQuestion;
use Illuminate\Http\Request;

class PsikotestController extends Controller
{
    // ── Daftar paket ──
    public function index() {
        $packages = PsikotestPackage::withCount('questions')->latest()->get();
        return view('admin.psikotest.index', compact('packages'));
    }

    // ── Buat paket ──
    public function store(Request $request) {
        $data = $request->validate([
            'title'              => 'required|string|max:200',
            'description'        => 'nullable|string',
            'category'           => 'required|in:intelligence,personality,logic,verbal,numerical,spatial',
            'position_type'      => 'required|in:staff,non_staff,both',
            'duration_minutes'   => 'required|integer|min:5|max:300',
            'passing_score'      => 'required|integer|min:0|max:100',
            'randomize_questions'=> 'nullable',
            'is_active'          => 'nullable',
        ]);
        $data['randomize_questions'] = $request->boolean('randomize_questions');
        $data['is_active']           = $request->boolean('is_active', true);
        PsikotestPackage::create($data);
        return back()->with('success', 'Paket psikotest berhasil dibuat!');
    }

    // ── Update paket ──
    public function update(Request $request, PsikotestPackage $package) {
        $data = $request->validate([
            'title'              => 'required|string|max:200',
            'description'        => 'nullable|string',
            'category'           => 'required|in:intelligence,personality,logic,verbal,numerical,spatial',
            'position_type'      => 'required|in:staff,non_staff,both',
            'duration_minutes'   => 'required|integer|min:5|max:300',
            'passing_score'      => 'required|integer|min:0|max:100',
            'randomize_questions'=> 'nullable',
            'is_active'          => 'nullable',
        ]);
        $data['randomize_questions'] = $request->boolean('randomize_questions');
        $data['is_active']           = $request->boolean('is_active');
        $package->update($data);
        return back()->with('success', 'Paket berhasil diupdate!');
    }

    // ── Hapus paket ──
    public function destroy(PsikotestPackage $package) {
        $package->delete();
        return back()->with('success', 'Paket dihapus!');
    }

    // ── Manajemen soal ──
    public function questions(PsikotestPackage $package) {
        $questions = $package->questions()->orderBy('order')->get();
        return view('admin.psikotest.questions', compact('package','questions'));
    }

    // ── Simpan soal ──
    public function storeQuestion(Request $request, PsikotestPackage $package) {
        $request->validate([
            'question'       => 'required|string',
            'type'           => 'required|in:multiple_choice,true_false,essay',
            'correct_answer' => 'nullable|string',
            'points'         => 'required|integer|min:1',
        ]);

        $options = null;
        if ($request->type === 'multiple_choice') {
            $opts = $request->input('options', []);
            $options = array_filter($opts, fn($v) => !empty(trim($v)));
        } elseif ($request->type === 'true_false') {
            $options = ['Benar' => 'Benar', 'Salah' => 'Salah'];
        }

        $package->questions()->create([
            'question'       => $request->question,
            'type'           => $request->type,
            'options'        => $options,
            'correct_answer' => $request->type !== 'essay' ? $request->correct_answer : null,
            'points'         => $request->points,
            'order'          => $package->questions()->count() + 1,
        ]);

        return back()->with('success', 'Soal berhasil ditambahkan!');
    }

    // ── Update soal ──
    public function updateQuestion(Request $request, PsikotestQuestion $question) {
        $request->validate([
            'question'       => 'required|string',
            'type'           => 'required|in:multiple_choice,true_false,essay',
            'correct_answer' => 'nullable|string',
            'points'         => 'required|integer|min:1',
        ]);

        $options = null;
        if ($request->type === 'multiple_choice') {
            $opts = $request->input('options', []);
            $options = array_filter($opts, fn($v) => !empty(trim($v)));
        } elseif ($request->type === 'true_false') {
            $options = ['Benar' => 'Benar', 'Salah' => 'Salah'];
        }

        $question->update([
            'question'       => $request->question,
            'type'           => $request->type,
            'options'        => $options,
            'correct_answer' => $request->type !== 'essay' ? $request->correct_answer : null,
            'points'         => $request->points,
        ]);

        return back()->with('success', 'Soal diupdate!');
    }

    // ── Hapus soal ──
    public function destroyQuestion(PsikotestQuestion $question) {
        $question->delete();
        return back()->with('success', 'Soal dihapus!');
    }
}
