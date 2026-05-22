# Cara Publish ke Public Repo (Portfolio)

Branch `portfolio` ini sudah disiapkan untuk publish ke repo public GitHub:
- README.md ditulis ulang dengan deskripsi lengkap fitur, tech stack, install guide
- LICENSE (MIT) ditambahkan
- AppServiceProvider default branding di-genericize → "RecruitSys" / "Recruit Sys"
- CompanySeeder pakai nama fiktif (Acme/Beta/Gamma)
- `.env.example` dibersihkan dari nilai sensitif (RELEASE_DATE kosong, MAIL_MAILER=log, APP_ENV=local)

---

## Langkah Publish

### 1. Buat empty public repo di GitHub
- Buka https://github.com/new
- **Owner**: febri280298
- **Repository name**: `Laravel-HR-Recruitment-System`
- **Description**: `End-to-end recruitment management platform built with Laravel 12. Multi-company hiring pipeline (staff & non-staff), psychometric exams, medical checkup, digital contract signing.`
- **Visibility**: Public ✓
- **DO NOT** centang "Initialize with README" (kita push dari local)
- Klik "Create repository"

### 2. Push branch `portfolio` sebagai `main` ke repo baru
Di Windows PowerShell, dari folder recruitsys:

```powershell
# Pastikan di branch portfolio
git checkout portfolio

# Tambah remote ke repo public baru
git remote add public git@github.com:febri280298/Laravel-HR-Recruitment-System.git

# Push branch portfolio sebagai main di repo public
git push public portfolio:main
```

Setelah push sukses, repo public sudah live di:
`https://github.com/febri280298/Laravel-HR-Recruitment-System`

### 3. Set default branch ke `main` (kalau perlu)
GitHub biasanya auto-detect. Kalau tidak:
- Settings → Branches → Default branch → ubah ke `main`

### 4. Tambah About info di repo
Klik gear icon di kanan atas repo, isi:
- **Description**: (paste deskripsi di atas)
- **Website**: (kosong atau link CV/portfolio Anda)
- **Topics**: `laravel`, `php`, `recruitment`, `hr-management`, `mysql`, `pwa`, `hiring`, `applicant-tracking-system`, `ats`

### 5. Tambah screenshot
Capture 6–8 halaman utama (lihat tabel di README.md), simpan PNG di:
```
docs/screenshots/applicant-profile.png
docs/screenshots/applicant-psikotest.png
docs/screenshots/hrd-screening.png
docs/screenshots/hrd-interview.png
docs/screenshots/hrd-offering.png
docs/screenshots/admin-wablast.png
docs/screenshots/public-jobs.png
```

Lalu update tabel di README.md jadi:
```markdown
| Applicant | Profile Builder | ![Profile](docs/screenshots/applicant-profile.png) |
```

Commit & push ulang:
```powershell
git add docs/ README.md
git commit -m "Add screenshots to README"
git push public portfolio:main
```

---

## Catatan Penting

### File yang TIDAK akan ke-push (sudah di `.gitignore`)
- `.env` (real credentials)
- `vendor/` (Composer deps)
- `node_modules/` (npm deps)
- `storage/` (uploads, logs, cache)
- `DEPLOY-HOSTING.md` (kalau ada — biasanya berisi credential VPS)

### Yang perlu Anda cek manual sebelum push (defensive)
```powershell
# Pastikan .env tidak ke-track
git ls-files | Select-String "^\.env$"   # harus kosong

# Cek apakah ada credential bocor di history
git log --all --full-history --oneline -p | Select-String -Pattern "password|secret|api_key" -CaseSensitive:$false | Select-Object -First 20
```

Kalau ada credential bocor di history Git, **JANGAN push** dulu. Ping saya untuk bantu rewrite history dengan `git filter-repo` atau `BFG Repo-Cleaner`.

### Update CV / LinkedIn
Setelah live, tambah ke profile:
- **Project Title**: Laravel HR Recruitment System
- **URL**: https://github.com/febri280298/Laravel-HR-Recruitment-System
- **Tech**: Laravel 12, MySQL, AG Grid, DomPDF, PWA, WhatsApp API
- **Highlights**:
  - End-to-end hiring pipeline untuk multi-company group
  - Multi-stage workflow (staff 6 stages / non-staff 7 stages)
  - PWA dengan offline support utk applicant
  - Database-backed branding (admin bisa rebrand tanpa code change)
  - Real client project — production deployment

---

## Sync dengan main branch (private prod)

Branch `portfolio` independent dari `main`. Setiap kali ada fitur baru di `main` yang mau di-showcase:

```powershell
# Merge main ke portfolio, tapi pertahankan README/LICENSE/sanitization di portfolio
git checkout portfolio
git merge main --no-commit
# Resolve konflik di README.md (keep portfolio version), .env.example (keep portfolio version),
# AppServiceProvider (keep portfolio version), CompanySeeder (keep portfolio version)
git commit -m "Sync portfolio with main"
git push public portfolio:main
```

Atau pakai cherry-pick untuk commit-by-commit kalau mau lebih selektif.
