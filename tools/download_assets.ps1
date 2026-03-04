# PowerShell script to download frontend vendor files into public/assets/vendor
# Edit the $targetRoot if needed, then run in PowerShell:
#   powershell -ExecutionPolicy Bypass -File .\tools\download_assets.ps1

$targetRoot = Join-Path -Path (Get-Location) -ChildPath 'public/assets/vendor'
New-Item -ItemType Directory -Force -Path $targetRoot | Out-Null

$files = @(
    @{ url = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css'; out = 'bootstrap/css/bootstrap.min.css' },
    @{ url = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js'; out = 'bootstrap/js/bootstrap.bundle.min.js' },
    @{ url = 'https://code.jquery.com/jquery-3.6.0.min.js'; out = 'jquery/jquery.min.js' },
    @{ url = 'https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js'; out = 'datatables/datatables.min.js' },
    @{ url = 'https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css'; out = 'datatables/datatables.min.css' },
    @{ url = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js'; out = 'select2/js/select2.min.js' },
    @{ url = 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css'; out = 'select2/css/select2.min.css' },
    @{ url = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js'; out = 'chartjs/chart.min.js' },
    @{ url = 'https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js'; out = 'fullcalendar/main.min.js' },
    @{ url = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js'; out = 'sweetalert2/sweetalert2.min.js' }
)

foreach ($f in $files) {
    $outPath = Join-Path $targetRoot $f.out
    $outDir = Split-Path $outPath -Parent
    if (-not (Test-Path $outDir)) { New-Item -ItemType Directory -Path $outDir -Force | Out-Null }
    Write-Host "Downloading $($f.url) -> $outPath"
    try {
        Invoke-WebRequest -Uri $f.url -OutFile $outPath -UseBasicParsing -ErrorAction Stop
    } catch {
        Write-Warning "Failed to download $($f.url): $_"
    }
}
Write-Host "Done. Check $targetRoot"
