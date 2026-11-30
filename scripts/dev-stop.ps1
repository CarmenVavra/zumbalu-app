# Zumbalu - stop local development processes (called by stop.bat)
# Only stops the process trees started by dev-start.ps1 (PIDs from storage\app\dev-pids.json).

$root = Split-Path -Parent $PSScriptRoot
$pidFile = Join-Path $root 'storage\app\dev-pids.json'

if (-not (Test-Path $pidFile)) {
    Write-Host 'Keine laufende Zumbalu-Instanz gefunden (storage\app\dev-pids.json fehlt).' -ForegroundColor Yellow
} else {
    $pids = Get-Content $pidFile -Raw | ConvertFrom-Json
    foreach ($name in 'server', 'vite', 'queue') {
        $id = $pids.$name
        if ($id -and (Get-Process -Id $id -ErrorAction SilentlyContinue)) {
            # /T stops the whole tree (php serve worker, node/vite child), /F forces it.
            & taskkill.exe /PID $id /T /F | Out-Null
            Write-Host "Gestoppt: $name (PID $id)"
        }
    }
    Remove-Item $pidFile -Force
}

# Fallback: Vite (6850) und Server (8222) ueber ihre Ports beenden, falls sie nicht mehr in der PID-Datei stehen.
Get-NetTCPConnection -LocalPort 8222,6850 -State Listen -ErrorAction SilentlyContinue |
    ForEach-Object { Stop-Process -Id $_.OwningProcess -Force -ErrorAction SilentlyContinue }

# Vite writes public\hot while running; remove it so built assets are used again.
$hot = Join-Path $root 'public\hot'
if (Test-Path $hot) { Remove-Item $hot -Force }

Write-Host 'Zumbalu ist gestoppt.' -ForegroundColor Green
