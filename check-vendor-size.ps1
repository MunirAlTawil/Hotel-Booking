$vendorPath = "vendor"
if (Test-Path $vendorPath) {
    $size = (Get-ChildItem -Path $vendorPath -Recurse -File -ErrorAction SilentlyContinue | Measure-Object -Property Length -Sum).Sum
    $fileCount = (Get-ChildItem -Path $vendorPath -Recurse -File -ErrorAction SilentlyContinue).Count
    Write-Host "Vendor size: $([math]::Round($size / 1MB, 2)) MB"
    Write-Host "File count: $fileCount"
} else {
    Write-Host "Vendor directory not found!"
}


