@echo off
REM ============================================================
REM RecruitSys — Queue Worker
REM ============================================================
REM Jalankan ini sebagai background task supaya semua email
REM (OTP, undangan interview, MCU, offering, kontrak, dll)
REM benar-benar terkirim. Tanpa worker = email akan diam di
REM tabel `jobs` dan tidak pernah keluar.
REM
REM Cara pakai:
REM   - Double-click file ini, ATAU
REM   - Run dari terminal: queue-worker.bat
REM   - Untuk auto-start saat Windows boot, daftarkan di
REM     Task Scheduler dengan trigger "At startup".
REM ============================================================

cd /d "%~dp0"
echo Starting RecruitSys queue worker...
echo Tekan Ctrl+C untuk berhenti.
echo.

:loop
php artisan queue:work --queue=default --tries=3 --timeout=60 --sleep=3 --max-time=3600
echo Worker exit. Restart dalam 3 detik...
timeout /t 3 /nobreak >nul
goto loop
