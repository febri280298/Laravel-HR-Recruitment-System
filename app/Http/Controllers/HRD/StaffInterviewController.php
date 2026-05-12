<?php
namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Interview;
use Illuminate\Http\Request;

class StaffInterviewController extends Controller
{
    // Interview HR + User untuk Staff (setelah pre screening lulus)
    public function index()
    {
        // Redirect ke halaman baru
        return redirect()->route('hrd.staff.interview-new');
    }

    public function schedule(Request $request)
    {
        $request->validate([
            'application_id'   => 'required|exists:applications,id',
            'scheduled_at'     => 'required|date|after:now',
            'location'         => 'nullable|string',
            'notes'            => 'nullable|string',
        ]);

        Interview::create([
            'application_id' => $request->application_id,
            'interview_type' => 'hr',
            'scheduled_at'   => $request->scheduled_at,
            'location'       => $request->location,
            'notes'          => $request->notes,
            'status'         => 'scheduled',
            'interviewer_id' => auth()->id(),
        ]);

        Application::find($request->application_id)->updateStatus('interview', 'Dijadwalkan HR Interview (Staff)');
        return back()->with('success', 'Interview HR Staff berhasil dijadwalkan!');
    }

    public function scheduleUser(Request $request)
    {
        $request->validate([
            'application_id'   => 'required|exists:applications,id',
            'scheduled_at'     => 'required|date|after:now',
            'location'         => 'nullable|string',
        ]);

        Interview::create([
            'application_id' => $request->application_id,
            'interview_type' => 'user',
            'scheduled_at'   => $request->scheduled_at,
            'location'       => $request->location,
            'status'         => 'scheduled',
            'interviewer_id' => auth()->id(),
        ]);

        return back()->with('success', 'User Interview Staff berhasil dijadwalkan!');
    }

    public function result(Request $request, Interview $interview)
    {
        $request->validate([
            'recommendation' => 'required|in:pass,fail',
            'notes'          => 'nullable|string',
        ]);

        $interview->results()->create([
            'interviewer_id'  => auth()->id(),
            'recommendation'  => $request->recommendation,
            'notes'           => $request->notes,
        ]);
        $interview->update(['status' => 'completed']);

        if ($interview->interview_type === 'user' && $request->recommendation === 'pass') {
            $interview->application->updateStatus('assessment', 'Lulus User Interview Staff — siap Assessment');
        } elseif ($request->recommendation === 'fail') {
            $interview->application->updateStatus('rejected', 'Tidak lulus interview staff');
        }

        return back()->with('success', 'Hasil interview disimpan!');
    }
}
