param([Parameter(Mandatory=$true)][string]$ApkPath)
$ErrorActionPreference="Stop"
$MobileRoot=$PSScriptRoot
$ProjectRoot=Split-Path -Parent $MobileRoot
if (-not (Test-Path -LiteralPath $ApkPath)) { throw "APK was not found: $ApkPath" }
$DownloadDir=Join-Path $ProjectRoot "frontend\public\downloads"
New-Item -ItemType Directory -Force -Path $DownloadDir | Out-Null
$Target=Join-Path $DownloadDir "simpa-android.apk"
Copy-Item -LiteralPath $ApkPath -Destination $Target -Force
$EnvPath=Join-Path $ProjectRoot "frontend\.env"
$line="VITE_ANDROID_APP_URL=/downloads/simpa-android.apk"
$content=if(Test-Path $EnvPath){Get-Content $EnvPath}else{@()}
$content=@($content|Where-Object{$_ -notmatch '^VITE_ANDROID_APP_URL='})+$line
[System.IO.File]::WriteAllLines($EnvPath,$content,(New-Object System.Text.UTF8Encoding($false)))
Set-Location $ProjectRoot
& docker compose exec -T frontend npm run build
if ($LASTEXITCODE -ne 0) { throw "Frontend build failed after publishing the APK." }
& docker compose restart frontend nginx
Write-Host "APK published at http://localhost:8080/download" -ForegroundColor Green
