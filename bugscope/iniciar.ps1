#Requires -Version 5.1
param([switch]$Demo)
$ErrorActionPreference = 'Stop'
Set-Location $PSScriptRoot
function Invoke-BugScopeDocker {
    & docker compose @args
    if ($LASTEXITCODE -ne 0) { throw "Falha no comando docker compose $args" }
}
Invoke-BugScopeDocker version
if (!(Test-Path .env)) {
    $model = [IO.File]::ReadAllText((Join-Path $PSScriptRoot '.env.example'))
    $password = [Guid]::NewGuid().ToString('N')
    $settings = $model.Replace('DB_PASSWORD=', "DB_PASSWORD=$password")
    [IO.File]::WriteAllText((Join-Path $PSScriptRoot '.env'), $settings, [Text.UTF8Encoding]::new($false))
    Write-Host 'Arquivo .env criado com uma senha local aleatoria.'
}
Invoke-BugScopeDocker config --quiet
Invoke-BugScopeDocker build app
Invoke-BugScopeDocker run --rm --no-deps app composer install --prefer-dist --no-interaction
if (Select-String -Path .env -Pattern '^APP_KEY=\s*$' -Quiet) {
    Invoke-BugScopeDocker run --rm --no-deps app php artisan key:generate
}
Invoke-BugScopeDocker up -d --wait
Invoke-BugScopeDocker exec -T app php artisan migrate --no-interaction
if ($Demo) { Invoke-BugScopeDocker exec -T app php artisan db:seed --class=DemoSeeder }
Invoke-BugScopeDocker ps
Write-Host 'BugScope disponivel em http://127.0.0.1:8000'
