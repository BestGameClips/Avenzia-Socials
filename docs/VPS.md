# Préparer une instance Avenzia sur VPS

Le VPS utilisera un CMS installé depuis le ZIP GitHub Actions, une base MariaDB dédiée et une origine HTTPS. Le Web et les applications utiliseront cette même origine.

## Préparer le serveur

1. Prépare un nom DNS, par exemple `socials.ton-domaine.fr`, qui pointe vers ton VPS. Ouvre les ports 80 et 443 pour que le serveur puisse émettre et renouveler le certificat HTTPS.
2. Installe Nginx ou Apache, PHP-FPM 8.3+ avec Argon2id et les extensions du [guide d’hébergement](HOSTING.md), ainsi que MySQL ou MariaDB. Garde la base accessible seulement en local ou sur un réseau privé.
3. Télécharge `avenzia-cms` dans [GitHub Actions](https://github.com/BestGameClips/Avenzia-Socials/actions/workflows/build-cms.yml), puis vérifie la somme du ZIP avec `sha256sum -c Avenzia-CMS-0.1.0-alpha.zip.sha256`. Transfère et extrais le ZIP sous `/var/www/avenzia`, avec `public/` comme racine Web.
4. Configure l’hôte HTTPS en adaptant l’[exemple Nginx](../infrastructure/nginx/avenzia.conf), notamment le chemin du socket PHP-FPM. Avant de recharger, contrôle la configuration avec `sudo nginx -t`.
5. Crée une base vide et un utilisateur MariaDB avec un mot de passe propre au VPS. Les identifiants de développement du fichier Compose sont réservés au PC local.

## Installer et vérifier

- Dans la racine du dossier extrait, exécute `php prepare-install.php`. Donne au service PHP-FPM un accès en écriture à `storage/` et à `bootstrap/cache/`, et un accès en lecture à la configuration privée.
- Ouvre `https://socials.ton-domaine.fr/install`, entre le jeton généré et l’adresse HTTPS de production. Une fois le fondateur créé, retire le jeton de `.env`.
- Vérifie `/api/v1/status` et `/.well-known/avenzia-socials` en HTTPS. Contrôle les parcours de connexion et de messagerie avec des comptes de test.
- Sauvegarde la base et `storage/app/private/instance.json` dans un emplacement protégé. Ce fichier contient notamment la clé de l’instance et les identifiants de la base. Pour reprendre des données locales, prépare une restauration séparée avec tes sauvegardes avant d’ouvrir l’instance.

Les applications utilisent ensuite l’origine HTTPS du VPS. Les compilations restent dans GitHub Actions.
