const express = require('express');
const path = require('path');
const fs = require('fs');

const app = express();
const PORT = process.env.PORT || 3000;

// Serve static files from public directory
app.use(express.static(path.join(__dirname, 'public')));

// Serve the main HTML file for the application
app.get('/', (req, res) => {
    const htmlContent = `
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHU Passations System</title>
    <link rel="stylesheet" href="/build/assets/app-BNIo9iUq.css">
    <script src="/build/assets/app-OiZWJ7s8.js" defer></script>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <h1 class="text-xl font-semibold">CHU Passations System</h1>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Système de Gestion des Passations
                </h2>
            </div>
        </header>

        <main>
            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">État du Système</h3>
                            
                            <div class="space-y-4">
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <h4 class="text-green-800 font-semibold mb-2">✅ Configurations Appliquées</h4>
                                    <ul class="list-disc list-inside text-green-700 space-y-1">
                                        <li>Fichier .env créé et configuré</li>
                                        <li>Base de données SQLite configurée</li>
                                        <li>Clé d'application générée</li>
                                        <li>Permissions de stockage corrigées</li>
                                        <li>Assets frontend compilés avec succès</li>
                                        <li>Lien symbolique de stockage créé</li>
                                    </ul>
                                </div>

                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                    <h4 class="text-blue-800 font-semibold mb-2">📋 Fonctionnalités Disponibles</h4>
                                    <ul class="list-disc list-inside text-blue-700 space-y-1">
                                        <li>Gestion des passations patients</li>
                                        <li>Upload de fichiers attachés</li>
                                        <li>Système de permissions par rôle</li>
                                        <li>Restrictions temporelles d'édition</li>
                                        <li>Journal d'audit des modifications</li>
                                        <li>Gestion des salles</li>
                                        <li>Interface d'administration</li>
                                    </ul>
                                </div>

                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <h4 class="text-yellow-800 font-semibold mb-2">⚠️ Limitations de l'Environnement Sandbox</h4>
                                    <ul class="list-disc list-inside text-yellow-700 space-y-1">
                                        <li>PHP non disponible - utilisation d'un serveur statique Node.js</li>
                                        <li>Migrations de base de données à exécuter en production</li>
                                        <li>Fonctionnalités dynamiques nécessitent un environnement PHP</li>
                                        <li>Authentification désactivée dans cette démo</li>
                                    </ul>
                                </div>

                                <div class="bg-indigo-50 border border-indigo-200 rounded-lg p-4">
                                    <h4 class="text-indigo-800 font-semibold mb-2">🚀 Prochaines Étapes pour la Production</h4>
                                    <ol class="list-decimal list-inside text-indigo-700 space-y-1">
                                        <li>Déployer sur un serveur avec PHP 8.2+</li>
                                        <li>Installer les dépendances Composer</li>
                                        <li>Exécuter les migrations de base de données</li>
                                        <li>Configurer le serveur web (Apache/Nginx)</li>
                                        <li>Mettre en place le certificat SSL</li>
                                        <li>Configurer une base de données MySQL/PostgreSQL</li>
                                    </ol>
                                </div>

                                <div class="mt-6 flex justify-center">
                                    <a href="/FIXES_APPLIED.md" 
                                       class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                        📄 Voir la Documentation Complète des Corrections
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
    `;
    res.send(htmlContent);
});

// Serve markdown documentation
app.get('/FIXES_APPLIED.md', (req, res) => {
    const mdPath = path.join(__dirname, 'FIXES_APPLIED.md');
    if (fs.existsSync(mdPath)) {
        res.sendFile(mdPath);
    } else {
        res.status(404).send('Documentation not found');
    }
});

// Catch all other routes
app.use((req, res) => {
    res.redirect('/');
});

app.listen(PORT, '0.0.0.0', () => {
    console.log(`CHU Passations static server running on http://0.0.0.0:${PORT}`);
    console.log('This is a static demonstration server. For full functionality, deploy to a PHP-enabled environment.');
});