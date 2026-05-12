@echo off
REM ============================================================
REM RecruitSys — Scheduler (cron)
REM ============================================================
REM Menjalankan tugas terjadwal: cleanup OTP harian, prune queue
REM mingguan. Daftarkan di Windows Task Scheduler:
REM   - Trigger: every 1 minute
REM   - Action: scheduler.bat
REM ============================================================

cd /d "%~dp0"
php artisan schedule:run >> storage\logs\schedule.log 2>&1
