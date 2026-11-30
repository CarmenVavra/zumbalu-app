# Zumbalu - local development start (called by start.bat)
# Starts: Laravel server (port 8222 or next free port), Vite dev server (fixed port 6850), queue worker.
# PIDs are written to storage\app\dev-pids.json so stop.bat only stops these processes.

$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
Set-Location $root

$pidFile = Join-Path $root 'storage\app\dev-pids.json'
if (Test-Path $pidFile) {
    Write-Host 'Es laeuft bereits eine Zumbalu-Instanz (storage\app\dev-pids.json gefunden).' -ForegroundColor Yellow
    Write-Host 'Bitte zuerst stop.bat ausfuehren.' -ForegroundColor Yellow
    exit 1
}

function Test-PortFree([int]$port) {
    $listener = $null
    try {
        $listener = [System.Net.Sockets.TcpListener]::new([System.Net.IPAddress]::Parse('127.0.0.1'), $port)
        $listener.Start()
        return $true
    } catch {
        return $false
    } finally {
        if ($listener) { $listener.Stop() }
    }
}

# --- Pick port: 8222 preferred, otherwise next free one -------------------
$preferred = 8222
$port = $preferred
while (-not (Test-PortFree $port)) {
    $port++
    if ($port -gt $preferred + 50) { throw 'Kein freier Port zwischen 8222 und 8272 gefunden.' }
}
if ($port -ne $preferred) {
    Write-Host "Port $preferred ist belegt - weiche auf Port $port aus." -ForegroundColor Yellow
}
$url = "http://127.0.0.1:$port"

# --- First-run setup -----------------------------------------------------------
if (-not (Test-Path (Join-Path $root 'vendor'))) { composer install }
if (-not (Test-Path (Join-Path $root 'node_modules'))) { npm install }
if (-not (Test-Path (Join-Path $root '.env'))) {
    Copy-Item (Join-Path $root '.env.example') (Join-Path $root '.env')
    php artisan key:generate
}
$db = Join-Path $root 'database\database.sqlite'
if (-not (Test-Path $db)) {
    New-Item -ItemType File $db | Out-Null
    php artisan migrate --seed --force
} else {
    php artisan migrate --force
}

# APP_URL for this run (password reset links etc.); real env vars override .env
$env:APP_URL = $url

$server = Start-Process -FilePath 'php' -ArgumentList 'artisan', 'serve', '--host=127.0.0.1', "--port=$port", '--no-reload' `
    -WorkingDirectory $root -PassThru -WindowStyle Minimized
$vite = Start-Process -FilePath 'cmd.exe' -ArgumentList '/c', 'npm run dev' `
    -WorkingDirectory $root -PassThru -WindowStyle Minimized
$queue = Start-Process -FilePath 'php' -ArgumentList 'artisan', 'queue:listen', '--tries=1' `
    -WorkingDirectory $root -PassThru -WindowStyle Minimized

@{ server = $server.Id; vite = $vite.Id; queue = $queue.Id; port = $port } |
    ConvertTo-Json | Set-Content -Path $pidFile -Encoding utf8

Write-Host ''
Write-Host '  Zumbalu laeuft!' -ForegroundColor Green
Write-Host "  App:   $url" -ForegroundColor Green
Write-Host '  Mails: storage\logs\laravel.log (MAIL_MAILER=log)'
Write-Host '  Stoppen mit stop.bat'
Write-Host ''

Start-Sleep -Seconds 2
Start-Process $url
