<?php
$pageTitle = $pageTitle ?? 'Systeme de Vote Electronique';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <nav class="navbar" aria-label="Navigation principale">
            <a class="brand" href="index.php" aria-label="Accueil vote electronique">
                <img src="assets/logo.png" alt="Logo Vote Electronique">
                <span>Vote Electronique</span>
            </a>
            <button class="nav-toggle" type="button" aria-label="Ouvrir le menu" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="nav-links">
                <a href="index.php">Candidats</a>
                <a href="vote.php">Voter</a>
                <a href="resultats.php">Resultats</a>
            </div>
        </nav>
    </header>
    <main>
