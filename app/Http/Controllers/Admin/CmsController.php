<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsContent;
use Illuminate\Http\Request;

class CmsController extends Controller
{
    public function index() {
        $sections = CmsContent::orderBy('section')->orderBy('order')->get()->groupBy('section');
        $sectionLabels = [
            'hero'    => ['🎯 Hero / Banner Utama',   'Teks dan tombol di halaman utama bagian atas'],
            'company' => ['🏢 Identitas Perusahaan',   'Nama, alamat, kontak, dan media sosial'],
            'about'   => ['📖 Tentang Kami',            'Deskripsi dan statistik perusahaan'],
            'cta'     => ['📣 Call to Action',          'Bagian ajakan daftar di halaman utama'],
            'footer'  => ['🔗 Footer',                  'Teks footer dan copyright'],
        ];
        return view('admin.cms.index', compact('sections','sectionLabels'));
    }

    public function update(Request $request) {
        foreach ($request->except(['_token','_method']) as $key => $value) {
            CmsContent::where('key', $key)->update(['value' => $value]);
        }
        return back()->with('success', 'Konten website berhasil diperbarui!');
    }
}
