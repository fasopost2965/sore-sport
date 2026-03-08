# Script de préparation du déploiement
$source = "C:\laragon\www\sore-sport\newsite"
$destination = "C:\laragon\www\sore-sport\newsite_deploy.zip"

if (Test-Path $destination) {
    Remove-Item $destination
}

Write-Host "Création de l'archive ZIP en ignorant node_modules et vendor..."
Compress-Archive -Path (Get-ChildItem -Path $source -Exclude node_modules, vendor, .git) -DestinationPath $destination
Write-Host "Terminé ! Archive créée : $destination"
