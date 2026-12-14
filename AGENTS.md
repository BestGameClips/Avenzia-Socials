# Avenzia Socials

- Laravel et MySQL/MariaDB portent les comptes, les données et toutes les autorisations. Tauri et Flutter utilisent exclusivement l’API v1.
- Consulter SPECIFICATION.md, PLAN.md et PROGRESS.md avant une modification. Suivre IMPLEMENT.md et consigner les vérifications reproductibles.
- Valider les entrées, contrôler les accès côté serveur et préserver les données existantes par migrations additives. Ne jamais journaliser de secret ou affaiblir TLS.
- Aucun écran ni capacité publiée ne doit annoncer une fonction indisponible. Garder la synchronisation HTTP légère, paginée et tolérante aux interruptions.
- CMS `composer install && php artisan test`. Mobile `flutter analyze && flutter test`. Desktop `npm ci && npm run build` puis Tauri sur Windows. Vérifier OpenAPI et les tests MariaDB en CI.
- Utiliser des branches dédiées, des commits explicites et des builds signés pour les canaux qui l’exigent. Ne publier aucune alpha avant validation des critères de la section 94.
