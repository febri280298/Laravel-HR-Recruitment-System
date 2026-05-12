<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    private function checkAdmin()
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat mengakses halaman ini.');
        }
    }

    public function index()
    {
        $this->checkAdmin();
        $companies = Company::withCount('jobPositions')->orderBy('code')->get();
        return view('admin.companies.index', compact('companies'));
    }

    public function create()
    {
        $this->checkAdmin();
        return view('admin.companies.form', ['company' => new Company, 'mode' => 'create']);
    }

    public function store(Request $request)
    {
        $this->checkAdmin();
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'short_name' => 'nullable|string|max:60',
            'code'       => 'required|string|max:10|unique:companies,code|regex:/^[A-Z0-9]+$/',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:60',
            'phone'      => 'nullable|string|max:30',
            'email'      => 'nullable|email|max:80',
            'website'    => 'nullable|string|max:100',
            'npwp'       => 'nullable|string|max:30',
            'about'      => 'nullable|string',
            'is_active'  => 'boolean',
            'logo'       => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('companies/logos', 'public');
        }

        $data['is_active'] = $request->boolean('is_active', true);
        Company::create($data);

        return redirect()->route('admin.companies.index')
            ->with('success', 'Perusahaan ' . $data['name'] . ' berhasil ditambahkan.');
    }

    public function edit(Company $company)
    {
        $this->checkAdmin();
        return view('admin.companies.form', ['company' => $company, 'mode' => 'edit']);
    }

    public function update(Request $request, Company $company)
    {
        $this->checkAdmin();
        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'short_name' => 'nullable|string|max:60',
            'code'       => 'required|string|max:10|unique:companies,code,' . $company->id . '|regex:/^[A-Z0-9]+$/',
            'address'    => 'nullable|string',
            'city'       => 'nullable|string|max:60',
            'phone'      => 'nullable|string|max:30',
            'email'      => 'nullable|email|max:80',
            'website'    => 'nullable|string|max:100',
            'npwp'       => 'nullable|string|max:30',
            'about'      => 'nullable|string',
            'is_active'  => 'boolean',
            'logo'       => 'nullable|image|mimes:png,jpg,jpeg,svg|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo) Storage::disk('public')->delete($company->logo);
            $data['logo'] = $request->file('logo')->store('companies/logos', 'public');
        }

        $data['is_active'] = $request->boolean('is_active', true);
        $company->update($data);

        return redirect()->route('admin.companies.index')
            ->with('success', 'Data perusahaan berhasil diperbarui.');
    }

    public function destroy(Company $company)
    {
        $this->checkAdmin();
        if ($company->jobPositions()->count() > 0) {
            return back()->with('error', 'Perusahaan tidak dapat dihapus karena masih memiliki ' . $company->jobPositions()->count() . ' lowongan terkait.');
        }

        try {
            if ($company->logo) Storage::disk('public')->delete($company->logo);
            $company->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            // 1451 = foreign key constraint violation — ada relasi yg belum diputus
            if ($e->getCode() === '23000') {
                return back()->with('error', 'Perusahaan tidak dapat dihapus karena masih dipakai di data lain (template MCU/PDF, lowongan, dll). Hapus data terkait terlebih dahulu.');
            }
            throw $e;
        }

        return back()->with('success', 'Perusahaan berhasil dihapus.');
    }

    public function toggleStatus(Company $company)
    {
        $this->checkAdmin();
        $company->update(['is_active' => !$company->is_active]);
        return back()->with('success', 'Status perusahaan diperbarui.');
    }
}
