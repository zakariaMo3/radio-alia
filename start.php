<?php
// Simple PHP server pour tester le site Aalia Radio
// Utilisez: php start.php

echo "🎵 Aalia Radio - Serveur de Test\n";
echo "================================\n\n";

$port = 8000;
$host = 'localhost';

echo "Démarrage du serveur sur http://$host:$port\n";
echo "Appuyez sur Ctrl+C pour arrêter le serveur\n\n";

// Changer vers le dossier public
chdir(__DIR__ . '/public');

// Démarrer le serveur PHP
$command = "php -S $host:$port";
echo "Commande: $command\n\n";

// Exécuter la commande
passthru($command);
