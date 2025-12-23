# get_env_var.ps1
param (
    [string]$varName = "APP_ENV"
)

$envFilePath = Join-Path (Get-Location) ".env"

if (Test-Path $envFilePath) {
    $content = Get-Content $envFilePath
    foreach ($line in $content) {
        if ($line -match "^$($varName)=(.*)") {
            $value = $Matches[1].Trim()
            Write-Output $value
            exit 0 # Sale después de encontrar la primera coincidencia
        }
    }
}
# Si no se encuentra o el archivo no existe, no imprime nada,
# permitiendo que la asignación '?' de make actúe.
exit 1 # Indica que no se encontró