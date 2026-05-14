param(
  [string]$PhpVersion = "8.4.20",
  [string]$Arch = "x64",
  [switch]$SkipComposer,
  [switch]$SkipPhpDownload,
  [switch]$SkipNpmInstall
)

$ErrorActionPreference = "Stop"
$RootDir = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location -LiteralPath $RootDir

Write-Host "=== ClinicOS Desktop Build Script ===" -ForegroundColor Cyan
Write-Host "Root: $RootDir" -ForegroundColor Gray

# ── Step 1: Install Composer dependencies ──────────────────────────────────────
if (-not $SkipComposer) {
  $composerExe = Get-Command "composer" -ErrorAction SilentlyContinue
  if (-not $composerExe) {
    Write-Host "Composer not found. Attempting to download..." -ForegroundColor Yellow
    $composerSetup = "$env:TEMP\composer-setup.php"
    Invoke-WebRequest -Uri "https://getcomposer.org/installer" -OutFile $composerSetup
    php $composerSetup --install-dir="$env:TEMP" --filename=composer.phar
    $composerCmd = "php $env:TEMP\composer.phar"
  } else {
    $composerCmd = "composer"
  }

  Write-Host "Installing PHP dependencies (no-dev)..." -ForegroundColor Yellow
  Invoke-Expression "$composerCmd install --no-dev --optimize-autoloader --no-interaction"
  if ($LASTEXITCODE -ne 0) { throw "Composer install failed" }
  Write-Host "Composer dependencies installed." -ForegroundColor Green
}

# ── Step 2: Download portable PHP ──────────────────────────────────────────────
if (-not $SkipPhpDownload) {
  $phpDir = Join-Path $RootDir "php"
  if (Test-Path "$phpDir\php.exe") {
    Write-Host "PHP already exists at $phpDir. Skipping download." -ForegroundColor Green
  } else {
    $phpZip = "$env:TEMP\php-$PhpVersion-nts-Win32-$Arch.zip"
    $phpUrl = "https://dl.cloudsmith.io/public/shivammathur/php-builder-windows/raw/files/php-$PhpVersion-nts-Win32-vs17-$Arch.zip"

    Write-Host "Downloading PHP $PhpVersion (non-thread-safe, $Arch)..." -ForegroundColor Yellow
    Invoke-WebRequest -Uri $phpUrl -OutFile $phpZip -UseBasicParsing

    Write-Host "Extracting to $phpDir..." -ForegroundColor Yellow
    if (Test-Path $phpDir) { Remove-Item -Recurse -Force $phpDir }
    Expand-Archive -Path $phpZip -DestinationPath $phpDir -Force

    # Clean up unnecessary files
    Remove-Item -Path $phpZip -Force

    # Generate PHP config if not present
    $phpIni = "$phpDir\php.ini"
    if (-not (Test-Path $phpIni)) {
      Copy-Item "$phpDir\php.ini-production" -Destination $phpIni
    }

    # Enable required extensions
    $extensions = @(
      "extension=pdo_sqlite",
      "extension=sqlite3",
      "extension=mbstring",
      "extension=openssl",
      "extension=json",
      "extension=fileinfo",
      "extension=curl",
      "extension=gd",
      "extension=xml",
      "extension=dom",
      "extension=simplexml",
      "extension=tokenizer",
      "extension=xmlwriter",
      "extension=ctype",
      "extension=filter",
      "extension=hash",
      "extension=session"
    )

    $iniContent = Get-Content $phpIni -Raw
    foreach ($ext in $extensions) {
      $extName = $ext -replace "extension=", ""
      if ($iniContent -notmatch [regex]::Escape($ext)) {
        $iniContent = $iniContent -replace ";extension=$extName", $ext
        $iniContent = $iniContent -replace "; $extName", $ext
      }
    }
    Set-Content -Path $phpIni -Value $iniContent

    Write-Host "PHP $PhpVersion extracted and configured." -ForegroundColor Green
  }
}

# ── Step 3: Install Node dependencies ──────────────────────────────────────────
if (-not $SkipNpmInstall) {
  if (-not (Test-Path "node_modules")) {
    Write-Host "Installing Node.js dependencies..." -ForegroundColor Yellow
    npm install
    if ($LASTEXITCODE -ne 0) { throw "npm install failed" }
    Write-Host "Node.js dependencies installed." -ForegroundColor Green
  } else {
    Write-Host "node_modules exists. Run 'npm install' manually if needed." -ForegroundColor Gray
  }
}

# ── Step 4: Obfuscate Electron main process ────────────────────────────────────
Write-Host "Obfuscating Electron main process..." -ForegroundColor Yellow
$obfuscator = ".\node_modules\.bin\javascript-obfuscator"
if (Test-Path $obfuscator) {
  & $obfuscator .\electron\main.js --output .\electron\main.obf.js --compact true --control-flow-flattening true --dead-code-injection true --string-array-encoding true --self-defending true
  if ($LASTEXITCODE -eq 0) {
    Move-Item -Force .\electron\main.obf.js .\electron\main.js
    Write-Host "Main process obfuscated." -ForegroundColor Green
  }
} else {
  Write-Host "javascript-obfuscator not found. Skipping obfuscation." -ForegroundColor Yellow
}

Write-Host "Obfuscating license module..." -ForegroundColor Yellow
if (Test-Path $obfuscator) {
  & $obfuscator .\electron\license.js --output .\electron\license.obf.js --compact true --control-flow-flattening true --dead-code-injection true --self-defending true
  if ($LASTEXITCODE -eq 0) {
    Move-Item -Force .\electron\license.obf.js .\electron\license.js
    Write-Host "License module obfuscated." -ForegroundColor Green
  }
}

# ── Step 5: Create storage directories ─────────────────────────────────────────
$dirs = @("storage\app", "storage\app\attachments", "storage\logs", "storage\framework\cache", "storage\framework\sessions", "storage\framework\views")
foreach ($d in $dirs) {
  $p = Join-Path $RootDir $d
  if (-not (Test-Path $p)) { New-Item -ItemType Directory -Path $p -Force | Out-Null }
}
Write-Host "Storage directories created." -ForegroundColor Green

# ── Step 6: Generate APP_KEY ───────────────────────────────────────────────────
$phpBin = Join-Path $RootDir "php\php.exe"
if (Test-Path $phpBin) {
  Write-Host "Generating application key..." -ForegroundColor Yellow
  & $phpBin artisan key:generate --force 2>$null
  Write-Host "APP_KEY generated." -ForegroundColor Green
}

# ── Step 7: Build with electron-builder ───────────────────────────────────────
Write-Host "`nBuilding desktop application..." -ForegroundColor Cyan
npm run electron:build

if ($LASTEXITCODE -eq 0) {
  Write-Host "`n=== Build Complete ===" -ForegroundColor Green
  Write-Host "Installer: .\dist\ClinicOS Setup *.exe" -ForegroundColor White
  Write-Host "Portable:  .\dist\ClinicOS-*-portable.exe" -ForegroundColor White
} else {
  Write-Host "Build failed!" -ForegroundColor Red
  exit 1
}
