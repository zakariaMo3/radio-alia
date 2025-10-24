<?php
// Test simple pour vérifier que le site fonctionne
echo "🎵 Test Aalia Radio\n";
echo "==================\n\n";

// Vérifier PHP
echo "✅ PHP Version: " . PHP_VERSION . "\n";

// Vérifier les fichiers principaux
$files_to_check = [
    'public/index.php',
    'public/css/app.css',
    'public/js/app.js',
    'resources/views/pages/home.php',
    'resources/views/pages/emissions.php',
    'resources/views/pages/videos.php',
    'resources/views/pages/about.php',
    'resources/views/pages/contact.php'
];

echo "\n📁 Vérification des fichiers:\n";
foreach ($files_to_check as $file) {
    if (file_exists($file)) {
        echo "✅ $file\n";
    } else {
        echo "❌ $file (manquant)\n";
    }
}

// Vérifier les permissions
echo "\n🔐 Vérification des permissions:\n";
if (is_writable('public')) {
    echo "✅ Dossier public accessible en écriture\n";
} else {
    echo "❌ Dossier public non accessible en écriture\n";
}

echo "\n🚀 Pour démarrer le site:\n";
echo "   php start.php\n";
echo "   ou\n";
echo "   cd public && php -S localhost:8000\n\n";

echo "🌐 Le site sera accessible sur: http://localhost:8000\n";
