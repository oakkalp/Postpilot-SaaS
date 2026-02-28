<#
.SYNOPSIS
  Run Laravel migrations (PowerShell). PHP is not in PATH on Plesk/Windows.

Usage:
  .\scripts\run_migrate.ps1
  # or from project root:
  .\scripts\run_migrate.ps1

  With custom PHP path:
  $env:PHP_PATH = "C:\path\to\php.exe"; .\scripts\run_migrate.ps1
#>

$scriptDir = Split-Path -Parent $MyInvocation.MyCommand.Definition
$projectRoot = Split-Path -Parent $scriptDir
Set-Location $projectRoot

# Plesk typical paths (try in order)
$candidates = @(
    $env:PHP_PATH,
    "C:\Program Files (x86)\Plesk\Additional\PleskPHP84\php.exe",
    "C:\Program Files (x86)\Plesk\Additional\PleskPHP83\php.exe",
    "C:\Program Files (x86)\Plesk\Additional\PleskPHP82\php.exe",
    "C:\Program Files (x86)\Plesk\Additional\PleskPHP81\php.exe",
    "C:\Program Files (x86)\Plesk\Additional\PleskPHP80\php.exe",
    "C:\php\php.exe",
    "C:\xampp\php\php.exe"
)

$phpPath = $null
foreach ($p in $candidates) {
    if ($p -and (Test-Path -LiteralPath $p -ErrorAction SilentlyContinue)) {
        $phpPath = $p
        break
    }
}

if (-not $phpPath) {
    Write-Host "PHP not found. Set env: \$env:PHP_PATH = 'C:\path\to\php.exe'" -ForegroundColor Red
    Write-Host "Or install PHP and add it to PATH." -ForegroundColor Red
    exit 1
}

Write-Host "Using PHP: $phpPath" -ForegroundColor Cyan
Write-Host "Project root: $projectRoot" -ForegroundColor Cyan
Write-Host "Running: php artisan migrate --force" -ForegroundColor Yellow
& $phpPath "$projectRoot\artisan" migrate --force
exit $LASTEXITCODE
