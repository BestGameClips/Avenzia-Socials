# Avancement Avenzia Socials

## Remplacement du prototype

La branche `codex/avenzia-alpha` part de `30b8b19` et remplace les fichiers du prototype Rust/SQLite et des anciens clients. Le système de référence est Laravel 12, PHP 8.3+ et MySQL/MariaDB. Le cahier des charges original est conservé dans SPECIFICATION.md.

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
| Flutter | Analyse sans erreur et 3 tests réussis. APK local compilé et signature debug v2 vérifiée. |
| CMS | ZIP de production vérifié par `unzip -t` |
| Windows | Ressources Tauri compilées avec Node. Le contrôle Cargo Linux s’arrête sur les dépendances graphiques système. L’EXE reste à vérifier sur un runner Windows. |
| iOS | Build simulateur et ZIP réussis sur le runner macOS. Validation de la cible iPhone physique lancée ensuite. IPA conditionné à la signature Apple. |

## Périmètre restant

Suivre PLAN.md et les critères de la section 94. L’alpha publique exige des tests d’installation Windows et Android, un build iOS vérifié et des échanges avec les clients compilés. Les secrets de signature de distribution Android et les certificats et profils Apple n’ont pas été fournis à l’environnement de travail.

Les rôles granulaires, la modération avancée, les vérifications de compte, les notifications push, les groupes privés, les médias, le vocal, les mises à jour signées et l’écosystème sont prévus dans les étapes suivantes. Aucune release alpha n’est publiée.
