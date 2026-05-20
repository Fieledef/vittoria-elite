<?php
$ruta_base = (basename(dirname($_SERVER['PHP_SELF'])) == 'views') ? '../' : './';

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vittoria Elite</title>
    
    <!-- Fuentes y FontAwesome -->
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cloudflare.com">
    <link rel="stylesheet" href="../css/styles.css">
</head>
<body>

    <header class="main-header">
        <div class="header-container">
            <a href="<?php echo $ruta_base; ?>views/clientes.php" class="logo-container">
                <img src="<?php echo $ruta_base; ?>media/logo.png" alt="Logo Vittoria Elite" class="logo-img">
                <span class="company-name">Vittoria Elite</span>
            </a>

            <div class="user-zone">
                <a href="#" class="user-wrapper">
                    <svg class="user-icon" xmlns="http://w3.org" viewBox="0 0 24 24"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
                    <span class="user-text">Iniciar Sesión</span>
                </a>
            </div>
        </div>
    </header>

    <div class="app-master-container">
