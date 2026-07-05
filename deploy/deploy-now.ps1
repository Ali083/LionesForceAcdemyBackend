# =============================================================================
# Deploy Laravel backend to Hostinger NOW (from Windows, no GitHub Actions needed)
# Usage:
#   cd c:\xampp\htdocs\backend
#   powershell -ExecutionPolicy Bypass -File deploy\deploy-now.ps1
# =============================================================================

$ErrorActionPreference = "Stop"

$ProjectRoot = Split-Path -Parent $PSScriptRoot
$RemotePath  = "~/domains/issbacademy.com/public_html/backend"

Write-Host ""
Write-Host "=== Hostinger deploy -> issbacademy.com/backend ===" -ForegroundColor Cyan
Write-Host ""

# --- SSH settings (edit once, or pass as env vars) ---
$SshHost = $env:HOSTINGER_SSH_HOST
$SshUser = $env:HOSTINGER_SSH_USER
$SshPort = $env:HOSTINGER_SSH_PORT
$SshKey  = $env:HOSTINGER_SSH_KEY_PATH

if (-not $SshHost) { $SshHost = Read-Host "SSH host (e.g. ssh.hostinger.com)" }
if (-not $SshUser) { $SshUser = Read-Host "SSH username (e.g. u123456789)" }
if (-not $SshPort) { $SshPort = Read-Host "SSH port (Hostinger usually 65002)" }
if (-not $SshKey)  {
    $defaultKey = "$env:USERPROFILE\.ssh\id_ed25519_hostinger"
    $input = Read-Host "Path to private key [$defaultKey]"
    $SshKey = if ($input) { $input } else { $defaultKey }
}

if (-not (Test-Path $SshKey)) {
    Write-Host ""
    Write-Host "No SSH key found at: $SshKey" -ForegroundColor Yellow
    Write-Host "Creating a new deploy key..." -ForegroundColor Yellow
    ssh-keygen -t ed25519 -C "issbacademy-deploy" -f $SshKey -N '""'
    Write-Host ""
    Write-Host "ADD THIS PUBLIC KEY in Hostinger hPanel -> SSH Access:" -ForegroundColor Green
    Get-Content "$SshKey.pub"
    Write-Host ""
    Read-Host "Press Enter after you added the key in Hostinger"
}

$SshTarget = "${SshUser}@${SshHost}"
$SshArgs   = @("-p", $SshPort, "-i", $SshKey, "-o", "StrictHostKeyChecking=accept-new")

# --- Check rsync (Git for Windows / WSL / cwRsync) ---
$Rsync = Get-Command rsync -ErrorAction SilentlyContinue
if (-not $Rsync) {
    Write-Host "rsync not found. Using scp + ssh instead (slower)." -ForegroundColor Yellow
    $UseScp = $true
} else {
    $UseScp = $false
}

$Excludes = @(
    ".git", ".github", ".env", ".env.*", "vendor", "node_modules", "tests",
    "storage/app/public", "storage/firebase", "storage/logs",
    "storage/framework/cache", "storage/framework/sessions", "storage/framework/views",
    "public/storage/banner", "public/storage/courses", "public/storage/syllabus",
    "public/storage/thumbnails", "public/storage/proof", "deploy/output", ".phpunit.result.cache"
)

Write-Host "==> Testing SSH connection..." -ForegroundColor Cyan
ssh @SshArgs $SshTarget "echo OK && mkdir -p $RemotePath"
if ($LASTEXITCODE -ne 0) { throw "SSH connection failed. Check host, port, username, and key in Hostinger." }

if ($UseScp) {
    Write-Host "==> Uploading via scp (full project)..." -ForegroundColor Cyan
    $StageDir = Join-Path $env:TEMP "backend-deploy-stage"
    if (Test-Path $StageDir) { Remove-Item $StageDir -Recurse -Force }
    Copy-Item $ProjectRoot $StageDir -Recurse -Force

    foreach ($name in $Excludes) {
        $p = Join-Path $StageDir $name
        if (Test-Path $p) { Remove-Item $p -Recurse -Force -ErrorAction SilentlyContinue }
    }
    if (Test-Path (Join-Path $StageDir "vendor")) {
        Remove-Item (Join-Path $StageDir "vendor") -Recurse -Force
    }

    scp @SshArgs -r "$StageDir\*" "${SshTarget}:${RemotePath}/"
    Remove-Item $StageDir -Recurse -Force
} else {
    Write-Host "==> Syncing via rsync..." -ForegroundColor Cyan
    $ExcludeArgs = $Excludes | ForEach-Object { "--exclude=$_" }
    $RsyncSsh = "ssh -p $SshPort -i `"$SshKey`" -o StrictHostKeyChecking=accept-new"
    & rsync -avzr --delete @ExcludeArgs -e $RsyncSsh "$ProjectRoot/" "${SshTarget}:${RemotePath}/"
}

Write-Host "==> Running post-deploy on server..." -ForegroundColor Cyan
$RemoteScript = @"
cd $RemotePath
chmod +x deploy/hostinger-deploy.sh
./deploy/hostinger-deploy.sh
grep -q '^APP_URL=https://issbacademy.com/backend' .env 2>/dev/null || echo 'WARNING: set APP_URL=https://issbacademy.com/backend in .env'
"@

ssh @SshArgs $SshTarget $RemoteScript

Write-Host ""
Write-Host "==============================================" -ForegroundColor Green
Write-Host " Deploy finished!" -ForegroundColor Green
Write-Host " Test: https://issbacademy.com/backend/" -ForegroundColor Green
Write-Host " API:  https://issbacademy.com/backend/api/" -ForegroundColor Green
Write-Host "==============================================" -ForegroundColor Green
