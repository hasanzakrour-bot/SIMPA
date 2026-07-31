$ErrorActionPreference = "Stop"
Set-StrictMode -Version Latest
Set-Location $PSScriptRoot
if (-not (Test-Path ".\package.json")) { throw "Run this script from the generated SIMPA mobile directory." }
if (-not (Test-Path ".\.env")) { Copy-Item ".\.env.example" ".\.env"; Write-Host "Edit mobile\.env and set the LAN API address before building." -ForegroundColor Yellow }
Write-Host "Checking Expo authentication..." -ForegroundColor Cyan
& npx eas-cli@latest whoami
if ($LASTEXITCODE -ne 0) { Write-Host "Sign in to Expo to continue." -ForegroundColor Yellow; & npx eas-cli@latest login; if ($LASTEXITCODE -ne 0) { throw "Expo login failed." } }
Write-Host "Starting an internal Android APK build..." -ForegroundColor Cyan
& npx eas-cli@latest build --platform android --profile preview
if ($LASTEXITCODE -ne 0) { throw "EAS Android build failed." }
Write-Host "The build page provides an installable APK URL. Download it, then run publish-android-apk.ps1 -ApkPath <path>." -ForegroundColor Green
