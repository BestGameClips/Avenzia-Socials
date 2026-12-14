# Avenzia Socials

Messagerie communautaire pour le Web, Windows, iOS et Android. Un CMS Laravel et une base MySQL ou MariaDB partagent les mêmes comptes, communautés et conversations.

| Dossier | Application |
|---|---|
| `apps/cms` | Laravel 12, Blade, API v1 et assistant d’installation |
| `apps/desktop` | Client Windows Tauri 2 et Rust |
| `apps/mobile` | Client Flutter Android et iOS |
| `packages` | Contrat OpenAPI et tokens graphiques partagés |

## Développement sur ton PC

Démarre le Web, l’API et MariaDB avec `docker compose up --build -d --wait` depuis la racine du dépôt. L’assistant est accessible sur [http://localhost:3000/install](http://localhost:3000/install).

[Guide local, Codex et Android Emulator](docs/LOCAL.md) · [Préparer un VPS](docs/VPS.md)

## CMS

Compiler le paquet avec `scripts/build/cms.sh` (PHP 8.3+, Composer, Node 22 et zip). Installer le ZIP selon [le guide d’hébergement](docs/HOSTING.md).

Pour développer, installer les dépendances Composer dans `apps/cms`, générer `.env` avec `php ../../scripts/install/bootstrap.php .`, régler `APP_ENV=local` et `SESSION_SECURE_COOKIE=false` si le serveur est local en HTTP, puis lancer `php artisan serve`. L’assistant est accessible à `/install`. Utiliser une base dédiée pour chaque environnement.

## Validations

- CMS `cd apps/cms && php artisan test`. Pour MariaDB, exporter les paramètres `DB_*` vers une base jetable vide avant d’exécuter la suite.
- Desktop `cd apps/desktop && npm ci && npm run build`. Sous Windows, installer Visual Studio Build Tools et Rust, puis `npm run tauri -- build --bundles nsis`.
- Mobile `cd apps/mobile && flutter pub get && flutter analyze && flutter test`. Android `flutter build apk --debug`. iOS sur macOS avec Xcode `flutter build ios --simulator`.
- Contrat `npx --yes @redocly/cli@2.91.0 lint --config packages/api-contract/redocly.yaml packages/api-contract/openapi.json`.

Les builds debug servent aux vérifications techniques. Pour un IPA de distribution, ouvrir `apps/mobile/ios/Runner.xcworkspace` dans Xcode, configurer l’équipe et le profil pour `com.avenzia.socials`, puis exécuter `flutter build ipa --build-name 0.1.0 --export-options-plist <ExportOptions.plist>` depuis `apps/mobile`. Consulter [PROGRESS.md](PROGRESS.md) pour l’état des paquets, signatures et critères d’alpha.
