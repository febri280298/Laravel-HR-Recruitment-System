' RecruitSys Queue Worker — hidden launcher
' Dipanggil oleh Task Scheduler di logon supaya queue-worker.bat
' jalan tanpa membuka console window.
Dim WshShell
Set WshShell = CreateObject("WScript.Shell")
WshShell.CurrentDirectory = "C:\xampp\htdocs\recruitsys"
WshShell.Run """C:\xampp\htdocs\recruitsys\queue-worker.bat""", 0, False
Set WshShell = Nothing
