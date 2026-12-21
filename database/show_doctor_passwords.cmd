@echo off
setlocal
title LifeSpring initial doctor passwords
powershell.exe -NoProfile -Command "$ErrorActionPreference = 'Stop'; $file = Join-Path $env:LOCALAPPDATA 'LifeSpring\doctor-logins.protected'; if (!(Test-Path -LiteralPath $file)) { Write-Host 'No initial password file found for this Windows user.'; exit }; $secret = ConvertTo-SecureString (Get-Content -LiteralPath $file -Raw).Trim(); $list = [System.Net.NetworkCredential]::new('', $secret).Password; Write-Host 'Initial passwords only. Later changes are not shown.'; $list | ConvertFrom-Csv | Format-List"
pause
cls
