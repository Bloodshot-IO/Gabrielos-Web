<!DOCTYPE html>
<html lang="es">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-SPGY3Y3110"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'G-SPGY3Y3110');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabrielos Pizza Artesanal | <?php echo isset($page_title) ? $page_title : 'Bienvenido'; ?></title>
    
    <link rel="stylesheet" href="styles.css?v=<?php echo @filemtime(dirname(__DIR__) . '/styles.css') ?: '1'; ?>">
    
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;700&family=Roboto:wght@300;400&display=swap" rel="stylesheet">
</head>
<body>

    <div class="announcement-bar">
        <div class="marquee-track">
            <div class="marquee-content">
                <span><i class="fas fa-motorcycle"></i> CONTAMOS CON PROMOCIÓN PARA EL CUMPLEAÑERO</span>
                <span class="divider">•</span>
                <span>VIERNES Y SÁBADO CERVEZA 2 x $80</span>
                <span class="divider">•</span>
            </div>
            <div class="marquee-content">
                <span><i class="fas fa-motorcycle"></i> CONTAMOS CON PROMOCIÓN PARA EL CUMPLEAÑERO</span>
                <span class="divider">•</span>
                <span>VIERNES Y SÁBADO CERVEZA 2 x $80</span>
                <span class="divider">•</span>
            </div>
        </div>
    </div>

    <?php
        // Página actual para marcar el link activo del nav
        $current_page = basename($_SERVER['SCRIPT_NAME'] ?? '');
        $nav_active = function ($file) use ($current_page) {
            return $current_page === $file ? ' class="active" aria-current="page"' : '';
        };
    ?>
    <nav class="navbar" aria-label="Principal">
        <div class="container nav-container">
            <div class="logo">
                <a href="index.php">GABRIELOS<span>PIZZA</span></a>
            </div>

            <ul class="nav-links">
                <li><a href="index.php"<?php echo $nav_active('index.php'); ?>>Galería de fotos</a></li>
                <li><a href="menu.php"<?php echo $nav_active('menu.php'); ?>>Menú</a></li>
                <li><a href="experiencias.php"<?php echo $nav_active('experiencias.php'); ?>>Experiencias</a></li>
                <li><a href="contacto.php"<?php echo $nav_active('contacto.php'); ?>>Haz tu evento</a></li>
            </ul>
        </div>
    </nav>