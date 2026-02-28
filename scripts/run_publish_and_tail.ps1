<#
 .SYNOPSIS
   Run the scheduled publisher and stream the laravel log (PowerShell).

 Usage:
   .\scripts\run_publish_and_tail.ps1

 This script:
   - Runs: php artisan posts:publish
   - Then tails: storage/logs/laravel.log (last 200 lines) and waits for new lines

 Make sure to run from project root.
#>

param()

$phpPath = "C:\Program Files (x86)\Plesk\Additional\PleskPHP84\php.exe"
$projectRoot = Split-Path -Parent $MyInvocation.MyCommand.Definition
Write-Host "Running: $phpPath artisan posts:publish (from $projectRoot)"
& $phpPath "$projectRoot\artisan" posts:publish

$logPath = ".\storage\logs\laravel.log"
if (-Not (Test-Path $logPath)) {
    Write-Error "Log file not found: $logPath"
    exit 1
}

Write-Host "Tailing last 200 lines of $logPath (press Ctrl+C to stop)"
Get-Content $logPath -Tail 200 -Wait

