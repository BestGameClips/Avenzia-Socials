# Plan

| Phase | Dépendances | Acceptation |
|---|---|---|
| 0. Fondations | PHP 8.3+, Composer, Node 22, Rust, Flutter, outils natifs | Monorepo, tokens, contrat OpenAPI et builds vérifiés sur les cibles |
| 1. CMS et compte | Phase 0, MySQL ou MariaDB | Assistant à jeton unique, fondateur, profil et compte partagé par les clients |
| 2. Messagerie | Phase 1 | Invitation, autorisation, idempotence et échange de messages vérifié |
| 3. Communautés | Phase 2 | Permissions par salon, invitations et modération testées |
| 4. Distribution et médias | Phases 1 à 3, signatures | Paquets et médias vérifiés, mises à jour préservant les données |
| 5. Administration | Phase 4 | Extensions, diagnostics et restauration testés |
| 6. Temps réel et vocal | Phases 2 à 5 | Reconnexion, WebRTC et retour au polling testés |
| 7. Écosystème | Phase 5, API d’extension | Portail, bots, marketplace et intégrations autorisés |
| 8. Bêta | Phases précédentes | Tests natifs, accessibilité, charge et audit |
| 9. Stable | Bêta validée | Publication, support et maintenance opérationnels |

Exécuter les commandes de [README.md](README.md) et les contrôles CI. Les critères complets sont dans [SPECIFICATION.md](SPECIFICATION.md).
