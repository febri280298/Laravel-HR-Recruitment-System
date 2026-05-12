<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Mail\MedicalCheckupScheduled;
use App\Models\Application;
use App\Models\MedicalCheckup;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class MedicalCheckupController extends Controller
{
    public function index()
    {
        // Kandidat yang lulus SEMUA interview (HR + User jika ada), belum punya MCU
        $readyForMCU = Application::with(['user','job'])
            ->where('status', 'interview')
            ->whereHas('interviews', function ($q) {
                $q->where('status', 'completed')
                  ->whereHas('results', fn($r) => $r->where('recommendation','pass'));
            })
            ->whereDoesntHave('medicalCheckup')
            ->get();

        // Kandidat yang sudah punya jadwal MCU
        $mcuList = MedicalCheckup::with(['application.user','application.job','scheduledBy'])
            ->orderBy('scheduled_date','desc')
            ->paginate(20);

        // Statistik
        $stats = [
            'scheduled'   => MedicalCheckup::where('status','scheduled')->count(),
            'in_progress' => MedicalCheckup::where('status','in_progress')->count(),
            'completed'   => MedicalCheckup::where('status','completed')->count(),
            'fit'         => MedicalCheckup::where('result','fit')->count(),
            'unfit'       => MedicalCheckup::where('result','unfit')->count(),
        ];

        return view('hrd.mcu.index', compact('readyForMCU','mcuList','stats'));
    }

    public function schedule(Request $request)
    {
        $request->validate([
            'application_id' => 'required|exists:applications,id',
            'scheduled_date' => 'required|date|after_or_equal:today',
            'clinic_name'    => 'required|string|max:255',
            'clinic_address' => 'nullable|string',
            'clinic_phone'   => 'nullable|string|max:20',
            'candidate_notes'=> 'nullable|string',
            'send_email'     => 'nullable',
        ]);

        $mcu = MedicalCheckup::create([
            'application_id'  => $request->application_id,
            'scheduled_by'    => auth()->id(),
            'scheduled_date'  => $request->scheduled_date,
            'clinic_name'     => $request->clinic_name,
            'clinic_address'  => $request->clinic_address,
            'clinic_phone'    => $request->clinic_phone,
            'candidate_notes' => $request->candidate_notes,
            'status'          => 'scheduled',
            'result'          => 'pending',
        ]);

        $application = Application::find($request->application_id);

        // Kirim email
        $emailStatus = '';
        if ($request->boolean('send_email') && $application->user->email) {
            try {
                Mail::to($application->user->email)
                    ->send(new MedicalCheckupScheduled($mcu->load('application.user','application.job')));
                $mcu->update(['email_sent' => true, 'email_sent_at' => now()]);
                $emailStatus = ' ✅ Email dikirim ke ' . $application->user->email;
            } catch (\Exception $e) {
                Log::error('MCU email gagal: ' . $e->getMessage());
                $emailStatus = ' ⚠️ Email gagal terkirim.';
            }
        }

        ActivityLog::create([
            'user_id'     => auth()->id(),
            'action'      => 'schedule_mcu',
            'description' => 'MCU dijadwalkan untuk ' . ($application->user->name ?? '-'),
            'icon'        => 'bi-heart-pulse',
        ]);

        return back()->with('success', 'Medical Check Up berhasil dijadwalkan!' . $emailStatus);
    }

    public function updateResult(Request $request, MedicalCheckup $mcu)
    {
        $request->validate([
            'result'       => 'required|in:fit,fit_with_notes,unfit',
            'result_notes' => 'nullable|string',
            'status'       => 'required|in:in_progress,completed',
        ]);

        $mcu->update([
            'result'       => $request->result,
            'result_notes' => $request->result_notes,
            'status'       => $request->status,
        ]);

        // Update status aplikasi berdasarkan hasil
        if ($request->status === 'completed') {
            if ($request->result === 'fit' || $request->result === 'fit_with_notes') {
                $mcu->application->updateStatus('assessment', 'Lulus MCU, lanjut ke tahap assessment');
            } elseif ($request->result === 'unfit') {
                $mcu->application->updateStatus('rejected', 'Tidak lulus Medical Check Up');
            }
        }

        return back()->with('success', 'Hasil MCU berhasil diperbarui!');
    }

    public function resendEmail(MedicalCheckup $mcu)
    {
        try {
            Mail::to($mcu->application->user->email)
                ->send(new MedicalCheckupScheduled($mcu->load('application.user','application.job')));
            $mcu->update(['email_sent' => true, 'email_sent_at' => now()]);
            return back()->with('success', '✅ Email berhasil dikirim ulang ke ' . $mcu->application->user->email);
        } catch (\Exception $e) {
            return back()->with('error', '❌ Gagal kirim email: ' . $e->getMessage());
        }
    }
}
