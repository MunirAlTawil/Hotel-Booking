# Script to reduce vendor directory size by removing unnecessary files
Write-Host "Cleaning vendor directory..." -ForegroundColor Green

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

# Patterns to remove
$patternsToRemove = @(
    "**\tests\**",
    "**\test\**",
    "**\Tests\**",
    "**\Test\**",
    "**\docs\**",
    "**\doc\**",
    "**\Docs\**",
    "**\examples\**",
    "**\example\**",
    "**\Examples\**",
    "**\.git\**",
    "**\.github\**",
    "**\.gitignore",
    "**\.gitattributes",
    "**\CHANGELOG*",
    "**\CHANGES*",
    "**\LICENSE*",
    "**\LICENCE*",
    "**\README*",
    "**\readme*",
    "**\UPGRADE*",
    "**\UPGRADING*",
    "**\CONTRIBUTING*",
    "**\phpunit.xml*",
    "**\phpunit.xml.dist",
    "**\.phpunit.result.cache",
    "**\*.md",
    "**\*.txt",
    "**\*.rst",
    "**\Makefile",
    "**\build.xml",
    "**\package.json",
    "**\package-lock.json",
    "**\yarn.lock",
    "**\Gruntfile.js",
    "**\gulpfile.js",
    "**\webpack.config.js",
    "**\tsconfig.json",
    "**\tsconfig.*.json",
    "**\*.map",
    "**\*.min.js.map",
    "**\*.min.css.map"
)

# Directories to remove completely
$dirsToRemove = @(
    "tests",
    "test",
    "Tests",
    "Test",
    "docs",
    "doc",
    "Docs",
    "examples",
    "example",
    "Examples",
    ".git",
    ".github"
)

# Remove directories
foreach ($dirPattern in $dirsToRemove) {
    $dirs = Get-ChildItem -Path $vendorPath -Recurse -Directory -Filter $dirPattern -ErrorAction SilentlyContinue
    foreach ($dir in $dirs) {
        $size = (Get-ChildItem -Path $dir.FullName -Recurse -File -ErrorAction SilentlyContinue | Measure-Object -Property Length -Sum).Sum
        $removedSize += $size
        $fileCount += (Get-ChildItem -Path $dir.FullName -Recurse -File -ErrorAction SilentlyContinue).Count
        Remove-Item -Path $dir.FullName -Recurse -Force -ErrorAction SilentlyContinue
        Write-Host "Removed directory: $($dir.FullName)" -ForegroundColor Cyan
    }
}

# Remove specific files
$filesToRemove = @(
    "*.md",
    "*.txt",
    "*.rst",
    "CHANGELOG*",
    "CHANGES*",
    "LICENSE*",
    "LICENCE*",
    "README*",
    "readme*",
    "UPGRADE*",
    "UPGRADING*",
    "CONTRIBUTING*",
    "phpunit.xml*",
    ".phpunit.result.cache",
    ".gitignore",
    ".gitattributes",
    "package.json",
    "package-lock.json",
    "yarn.lock",
    "Makefile",
    "build.xml",
    "Gruntfile.js",
    "gulpfile.js",
    "webpack.config.js",
    "tsconfig.json",
    "*.map"
)

foreach ($filePattern in $filesToRemove) {
    $files = Get-ChildItem -Path $vendorPath -Recurse -File -Filter $filePattern -ErrorAction SilentlyContinue
    foreach ($file in $files) {
        $removedSize += $file.Length
        $fileCount++
        Remove-Item -Path $file.FullName -Force -ErrorAction SilentlyContinue
    }
}

# Get final size
$finalSize = (Get-ChildItem -Path $vendorPath -Recurse -File -ErrorAction SilentlyContinue | Measure-Object -Property Length -Sum).Sum
$savedSize = $initialSize - $finalSize

Write-Host "`nCleanup completed!" -ForegroundColor Green
Write-Host "Files removed: $fileCount" -ForegroundColor Yellow
Write-Host "Space saved: $([math]::Round($savedSize / 1MB, 2)) MB" -ForegroundColor Green
Write-Host "Final vendor size: $([math]::Round($finalSize / 1MB, 2)) MB" -ForegroundColor Yellow
Write-Host "Reduction: $([math]::Round(($savedSize / $initialSize) * 100, 2))%" -ForegroundColor Cyan

