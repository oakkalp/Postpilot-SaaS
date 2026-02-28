<#
.SYNOPSIS
  PostPilot projesini GitHub'a push eder. .env ve hassas dosyalar .gitignore'da.
  Kullanım:
    $env:GITHUB_TOKEN = "ghp_xxx"; .\scripts\github-push.ps1
    veya script sizden token isteyecek.
#>

$ErrorActionPreference = "Stop"
$repoRoot = Split-Path -Parent (Split-Path -Parent $MyInvocation.MyCommand.Path)
Set-Location $repoRoot

# index.lock varsa sil; silinmezse git islemlerini durdurup tekrar dene
$lockFile = Join-Path $repoRoot ".git\index.lock"
if (Test-Path $lockFile) {
    try {
        Remove-Item $lockFile -Force -ErrorAction Stop
        Write-Host "index.lock kaldirildi." -ForegroundColor Yellow
    } catch {
        Write-Host "index.lock kilitli. Git islemleri durduruluyor..." -ForegroundColor Yellow
        Get-Process -Name "git*" -ErrorAction SilentlyContinue | Stop-Process -Force -ErrorAction SilentlyContinue
        Start-Sleep -Seconds 2
        try {
            Remove-Item $lockFile -Force -ErrorAction Stop
            Write-Host "index.lock kaldirildi." -ForegroundColor Green
        } catch {
            Write-Host "Hala silinemedi. Lutfen Cursor/VS Code ve tum PowerShell pencerelerini kapatip," -ForegroundColor Red
            Write-Host "sadece YENI bir PowerShell acip su komutu calistirin:" -ForegroundColor Red
            Write-Host "  Remove-Item 'X:\postpilot.cagapps.app\.git\index.lock' -Force" -ForegroundColor White
            Write-Host "Sonra .\scripts\github-push.ps1 tekrar calistirin." -ForegroundColor Red
            exit 1
        }
    }
}

# Token: ortam degiskeni veya sor
$token = $env:GITHUB_TOKEN
if (-not $token) {
    $token = Read-Host "GitHub Personal Access Token (ghp_...)"
}
if ([string]::IsNullOrWhiteSpace($token)) {
    Write-Host "Token gerekli. Ornek: `$env:GITHUB_TOKEN = 'ghp_xxx'; .\scripts\github-push.ps1" -ForegroundColor Red
    exit 1
}
$remoteUrl = "https://${token}@github.com/oakkalp/Postpilot-SaaS.git"

# .env yuklenmeyecek
if (Test-Path (Join-Path $repoRoot ".env")) {
    $check = git check-ignore -v ".env" 2>$null
    if ($check) { Write-Host ".env ignore'da, yuklenmeyecek." -ForegroundColor Green }
    else { Write-Host "UYARI: .env gitignore'da degil!" -ForegroundColor Red }
}

git add -A
$count = (git status -s 2>$null).Count
Write-Host "Staged dosya: $count" -ForegroundColor Cyan
git status -s | Select-Object -First 25

$msg = Read-Host "Commit mesaji (Enter = 'Initial commit: PostPilot SaaS')"
if ([string]::IsNullOrWhiteSpace($msg)) { $msg = "Initial commit: PostPilot SaaS" }
git commit -m $msg

$existing = git remote get-url origin 2>$null
if ($existing) { git remote set-url origin $remoteUrl }
else { git remote add origin $remoteUrl }
git branch -M main
Write-Host "Push yapiliyor..." -ForegroundColor Yellow
git push -u origin main

Write-Host "`nTamamlandi: https://github.com/oakkalp/Postpilot-SaaS" -ForegroundColor Green
