$file = "resources\views\admin\rental\show.blade.php"
$content = Get-Content $file

$ifCount = 0
$endifCount = 0
$lineNum = 0

foreach ($line in $content) {
    $lineNum++
    
    # Count @if (tapi bukan @if(
    if ($line -match '@if\s+\(') {
        $ifCount++
        Write-Host "Line $lineNum : @if found (total: $ifCount)"
    }
    
    # Count @endif
    if ($line -match '@endif') {
        $endifCount++
        Write-Host "Line $lineNum : @endif found (total: $endifCount)"
    }
}

Write-Host "`n=== SUMMARY ==="
Write-Host "@if count: $ifCount"
Write-Host "@endif count: $endifCount"
Write-Host "Missing @endif: $($ifCount - $endifCount)"
