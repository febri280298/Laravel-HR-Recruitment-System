<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clinic;
use Illuminate\Http\Request;

class ClinicController extends Controller
{
    public function index(Request $request)
    {
        $clinics = Clinic::withCount('medicalCheckups')
            ->when($request->search, fn($q) => $q->where(function($w) use ($request) {
                $w->where('name','like','%'.$request->search.'%')
                  ->orWhere('code','like','%'.$request->search.'%')
                  ->orWhere('city','like','%'.$request->search.'%');
            }))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.clinics.index', compact('clinics'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:30|unique:clinics,code',
            'phone'       => 'nullable|string|max:30',
            'email'       => 'nullable|email|max:255',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string|max:100',
            'pic_name'    => 'nullable|string|max:100',
            'pic_phone'   => 'nullable|string|max:30',
            'mcu_packages'=> 'nullable|string',
            'price_mcu'   => 'nullable|numeric|min:0',
            'notes'       => 'nullable|string',
        ]);

        Clinic::create(array_merge(
            $request->only('name','code','address','city','phone','email','pic_name','pic_phone','mcu_packages','price_mcu','notes'),
            ['status' => 'active']
        ));

        return back()->with('success', '🏥 Klinik/RS berhasil ditambahkan!');
    }

    public function update(Request $request, Clinic $clinic)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'code'        => 'required|string|max:30|unique:clinics,code,'.$clinic->id,
            'phone'       => 'nullable|string|max:30',
            'email'       => 'nullable|email|max:255',
            'address'     => 'nullable|string',
            'city'        => 'nullable|string|max:100',
            'pic_name'    => 'nullable|string|max:100',
            'pic_phone'   => 'nullable|string|max:30',
            'mcu_packages'=> 'nullable|string',
            'price_mcu'   => 'nullable|numeric|min:0',
            'notes'       => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $clinic->update($request->only(
            'name','code','address','city','phone','email',
            'pic_name','pic_phone','mcu_packages','price_mcu','notes','status'
        ));

        return back()->with('success', '✅ Klinik/RS berhasil diperbarui.');
    }

    public function destroy(Clinic $clinic)
    {
        if ($clinic->medicalCheckups()->count() > 0) {
            return back()->with('error', 'Klinik masih dipakai pada riwayat MCU. Nonaktifkan saja agar tidak muncul lagi di pilihan.');
        }
        $clinic->delete();
        return back()->with('success', '🗑️ Klinik/RS dihapus.');
    }

    public function toggleStatus(Clinic $clinic)
    {
        $clinic->update(['status' => $clinic->status === 'active' ? 'inactive' : 'active']);
        return back()->with('success', "Status klinik diubah jadi: {$clinic->status}.");
    }
}
