# Script to download missing assets from https://prosperidadsocial.gov.co
# Run this from the pop directory

$baseUrl = "https://prosperidadsocial.gov.co"
$outputDir = "."

# Create necessary directories
$dirs = @(
    "wp-content\uploads\2019\10",
    "wp-content\uploads\2026\01",
    "wp-content\uploads\2026\06",
    "wp-content\uploads\2026\07",
    "wp-content\uploads\2026\05",
    "wp-content\uploads\2026\04",
    "wp-content\uploads\2025\12",
    "wp-content\uploads\2026\02",
    "wp-content\uploads\2024\02",
    "wp-content\uploads\2024\09",
    "wp-content\uploads\2024\10",
    "wp-content\uploads\2023\06",
    "wp-content\uploads\2023\10",
    "webfonts",
    "fonts",
    "pp_files\fonts"
)

foreach ($dir in $dirs) {
    $fullPath = Join-Path $outputDir $dir
    if (-not (Test-Path $fullPath)) {
        New-Item -ItemType Directory -Path $fullPath -Force | Out-Null
        Write-Host "Created directory: $fullPath"
    }
}

# Function to download a file
function Download-File {
    param(
        [string]$url,
        [string]$outputPath
    )
    
    $fullOutputPath = Join-Path $outputDir $outputPath
    $fullUrl = "$baseUrl$url"
    
    if (-not (Test-Path $fullOutputPath)) {
        try {
            Write-Host "Downloading: $fullUrl"
            Invoke-WebRequest -Uri $fullUrl -OutFile $fullOutputPath -ErrorAction Stop
            Write-Host "  -> Saved to: $fullOutputPath"
        } catch {
            Write-Host "  -> FAILED: $_" -ForegroundColor Red
        }
    } else {
        Write-Host "Already exists: $fullOutputPath"
    }
}

Write-Host "=== Downloading missing assets ===" -ForegroundColor Green
Write-Host ""

# ===== FONTS =====

# WorkSans fonts
Download-File -url "/wp-content/uploads/2019/10/WorkSans-Regular.ttf" -outputPath "wp-content\uploads\2019\10\WorkSans-Regular.ttf"
Download-File -url "/wp-content/uploads/2019/10/WorkSans-SemiBold.ttf" -outputPath "wp-content\uploads\2019\10\WorkSans-SemiBold.ttf"
Download-File -url "/wp-content/uploads/2019/10/WorkSans-Italic.ttf" -outputPath "wp-content\uploads\2019\10\WorkSans-Italic.ttf"
Download-File -url "/wp-content/uploads/2019/10/WorkSans-SemiBoldItalic.ttf" -outputPath "wp-content\uploads\2019\10\WorkSans-SemiBoldItalic.ttf"

# Montserrat font
Download-File -url "/wp-content/uploads/2026/01/Montserrat-Black.ttf" -outputPath "wp-content\uploads\2026\01\Montserrat-Black.ttf"

# Font Awesome webfonts
Download-File -url "/webfonts/fa-solid-900.woff2" -outputPath "webfonts\fa-solid-900.woff2"
Download-File -url "/webfonts/fa-solid-900.woff" -outputPath "webfonts\fa-solid-900.woff"
Download-File -url "/webfonts/fa-solid-900.ttf" -outputPath "webfonts\fa-solid-900.ttf"
Download-File -url "/webfonts/fa-brands-400.woff2" -outputPath "webfonts\fa-brands-400.woff2"
Download-File -url "/webfonts/fa-brands-400.woff" -outputPath "webfonts\fa-brands-400.woff"
Download-File -url "/webfonts/fa-brands-400.ttf" -outputPath "webfonts\fa-brands-400.ttf"
Download-File -url "/webfonts/fa-regular-400.woff2" -outputPath "webfonts\fa-regular-400.woff2"
Download-File -url "/webfonts/fa-regular-400.woff" -outputPath "webfonts\fa-regular-400.woff"
Download-File -url "/webfonts/fa-regular-400.ttf" -outputPath "webfonts\fa-regular-400.ttf"

# Elementor icons
Download-File -url "/fonts/eicons.woff2?5.9.1" -outputPath "fonts\eicons.woff2"
Download-File -url "/fonts/eicons.woff?5.9.1" -outputPath "fonts\eicons.woff"
Download-File -url "/fonts/eicons.ttf?5.9.1" -outputPath "fonts\eicons.ttf"

# GeneratePress fonts
Download-File -url "/fonts/generatepress.woff2" -outputPath "fonts\generatepress.woff2"
Download-File -url "/fonts/generatepress.woff" -outputPath "fonts\generatepress.woff"
Download-File -url "/fonts/generatepress.ttf" -outputPath "fonts\generatepress.ttf"

# Rate My Post fonts
Download-File -url "/wp-content/plugins/rate-my-post/public/css/fonts/ratemypost.ttf" -outputPath "pp_files\fonts\ratemypost.ttf"
Download-File -url "/wp-content/plugins/rate-my-post/public/css/fonts/ratemypost.woff" -outputPath "pp_files\fonts\ratemypost.woff"
Download-File -url "/wp-content/plugins/rate-my-post/public/css/fonts/ratemypost.eot" -outputPath "pp_files\fonts\ratemypost.eot"

# ===== IMAGES =====

# Banner images
Download-File -url "/wp-content/uploads/2026/06/Foto-4-quinto-ciclo-5-de-junio.jpeg" -outputPath "wp-content\uploads\2026\06\Foto-4-quinto-ciclo-5-de-junio.jpeg"
Download-File -url "/wp-content/uploads/2026/07/banner-renta-joven-3-scaled.jpg" -outputPath "wp-content\uploads\2026\07\banner-renta-joven-3-scaled.jpg"
Download-File -url "/wp-content/uploads/2026/06/Colombia-mayor-5-Ciclo-1.jpg" -outputPath "wp-content\uploads\2026\06\Colombia-mayor-5-Ciclo-1.jpg"
Download-File -url "/wp-content/uploads/2026/07/BANNER-GIF.png" -outputPath "wp-content\uploads\2026\07\BANNER-GIF.png"
Download-File -url "/wp-content/uploads/2026/06/BANNER-VOCES.jpg" -outputPath "wp-content\uploads\2026\06\BANNER-VOCES.jpg"
Download-File -url "/wp-content/uploads/2026/06/BANNER-TU-PAIS-TE-CONECTA-3.2.jpg" -outputPath "wp-content\uploads\2026\06\BANNER-TU-PAIS-TE-CONECTA-3.2.jpg"
Download-File -url "/wp-content/uploads/2026/06/ENTREGA-INSUMOS-CHOCO.jpg" -outputPath "wp-content\uploads\2026\06\ENTREGA-INSUMOS-CHOCO.jpg"
Download-File -url "/wp-content/uploads/2026/06/banner-inclusion-financiera.jpg" -outputPath "wp-content\uploads\2026\06\banner-inclusion-financiera.jpg"
Download-File -url "/wp-content/uploads/2026/05/Convocatoria-eco_vidas-v2-1400x600-2.jpg" -outputPath "wp-content\uploads\2026\05\Convocatoria-eco_vidas-v2-1400x600-2.jpg"
Download-File -url "/wp-content/uploads/2026/04/banner.png" -outputPath "wp-content\uploads\2026\04\banner.png"
Download-File -url "/wp-content/uploads/2025/12/BANNER-WEB-CM-ciclo-12.jpg" -outputPath "wp-content\uploads\2025\12\BANNER-WEB-CM-ciclo-12.jpg"

# News/Article images
Download-File -url "/wp-content/uploads/2026/06/Renta-Ciudadana-2-Formato-3_2.jpeg" -outputPath "wp-content\uploads\2026\06\Renta-Ciudadana-2-Formato-3_2.jpeg"
Download-File -url "/wp-content/uploads/2026/06/JOVENES-EN-PAZ_evento-presidencia4_19052026.jpeg" -outputPath "wp-content\uploads\2026\06\JOVENES-EN-PAZ_evento-presidencia4_19052026.jpeg"
Download-File -url "/wp-content/uploads/2026/05/Portada-rendicion.jpeg" -outputPath "wp-content\uploads\2026\05\Portada-rendicion.jpeg"
Download-File -url "/wp-content/uploads/2026/05/EconomiasParaLaVida_Santander-6-scaled.jpeg" -outputPath "wp-content\uploads\2026\05\EconomiasParaLaVida_Santander-6-scaled.jpeg"
Download-File -url "/wp-content/uploads/2026/05/Ampliacion-RC-y-DI-Ciclo-2-1.jpg" -outputPath "wp-content\uploads\2026\05\Ampliacion-RC-y-DI-Ciclo-2-1.jpg"
Download-File -url "/wp-content/uploads/2026/05/Renta-Joven-1.jpg" -outputPath "wp-content\uploads\2026\05\Renta-Joven-1.jpg"
Download-File -url "/wp-content/uploads/2026/05/WhatsApp-Image-2026-05-13-at-4.07.29-PM.jpeg" -outputPath "wp-content\uploads\2026\05\WhatsApp-Image-2026-05-13-at-4.07.29-PM.jpeg"
Download-File -url "/wp-content/uploads/2026/05/Jovenes-en-Paz-entrega-ciclo-4_1.jpg" -outputPath "wp-content\uploads\2026\05\Jovenes-en-Paz-entrega-ciclo-4_1.jpg"
Download-File -url "/wp-content/uploads/2026/05/ColMay2.jpg" -outputPath "wp-content\uploads\2026\05\ColMay2.jpg"
Download-File -url "/wp-content/uploads/2026/05/punto-abastecimiento-solidario-San-Juan-del-Cesar-1.jpg" -outputPath "wp-content\uploads\2026\05\punto-abastecimiento-solidario-San-Juan-del-Cesar-1.jpg"
Download-File -url "/wp-content/uploads/2026/05/Hambre-Cero-1536x1156-1.jpeg" -outputPath "wp-content\uploads\2026\05\Hambre-Cero-1536x1156-1.jpeg"

# Program logos
Download-File -url "/wp-content/uploads/2024/02/LOGO-INFRAESTRUCTURA-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-INFRAESTRUCTURA-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-ACOMPAN%CC%83AMIENTO-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-ACOMPAN%CC%83AMIENTO-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-RENTA-CIUDADANA-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-RENTA-CIUDADANA-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-RENTA-JOVEN-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-RENTA-JOVEN-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-COLOMBIA-MAYOR-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-COLOMBIA-MAYOR-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-DEVOLUCIO%CC%81N-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-DEVOLUCIO%CC%81N-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-RESA-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-RESA-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/09/LOGO-EMPLE%CC%81ATE-NEGRO.png" -outputPath "wp-content\uploads\2024\09\LOGO-EMPLE%CC%81ATE-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-IRACA-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-IRACA-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-DONACIONES-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-DONACIONES-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-FAMILIAS-EN-SU-TIERRA-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-FAMILIAS-EN-SU-TIERRA-NEGRO.png"
Download-File -url "/wp-content/uploads/2024/02/LOGO-MEJORAMIENTOS-DE-VIVIENDA-NEGRO.png" -outputPath "wp-content\uploads\2024\02\LOGO-MEJORAMIENTOS-DE-VIVIENDA-NEGRO.png"

# Sidebar/Widget images
Download-File -url "/wp-content/uploads/2023/06/Estado-de-Vinculacio%CC%81n-Estrategia-UNIDOS-300x300.jpg" -outputPath "wp-content\uploads\2023\06\Estado-de-Vinculacio%CC%81n-Estrategia-UNIDOS-300x300.jpg"
Download-File -url "/wp-content/uploads/2023/10/empleabilidad-292x300.png" -outputPath "wp-content\uploads\2023\10\empleabilidad-292x300.png"
Download-File -url "/wp-content/uploads/2026/02/BOTON-WAYUU-1-300x300.png" -outputPath "wp-content\uploads\2026\02\BOTON-WAYUU-1-300x300.png"
Download-File -url "/wp-content/uploads/2023/06/Semana-de-la-Inclusio%CC%81n-por-la-Equidad-300x300.jpg" -outputPath "wp-content\uploads\2023\06\Semana-de-la-Inclusio%CC%81n-por-la-Equidad-300x300.jpg"
Download-File -url "/wp-content/uploads/2024/10/boton_caja_herramientas.png" -outputPath "wp-content\uploads\2024\10\boton_caja_herramientas.png"
Download-File -url "/wp-content/uploads/2023/06/Visores-Cartograficos-300x300.jpg" -outputPath "wp-content\uploads\2023\06\Visores-Cartograficos-300x300.jpg"
Download-File -url "/wp-content/uploads/2023/06/Informacio%CC%81n-Estadi%CC%81stica-300x300.jpg" -outputPath "wp-content\uploads\2023\06\Informacio%CC%81n-Estadi%CC%81stica-300x300.jpg"
Download-File -url "/wp-content/uploads/2023/06/Poli%CC%81ticas-para-la-Equidad-300x300.jpg" -outputPath "wp-content\uploads\2023\06\Poli%CC%81ticas-para-la-Equidad-300x300.jpg"
Download-File -url "/wp-content/uploads/2023/06/Seguridad-Alimentaria-y-Nutricional-SAN-300x300.jpg" -outputPath "wp-content\uploads\2023\06\Seguridad-Alimentaria-y-Nutricional-SAN-300x300.jpg"
Download-File -url "/wp-content/uploads/2023/06/Conjunto-de-Datos-Empleo-para-la-Prosperidad-300x300.jpg" -outputPath "wp-content\uploads\2023\06\Conjunto-de-Datos-Empleo-para-la-Prosperidad-300x300.jpg"

Write-Host ""
Write-Host "=== Download complete ===" -ForegroundColor Green