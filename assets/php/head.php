<?php   
   include "conn.php";
   
   $subtitle = "Não encontrado";
    $url = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $url = str_replace(["/", ".php"], "", $url);


    switch($url){
        case "index";
             $subtitle = "Home";
        break;
        case "categorias";
            $subtitle = "Categorias";
        break;
        case "noticias";
             $subtitle = "Noticias";
        break;
        case "contato";
            $subtitle = "Contato";
        break;
        default:
            $subtitle = "Não encontrado";
            break;
    }

    
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link rel="stylesheet" type="text/css" href="assets/css/style.css?v=<?= time(); ?>">
    <title>Gaming | <?= $subtitle ?></title>
</head>
<body>
    <!-- Barra de navagação -->
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="#" class="brand">
                <span class="brand-bagde">G</span>
                <div>
                    <strong>Gaming</strong>
                    <small>Seu portal de games</small>
                </div>
            </a>

            <input type="checkbox" id="menu-toggle">
            
            <label for="menu-toggle" class="nav-overlay"></label>

            
            <label for="menu-toggle" class="menu-btn open-menu">
                <span></span>
                <span></span>
                <span></span>
            </label>

            <nav class="nav">
                <div class="nav-header">
                    <h2>MENU</h2>
                    <label for="menu-toggle" class="close-menu"> &times;</label>
                </div>
                <a
                 href="index.php"
                 <?= ($url === "index" || $url === "")?
                 'class="active"' : '' ?>
                 >Home</a>
                <a href="categorias.php" <?= ($url === "categorias" || $url === "")?
                 'class="active"' : '' ?>>Categorias</a>
                <a href="noticias.php" <?= ($url === "noticias" || $url === "")?
                 'class="active"' : '' ?>>Noticias</a>
                <a href="contato.php" <?= ($url === "contato" || $url === "")?
                 'class="active"' : '' ?>>Contato</a>
            </nav>
        </div>
    </header>