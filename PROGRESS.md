# Avancement Avenzia Socials

## Remplacement du prototype

La [pull request de remplacement](https://github.com/BestGameClips/Avenzia-Socials/pull/1) a intégré le nouveau projet à `main` via le commit `a7092a8`. Elle remplace le prototype Rust/SQLite et les anciens clients. Le commit historique de départ est `30b8b19`. Le système de référence est Laravel 12, PHP 8.3+ et MySQL/MariaDB. Le cahier des charges original est conservé dans SPECIFICATION.md.

## Implémentation

- Installation Standalone en neuf étapes avec jeton, validation des prérequis, base dédiée, migrations et compte fondateur. Le panel donne les compteurs d’instance.
- Sessions Web, jetons Sanctum natifs, Argon2id, inscription, profil et cinq thèmes. Découverte d’instance et contrat OpenAPI.
- Demandes d’amis, acceptation, annulation et blocage. Conversations privées, envois idempotents, pagination, modifications avec révision, suppression et polling par curseur.
- Communautés privées, invitations à expiration, salons textuels et droits fondateur ou propriétaire selon l’action.
- Clients Web responsive, Tauri et Flutter. Choix d’instance HTTPS sur les clients natifs. Les jetons natifs restent en mémoire pendant la session.
- Paquet CMS complet et workflows pour les tests, les audits, Windows NSIS, Android et le simulateur iOS.

## Vérifié

| Périmètre | Résultat |
|---|---|
| Laravel sur SQLite | 6 tests, 81 assertions |
| Laravel sur MariaDB 11.8.9 | 6 tests, 81 assertions |
| Chromium | Installation via l’assistant, panel, échange Web vers client API puis retour par polling, thème persistant, largeur mobile et déconnexion |
| Contrat | OpenAPI 3.1 validé avec Redocly |
| Workflows | Syntaxe vérifiée avec actionlint |
| Flutter | Analyse sans erreur et 3 tests réussis. APK debug compilé en local et dans GitHub Actions, signature v2 vérifiée en local. [Build Android](https://github.com/BestGameClips/Avenzia-Socials/actions/runs/49307041245) |
| CMS | ZIP avec ses dépendances et ressources vérifié par `unzip -t` et SHA-256. Paquet GitHub Actions généré sous PHP 8.3. [Build CMS](https://github.com/BestGameClips/Avenzia-Socials/actions/runs/49307041063) |
| Windows | Tests Cargo réussis sur Windows et installateur NSIS EXE produit. Installation sur poste utilisateur à valider. [Build Windows](https://github.com/BestGameClips/Avenzia-Socials/actions/runs/49307041056) |
| iOS | Build du simulateur et compilation ARM64 pour iPhone physique vérifiés sous macOS. IPA conditionné à la signature Apple. [Build iOS](https://github.com/BestGameClips/Avenzia-Socials/actions/runs/49307988705) |

## Périmètre restant

Suivre PLAN.md et les critères de la section 94. L’alpha publique exige des tests d’installation Windows et Android, des échanges sur les clients compilés et les signatures de distribution. Les secrets de signature de distribution Android et les certificats et profils Apple n’ont pas été fournis à l’environnement de travail.

Les rôles granulaires, la modération avancée, les vérifications de compte, les notifications push, les groupes privés, les médias, le vocal, les mises à jour signées et l’écosystème sont prévus dans les étapes suivantes. Les artefacts disponibles sont des builds de test.

## Développement local et installation sur iPhone

- Docker Compose démarre Laravel et MariaDB sur le PC. Vérifications dans Chromium après une installation neuve et après redémarrage, avec échange Web/API et conservation de l’instance.
- L’APK Android debug accepte l’adresse hôte de l’émulateur. Compilation GitHub Actions et inspection locale du manifeste vérifiées. L’installation sur l’émulateur du PC reste à faire.
- La passerelle HTTPS LAN et le lien Safari `/ios` vers AltStore ont été vérifiés en local. GitHub Actions a compilé la cible iPhoneOS ARM64 et validé l’archive IPA. La signature personnelle et l’installation sur iPhone se font avec AltServer. [Build IPA](https://github.com/BestGameClips/Avenzia-Socials/actions/runs/49340235012/artifacts/16783933143) [Guide local](docs/LOCAL.md) · [Guide iPhone](docs/IOS-ALTSTORE.md) · [Préparer le VPS](docs/VPS.md)
