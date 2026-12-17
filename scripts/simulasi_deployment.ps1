# Simulasi production pada SALINAN proyek. Buat database kosong 'lokamart_produksi' lebih dulu.
if (-not (Test-Path artisan)) { Write-Host "Jalankan dari folder proyek Laravel."; exit 1 }
$asal = (Get-Location).Path
$sim = "$asal`_simulasi"
if (Test-Path $sim) { Write-Host "Hapus atau ganti nama dulu: $sim"; exit 1 }
New-Item -ItemType Directory -Force docs\bukti | Out-Null
$log = "$asal\docs\bukti\simulasi_deployment.txt"
Set-Content $log "Simulasi deployment lokal: $(Get-Date)"
function Catat($t) { Write-Host $t; Add-Content $log $t }
function Jalan($cmd) {
    Catat "`n> $cmd"
    cmd /c "$cmd 2>&1" | ForEach-Object { Catat "$_" }
    if ($LASTEXITCODE -ne 0) { Catat "GAGAL: $cmd"; Set-Location $asal; exit 1 }
}

robocopy $asal $sim /E /XD vendor node_modules .git "$asal\public\storage" /XF .env *.log | Out-Null
Set-Location $sim
Remove-Item bootstrap\cache\*.php -ErrorAction SilentlyContinue
(Get-Content .env.production.example) `
    -replace '^APP_URL=.*', 'APP_URL=http://127.0.0.1:8001' `
    -replace '^DB_DATABASE=.*', 'DB_DATABASE=lokamart_produksi' `
    -replace '^DB_USERNAME=.*', 'DB_USERNAME=root' `
    -replace '^SESSION_SECURE_COOKIE=.*', 'SESSION_SECURE_COOKIE=false' | Set-Content .env

Jalan "composer install --no-dev --optimize-autoloader --no-interaction"
Jalan "php artisan key:generate --force"
Jalan "php artisan migrate --force"
Jalan "php artisan storage:link"
Jalan "php artisan optimize"
Jalan "php artisan about --only=environment"
Jalan "php artisan route:list --path=api"

$server = Start-Process php -ArgumentList '-S', '127.0.0.1:8001', '..\vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php' -WorkingDirectory "$sim\public" -PassThru -WindowStyle Hidden
Start-Sleep 3
foreach ($u in "/up", "/login", "/api/v1/products", "/halaman-tidak-ada") {
    try { $kode = (Invoke-WebRequest "http://127.0.0.1:8001$u" -UseBasicParsing).StatusCode }
    catch { $kode = [int]$_.Exception.Response.StatusCode }
    Catat "GET $u -> $kode"
}
Stop-Process $server.Id
Set-Location $asal
Catat "`nSelesai. Harapan: 200, 200, 200, 404. Aplikasi TIDAK di-hosting online."
