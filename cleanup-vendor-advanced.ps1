# Advanced script to further reduce vendor directory size
Write-Host "Advanced vendor cleanup starting..." -ForegroundColor Green

$vendorPath = "vendor"
$removedSize = 0
$fileCount = 0

if (-not (Test-Path $vendorPath)) {
    Write-Host "Vendor directory not found!" -ForegroundColor Red
    exit 1
}

# Get initial size
$initialSize = (Get-ChildItem -Path $vendorPath -Recurse -File -ErrorAction SilentlyContinue | Measure-Object -Property Length -Sum).Sum

Write-Host "Initial vendor size: $([math]::Round($initialSize / 1MB, 2)) MB" -ForegroundColor Yellow

# Additional directories to remove
$additionalDirs = @(
    ".psalm",
    ".phan",
    "build",
    "Build",
    ".build",
    "ci",
    ".ci",
    "benchmark",
    "benchmarks",
    "fixtures",
    "Fixtures",
    ".phpunit.cache",
    "vendor-bin"
)

# Additional file patterns to remove
$additionalFiles = @(
    "*.psd",
    "*.ai",
    "*.sketch",
    "*.xcf",
    "*.psalm.xml",
    "*.psalm.xml.dist",
    "psalm.xml",
    "psalm.xml.dist",
    ".phan",
    ".phanconfig",
    "phan.php",
    ".php-cs-fixer.php",
    ".php-cs-fixer.dist.php",
    "phpcs.xml",
    "phpcs.xml.dist",
    ".phpcs.xml",
    ".phpcs.xml.dist",
    "phpstan.neon",
    "phpstan.neon.dist",
    ".phpstan.neon",
    ".phpstan.neon.dist",
    "phpstan.php",
    ".travis.yml",
    ".github",
    "appveyor.yml",
    ".scrutinizer.yml",
    "scrutinizer.yml",
    ".coveralls.yml",
    "coveralls.yml",
    ".styleci.yml",
    ".editorconfig",
    ".jshintrc",
    ".eslintrc",
    ".eslintrc.js",
    ".eslintrc.json",
    "tsconfig.json",
    "tsconfig.*.json",
    "*.ts",
    "*.js",
    "*.jsx",
    "*.tsx",
    "webpack.config.js",
    "webpack.config.*.js",
    "rollup.config.js",
    "gulpfile.js",
    "Gruntfile.js",
    "package.json",
    "package-lock.json",
    "yarn.lock",
    "pnpm-lock.yaml",
    "composer.lock",
    "*.xlf",
    "*.xliff",
    "*.po",
    "*.pot",
    "*.mo",
    "*.csv",
    "*.json.bak",
    "*.php.bak",
    "*.orig",
    "*.rej",
    "*.swp",
    "*.swo",
    "*~",
    ".DS_Store",
    "Thumbs.db",
    "desktop.ini",
    "*.afm.json",
    "*.ufm.json",
    "mustRead.html"
)

# Remove additional directories
Write-Host "`nRemoving additional directories..." -ForegroundColor Cyan
foreach ($dirPattern in $additionalDirs) {
    $dirs = Get-ChildItem -Path $vendorPath -Recurse -Directory -Filter $dirPattern -ErrorAction SilentlyContinue
    foreach ($dir in $dirs) {
        $size = (Get-ChildItem -Path $dir.FullName -Recurse -File -ErrorAction SilentlyContinue | Measure-Object -Property Length -Sum).Sum
        $removedSize += $size
        $count = (Get-ChildItem -Path $dir.FullName -Recurse -File -ErrorAction SilentlyContinue).Count
        $fileCount += $count
        Remove-Item -Path $dir.FullName -Recurse -Force -ErrorAction SilentlyContinue
        if ($count -gt 0) {
            Write-Host "  Removed: $($dir.FullName) ($count files, $([math]::Round($size / 1MB, 2)) MB)" -ForegroundColor Gray
        }
    }
}

# Remove additional files
Write-Host "`nRemoving additional files..." -ForegroundColor Cyan
foreach ($filePattern in $additionalFiles) {
    $files = Get-ChildItem -Path $vendorPath -Recurse -File -Filter $filePattern -ErrorAction SilentlyContinue
    foreach ($file in $files) {
        $removedSize += $file.Length
        $fileCount++
        Remove-Item -Path $file.FullName -Force -ErrorAction SilentlyContinue
    }
    if ($files.Count -gt 0) {
        Write-Host "  Removed $($files.Count) files matching: $filePattern" -ForegroundColor Gray
    }
}

# Remove large unnecessary files (source maps, etc.)
Write-Host "`nRemoving source maps and large unnecessary files..." -ForegroundColor Cyan
$largePatterns = @("*.map", "*.min.map", "*.css.map", "*.js.map")
foreach ($pattern in $largePatterns) {
    $files = Get-ChildItem -Path $vendorPath -Recurse -File -Filter $pattern -ErrorAction SilentlyContinue
    $patternSize = ($files | Measure-Object -Property Length -Sum).Sum
    foreach ($file in $files) {
        $removedSize += $file.Length
        $fileCount++
        Remove-Item -Path $file.FullName -Force -ErrorAction SilentlyContinue
    }
    if ($files.Count -gt 0) {
        Write-Host "  Removed $($files.Count) files ($([math]::Round($patternSize / 1MB, 2)) MB) matching: $pattern" -ForegroundColor Gray
    }
}

# Remove empty directories
Write-Host "`nRemoving empty directories..." -ForegroundColor Cyan
$emptyDirs = Get-ChildItem -Path $vendorPath -Recurse -Directory -ErrorAction SilentlyContinue | Where-Object {
    (Get-ChildItem -Path $_.FullName -Recurse -ErrorAction SilentlyContinue).Count -eq 0
}
$emptyCount = 0
foreach ($dir in $emptyDirs) {
    try {
        Remove-Item -Path $dir.FullName -Force -ErrorAction SilentlyContinue
        $emptyCount++
    } catch {
        # Ignore errors
    }
}
if ($emptyCount -gt 0) {
    Write-Host "  Removed $emptyCount empty directories" -ForegroundColor Gray
}

# Get final size
$finalSize = (Get-ChildItem -Path $vendorPath -Recurse -File -ErrorAction SilentlyContinue | Measure-Object -Property Length -Sum).Sum
$savedSize = $initialSize - $finalSize

Write-Host "`n" + "="*60 -ForegroundColor Green
Write-Host "Advanced cleanup completed!" -ForegroundColor Green
Write-Host "="*60 -ForegroundColor Green
Write-Host "Additional files removed: $fileCount" -ForegroundColor Yellow
Write-Host "Additional space saved: $([math]::Round($savedSize / 1MB, 2)) MB" -ForegroundColor Green
Write-Host "Final vendor size: $([math]::Round($finalSize / 1MB, 2)) MB" -ForegroundColor Yellow
if ($initialSize -gt 0) {
    Write-Host "Total reduction in this run: $([math]::Round(($savedSize / $initialSize) * 100, 2))%" -ForegroundColor Cyan
}

