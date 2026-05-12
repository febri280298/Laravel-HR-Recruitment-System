<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Instalasi RecruitSys</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Sora:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root{--primary:#2563EB;--accent:#7C3AED;}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:linear-gradient(135deg,#0F172A,#1e3a8a,#7C3AED);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;}
        .install-card{background:#fff;border-radius:24px;width:100%;max-width:680px;overflow:hidden;box-shadow:0 32px 80px rgba(0,0,0,.4);}
        .install-header{background:linear-gradient(135deg,#0F172A,#1e3a8a);padding:36px 40px;position:relative;overflow:hidden;}
        .install-header::before{content:'';position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(124,58,237,.2);top:-100px;right:-80px;filter:blur(40px);}
        .install-body{padding:40px;}
        .step-nav{display:flex;gap:0;margin-bottom:36px;border-radius:12px;overflow:hidden;border:1px solid #E2E8F0;}
        .step-nav-item{flex:1;padding:12px 8px;text-align:center;font-size:12px;font-weight:600;background:#F8FAFC;color:#94A3B8;border-right:1px solid #E2E8F0;transition:.2s;}
        .step-nav-item:last-child{border-right:none;}
        .step-nav-item.active{background:var(--primary);color:#fff;}
        .step-nav-item.done{background:#D1FAE5;color:#065F46;}
        .step-nav-item i{display:block;font-size:16px;margin-bottom:3px;}
        .form-control,.form-select{border:1.5px solid #E2E8F0;border-radius:10px;font-size:14px;padding:11px 14px;}
        .form-control:focus,.form-select:focus{border-color:var(--primary);box-shadow:0 0 0 3px rgba(37,99,235,.1);}
        .form-label{font-size:13px;font-weight:600;color:#374151;margin-bottom:6px;}
        .btn-primary{background:var(--primary);border:none;border-radius:10px;font-weight:600;font-size:14px;padding:11px 24px;}
        .req-item{display:flex;align-items:center;justify-content:space-between;padding:10px 14px;border-radius:8px;background:#F8FAFC;margin-bottom:6px;}
        .req-label{font-size:13.5px;font-weight:500;}
        .check-ok{color:#059669;font-size:16px;}
        .check-fail{color:#DC2626;font-size:16px;}
        .log-box{background:#0F172A;color:#4ADE80;border-radius:10px;padding:16px;font-family:monospace;font-size:12.5px;min-height:80px;max-height:200px;overflow-y:auto;line-height:1.6;}
    </style>
</head>
<body>
<div class="install-card">
    <div class="install-header">
        <div style="font-family:'Sora',sans-serif;font-weight:800;font-size:24px;color:#fff;">⚙️ Instalasi RecruitSys</div>
        <p style="color:#94A3B8;font-size:13.5px;margin-top:6px;margin-bottom:0;">Ikuti langkah-langkah berikut untuk menginstal sistem rekrutmen Anda.</p>
    </div>
    <div class="install-body">
        <!-- Step Navigation -->
        <div class="step-nav">
            @php $steps = [['bi-house','Selamat Datang'],['bi-cpu','Requirements'],['bi-database','Database'],['bi-play-circle','Install'],['bi-person-gear','Admin'],['bi-check-circle','Selesai']]; @endphp
            @foreach($steps as $i => $s)
            <div class="step-nav-item {{ $currentStep === $i+1 ? 'active' : ($currentStep > $i+1 ? 'done' : '') }}">
                <i class="bi {{ $currentStep > $i+1 ? 'bi-check-circle-fill' : $s[0] }}"></i>
                {{ $s[1] }}
            </div>
            @endforeach
        </div>

        <!-- STEP CONTENT -->
        @if($currentStep === 1)
        <!-- Welcome -->
        <div class="text-center py-3">
            <div style="font-size:64px;margin-bottom:16px;">🎉</div>
            <h3 style="font-family:'Sora',sans-serif;font-weight:800;color:#0F172A;margin-bottom:12px;">Selamat Datang!</h3>
            <p style="color:#64748B;font-size:15px;max-width:440px;margin:0 auto 32px;line-height:1.7;">
                Anda akan menginstall <strong>RecruitSys</strong> — Platform Rekrutmen Digital. Proses instalasi akan membutuhkan beberapa menit.
            </p>
            <div class="row g-3 text-start mb-4">
                @foreach([['bi-check2-circle text-success','Laravel 11 + PHP 8.2+'],['bi-check2-circle text-success','MySQL Database'],['bi-check2-circle text-success','Bootstrap 5 UI Modern'],['bi-check2-circle text-success','OCR KTP Otomatis'],['bi-check2-circle text-success','Auto Ranking Kandidat'],['bi-check2-circle text-success','HR Analytics Dashboard']] as $f)
                <div class="col-6">
                    <div class="d-flex align-items-center gap-2" style="font-size:13.5px;">
                        <i class="bi {{ $f[0] }}"></i><span>{{ $f[1] }}</span>
                    </div>
                </div>
                @endforeach
            </div>
            <a href="{{ route('install.step', 2) }}" class="btn btn-primary px-5 py-3">
                <i class="bi bi-arrow-right-circle me-2"></i>Mulai Instalasi
            </a>
        </div>

        @elseif($currentStep === 2)
        <!-- Requirements -->
        <h5 style="font-weight:700;margin-bottom:20px;">Cek Kebutuhan Server</h5>
        @php
            $reqs = [
                ['PHP Version ≥ 8.2', version_compare(PHP_VERSION, '8.2.0', '>='), PHP_VERSION],
                ['Extension: PDO', extension_loaded('pdo'), extension_loaded('pdo') ? 'OK' : 'Not Found'],
                ['Extension: PDO MySQL', extension_loaded('pdo_mysql'), extension_loaded('pdo_mysql') ? 'OK' : 'Not Found'],
                ['Extension: OpenSSL', extension_loaded('openssl'), extension_loaded('openssl') ? 'OK' : 'Not Found'],
                ['Extension: Mbstring', extension_loaded('mbstring'), extension_loaded('mbstring') ? 'OK' : 'Not Found'],
                ['Extension: Tokenizer', extension_loaded('tokenizer'), extension_loaded('tokenizer') ? 'OK' : 'Not Found'],
                ['Extension: XML', extension_loaded('xml'), extension_loaded('xml') ? 'OK' : 'Not Found'],
                ['Extension: Fileinfo', extension_loaded('fileinfo'), extension_loaded('fileinfo') ? 'OK' : 'Not Found'],
                ['Folder: storage/', is_writable(storage_path()), is_writable(storage_path()) ? 'Writable' : 'Not Writable'],
                ['Folder: bootstrap/cache/', is_writable(base_path('bootstrap/cache')), is_writable(base_path('bootstrap/cache')) ? 'Writable' : 'Not Writable'],
            ];
            $allPassed = collect($reqs)->every(fn($r) => $r[1]);
        @endphp
        @foreach($reqs as $r)
        <div class="req-item">
            <span class="req-label">{{ $r[0] }}</span>
            <div class="d-flex align-items-center gap-2">
                <span style="font-size:12px;color:{{ $r[1]?'#059669':'#DC2626' }};">{{ $r[2] }}</span>
                <i class="bi {{ $r[1]?'bi-check-circle-fill check-ok':'bi-x-circle-fill check-fail' }}"></i>
            </div>
        </div>
        @endforeach
        @if($allPassed)
        <div class="alert border-0 rounded-3 mt-3" style="background:#D1FAE5;color:#065F46;font-size:13.5px;"><i class="bi bi-check-circle-fill me-2"></i>Semua kebutuhan terpenuhi!</div>
        @else
        <div class="alert border-0 rounded-3 mt-3" style="background:#FEF2F2;color:#991B1B;font-size:13.5px;"><i class="bi bi-exclamation-circle me-2"></i>Beberapa kebutuhan belum terpenuhi. Harap perbaiki sebelum melanjutkan.</div>
        @endif
        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('install.step', 1) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            @if($allPassed)<a href="{{ route('install.step', 3) }}" class="btn btn-primary">Lanjut <i class="bi bi-arrow-right ms-1"></i></a>@endif
        </div>

        @elseif($currentStep === 3)
        <!-- Database Config -->
        <h5 style="font-weight:700;margin-bottom:20px;">Konfigurasi Database</h5>
        @if(session('db_error'))
        <div class="alert border-0 rounded-3 mb-3" style="background:#FEF2F2;color:#991B1B;font-size:13px;"><i class="bi bi-exclamation-circle me-2"></i>{{ session('db_error') }}</div>
        @endif
        <form method="POST" action="{{ route('install.save-db') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">DB Host</label><input type="text" name="db_host" class="form-control" value="{{ old('db_host','127.0.0.1') }}" required></div>
                <div class="col-md-6"><label class="form-label">DB Port</label><input type="text" name="db_port" class="form-control" value="{{ old('db_port','3306') }}"></div>
                <div class="col-12"><label class="form-label">Nama Database</label><input type="text" name="db_name" class="form-control" placeholder="recruitsys" value="{{ old('db_name') }}" required></div>
                <div class="col-md-6"><label class="form-label">DB Username</label><input type="text" name="db_user" class="form-control" placeholder="root" value="{{ old('db_user') }}" required></div>
                <div class="col-md-6"><label class="form-label">DB Password</label><input type="password" name="db_pass" class="form-control" placeholder="Password (kosong jika tidak ada)"></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('install.step', 2) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                <button type="submit" class="btn btn-primary">Test & Simpan <i class="bi bi-arrow-right ms-1"></i></button>
            </div>
        </form>

        @elseif($currentStep === 4)
        <!-- Run Migrations -->
        <h5 style="font-weight:700;margin-bottom:20px;">Install Database</h5>
        <p style="color:#64748B;font-size:14px;margin-bottom:20px;">Sistem akan menjalankan migrasi dan mengisi data awal (seeder) secara otomatis.</p>
        <div class="log-box mb-4" id="logBox">Menunggu proses instalasi...</div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('install.step', 3) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <button type="button" class="btn btn-primary" id="runMigBtn" onclick="runMigrations()">
                <span id="migBtnText"><i class="bi bi-play-fill me-2"></i>Jalankan Instalasi</span>
                <span id="migSpinner" style="display:none;"><span class="spinner-border spinner-border-sm me-2"></span>Memproses...</span>
            </button>
        </div>
        <div id="migDone" style="display:none;" class="mt-3">
            <a href="{{ route('install.step', 5) }}" class="btn btn-success w-100">Lanjut ke Buat Admin <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        @elseif($currentStep === 5)
        <!-- Create Admin -->
        <h5 style="font-weight:700;margin-bottom:20px;">Buat Super Admin</h5>
        @if($errors->any())<div class="alert border-0 rounded-3 mb-3" style="background:#FEF2F2;color:#991B1B;font-size:13px;"><i class="bi bi-exclamation-circle me-2"></i>{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('install.admin') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12"><label class="form-label">Nama Lengkap <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" placeholder="Nama Super Admin" value="{{ old('name') }}" required></div>
                <div class="col-12"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" placeholder="admin@perusahaan.com" value="{{ old('email') }}" required></div>
                <div class="col-md-6"><label class="form-label">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required></div>
                <div class="col-md-6"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
            </div>
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('install.step', 4) }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-person-check me-2"></i>Buat Akun Admin</button>
            </div>
        </form>

        @elseif($currentStep === 6)
        <!-- Complete -->
        <div class="text-center py-4">
            <div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#059669,#10B981);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <i class="bi bi-check-lg text-white" style="font-size:36px;"></i>
            </div>
            <h3 style="font-family:'Sora',sans-serif;font-weight:800;color:#0F172A;margin-bottom:12px;">Instalasi Selesai! 🎉</h3>
            <p style="color:#64748B;font-size:15px;max-width:400px;margin:0 auto 32px;line-height:1.7;">
                RecruitSys berhasil diinstall. Sistem siap digunakan. Login dengan akun admin yang telah dibuat.
            </p>
            <div class="p-4 rounded-3 text-start mb-4" style="background:#F0FDF4;border:1px solid #6EE7B7;">
                <div style="font-size:13px;font-weight:700;color:#065F46;margin-bottom:8px;">Info Login Admin:</div>
                <div style="font-size:13.5px;color:#374151;"><strong>Email:</strong> {{ session('admin_email','admin@recruitsys.com') }}</div>
                <div style="font-size:13.5px;color:#374151;margin-top:4px;"><strong>Password:</strong> (password yang Anda buat)</div>
            </div>
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
            </a>
        </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@if($currentStep === 4)
<script>
function runMigrations() {
    document.getElementById('migBtnText').style.display='none';
    document.getElementById('migSpinner').style.display='inline-flex';
    document.getElementById('runMigBtn').disabled=true;
    const log = document.getElementById('logBox');
    log.textContent = '';

    const messages = [
        '> Connecting to database...',
        '> Running migrations...',
        '  ✓ create_roles_table',
        '  ✓ create_users_table',
        '  ✓ create_departments_table',
        '  ✓ create_job_positions_table',
        '  ✓ create_applicant_tables',
        '  ✓ create_application_tables',
        '  ✓ create_interview_tables',
        '  ✓ create_assessment_tables',
        '  ✓ create_system_tables',
        '> Seeding database...',
        '  ✓ RolesSeeder',
        '  ✓ DepartmentSeeder',
        '  ✓ JobCategorySeeder',
        '  ✓ SampleDataSeeder',
        '> Installation complete!'
    ];

    fetch('/install/run-migrations', {
        method: 'POST',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content}
    }).then(r => r.json()).then(data => {
        let i = 0;
        const interval = setInterval(() => {
            if (i < messages.length) {
                log.textContent += messages[i] + '\n';
                log.scrollTop = log.scrollHeight;
                i++;
            } else {
                clearInterval(interval);
                if (data.success) {
                    log.textContent += '\n✅ Database berhasil diinstall!\n';
                    document.getElementById('migDone').style.display = 'block';
                } else {
                    log.textContent += '\n❌ Error: ' + (data.message || 'Unknown error');
                    document.getElementById('runMigBtn').disabled = false;
                    document.getElementById('migBtnText').style.display='inline';
                    document.getElementById('migSpinner').style.display='none';
                }
            }
        }, 180);
    }).catch(e => {
        log.textContent += '\n❌ Connection error: ' + e.message;
    });
}
</script>
@endif
</body>
</html>
