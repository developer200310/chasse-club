<?php
// index.php - Layout principal
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Club Chasse Sous-Marine</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <!-- Sidebar Navigation -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h1>
                    <i class="fas fa-water icon"></i>
                   Club Chasse
                </h1>
                <p>Système de gestion</p>
            </div>
            
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="chasseurs.php" class="nav-link <?= $current_page == 'chasseurs.php' ? 'active' : '' ?>">
                        <i class="fas fa-users icon"></i>
                        Chasseurs
                    </a>
                </li>
                <li class="nav-item">
                    <a href="chasses.php" class="nav-link <?= $current_page == 'chasses.php' ? 'active' : '' ?>">
                        <i class="fas fa-calendar-alt icon"></i>
                        Chasses
                    </a>
                </li>
                <li class="nav-item">
                    <a href="especes.php" class="nav-link <?= $current_page == 'especes.php' ? 'active' : '' ?>">
                        <i class="fas fa-fish icon"></i>
                        Espèces
                    </a>
                </li>
                <li class="nav-item">
                    <a href="niveaux.php" class="nav-link <?= $current_page == 'niveaux.php' ? 'active' : '' ?>">
                        <i class="fas fa-bullseye icon"></i>
                        Niveaux
                    </a>
                </li>
                <li class="nav-item">
                    <a href="tirer.php" class="nav-link <?= $current_page == 'tirer.php' ? 'active' : '' ?>">
                        <i class="fas fa-crosshairs icon"></i>
                        Tirs
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="main-content">