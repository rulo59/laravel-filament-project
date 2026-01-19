$UserPath = $env:USERPROFILE

Write-Host "Ejecutando script..." -ForegroundColor Cyan
Write-Host "Ruta de usuario: $UserPath"
Write-Host ""

Get-ChildItem $UserPath -Recurse -Filter *.pdf -ErrorAction SilentlyContinue |
    Unblock-File -ErrorAction SilentlyContinue

Write-Host ""
Write-Host "Script finalizado." -ForegroundColor Green
Write-Host ""
Read-Host "Pulsa ENTER para cerrar"