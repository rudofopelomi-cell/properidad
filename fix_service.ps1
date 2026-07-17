$cloudflaredPath = "C:\Program Files (x86)\cloudflared\cloudflared.exe"
$token = "eyJhIjoiMWRhOTk3ZTZjMzY0ODRjZTBiYjU5OWExYjhmYzdmOTUiLCJ0IjoiZTYzNzAyNDgtNzZlMi00ZGMyLThhNTctMTgxZmQ4ZmMzZjJjIiwicyI6ImRHaHBjeUJwY3lCaElISmxZV3dnTXpJdFlubDBaU0J6WldOeVpYUWdabTl5SUhSMWJtNWxiQ0JqY21WaGRHbHZiZz09In0="
$binPath = "`"$cloudflaredPath`" tunnel run --token $token"
sc.exe config cloudflared binPath= $binPath
Write-Host "Service configured. Starting..."
Start-Sleep -Seconds 1
sc.exe start cloudflared