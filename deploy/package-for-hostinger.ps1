# =============================================================================
# Package Laravel backend for Hostinger upload (run on Windows before FTP/SSH)
# Usage:
#   cd c:\xampp\htdocs\backend
#   powershell -ExecutionPolicy Bypass -File deploy\package-for-hostinger.ps1
# =============================================================================

$ErrorActionPreference = "Stop"
$ProjectRoot = Split-Path -Parent $PSScriptRoot
$OutputDir = Join-Path $ProjectRoot "deploy\output"
$ZipFile = Join-Path $OutputDir ("lionforces-backend-" + (Get-Date -Format "yyyyMMdd-HHmm") + ".zip")

$ExcludeTopLevelDirs = @(
    "vendor",
    "node_modules",
    ".git",
    "tests",
    ".idea",
    ".vscode"
)

$ExcludeFiles = @(
    ".env",
    ".env.backup",
    ".env.production"
)

function Should-SkipPath {
    param([string]$RelativePath)
    $normalized = $RelativePath -replace '\\', '/'
    if ($normalized -match '(^|/)vendor(/|$)') { return $true }
    if ($normalized -match '(^|/)node_modules(/|$)') { return $true }
    if ($normalized -match '(^|/)deploy/output(/|$)') { return $true }
    if ($normalized -match '(^|/)\.git(/|$)') { return $true }
    if ($normalized -match '(^|/)public/storage(/|$)') { return $true }
    if ($normalized -match '(^|/)storage/logs(/|$)') { return $true }
    if ($normalized -match '(^|/)storage/framework/cache(/|$)') { return $true }
    if ($normalized -match '(^|/)storage/framework/sessions(/|$)') { return $true }
    if ($normalized -match '(^|/)storage/framework/views(/|$)') { return $true }
    return $false
}

Write-Host "==> Project: $ProjectRoot"
New-Item -ItemType Directory -Force -Path $OutputDir | Out-Null

$StageDir = Join-Path $OutputDir "stage"
if (Test-Path $StageDir) { Remove-Item $StageDir -Recurse -Force }
New-Item -ItemType Directory -Path $StageDir | Out-Null

Write-Host "==> Copying files to staging folder..."

Get-ChildItem -Path $ProjectRoot -Force | ForEach-Object {
    $name = $_.Name
    if ($ExcludeTopLevelDirs -contains $name) { return }
    if ($ExcludeFiles -contains $name) { return }

    if ($_.PSIsContainer) {
        Get-ChildItem -Path $_.FullName -Recurse -Force -File | ForEach-Object {
            $relative = $_.FullName.Substring($ProjectRoot.Length + 1)
            if (Should-SkipPath $relative) { return }

            $dest = Join-Path $StageDir $relative
            $destDir = Split-Path $dest -Parent
            if (-not (Test-Path $destDir)) {
                New-Item -ItemType Directory -Path $destDir -Force | Out-Null
            }
            Copy-Item $_.FullName $dest -Force
        }
    } else {
        Copy-Item $_.FullName (Join-Path $StageDir $name) -Force
    }
}

if (Test-Path $ZipFile) { Remove-Item $ZipFile -Force }

Write-Host "==> Creating zip: $ZipFile"
Compress-Archive -Path (Join-Path $StageDir "*") -DestinationPath $ZipFile -Force

Remove-Item $StageDir -Recurse -Force

Write-Host ""
Write-Host "=============================================="
Write-Host " Package ready: $ZipFile"
Write-Host "=============================================="
Write-Host "Upload steps (Hostinger):"
Write-Host " 1) Upload & extract zip to ~/laravel (OUTSIDE public_html)"
Write-Host " 2) SSH: cd ~/laravel && chmod +x deploy/hostinger-setup.sh"
Write-Host " 3) Copy deploy/env.production.template to .env and edit values"
Write-Host " 4) Run: ./deploy/hostinger-setup.sh"
Write-Host " 5) Copy deploy/public_html/* into domains/YOUR-DOMAIN/public_html/"
Write-Host " 6) Upload Firebase JSON to storage/firebase/ (not in zip)"
Write-Host "=============================================="
