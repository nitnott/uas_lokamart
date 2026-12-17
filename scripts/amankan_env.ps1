# Jalankan dari folder proyek. Hasil dicatat di docs\bukti\keamanan_env.txt
if (-not (Test-Path artisan)) { Write-Host "Jalankan dari folder proyek Laravel."; exit 1 }
New-Item -ItemType Directory -Force docs\bukti | Out-Null
$log = "docs\bukti\keamanan_env.txt"
Set-Content $log "Pemeriksaan keamanan: $(Get-Date)"
function Catat($t) { Write-Host $t; Add-Content $log $t }

git rev-parse --is-inside-work-tree 2>$null | Out-Null
if ($LASTEXITCODE -ne 0) { git init | Out-Null; Catat "Repositori Git dibuat." }

if (-not (Test-Path .gitignore)) { New-Item .gitignore | Out-Null }
foreach ($baris in ".env", ".env.backup", ".env.production", "/vendor", "/public/storage") {
    if (-not (Select-String -Path .gitignore -SimpleMatch -Pattern $baris -Quiet)) {
        Add-Content .gitignore "`n$baris"; Catat "Ditambahkan ke .gitignore: $baris"
    }
}
foreach ($f in ".env", ".env.backup", ".env.production") {
    if (git ls-files -- $f) { git rm --cached $f | Out-Null; Catat "$f dikeluarkan dari tracking (file lokal tetap ada)." }
    else { Catat "$f tidak di-tracking." }
}
$riwayat = git log --all --oneline -- .env .env.backup .env.production 2>$null
if ($riwayat) { Catat "PERINGATAN: file .env ada di riwayat commit. JANGAN push dulu."; $riwayat | ForEach-Object { Catat "  $_" } }
else { Catat "Tidak ada .env di riwayat commit." }

# Hanya nama file yang dicatat, bukan isi rahasianya
$pola = 'APP_KEY=base64:|^DB_PASSWORD=.+|ghp_[A-Za-z0-9]{30,}|[0-9]+\|[A-Za-z0-9]{40,}|BEGIN [A-Z ]*PRIVATE KEY'
$temuan = git grep --untracked -lIE $pola -- . ':!scripts/amankan_env.ps1'
if ($LASTEXITCODE -gt 1) { Catat "GAGAL: pemindaian kredensial tidak berjalan." }
elseif ($temuan) { Catat "PERIKSA file berikut:"; $temuan | ForEach-Object { Catat "  $_" } }
else { Catat "Tidak ada pola kredensial yang cocok." }
if (Test-Path .env.example) { Catat ".env.example tersedia." } else { Catat "PERINGATAN: .env.example tidak ada." }
