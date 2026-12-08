<?php
// Démarrer la session
session_start();

// Détruit la session
session_destroy();

// Redirige vers la page d'accueil
header('Location: index.php');
exit();
