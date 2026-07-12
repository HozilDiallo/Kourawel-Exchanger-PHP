#!/bin/bash
echo "=== Kourawel Exchanger - Installation ==="
echo ""

if [ ! -d "vendor" ]; then
    echo "1. Installation des dépendances Composer..."
    composer install
    echo ""
fi

echo "2. Création de la base de données..."
echo "   -> mysql -u root < database/schema.sql"
echo ""

echo "3. Démarrage du serveur PHP..."
echo "   -> http://localhost:8080"
echo ""

php -S localhost:8080 -t public/
