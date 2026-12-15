<?php

spl_autoload_register(function (string $nomClasse): void {
    $fichier = __DIR__ . '/../classes/' . $nomClasse . '.php';

    if (is_file($fichier)) {
        require_once $fichier;
    }
});

// Charge automatiquement les classes avec namespace (PHPMailer)
spl_autoload_register(function ($class) {
    // Convertit les séparateurs de namespace
    $relativePath = str_replace('\\', '/', $class);

    // Construit le chemin complet du fichier
    $file = __DIR__ . '/../' . $relativePath . '.php';

    // Vérifie si le fichier existe avant de l'inclure
    if (file_exists($file)) {
        require_once $file;
    }
});
