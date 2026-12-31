$php = 'C:\xampp\php\php.exe'
$root = $PSScriptRoot
$dist = Join-Path $root 'dist'

if (Test-Path $dist) { Remove-Item -Recurse -Force $dist }
New-Item -ItemType Directory -Force -Path $dist, "$dist\experience", "$dist\achievements", "$dist\fernova" | Out-Null

# Render PHP pages via local PHP CLI
Push-Location $root
& $php -f 'index.php' | Out-File -Encoding utf8 "$dist\index.html"
Pop-Location

Push-Location "$root\experience"
& $php -f 'index.php' | Out-File -Encoding utf8 "$dist\experience\index.html"
Pop-Location

Push-Location "$root\achievements"
& $php -f 'index.php' | Out-File -Encoding utf8 "$dist\achievements\index.html"
Pop-Location

Push-Location "$root\fernova"
& $php -f 'index.php' | Out-File -Encoding utf8 "$dist\fernova\index.html"
Pop-Location

# Copy static assets
Copy-Item -Recurse -Force "$root\assets" "$dist\assets"
Copy-Item -Force "$root\experience\*.jpg" "$dist\experience\"
Copy-Item -Force "$root\achievements\*.jpg" "$dist\achievements\"
Copy-Item -Force "$root\fernova\brand.css", "$root\fernova\store.js" "$dist\fernova\"
Copy-Item -Recurse -Force "$root\fernova\catalog_items" "$dist\fernova\catalog_items"

Write-Output "Built static dist/ from PHP successfully."
