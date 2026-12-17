# Mengganti bagian "## Deployment" (bagian terakhir README) tanpa mengubah bagian lain.
if (-not (Test-Path README.md)) { Write-Host "README.md tidak ditemukan."; exit 1 }
Copy-Item README.md README.backup.md
$utama = ((Get-Content README.md -Raw -Encoding UTF8) -split '(?m)^## Deployment')[0].TrimEnd()
$baru = Get-Content docs\documentation\DEPLOYMENT.md -Raw -Encoding UTF8
Set-Content README.md "$utama`r`n`r`n$baru" -Encoding UTF8
Write-Host "README.md diperbarui. Cadangan: README.backup.md"
