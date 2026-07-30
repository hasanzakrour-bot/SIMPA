Set-StrictMode -Version Latest
$ErrorActionPreference = 'Stop'

function Write-Step {
    param(
        [Parameter(Mandatory = $true)]
        [string] $Message
    )

    Write-Host "`n==> $Message" -ForegroundColor Cyan
}

function Assert-Command {
    param(
        [Parameter(Mandatory = $true)]
        [string] $Name
    )

    if (-not (Get-Command $Name -ErrorAction SilentlyContinue)) {
        throw "Required command '$Name' was not found. Install it and run this script again."
    }
}

function Invoke-Checked {
    param(
        [Parameter(Mandatory = $true)]
        [string] $FilePath,

        [Parameter(Mandatory = $false)]
        [string[]] $ArgumentList = @()
    )

    & $FilePath @ArgumentList

    if ($LASTEXITCODE -ne 0) {
        $argumentsText = $ArgumentList -join ' '
        throw "Command failed with exit code ${LASTEXITCODE}: $FilePath $argumentsText"
    }
}


function Wait-ForHealthyContainer {
    param(
        [Parameter(Mandatory = $true)]
        [string] $ContainerName,

        [Parameter(Mandatory = $true)]
        [string] $ServiceName,

        [Parameter(Mandatory = $false)]
        [int] $TimeoutSeconds = 240
    )

    $deadline = (Get-Date).AddSeconds($TimeoutSeconds)

    do {
        $status = & docker inspect --format '{{if .State.Health}}{{.State.Health.Status}}{{else}}{{.State.Status}}{{end}}' $ContainerName 2>$null

        if ($LASTEXITCODE -eq 0) {
            $status = "$status".Trim()
            Write-Host "$ContainerName status: $status"

            if ($status -eq 'healthy' -or $status -eq 'running') {
                return
            }

            if ($status -eq 'unhealthy' -or $status -eq 'exited' -or $status -eq 'dead') {
                & docker compose logs --no-color --tail 200 $ServiceName
                throw "Container '$ContainerName' failed with status '$status'. Review the logs above."
            }
        }

        Start-Sleep -Seconds 5
    }
    while ((Get-Date) -lt $deadline)

    & docker compose logs --no-color --tail 200 $ServiceName
    throw "Timed out waiting for container '$ContainerName' to become healthy."
}

$Root = Split-Path -Parent $MyInvocation.MyCommand.Path
$Root = (Resolve-Path $Root).Path
$BackendPath = Join-Path $Root 'backend'
$FrontendPath = Join-Path $Root 'frontend'
$BackendMount = "type=bind,source=$BackendPath,target=/app"
$RootMount = "type=bind,source=$Root,target=/workspace"

Set-Location $Root

Write-Step 'Preparing a safe Docker build context'
$DockerIgnoreContent = @'
.git
.gitignore
.gitattributes
.idea
.vscode

.env
*.env
!*.env.example
!**/.env.example

frontend/node_modules
frontend/dist
frontend/.vite
frontend/npm-debug.log*
frontend/yarn-debug.log*
frontend/yarn-error.log*
frontend/pnpm-debug.log*

backend/vendor
backend/storage/logs
backend/storage/framework/cache/*
backend/storage/framework/sessions/*
backend/storage/framework/views/*
backend/bootstrap/cache/*.php

coverage
*.log
.DS_Store
Thumbs.db
'@
Set-Content -Path (Join-Path $Root '.dockerignore') -Value $DockerIgnoreContent -Encoding ascii

Write-Step 'Checking required tools'
Assert-Command -Name 'docker'
Invoke-Checked -FilePath 'docker' -ArgumentList @('compose', 'version')
Invoke-Checked -FilePath 'docker' -ArgumentList @('info')

if (-not (Test-Path (Join-Path $Root '.env'))) {
    Copy-Item (Join-Path $Root '.env.example') (Join-Path $Root '.env')
}

$BackendArtisan = Join-Path $BackendPath 'artisan'
$BackendAutoload = Join-Path $BackendPath 'vendor\autoload.php'

if ((Test-Path $BackendArtisan) -and (Test-Path $BackendAutoload)) {
    Write-Host 'Existing complete Laravel backend detected. It will be preserved.' -ForegroundColor Yellow
}
else {
    Write-Step 'Creating Laravel 10 backend'

    if (Test-Path $BackendPath) {
        Write-Host 'An incomplete backend was found and will be recreated.' -ForegroundColor Yellow
        Remove-Item $BackendPath -Recurse -Force
    }

    Invoke-Checked -FilePath 'docker' -ArgumentList @(
        'run', '--rm',
        '--mount', $RootMount,
        '-w', '/workspace',
        'composer:2',
        'create-project', 'laravel/laravel:^10.0', 'backend',
        '--no-interaction', '--no-audit', '--no-blocking'
    )
}

Write-Step 'Configuring Composer policy for the required Laravel 10 baseline'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $BackendMount,
    '-w', '/app',
    'composer:2',
    'config', 'policy.advisories.block', 'false'
)

Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $BackendMount,
    '-w', '/app',
    'composer:2',
    'config', 'policy.advisories.audit', 'report'
)

Write-Step 'Pinning Composer dependency resolution to PHP 8.2'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $BackendMount,
    '-w', '/app',
    'composer:2',
    'config', 'platform.php', '8.2.0'
)

Write-Step 'Resolving the Laravel dependency graph for PHP 8.2'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $BackendMount,
    '-w', '/app',
    'composer:2',
    'update', '--with-all-dependencies',
    '--no-interaction', '--no-audit', '--no-blocking'
)

Write-Step 'Installing backend packages'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $BackendMount,
    '-w', '/app',
    'composer:2',
    'require',
    'laravel/sanctum:^3.3',
    'spatie/laravel-permission:^6.0',
    'predis/predis:^2.2',
    '--no-interaction', '--no-audit', '--no-blocking'
)

Write-Step 'Adding the Modules namespace to Composer autoload'
Copy-Item (Join-Path $Root 'templates\backend\scripts\add-modules-autoload.php') (Join-Path $BackendPath 'add-modules-autoload.php') -Force

try {
    Invoke-Checked -FilePath 'docker' -ArgumentList @(
        'run', '--rm',
        '--mount', $BackendMount,
        '-w', '/app',
        'php:8.2-cli',
        'php', 'add-modules-autoload.php'
    )
}
finally {
    $AutoloadScript = Join-Path $BackendPath 'add-modules-autoload.php'
    if (Test-Path $AutoloadScript) {
        Remove-Item $AutoloadScript -Force
    }
}

Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $BackendMount,
    '-w', '/app',
    'composer:2',
    'dump-autoload', '--no-interaction'
)

if (Test-Path (Join-Path $FrontendPath 'package.json')) {
    Write-Host 'Existing React frontend detected. It will be preserved.' -ForegroundColor Yellow
}
else {
    Write-Step 'Creating React and Vite frontend'

    if (Test-Path $FrontendPath) {
        Remove-Item $FrontendPath -Recurse -Force
    }

    Invoke-Checked -FilePath 'docker' -ArgumentList @(
        'run', '--rm',
        '-e', 'npm_config_yes=true',
        '--mount', $RootMount,
        '-w', '/workspace',
        'node:20-alpine',
        'sh', '-lc',
        'npm create vite@latest frontend -- --template react'
    )
}

Write-Step 'Installing frontend packages'
$FrontendMount = "type=bind,source=$FrontendPath,target=/app"
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $FrontendMount,
    '-w', '/app',
    'node:20-alpine',
    'sh', '-lc',
    'npm install && npm install axios react-router-dom @tanstack/react-query react-hook-form zod @hookform/resolvers'
)

Write-Step 'Removing host node_modules from the Docker build context'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'run', '--rm',
    '--mount', $FrontendMount,
    '-w', '/app',
    'node:20-alpine',
    'sh', '-lc',
    'rm -rf node_modules'
)

Write-Step 'Applying SIMPA foundation files'
Copy-Item (Join-Path $Root 'templates\backend\app\*') (Join-Path $BackendPath 'app') -Recurse -Force

$BackendModulesPath = Join-Path $BackendPath 'Modules'
if (Test-Path $BackendModulesPath) {
    Remove-Item $BackendModulesPath -Recurse -Force
}
Copy-Item (Join-Path $Root 'templates\backend\Modules') $BackendModulesPath -Recurse -Force

Copy-Item (Join-Path $Root 'templates\backend\database\*') (Join-Path $BackendPath 'database') -Recurse -Force
Copy-Item (Join-Path $Root 'templates\backend\routes\*') (Join-Path $BackendPath 'routes') -Recurse -Force
Copy-Item (Join-Path $Root 'templates\backend\tests\*') (Join-Path $BackendPath 'tests') -Recurse -Force
Copy-Item (Join-Path $Root 'templates\backend\.env.example') (Join-Path $BackendPath '.env.example') -Force

$FrontendSourcePath = Join-Path $FrontendPath 'src'
if (Test-Path $FrontendSourcePath) {
    Remove-Item $FrontendSourcePath -Recurse -Force
}
Copy-Item (Join-Path $Root 'templates\frontend\src') $FrontendSourcePath -Recurse -Force
Copy-Item (Join-Path $Root 'templates\frontend\.env.example') (Join-Path $FrontendPath '.env.example') -Force

if (-not (Test-Path (Join-Path $BackendPath '.env'))) {
    Copy-Item (Join-Path $BackendPath '.env.example') (Join-Path $BackendPath '.env')
}

if (-not (Test-Path (Join-Path $FrontendPath '.env'))) {
    Copy-Item (Join-Path $FrontendPath '.env.example') (Join-Path $FrontendPath '.env')
}

Write-Step 'Building the backend image and starting infrastructure'
Invoke-Checked -FilePath 'docker' -ArgumentList @('compose', 'build', 'backend')
Invoke-Checked -FilePath 'docker' -ArgumentList @('compose', 'up', '-d', 'mysql', 'redis')
Wait-ForHealthyContainer -ContainerName 'simpa-mysql' -ServiceName 'mysql' -TimeoutSeconds 240
Wait-ForHealthyContainer -ContainerName 'simpa-redis' -ServiceName 'redis' -TimeoutSeconds 90

Write-Step 'Verifying PHP and extension compatibility'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'compose', 'run', '--rm', 'backend',
    'composer', 'check-platform-reqs'
)

$PersonalAccessMigration = Get-ChildItem (Join-Path $BackendPath 'database\migrations') -Filter '*personal_access_tokens*' -ErrorAction SilentlyContinue
if (-not $PersonalAccessMigration) {
    Write-Step 'Publishing Laravel Sanctum files'
    Invoke-Checked -FilePath 'docker' -ArgumentList @(
        'compose', 'run', '--rm', 'backend',
        'php', 'artisan', 'vendor:publish',
        '--provider=Laravel\Sanctum\SanctumServiceProvider',
        '--force'
    )
}

$PermissionMigration = Get-ChildItem (Join-Path $BackendPath 'database\migrations') -Filter '*permission_tables*' -ErrorAction SilentlyContinue
if (-not $PermissionMigration) {
    Write-Step 'Publishing Spatie Permission files'
    Invoke-Checked -FilePath 'docker' -ArgumentList @(
        'compose', 'run', '--rm', 'backend',
        'php', 'artisan', 'vendor:publish',
        '--provider=Spatie\Permission\PermissionServiceProvider',
        '--force'
    )
}

Write-Step 'Generating the Laravel application key'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'compose', 'run', '--rm', 'backend',
    'php', 'artisan', 'key:generate', '--force'
)

Write-Step 'Starting all SIMPA services'
Invoke-Checked -FilePath 'docker' -ArgumentList @('compose', 'up', '-d', '--build')

Write-Step 'Running migrations and seeders'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'compose', 'exec', '-T', 'backend',
    'php', 'artisan', 'migrate', '--seed', '--force'
)

Write-Step 'Running foundation tests'
Invoke-Checked -FilePath 'docker' -ArgumentList @(
    'compose', 'exec', '-T', 'backend',
    'php', 'artisan', 'test'
)

Write-Step 'Current container status'
Invoke-Checked -FilePath 'docker' -ArgumentList @('compose', 'ps')

Write-Host "`nSIMPA Phase 1 Foundation is ready." -ForegroundColor Green
Write-Host 'Frontend: http://localhost:8080'
Write-Host 'API Health: http://localhost:8080/api/v1/health'
