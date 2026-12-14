# Installation du CMS Avenzia

1. Décompresser le ZIP dans un répertoire privé. Configurer le site HTTPS avec le dossier `public/` comme racine Web.
2. Préparer une base MySQL 8 ou MariaDB 10.11+ vide et un compte dédié disposant des droits de migration sur cette base.
3. Vérifier PHP 8.3+ avec Argon2id, PDO MySQL, cURL, DOM, Fileinfo, Mbstring, OpenSSL, Session, Tokenizer et XML. Autoriser PHP à écrire dans `storage/` et `bootstrap/cache/`.
4. Exécuter `php prepare-install.php` à la racine du dossier décompressé, ou créer `.env` depuis `.env.example` dans le gestionnaire de fichiers. Renseigner une `APP_KEY` Laravel aléatoire et un `AVENZIA_SETUP_TOKEN` aléatoire d’au moins 32 caractères. Définir `APP_URL` vers l’origine HTTPS.
5. Ouvrir `/install`, entrer le jeton et suivre l’assistant. Une fois les neuf étapes terminées, se connecter avec le compte fondateur, puis ouvrir le panel depuis la barre latérale.
6. Retirer `AVENZIA_SETUP_TOKEN` de `.env`. Conserver hors ligne une copie protégée des données MySQL et de `storage/app/private/instance.json` qui porte la clé et la configuration installées.

Le ZIP contient les dépendances Composer installées dans `vendor/` ainsi que les ressources Web. L’hébergement n’a besoin ni de Composer ni de Node.js. Le mode Standalone utilise le polling HTTP. Pour conserver la connexion et les données, configurer HTTPS sur l’origine canonique. Configurer PHP-FPM et la réécriture vers `public/index.php` si l’hébergeur ne le fait pas automatiquement. Ne servir que le dossier `public/`.
