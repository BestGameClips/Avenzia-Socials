# AVENZIA SOCIALS
## MASTER DEVELOPMENT SPECIFICATION — MULTIPLATFORM EDITION

**Projet :** Avenzia Socials  
**Organisation :** Avenzia Group  
**Auteur :** BestGameClips_  
**Repository :** Avenzia-Socials  
**Plateformes :** Windows, iOS, iPadOS, Android et Web  
**Langue principale :** Français  
**Langue secondaire :** Anglais  
**Version initiale :** 0.1.0-alpha  
**Slogan :** Connect. Create. Together.

---

# PARTIE I — MISSION ET INSTRUCTIONS PERMANENTES

## 1. Mission

Agis en tant qu'ingénieur logiciel senior spécialisé dans :

- Rust.
- Tauri.
- Flutter et Dart.
- Swift.
- Kotlin.
- PHP et Laravel.
- MySQL et MariaDB.
- Architecture logicielle.
- API REST.
- WebSocket.
- WebRTC.
- UI/UX.
- Cybersécurité.
- Optimisation des performances.
- GitHub Actions.
- Distribution Windows, iOS et Android.
- Hébergement web et Pterodactyl.

Ta mission est de développer Avenzia Socials, une plateforme de communication communautaire complète inspirée des fonctionnalités de Discord, possédant sa propre identité graphique et son propre écosystème.

Développe quatre véritables clients :

1. Application Windows en Rust avec installateur EXE.
2. Application iOS distribuable au format IPA.
3. Application Android distribuable au format APK et AAB.
4. Application web responsive PHP.

Le site PHP doit constituer le backend central de toutes les applications.

Ne développe pas une simple démonstration graphique.

Toutes les fonctionnalités annoncées comme disponibles doivent être réellement implémentées, connectées au backend et testées.

## 2. Méthode de travail

Commence par examiner le repository existant, ses instructions, son historique, ses fichiers et ses workflows.

Si le repository est vide, initialise une architecture cohérente.

Utilise les fonctionnalités existantes lorsqu'elles sont correctes.

Privilégie les corrections de causes profondes plutôt que les contournements temporaires.

Travaille de manière autonome dans les limites des permissions disponibles.

Ne t'arrête pas après avoir uniquement proposé un plan lorsque l'implémentation est possible.

Pour chaque étape :

1. Examiner le contexte.
2. Identifier les dépendances.
3. Implémenter les fonctionnalités.
4. Vérifier les interactions entre modules.
5. Exécuter les tests.
6. Corriger les erreurs.
7. Compiler.
8. Documenter les résultats.
9. Mettre à jour l'avancement.

Si un test échoue, corrige la cause avant de poursuivre les fonctionnalités dépendantes.

Ne demande une clarification que lorsqu'une décision importante ne peut pas être prise raisonnablement ou nécessite une autorisation.

Ne contourne jamais les protections de sécurité ou les restrictions de signature des plateformes.

## 3. Documentation permanente pour Codex

Créer les fichiers suivants.

### AGENTS.md

Contient les règles permanentes :

- Architecture.
- Conventions.
- Commandes de compilation.
- Règles de sécurité.
- Règles Git.
- Tests obligatoires.
- Contraintes de performances.
- Interdiction des fonctionnalités fictives.
- Préservation des données.
- Instructions propres aux différentes plateformes.

Maintenir ce fichier concis et renvoyer vers la documentation détaillée.

Créer des AGENTS.md supplémentaires dans les sous-répertoires si des règles spécifiques sont nécessaires.

### SPECIFICATION.md

Contient l'intégralité du cahier des charges fonctionnel et technique.

### PLAN.md

Contient les étapes de développement, leurs dépendances, leurs critères d'acceptation et les commandes de validation.

### IMPLEMENT.md

Contient la procédure d'exécution :

- Respecter le plan.
- Développer par étapes.
- Tester.
- Corriger.
- Compiler.
- Documenter.
- Ne pas déclarer une étape terminée sans preuve.

### PROGRESS.md

Contient :

- Étape actuelle.
- Fonctionnalités terminées.
- Fonctionnalités restantes.
- Décisions techniques.
- Tests exécutés.
- Résultats de compilation.
- Problèmes connus.
- Blocages.
- Prochaines tâches.

Mettre à jour ce document après chaque étape significative.

## 4. Interdictions

Ne jamais :

- Inventer des résultats de compilation.
- Inventer des liens GitHub.
- Inventer des tests réussis.
- Présenter des données fictives comme réelles.
- Supprimer des fonctionnalités existantes sans justification.
- Écraser une base de données.
- Publier des secrets.
- Désactiver les tests pour faire réussir une compilation.
- Ignorer silencieusement les erreurs.
- Utiliser des dépendances incompatibles.
- Publier une release stable incomplète.
- Déployer en production sans autorisation.
- Effectuer des opérations destructrices non autorisées.
- Désactiver la validation TLS.
- Contourner les signatures Apple ou Android.

Les fonctionnalités non terminées doivent être masquées, désactivées ou explicitement expérimentales.

---

# PARTIE II — ARCHITECTURE GÉNÉRALE

## 5. Architecture définitive

Le site PHP constitue l'unique backend métier.

Toutes les applications utilisent :

- Les mêmes comptes.
- La même base de données.
- Les mêmes permissions.
- Les mêmes conversations.
- Les mêmes communautés.
- Les mêmes API.
- Les mêmes paramètres synchronisés.

Architecture :

```text
Windows Rust / Tauri
         |
iOS Flutter
         |
Android Flutter
         |
Web PHP / JavaScript
         |
         v
Avenzia Socials API v1
         |
PHP / Laravel
         |
MySQL / MariaDB
         |
Services facultatifs
WebSocket / Workers / LiveKit
```

Les applications ne doivent jamais accéder directement à MySQL.

Aucun backend Rust indépendant n'est obligatoire.

Rust sera principalement utilisé pour l'application Windows et éventuellement certains services complémentaires optimisés.

## 6. Technologies

### Backend central

- PHP 8.3 minimum, ou version supérieure exigée par Laravel.
- Laravel dans une version maintenue.
- Composer.
- MySQL ou MariaDB.
- Laravel Sanctum pour les usages compatibles.
- Gestion sécurisée des sessions et tokens.
- Laravel Policies.
- Laravel Scheduler.
- Laravel Queues.
- Laravel Notifications.
- Laravel Reverb facultatif.
- OpenAPI.

### Web

- Blade.
- HTML5.
- CSS moderne.
- TypeScript ou JavaScript modulaire.
- Alpine.js si pertinent.
- Vite.
- PWA.
- WebSocket facultatif.

### Windows

- Rust stable.
- Tauri 2.
- TypeScript.
- CSS.
- Vite.
- Tokio lorsque nécessaire.
- Reqwest lorsque pertinent.
- Serde.
- SQLite.
- WebView2.

### Mobile

- Flutter.
- Dart.
- Swift pour les intégrations iOS.
- Kotlin pour les intégrations Android.
- Riverpod.
- GoRouter.
- Dio.
- Drift / SQLite.
- Stockage sécurisé natif.

### Services complémentaires

- Laravel Reverb.
- LiveKit.
- WebRTC.
- TURN.
- Redis ou Valkey facultatif.
- Pterodactyl facultatif.

Vérifier la compatibilité des versions réelles avant de les épingler.

Conserver les fichiers de verrouillage.

Ne pas sélectionner automatiquement les dernières versions de toutes les dépendances sans vérifier leur compatibilité mutuelle.

---

# PARTIE III — DESIGN SYSTEM AVENZIA

## 7. Identité graphique

Créer une identité commune aux quatre plateformes.

Palette initiale :

```text
Background       #09090F
Background Alt   #101017
Surface          #171722
Surface Elevated #242430
Primary          #7C3AED
Accent           #A78BFA
Text             #F5F5FA
Text Secondary   #A1A1AA
Success          #23A559
Warning          #F0B232
Danger           #ED4245
```

Utiliser les logos Avenzia existants lorsqu'ils sont disponibles et autorisés.

Ne pas copier les logos ou ressources propriétaires de Discord.

Centraliser :

- Couleurs.
- Typographies.
- Espacements.
- Rayons.
- Bordures.
- Ombres.
- Animations.
- Icônes.
- États interactifs.
- Composants.

Créer des design tokens communs.

Générer les variantes Dart, CSS et TypeScript depuis une source commune lorsque pertinent.

## 8. Personnalisation

Proposer :

- Thème clair.
- Thème sombre.
- Thème AMOLED.
- Thème automatique.
- Thème Glass.
- Couleur d'accentuation personnalisable.
- Arrière-plan personnalisé.
- Transparence réglable.
- Taille du texte.
- Densité des messages.
- Réduction des animations.
- Sons personnalisables.
- Accessibilité.
- Contraste renforcé.

Synchroniser les paramètres compatibles via le backend.

Conserver les paramètres propres à un appareil localement.

## 9. Design spécifique aux plateformes

### Windows

Interface professionnelle inspirée des applications modernes Windows 11.

Prévoir :

- Barre de titre personnalisée.
- Coins arrondis.
- Effets Mica ou Acrylic lorsque disponibles.
- Alternative sans transparence.
- Navigation latérale.
- Panneaux redimensionnables.
- Menus contextuels.
- Raccourcis clavier.
- Animations légères.

### iOS

- Liquid Glass natif lorsque disponible.
- Barres de navigation flottantes.
- Menus contextuels.
- Retours haptiques.
- Safe areas.
- Transitions fluides.
- VoiceOver.
- Adaptation iPad.

### Android

- Material 3.
- Navigation gestuelle.
- Gestion du bouton retour.
- Menus adaptés.
- TalkBack.
- Adaptation aux tablettes.

### Web

- Interface responsive.
- Même design que Windows sur ordinateur.
- Même organisation que les applications mobiles sur téléphone.
- Animations CSS optimisées.
- Compatibilité clavier.
- Accessibilité.

Ne pas appliquer des effets de flou excessifs sur toutes les surfaces.

---

# PARTIE IV — APPLICATION WINDOWS RUST

## 10. Objectif Windows

Développer une véritable application de bureau Avenzia Socials pour Windows 10 et Windows 11, selon la compatibilité des versions de Tauri et WebView2 retenues.

L'application doit être installable via un fichier EXE.

Utiliser Rust pour la couche native et les fonctionnalités système.

Utiliser Tauri pour afficher une interface locale optimisée en TypeScript et CSS.

Ne pas utiliser Electron.

Ne pas simplement afficher le site PHP distant dans une fenêtre WebView.

Les ressources frontend doivent être embarquées dans l'application.

L'application communique avec le site via les API sécurisées.

## 11. Organisation Windows

```text
apps/desktop/
├── src/
│   ├── components/
│   ├── features/
│   ├── layouts/
│   ├── pages/
│   ├── services/
│   ├── stores/
│   ├── styles/
│   ├── assets/
│   └── main.ts
├── src-tauri/
│   ├── src/
│   │   ├── commands/
│   │   ├── services/
│   │   ├── security/
│   │   ├── storage/
│   │   ├── notifications/
│   │   ├── updater/
│   │   └── main.rs
│   ├── capabilities/
│   ├── icons/
│   ├── Cargo.toml
│   ├── Cargo.lock
│   ├── build.rs
│   └── tauri.conf.json
├── tests/
├── package.json
├── package-lock.json
└── vite.config.ts
```

Adapter cette structure aux conventions réellement utilisées.

## 12. Interface Windows

Créer une interface avec quatre panneaux principaux.

### Panneau 1 — Navigation

- Logo Avenzia.
- Accueil.
- Messages privés.
- Communautés.
- Amis.
- Activité.
- Favoris.
- Paramètres.

### Panneau 2 — Conversations et salons

- Recherche.
- Conversations privées.
- Groupes.
- Catégories.
- Salons textuels.
- Salons vocaux.
- Messages non lus.
- Invitations.
- Boutons de création.

### Panneau 3 — Conversation

- En-tête.
- Nom du salon.
- Sujet.
- Appels.
- Recherche.
- Historique.
- Messages.
- Réactions.
- Réponses.
- Pièces jointes.
- Champ de saisie.
- Emojis.
- Messages vocaux.

### Panneau 4 — Informations

- Membres.
- Profils.
- Rôles.
- Informations du salon.
- Médias.
- Messages épinglés.

Les panneaux doivent pouvoir être masqués et redimensionnés.

Mémoriser leurs dimensions localement.

Ne pas afficher la conversation sur toute la fenêtre en supprimant systématiquement la navigation.

## 13. Fonctionnalités natives Windows

Implémenter progressivement :

- Icône dans la zone de notification.
- Réduction dans la zone de notification.
- Notifications Windows.
- Compteur de messages non lus.
- Démarrage avec Windows, facultatif.
- Raccourcis clavier.
- Glisser-déposer de fichiers.
- Ouverture de liens externes sécurisée.
- Sélection des périphériques audio.
- Microphone.
- Caméra.
- Partage d'écran.
- Fenêtre d'appel.
- Mémorisation de la taille de fenêtre.
- Mémorisation de la position.
- Gestion des écrans multiples.
- Détection de connexion réseau.
- Reconnexion automatique.
- Liens profonds.
- Instance unique.
- Mise à jour intégrée.
- Mode hors ligne limité.

Proposer un réglage pour fermer réellement l'application ou la réduire dans la zone de notification.

Ne pas maintenir des traitements coûteux en arrière-plan lorsque l'application est inactive.

## 14. Stockage Windows

Utiliser les répertoires applicatifs standards.

Exemple :

```text
%LOCALAPPDATA%/Avenzia/Socials/
├── cache/
├── database/
├── logs/
├── downloads/
└── temp/

%APPDATA%/Avenzia/Socials/
└── settings.json
```

Utiliser les API de résolution de chemins de Tauri plutôt que des chemins absolus codés en dur.

Les tokens sensibles doivent être protégés par le système de stockage sécurisé Windows, par exemple Credential Manager ou une solution utilisant DPAPI.

Ne pas conserver les tokens dans localStorage.

Ne pas enregistrer les mots de passe dans des fichiers JSON.

SQLite doit servir uniquement aux données locales nécessaires :

- Cache.
- Brouillons.
- Messages en attente.
- Préférences.
- État de synchronisation.

Prévoir un bouton permettant de nettoyer le cache sans supprimer les comptes ou données serveur.

## 15. Sécurité Tauri

Appliquer le principe du moindre privilège.

Configurer précisément :

- Capabilities.
- Permissions des plugins.
- Commandes IPC.
- Accès au système de fichiers.
- Ouverture de liens.
- Accès réseau.
- Content Security Policy.
- Gestion des fenêtres.

Ne pas autoriser arbitrairement l'exécution de commandes système.

Ne pas exposer une commande Rust générique permettant d'exécuter n'importe quel programme.

Valider toutes les données transmises entre JavaScript et Rust.

Ne pas accorder de permissions Tauri à des pages distantes non fiables.

Ouvrir les liens externes dans le navigateur système lorsque nécessaire.

## 16. Optimisation Windows

Priorité absolue : faible consommation RAM, CPU et stockage.

Appliquer :

- Chargement paresseux.
- Virtualisation des longues listes.
- Cache d'images limité.
- Chargement progressif.
- Réduction des animations.
- Réutilisation des composants.
- Connexion temps réel unique par instance active.
- Libération des ressources inutilisées.
- Réduction du travail en arrière-plan.
- Gestion des requêtes concurrentes.
- Limitation des journaux.
- Compilation Rust optimisée.

Évaluer un profil Rust release adapté :

```toml
[profile.release]
opt-level = "s"
lto = true
codegen-units = 1
strip = true
```

Ne pas appliquer aveuglément ces options si elles dégradent les performances ou le diagnostic.

Mesurer les résultats.

Objectifs indicatifs pour la version textuelle :

- Démarrage à froid inférieur à 3 secondes sur une machine de référence.
- CPU proche de l'inactivité lorsque l'application ne travaille pas.
- Mémoire stable pendant les longues sessions.
- Navigation fluide.
- Installateur compact.
- Cache configurable.

Mesurer la mémoire de l'application et de ses processus WebView2 associés.

Ne pas annoncer de consommation mémoire garantie sans benchmark.

## 17. Installateur Windows

Créer un installateur EXE avec NSIS via Tauri.

Prévoir également un MSI lorsque pertinent.

L'installateur doit :

- Afficher le logo Avenzia.
- Afficher le nom et la version.
- Installer l'application.
- Créer un raccourci dans le menu Démarrer.
- Proposer un raccourci Bureau.
- Gérer les prérequis WebView2.
- Permettre une désinstallation propre.
- Préserver les données utilisateur pendant les mises à jour.
- Privilégier une installation par utilisateur sans droits administrateur lorsque possible.

Prévoir un installateur hors ligne si nécessaire, en documentant son impact sur la taille.

Nom des fichiers :

```text
Avenzia-Socials-vX.Y.Z-Windows-x64-Setup.exe
Avenzia-Socials-vX.Y.Z-Windows-x64.msi
Avenzia-Socials-vX.Y.Z-Windows-arm64-Setup.exe
```

Windows ARM64 est facultatif tant que sa compilation et ses dépendances ne sont pas validées.

## 18. Mise à jour Windows

Utiliser le système officiel Tauri Updater.

Fonctionnalités :

- Recherche de nouvelles versions.
- Notification.
- Changelog.
- Téléchargement.
- Progression.
- Vérification de signature.
- Installation.
- Redémarrage.
- Préservation des paramètres.

Canaux :

- Stable.
- Beta.
- Nightly.

Le site PHP centralise les informations de version.

Il doit exposer un manifeste compatible avec Tauri Updater ou rediriger vers le manifeste officiel.

Les fichiers de mise à jour doivent être signés avec une clé privée protégée.

La clé publique doit être intégrée à l'application.

Distinguer :

- Signature des mises à jour Tauri.
- Signature Authenticode de l'exécutable Windows.

L'une ne remplace pas l'autre.

Sans certificat Authenticode, l'installateur peut être produit, mais doit être identifié comme non signé et peut déclencher SmartScreen.

Ne pas promettre l'absence d'avertissement Windows.

---

# PARTIE V — APPLICATIONS IOS ET ANDROID

## 19. Architecture mobile

Créer une application Flutter commune.

Utiliser une organisation feature-first.

Séparer :

- Présentation.
- Logique métier.
- Accès aux API.
- Cache.
- Synchronisation.
- Stockage sécurisé.
- Services natifs.

Ne pas reproduire le site entier dans une WebView.

## 20. Navigation mobile

Créer cinq onglets :

1. Messages.
2. Communautés.
3. Amis.
4. Activité.
5. Profil.

Conserver l'état des onglets.

Prévoir une navigation fluide et cohérente.

Sur téléphone :

- Liste des conversations.
- Conversation active.
- Bouton retour.
- En-tête.
- Informations.
- Appels.
- Champ de saisie.

Sur tablette :

- Navigation latérale.
- Liste des salons.
- Conversation.
- Informations.

Adapter les interfaces aux orientations et tailles d'écran.

## 21. Fonctionnalités natives

### iOS

- Keychain.
- Face ID et Touch ID.
- APNs.
- CallKit lorsque pertinent.
- Widgets.
- Partage de fichiers.
- App Links / Universal Links.
- Gestion du microphone.
- Gestion de la caméra.
- Partage d'écran compatible.

### Android

- Android Keystore.
- Authentification biométrique.
- FCM.
- Notifications.
- App Links.
- Partage de fichiers.
- Widgets.
- Services d'appel conformes aux restrictions Android.

Respecter les restrictions d'exécution en arrière-plan.

## 22. Optimisation mobile

- Listes virtualisées.
- Pagination.
- Cache SQLite.
- Compression des médias.
- Miniatures.
- Chargement progressif.
- Réduction des reconstructions Flutter.
- Annulation des requêtes inutiles.
- Debounce.
- Libération des contrôleurs.
- Arrêt des animations hors écran.
- Réduction des traitements en arrière-plan.

Ne pas charger tous les messages, membres et communautés au démarrage.

Prévoir un mode économie de données.

Prévoir un mode faible consommation.

Permettre de limiter la taille du cache.

---

# PARTIE VI — FONCTIONNALITÉS SOCIALES COMMUNES

## 23. Avenzia ID

Développer :

- Inscription.
- Connexion.
- Pseudo unique.
- Nom d'affichage.
- Adresse e-mail.
- Vérification e-mail.
- Réinitialisation du mot de passe.
- Authentification TOTP.
- Codes de récupération.
- Sessions multiples.
- Gestion des appareils.
- Déconnexion distante.
- Historique de sécurité.
- Authentification biométrique locale.
- Connexion QR Code sécurisée.
- Export des données.
- Suppression du compte.

Utiliser Argon2id.

Utiliser des sessions web sécurisées et des tokens mobiles/desktop révocables.

Les refresh tokens, si utilisés, doivent être rotatifs et protégés contre le rejeu.

Le mode local permet uniquement les fonctionnalités hors ligne réellement disponibles.

## 24. Profils

- Avatar.
- Bannière.
- Biographie.
- Nom d'affichage.
- Pseudo.
- Pronoms facultatifs.
- Liens.
- Couleur.
- Badges.
- Date de création.
- Amis en commun.
- Communautés en commun.
- Statut personnalisé.
- Confidentialité.

Présences :

- En ligne.
- Absent.
- Ne pas déranger.
- Invisible.
- Hors ligne.

Activités facultatives :

- En jeu.
- En développement.
- En streaming.
- En appel.
- Activité personnalisée.

Ne partager les activités détectées qu'avec le consentement de l'utilisateur.

Badges :

- Founder.
- Administrator.
- Developer.
- Moderator.
- Support.
- Beta Tester.
- Early Supporter.
- Verified Developer.
- Verified Bot.

Les badges officiels doivent être vérifiés côté serveur.

## 25. Amis

- Demandes.
- Acceptation.
- Refus.
- Annulation.
- Suppression.
- Blocage.
- Déblocage.
- Recherche par pseudo.
- QR Code.
- Favoris.
- Groupes.
- Notes privées.
- Confidentialité.
- Présence.

Appliquer toutes les restrictions côté serveur.

## 26. Messagerie

Implémenter :

- Messages privés.
- Conversations de groupe.
- Salons communautaires.
- Messages textuels.
- Modification.
- Suppression.
- Réponses.
- Réactions.
- Mentions.
- Emojis.
- GIF.
- Stickers.
- Images.
- Vidéos.
- Fichiers.
- Messages vocaux.
- Markdown.
- Blocs de code.
- Spoilers.
- Citations.
- Aperçus de liens.
- Messages épinglés.
- Favoris.
- Recherche.
- Sondages.
- Brouillons.
- Accusés de lecture configurables.
- Indicateurs de saisie.
- Messages non lus.
- Historique.
- Pagination.

Fonctionnalités ultérieures :

- Messages programmés.
- Messages éphémères.
- Threads.
- Traduction.
- Chiffrement de bout en bout.

Chaque message doit posséder un identifiant unique et une clé d'idempotence client.

Gérer les doublons, les reconnexions, les événements manqués et les envois hors ligne.

Ne jamais afficher un message comme définitivement envoyé avant confirmation du serveur.

## 27. Communautés

Chaque communauté possède :

- Nom.
- Icône.
- Bannière.
- Description.
- Propriétaire.
- Membres.
- Catégories.
- Salons.
- Rôles.
- Règlement.
- Invitations.
- Paramètres.
- Modération.
- Audit.

Types de salons :

- Textuel.
- Vocal.
- Annonces.
- Forum.
- Média.
- Support.
- Conférence.
- Événement.
- Documentation.
- Développement.

Prévoir :

- Communautés privées.
- Communautés publiques.
- Invitations.
- Modèles de communautés.
- Réorganisation des salons.
- Transfert sécurisé de propriété.
- Catalogue facultatif.

## 28. Rôles et permissions

Créer un système RBAC.

Fonctionnalités :

- Hiérarchie.
- Couleurs.
- Icônes.
- Rôles multiples.
- Permissions globales.
- Permissions par salon.
- Permissions individuelles.
- Rôles temporaires.
- Rôles automatiques.
- Rôles sélectionnables.

Permissions minimales :

```text
VIEW_CHANNEL
SEND_MESSAGES
READ_MESSAGE_HISTORY
ATTACH_FILES
ADD_REACTIONS
MENTION_EVERYONE
MANAGE_MESSAGES
MANAGE_CHANNELS
MANAGE_ROLES
MANAGE_COMMUNITY
CREATE_INVITES
KICK_MEMBERS
BAN_MEMBERS
TIMEOUT_MEMBERS
VIEW_AUDIT_LOG
CONNECT_VOICE
SPEAK
STREAM
MUTE_MEMBERS
MOVE_MEMBERS
ADMINISTRATOR
```

Documenter l'ordre de résolution.

Tester les conflits.

Empêcher toute escalade de privilèges.

Le backend constitue l'autorité finale.

## 29. Modération

- Warn.
- Timeout.
- Kick.
- Ban.
- Tempban.
- Purge.
- AutoMod.
- AntiSpam.
- AntiRaid.
- AntiLink.
- Filtrage de mots.
- Limitation des mentions.
- Mode lent.
- Tickets.
- Signalements.
- Contestations.
- Audit Logs.

Prévoir une modération communautaire et une modération globale.

Les sanctions doivent posséder un motif, un auteur, une date et un historique.

Prévoir une validation humaine pour les décisions importantes.

## 30. Vocal et vidéo

Utiliser LiveKit et WebRTC.

Développer :

- Appels privés.
- Appels de groupe.
- Salons vocaux.
- Microphone.
- Sourdine.
- Désactivation du son.
- Volume individuel.
- Détection de parole.
- Suppression du bruit.
- Caméra.
- Vidéo.
- Partage d'écran.
- Reconnexion.
- Qualité adaptative.
- Notifications d'appels.

Le site PHP délivre les tokens vocaux temporaires après vérification des permissions.

Le transport audio et vidéo utilise un service spécialisé.

Ne pas faire transiter tous les flux vidéo par PHP.

Prévoir TURN lorsque nécessaire.

## 31. Notifications

- Messages privés.
- Mentions.
- Demandes d'amis.
- Invitations.
- Appels.
- Annonces.
- Mises à jour.
- Événements.

Transports :

- Notifications internes.
- Windows.
- APNs.
- FCM.
- Web Push.

Préférences :

- Toutes.
- Mentions uniquement.
- Aucune.
- Par salon.
- Par communauté.
- Par conversation.
- Horaires silencieux.
- Masquage du contenu sensible.

---

# PARTIE VII — CMS PHP ET INSTALLATEUR

## 32. Principe du CMS

Créer un CMS Avenzia Socials inspiré de la simplicité d'installation d'Azuriom.

Le CMS doit pouvoir être installé sur un hébergement PHP classique.

Le package officiel doit inclure :

- Code PHP.
- Dépendances Composer.
- Ressources frontend compilées.
- Installateur.
- Migrations.
- Modules.
- Thèmes.
- Documentation.

Ne pas nécessiter Node.js ou Composer sur l'hébergement de production lorsque le package complet est utilisé.

## 33. Modes d'hébergement

### Standalone

- PHP.
- MySQL ou MariaDB.
- Apache ou Nginx.
- HTTPS.
- Synchronisation HTTP.

Aucun serveur complémentaire obligatoire pour la messagerie textuelle.

### Enhanced

- PHP.
- Workers.
- Cron.
- WebSocket.
- Reverb.
- Cache facultatif.

### Pterodactyl

- CMS PHP central.
- Gateway complémentaire.
- Workers.
- LiveKit.
- TURN.
- Bots.
- Traitement de médias.

Le CMS doit continuer à fonctionner en mode dégradé lorsqu'un service facultatif est indisponible.

## 34. Installateur automatique

Route :

```text
/install
```

Au premier accès, détecter si le CMS est installé.

Protéger l'installation initiale avec un jeton à usage unique.

Créer un assistant en neuf étapes.

### Étape 1 — Bienvenue

- Logo.
- Version.
- Langue.
- Présentation.

### Étape 2 — Prérequis

Détecter :

- PHP.
- Extensions.
- Permissions.
- Mémoire.
- Espace disque.
- HTTPS.
- Limites d'upload.
- Dépendances.
- Cron.
- Serveur web.

### Étape 3 — Dépendances

Vérifier :

- vendor/autoload.php.
- Ressources frontend.
- Compatibilité Composer.
- Intégrité du package.

Utiliser les dépendances préinstallées du ZIP officiel.

Si elles sont absentes, proposer une méthode autorisée ou un package complet.

Ne pas télécharger et exécuter des scripts arbitraires.

### Étape 4 — Base de données

Demander :

- Hôte.
- Port.
- Nom de la base.
- Utilisateur.
- Mot de passe.
- Préfixe facultatif.
- TLS facultatif.

Tester la connexion.

Vérifier utf8mb4, transactions et permissions.

Exécuter les migrations.

Ne jamais supprimer des tables existantes.

### Étape 5 — Configuration

- Nom du site.
- Organisation.
- Domaine.
- Langue.
- Fuseau horaire.
- Contact.
- Support.
- Inscriptions.
- Visibilité.

Détecter automatiquement les valeurs fiables.

### Étape 6 — Fondateur

- Pseudo.
- Nom.
- E-mail.
- Mot de passe.
- Confirmation.

Créer le compte fondateur sans mot de passe par défaut.

Proposer la 2FA.

### Étape 7 — Services

- SMTP.
- WebSocket.
- Cache.
- Stockage.
- Notifications.
- LiveKit.
- TURN.
- Workers.
- Cron.

Les services facultatifs peuvent être ignorés.

### Étape 8 — Modules

Installer les modules principaux et vérifier leurs dépendances.

### Étape 9 — Finalisation

- Générer les clés.
- Générer la configuration.
- Exécuter les migrations.
- Créer les répertoires.
- Initialiser les paramètres.
- Vérifier les API.
- Vérifier le compte fondateur.
- Créer le verrou d'installation.
- Désactiver l'installateur.
- Rediriger vers le panel.

Une panne SQL ne doit jamais rouvrir l'installateur.

Prévoir une reprise sécurisée des installations interrompues.

## 35. Prérequis PHP

Vérifier les extensions nécessaires :

- PDO.
- pdo_mysql.
- mbstring.
- openssl.
- curl.
- fileinfo.
- intl.
- sodium.
- tokenizer.
- xml.
- ctype.
- session.
- filter.
- dom.
- zip.

GD ou Imagick selon les besoins.

Distinguer les extensions obligatoires des extensions facultatives.

L'installateur ne doit pas tenter d'installer des extensions système sans les permissions nécessaires.

## 36. Configuration automatique

Générer un fichier .env sécurisé.

Exemple :

```env
APP_NAME="Avenzia Socials"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://socials.example.com

APP_LOCALE=fr
APP_FALLBACK_LOCALE=en
APP_TIMEZONE=Europe/Paris

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=avenzia_socials
DB_USERNAME=
DB_PASSWORD=

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

CACHE_STORE=database
QUEUE_CONNECTION=database

FILESYSTEM_DISK=local
BROADCAST_CONNECTION=log

AVENZIA_INSTALL_MODE=standalone
AVENZIA_API_ENABLED=true
AVENZIA_REGISTRATION_ENABLED=true
AVENZIA_REALTIME_MODE=polling

AVENZIA_VOICE_ENABLED=false
AVENZIA_BOTS_ENABLED=false

MAIL_MAILER=log
MAIL_HOST=
MAIL_PORT=587
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=
MAIL_FROM_NAME="Avenzia Socials"

LIVEKIT_URL=
LIVEKIT_API_KEY=
LIVEKIT_API_SECRET=

AVENZIA_UPDATE_CHANNEL=stable
AVENZIA_UPDATE_AUTO=false

LOG_CHANNEL=stack
LOG_LEVEL=warning
```

Adapter les variables aux versions retenues.

Générer APP_KEY automatiquement.

Ne jamais exposer le fichier .env.

Ne pas annoncer l'envoi d'e-mails comme fonctionnel tant que SMTP n'est pas configuré.

## 37. Serveur web

Documenter Apache et Nginx.

Le document root doit pointer vers public/.

Exemple Nginx indicatif :

```nginx
server {
    listen 80;
    server_name socials.example.com;

    root /var/www/avenzia-socials/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /index.php {
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME
            $document_root/index.php;
        fastcgi_pass unix:/run/php/php8.3-fpm.sock;
    }

    location ~ \.php$ {
        return 404;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Adapter le socket PHP-FPM à l'environnement réel.

Configurer HTTPS avant l'ouverture publique.

Prévoir :

- Reverse proxy.
- Trusted proxies.
- Limites d'upload.
- Compression.
- Cache statique.
- Protection des fichiers privés.
- En-têtes de sécurité.

Ne jamais utiliser php artisan serve comme serveur public de production.

## 38. Installation mutualisée

Documenter une méthode pour les hébergements utilisant public_html.

Placer les fichiers privés en dehors du document root lorsque possible.

Ne jamais exposer :

- .env.
- vendor.
- storage privé.
- database.
- Sauvegardes.
- Logs.
- Fichiers Git.

Si l'hébergement ne permet pas une installation sécurisée, afficher un blocage explicite.

---

# PARTIE VIII — API CENTRALE

## 39. Découverte d'instance

Créer :

```text
GET /.well-known/avenzia-socials
```

Réponse indicative :

```json
{
  "name": "Avenzia Socials",
  "api_version": "1",
  "instance_version": "0.1.0",
  "api_url": "https://socials.example.com/api/v1",
  "websocket_url": null,
  "registration_enabled": true,
  "capabilities": {
    "messaging": true,
    "communities": true,
    "voice": false,
    "video": false,
    "bots": false,
    "realtime": "polling"
  }
}
```

Les applications doivent permettre de choisir une instance.

Prévoir une instance officielle configurable.

Ne jamais coder en dur un domaine de développement dans une release de production.

Les comptes sont propres à leur instance tant qu'un système de fédération n'est pas développé.

Ne pas partager les tokens entre instances.

## 40. Endpoints API

Versionner sous /api/v1.

Créer les domaines suivants :

- status
- version
- capabilities
- config/public
- branding
- auth
- users
- friends
- blocks
- conversations
- messages
- attachments
- communities
- channels
- roles
- permissions
- invites
- reports
- moderation
- notifications
- sync
- events
- voice
- applications
- bots
- webhooks
- apps/versions
- apps/releases
- apps/update
- apps/changelog

Documenter les méthodes HTTP, schémas JSON, permissions, erreurs, pagination et limites.

Créer une spécification OpenAPI.

Générer ou maintenir des clients API typés.

Éviter de dupliquer manuellement les modèles dans chaque application lorsque leur génération est possible.

## 41. Synchronisation HTTP

Prévoir un mode polling optimisé.

Intervalles indicatifs :

- Conversation active : 3 à 5 secondes.
- Application inactive au premier plan : 15 à 30 secondes.
- Erreur réseau : backoff exponentiel avec jitter.
- Arrière-plan mobile : arrêt du polling régulier.

Récupérer uniquement les événements nouveaux.

Utiliser :

- Curseurs.
- ETag lorsque pertinent.
- Pagination.
- Réponses compactes.
- Limitation de débit.
- Déduplication.

Adapter les intervalles à la charge.

## 42. WebSocket

Lorsque disponible :

- Connexion authentifiée.
- Abonnements autorisés.
- Présence.
- Saisie.
- Messages.
- Réactions.
- Notifications.
- Reconnexion.
- Récupération des événements manqués.

Le client doit pouvoir revenir au mode HTTP.

Le site PHP reste l'autorité finale.

Ne pas créer une deuxième base métier dans la gateway.

## 43. Configuration distante

Depuis le panel, permettre de modifier :

- Nom de l'instance.
- Logo interne.
- Couleurs.
- Bannière de connexion.
- Message de bienvenue.
- Inscriptions.
- Maintenance.
- Liens.
- Support.
- Confidentialité.
- Conditions.
- Limites des fichiers.
- Fonctionnalités.
- Versions minimales.
- Annonces.
- Modules expérimentaux.

Les clients récupèrent cette configuration via l'API.

Mettre en cache les paramètres.

Ne jamais permettre l'exécution distante de code arbitraire.

Les ressources natives signées restent soumises aux contraintes des plateformes.

---

# PARTIE IX — VERSION WEB ET ADMINISTRATION

## 44. Version web

Créer une application web complète et responsive.

Pages publiques :

- Accueil.
- Fonctionnalités.
- Téléchargements.
- Nouveautés.
- Changelog.
- Statut.
- Documentation.
- Support.
- Confidentialité.
- Conditions.
- Connexion.
- Inscription.

Application connectée :

- Messages.
- Communautés.
- Amis.
- Activité.
- Profil.
- Paramètres.

Ne pas recharger toute la page à chaque message.

Prévoir une interface PWA installable lorsque le navigateur le permet.

Ne pas mettre en cache publiquement les données privées.

## 45. Panel central

Créer un panel professionnel avec menu latéral.

### Général

- Tableau de bord.
- Informations système.
- Statistiques.
- Activité.
- Santé des services.

### Utilisateurs

- Comptes.
- Profils.
- Sessions.
- Badges.
- Rôles.
- Sanctions.

### Communautés

- Liste.
- Statistiques.
- Signalements.
- Modération.
- Paramètres globaux.

### Communication

- Annonces.
- Notifications.
- E-mails.
- Modèles.
- Support.

### Applications

- Windows.
- iOS.
- Android.
- Web.
- Versions.
- Releases.
- Configuration distante.
- Compatibilité.
- Maintenance.

### Extensions

- Modules.
- Thèmes.
- Marketplace.
- Bots.
- Webhooks.
- Intégrations.

### Infrastructure

- Base de données.
- Cache.
- Stockage.
- WebSocket.
- Workers.
- Pterodactyl.
- LiveKit.
- TURN.
- SMTP.
- Push.
- Cron.

### Système

- Configuration.
- Sécurité.
- API.
- Logs.
- Sauvegardes.
- Mises à jour.
- Diagnostic.
- Maintenance.

Les paramètres courants doivent être modifiables sans édition manuelle du code.

Les opérations sensibles nécessitent une autorisation, une confirmation et éventuellement une réauthentification.

## 46. Rôles internes

- Founder.
- Administrator.
- Developer.
- Security.
- Trust & Safety.
- Moderator.
- Support.

Appliquer le moindre privilège.

Les administrateurs ne doivent pas disposer d'un accès arbitraire aux conversations privées.

Les accès exceptionnels autorisés doivent être limités, justifiés et journalisés.

---

# PARTIE X — MODULES ET ÉCOSYSTÈME

## 47. Modules

Créer un système modulaire.

Modules officiels :

- Core.
- Auth.
- Users.
- Friends.
- Messaging.
- Communities.
- Permissions.
- Moderation.
- Notifications.
- Voice.
- Video.
- Bots.
- Components.
- GitHub.
- Minecraft.
- Workspaces.
- Support.
- Updates.
- Themes.
- Storage.
- Analytics.

Chaque module possède :

- Identifiant.
- Nom.
- Version.
- Auteur.
- Description.
- Dépendances.
- Compatibilité.
- Permissions.
- Configuration.
- Migrations.
- Routes.
- Ressources.

Créer un gestionnaire :

- Installer.
- Activer.
- Désactiver.
- Configurer.
- Mettre à jour.
- Désinstaller.

Vérifier les dépendances et la provenance.

Les modules PHP constituent du code serveur de confiance.

Limiter leur installation aux administrateurs autorisés.

## 48. Thèmes

Créer :

- Avenzia Dark.
- Avenzia Light.
- Avenzia AMOLED.
- Avenzia Glass.

Prévoir :

- Installation.
- Prévisualisation.
- Personnalisation.
- Activation.
- Mise à jour.
- Restauration.

Les thèmes mobiles utilisent uniquement des paramètres et ressources compatibles.

## 49. Marketplace

Préparer un catalogue officiel :

- Modules.
- Thèmes.
- Intégrations.
- Bots.

Fonctionnalités :

- Recherche.
- Catégories.
- Compatibilité.
- Dépendances.
- Versions.
- Changelog.
- Installation.
- Mise à jour.

Utiliser des packages signés.

Ne pas installer automatiquement des extensions provenant de sources arbitraires.

## 50. Avenzia Components

Créer un système de messages interactifs avec :

- Container.
- Section.
- Text Display.
- Separator.
- Thumbnail.
- Media Gallery.
- File.
- Button.
- Action Row.
- Select Menu.
- User Select.
- Role Select.
- Channel Select.
- Modal.
- Text Input.

Créer un schéma JSON versionné.

Valider les composants côté serveur.

Limiter la taille, la profondeur et le nombre d'éléments.

Créer ultérieurement un éditeur visuel compatible Windows, Web et Mobile.

Ne jamais permettre l'exécution de code arbitraire via les composants.

## 51. Developer Portal

Créer :

- Applications.
- Bots.
- Tokens révocables.
- OAuth2.
- Permissions.
- Slash Commands.
- Webhooks.
- Gateway.
- Événements.
- Components.
- Formulaires.
- Réponses différées.
- Rate limits.
- Statistiques.
- Logs.

Événements principaux :

```text
READY
MESSAGE_CREATE
MESSAGE_UPDATE
MESSAGE_DELETE
MESSAGE_REACTION_ADD
COMMUNITY_CREATE
MEMBER_JOIN
MEMBER_LEAVE
ROLE_UPDATE
CHANNEL_CREATE
INTERACTION_CREATE
PRESENCE_UPDATE
VOICE_STATE_UPDATE
```

Prévoir des SDK JavaScript, Rust, Python et Java.

Les bots doivent respecter les permissions accordées.

## 52. Developer Mode

Intégrer progressivement :

- GitHub.
- Repositories.
- Commits.
- Pull requests.
- GitHub Actions.
- Releases.
- Notifications de compilation.
- Affichage de code.
- Statut de développement.

Utiliser des autorisations GitHub limitées.

## 53. Gaming Bridge

Prévoir :

- Liaison de comptes Minecraft.
- Statut des serveurs.
- Joueurs connectés.
- Chat interplateforme.
- Notifications.
- Webhooks.
- Intégration de plugins Minecraft.

## 54. Workspaces

- Projets.
- Tâches.
- Kanban.
- Calendrier.
- Documentation.
- Notes collaboratives.
- Événements.

Tous les modules facultatifs doivent être désactivables.

---

# PARTIE XI — PTERODACTYL ET INFRASTRUCTURE

## 55. Intégration Pterodactyl

Depuis le panel PHP, permettre de renseigner :

- URL du panel.
- Clé API.
- Identifiant du serveur.
- Type de service.
- URL publique.
- Port.

Utiliser les API officielles.

Fonctionnalités :

- Vérification de connexion.
- État.
- CPU.
- RAM.
- Disque.
- Démarrage.
- Arrêt.
- Redémarrage.
- Logs autorisés.
- Version.
- Diagnostic.

Les clés restent côté serveur.

Ne jamais les transmettre aux clients.

Ne pas créer ou supprimer automatiquement des serveurs sans autorisation.

## 56. Eggs facultatifs

Créer lorsque les services sont implémentés :

```text
Avenzia-Gateway-Egg.json
Avenzia-Worker-Egg.json
Avenzia-Voice-Egg.json
```

Prévoir :

- Installation.
- Variables.
- Ports.
- Persistance.
- Démarrage.
- Arrêt.
- Logs.
- Health check.
- Documentation.

LiveKit peut nécessiter des allocations UDP et une configuration TURN spécifiques.

Documenter les limites de l'hébergement Pterodactyl.

## 57. Cron

Commande indicative :

```bash
* * * * * cd /chemin/avenzia-socials && php artisan schedule:run >> /dev/null 2>&1
```

Tâches :

- Sessions expirées.
- Tokens expirés.
- Notifications.
- Uploads incomplets.
- Sauvegardes.
- Mises à jour.
- Sanctions temporaires.
- Cache.
- Logs.

Prévoir un traitement limité via cron lorsque les workers permanents ne sont pas disponibles.

Ne pas exécuter de lourdes tâches à chaque visite.

Afficher l'état des tâches dans le panel.

---

# PARTIE XII — BASE DE DONNÉES ET SÉCURITÉ

## 58. Base de données

Utiliser MySQL ou MariaDB avec utf8mb4.

Tables principales :

```text
users
credentials
sessions
devices
profiles
badges
user_badges
friendships
friend_requests
blocks
conversations
conversation_members
communities
community_members
categories
channels
roles
member_roles
channel_overwrites
messages
message_edits
attachments
reactions
read_states
invites
reports
sanctions
audit_logs
notifications
push_tokens
applications
bot_tokens
webhooks
user_settings
community_settings
feature_flags
releases
events
outbox
modules
themes
system_settings
```

Adapter le schéma aux conventions Laravel.

Créer :

- Migrations.
- Index.
- Contraintes.
- Transactions.
- Tests.
- Factories.
- Seeders de développement.

Ne pas utiliser de données de démonstration en production.

## 59. Sécurité générale

Protections obligatoires :

- HTTPS.
- WSS.
- Argon2id.
- Validation des entrées.
- Requêtes préparées.
- XSS.
- CSRF.
- CORS restrictif.
- CSP.
- Rate limiting.
- Protection brute force.
- Révocation des sessions.
- Protection contre le rejeu.
- Vérification des permissions.
- Protection SSRF.
- Validation des uploads.
- Protection des chemins.
- Contrôle des accès aux fichiers.
- Journaux d'audit.
- Gestion des secrets.

Les pièces jointes privées doivent nécessiter une autorisation ou une URL temporaire sécurisée.

Ne pas exposer les fichiers privés via un répertoire public.

Ne pas enregistrer les secrets ou messages privés dans les logs techniques.

## 60. Confidentialité

Prévoir :

- Export des données.
- Suppression du compte.
- Politique de rétention.
- Confidentialité des profils.
- Blocage.
- Signalements.
- Consentement.
- Conditions d'utilisation.
- Politique de confidentialité.
- Protection des utilisateurs mineurs.
- Gestion des demandes RGPD.

Ne pas prétendre que HTTPS constitue un chiffrement de bout en bout.

Si le chiffrement de bout en bout est développé, utiliser un protocole reconnu et traiter les clés, appareils, sauvegardes et récupération.

## 61. Optimisation PHP

- OPcache.
- Cache des routes.
- Cache des vues.
- Cache de configuration.
- Pagination.
- Index SQL.
- Réduction des requêtes N+1.
- Requêtes groupées.
- Compression.
- Miniatures.
- Limites de files d'attente.
- Rotation des logs.
- Nettoyage des fichiers temporaires.

Redis et Valkey restent facultatifs.

Mesurer la consommation mémoire réelle des workers PHP.

Prévoir des profils :

- LOW_MEMORY.
- STANDARD.
- PERFORMANCE.

---

# PARTIE XIII — MISES À JOUR ET SAUVEGARDES DU CMS

## 62. Gestionnaire de mises à jour

Depuis le panel :

- Rechercher les releases.
- Comparer les versions.
- Afficher le changelog.
- Vérifier PHP.
- Vérifier SQL.
- Vérifier les modules.
- Vérifier les permissions.
- Vérifier l'espace disque.
- Télécharger.
- Vérifier SHA-256.
- Vérifier la signature.
- Sauvegarder.
- Activer la maintenance.
- Installer.
- Migrer.
- Reconstruire les caches.
- Vérifier le fonctionnement.
- Désactiver la maintenance.
- Afficher le rapport.

Les mises à jour automatiques sont désactivées par défaut.

## 63. Préservation des données

Ne jamais écraser :

- .env.
- Secrets.
- Base de données.
- Avatars.
- Bannières.
- Pièces jointes.
- Sauvegardes.
- Configurations.
- Modules tiers.
- Thèmes personnalisés.

Préparer les packages dans un répertoire temporaire.

Vérifier les chemins ZIP.

Empêcher les traversées de répertoires.

Utiliser une activation atomique lorsque possible.

Prévoir une restauration documentée.

Ne pas promettre un rollback SQL automatique pour des migrations irréversibles.

## 64. Sauvegardes

- Base de données.
- Configuration.
- Fichiers.
- Modules.
- Thèmes.
- Paramètres.

Prévoir :

- Sauvegarde manuelle.
- Sauvegarde programmée.
- Rétention.
- Téléchargement sécurisé.
- Stockage distant.
- Vérification d'intégrité.
- Restauration.

Les sauvegardes ne doivent jamais être publiquement accessibles.

## 65. Diagnostic

Afficher :

- Version CMS.
- Version PHP.
- Version Laravel.
- Version SQL.
- Extensions.
- Stockage.
- Permissions.
- Cache.
- Cron.
- Workers.
- API.
- WebSocket.
- Vocal.
- Notifications.
- Mises à jour.
- Espace disque.
- Temps de réponse.

Créer un rapport exportable sans secrets.

---

# PARTIE XIV — ORGANISATION DU REPOSITORY

## 66. Monorepo

```text
Avenzia-Socials/
├── apps/
│   ├── desktop/
│   │   ├── src/
│   │   ├── src-tauri/
│   │   └── tests/
│   ├── mobile/
│   │   ├── android/
│   │   ├── ios/
│   │   ├── lib/
│   │   └── test/
│   └── cms/
│       ├── app/
│       ├── bootstrap/
│       ├── config/
│       ├── database/
│       ├── modules/
│       ├── themes/
│       ├── public/
│       ├── resources/
│       ├── routes/
│       ├── storage/
│       └── tests/
├── packages/
│   ├── api-contract/
│   ├── design-tokens/
│   ├── components-schema/
│   └── api-clients/
├── services/
│   ├── gateway/
│   ├── workers/
│   └── voice/
├── assets/
│   ├── branding/
│   ├── icons/
│   └── screenshots/
├── infrastructure/
│   ├── pterodactyl/
│   ├── docker/
│   ├── nginx/
│   └── apache/
├── scripts/
│   ├── build/
│   ├── release/
│   ├── install/
│   └── verify/
├── docs/
├── .github/
│   └── workflows/
├── AGENTS.md
├── SPECIFICATION.md
├── PLAN.md
├── IMPLEMENT.md
├── PROGRESS.md
├── README.md
├── ROADMAP.md
├── CHANGELOG.md
├── SECURITY.md
├── CONTRIBUTING.md
└── VERSION
```

Ne pas créer des centaines de fichiers vides.

Adapter la structure au code réellement développé.

---

# PARTIE XV — GITHUB ACTIONS ET COMPILATIONS

## 67. Workflows

Créer :

```text
.github/workflows/
├── ci.yml
├── build-windows.yml
├── build-android.yml
├── build-ios.yml
├── build-cms.yml
├── integration-tests.yml
├── security.yml
└── release.yml
```

Utiliser des workflows réutilisables.

Épingler les versions des outils et des actions.

Privilégier les références immuables pour les actions tierces sensibles.

Déclencheurs :

- Push.
- Pull request.
- workflow_dispatch.
- Tags v*.

Ne pas exposer les secrets de signature aux pull requests non fiables.

Utiliser des permissions GitHub minimales.

Annuler les compilations obsolètes lorsque pertinent.

## 68. Compilation Windows Rust / Tauri

Utiliser un runner Windows GitHub Actions.

Installer :

- Rust.
- Cible Windows MSVC.
- Node.js compatible.
- Dépendances frontend.
- Outils de compilation Tauri.
- Prérequis Windows nécessaires.

Vérifier la compatibilité entre :

- tauri.
- tauri-build.
- @tauri-apps/api.
- @tauri-apps/cli.
- Plugins Rust.
- Packages JavaScript des plugins.

Ne pas reproduire les erreurs de versions incompatibles entre packages Rust et npm.

Commandes indicatives :

```powershell
npm ci
npm run lint
npm run typecheck
npm run test
npm run build
```

Dans src-tauri :

```powershell
cargo fmt --all -- --check
cargo clippy --all-targets --locked -- -D warnings
cargo test --locked
```

Depuis le projet desktop :

```powershell
npm run tauri build
```

Adapter les scripts aux dépendances réellement sélectionnées.

Vérifier :

- Exécutable.
- Installateur EXE.
- MSI si demandé.
- Architecture.
- Version.
- Icône.
- Métadonnées.
- Signature.
- Fichiers updater.

Tester l'installation, le lancement et la désinstallation dans un environnement Windows de test lorsque disponible.

Secrets :

```text
TAURI_SIGNING_PRIVATE_KEY
TAURI_SIGNING_PRIVATE_KEY_PASSWORD

WINDOWS_CERTIFICATE_BASE64
WINDOWS_CERTIFICATE_PASSWORD
```

Les secrets Authenticode sont facultatifs pour une préversion non signée.

La signature updater reste obligatoire pour activer les mises à jour automatiques correspondantes.

## 69. Compilation Android

Runner Linux.

Étapes :

1. Checkout.
2. Java.
3. Flutter.
4. SDK Android.
5. Cache.
6. Dépendances.
7. Analyse.
8. Tests.
9. Compilation.
10. Signature.
11. Vérification.
12. Artefacts.

Commandes :

```bash
flutter pub get
dart format --output=none --set-exit-if-changed .
flutter analyze
flutter test
flutter build apk --release
flutter build appbundle --release
```

Prévoir des APK par architecture lorsque pertinent.

Secrets :

```text
ANDROID_KEYSTORE_BASE64
ANDROID_KEYSTORE_PASSWORD
ANDROID_KEY_ALIAS
ANDROID_KEY_PASSWORD
```

Conserver une clé stable pour les mises à jour.

Ne pas signer une release de production avec une clé debug.

Vérifier la signature avec apksigner.

## 70. Compilation iOS

Runner macOS obligatoire.

Installer et vérifier :

- Xcode.
- Flutter.
- Swift.
- CocoaPods ou gestionnaire de dépendances compatible.
- SDK iOS.
- Versions minimales.

Commandes de validation :

```bash
flutter pub get
flutter analyze
flutter test
flutter build ios --release --no-codesign
```

Compilation signée :

```bash
flutter build ipa --release
```

Configurer la méthode d'export adaptée.

Secrets :

```text
APPLE_TEAM_ID
APPLE_CERTIFICATE_BASE64
APPLE_CERTIFICATE_PASSWORD
APPLE_PROVISIONING_PROFILE_BASE64
APPLE_KEYCHAIN_PASSWORD
```

Prévoir les identifiants App Store Connect uniquement si nécessaires.

Utiliser un trousseau temporaire.

Vérifier :

- Bundle identifier.
- Version.
- Build number.
- Info.plist.
- Entitlements.
- Architecture arm64.
- Provisioning profile.
- Certificat.
- Signature.
- Contenu de l'archive.

Identifiant proposé :

```text
com.avenzia.socials
```

Sans certificat valide :

- Produire un build non signé.
- Générer un artefact IPA non signé si son empaquetage est correctement réalisé.
- Identifier clairement UNSIGNED.
- Ne pas présenter l'artefact comme directement installable.

La réussite de la compilation ne prouve pas l'installation sur un véritable iPhone.

## 71. Compilation CMS

Runner Linux.

Installer PHP, Composer et Node.js.

Commandes indicatives :

```bash
composer validate --strict
composer install --no-interaction --prefer-dist

npm ci
npm run build

php artisan test

composer audit

composer install --no-dev --optimize-autoloader --no-interaction
```

Exécuter les commandes dans les répertoires appropriés.

Créer un service MySQL temporaire pour les tests.

Tester :

- Installation.
- Migrations.
- API.
- Permissions.
- Messagerie.
- Mise à jour.
- Préservation des données.

Le ZIP final inclut vendor et les ressources frontend compilées.

Exclure :

- node_modules.
- .git.
- .env réel.
- Secrets.
- Logs.
- Bases de test.
- Dépendances de développement.

Tester le package final dans un environnement propre.

---

# PARTIE XVI — RELEASES ET DISTRIBUTION

## 72. GitHub Releases

Créer un workflow release.yml.

Processus :

1. Vérifier le tag.
2. Vérifier la version.
3. Exécuter les tests.
4. Compiler Windows.
5. Compiler Android.
6. Compiler iOS.
7. Construire le CMS.
8. Vérifier les artefacts.
9. Vérifier les signatures.
10. Générer les checksums.
11. Générer les manifestes.
12. Générer le changelog.
13. Créer une release brouillon.
14. Publier si les critères sont satisfaits.

Les builds doivent utiliser le même commit de référence.

Ne pas publier une release stable si un artefact obligatoire est manquant ou invalide.

Une préversion partielle doit être explicitement identifiée.

## 73. Artefacts

```text
Avenzia-Socials-vX.Y.Z-Windows-x64-Setup.exe
Avenzia-Socials-vX.Y.Z-Windows-x64.msi
Avenzia-Socials-vX.Y.Z-Windows-arm64-Setup.exe

Avenzia-Socials-vX.Y.Z-Android.apk
Avenzia-Socials-vX.Y.Z-Android.aab

Avenzia-Socials-vX.Y.Z-iOS.ipa
Avenzia-Socials-vX.Y.Z-iOS-UNSIGNED.ipa

Avenzia-Socials-CMS-vX.Y.Z.zip
Avenzia-Socials-Update-vX.Y.Z.zip

Avenzia-Gateway-Egg.json
Avenzia-Worker-Egg.json
Avenzia-Voice-Egg.json

latest.json
update-manifest.json
SHA256SUMS.txt
CHANGELOG.md
```

Inclure les signatures updater nécessaires.

Ne publier que les artefacts réellement produits.

## 74. Gestion des versions

Utiliser Semantic Versioning.

Canaux :

- Stable.
- Beta.
- Nightly.

Synchroniser les versions compatibles entre :

- Cargo.
- Tauri.
- package.json.
- Flutter.
- Android.
- iOS.
- CMS.
- GitHub Releases.

Gérer séparément les numéros de build exigés par les plateformes.

## 75. Mises à jour centralisées

Le CMS récupère les informations des releases officielles.

Créer :

```text
/downloads
/downloads/windows
/downloads/android
/downloads/ios
/changelog
/status
```

Afficher :

- Version.
- Date.
- Changelog.
- Taille.
- Compatibilité.
- Canal.
- Signature.
- Lien.

### Windows

Utiliser Tauri Updater avec signatures.

### Android

Téléchargement de l'APK signé et installation autorisée par le système.

### iOS

Détection de version et redirection vers une méthode de distribution compatible.

Ne pas contourner les restrictions Apple.

### Web

Invalidation des ressources obsolètes et actualisation contrôlée.

### CMS

Mise à jour sécurisée avec sauvegarde et migrations.

---

# PARTIE XVII — TESTS ET CRITÈRES DE QUALITÉ

## 76. Tests obligatoires

### Backend

- Authentification.
- Sessions.
- Permissions.
- Messages.
- Communautés.
- Invitations.
- Blocages.
- Signalements.
- Uploads.
- Rate limits.
- Synchronisation.
- Migrations.

### Windows

- Installation.
- Lancement.
- Navigation.
- Connexion.
- Stockage sécurisé.
- Notifications.
- Cache.
- Fenêtres.
- Reconnexion.
- Mise à jour.
- Désinstallation.

### Mobile

- Navigation.
- Authentification.
- Thèmes.
- Messages.
- Cache.
- Clavier.
- Hors ligne.
- Reconnexion.
- Accessibilité.
- Notifications.

### Web

- Responsive.
- Sessions.
- CSRF.
- XSS.
- Permissions.
- Messagerie.
- Panel.
- Installation.
- Mise à jour.

## 77. Tests de sécurité

- Accès non autorisés.
- Escalade de privilèges.
- Accès aux conversations privées.
- Accès aux salons privés.
- Manipulation des identifiants.
- Injection SQL.
- XSS.
- SSRF.
- Uploads dangereux.
- Rejeu de tokens.
- Révocation.
- Traversées de répertoires.
- Packages corrompus.
- Signatures invalides.

## 78. Tests multiplateformes

Créer au minimum deux utilisateurs de test.

Scénarios :

1. Créer un compte depuis le web.
2. Se connecter depuis Windows.
3. Se connecter depuis Android.
4. Se connecter depuis iOS.
5. Modifier le profil.
6. Vérifier la synchronisation.
7. Envoyer un message.
8. Vérifier sa réception.
9. Modifier le message.
10. Vérifier sa mise à jour.
11. Créer une communauté.
12. Ajouter un salon.
13. Configurer un rôle.
14. Vérifier les permissions.
15. Simuler une perte réseau.
16. Vérifier la reconnexion.
17. Bloquer un utilisateur.
18. Vérifier les restrictions.

Ne déclarer les tests sur appareils réels réussis que s'ils ont effectivement été exécutés.

## 79. Tests de performances

Mesurer :

- Démarrage Windows.
- Démarrage mobile.
- RAM.
- CPU.
- Taille des installateurs.
- Latence API.
- Requêtes SQL.
- Messages simultanés.
- Reconnexions.
- WebSocket.
- Taille des caches.
- Utilisation réseau.

Documenter le matériel et les conditions.

Ne pas inventer les benchmarks.

---

# PARTIE XVIII — ROADMAP

## 80. Phase 0 — Fondations

- Analyser le repository.
- Créer la documentation.
- Créer le monorepo.
- Créer les design tokens.
- Définir OpenAPI.
- Initialiser Laravel.
- Initialiser Tauri.
- Initialiser Flutter.
- Créer les workflows.
- Vérifier les premiers builds Windows, Android, iOS et CMS.

Critère : les quatre projets démarrent et leurs compilations de base sont vérifiées.

## 81. Phase 1 — CMS et comptes

- Installateur.
- Configuration automatique.
- MySQL.
- Fondateur.
- Panel.
- Authentification.
- Sessions.
- Profils.
- API.
- Configuration publique.
- Connexion Windows.
- Connexion mobile.
- Connexion web.

Critère : un même compte fonctionne sur tous les clients disponibles.

## 82. Phase 2 — Messagerie

- Amis.
- Conversations.
- Messages.
- Polling.
- Cache.
- Synchronisation.
- Blocage.
- Signalements.

Critère : les messages sont réellement échangés entre les clients.

## 83. Phase 3 — Communautés

- Création.
- Catégories.
- Salons.
- Invitations.
- Rôles.
- Permissions.
- Membres.
- Modération.

Critère : les permissions sont testées côté serveur.

## 84. Phase 4 — Distribution et médias

- Installateur Windows finalisé.
- Updater.
- APK.
- IPA.
- CMS ZIP.
- GitHub Releases.
- Images.
- Fichiers.
- Réactions.
- Recherche.
- Notifications.

Critère : les artefacts sont vérifiés et les données préservées pendant les mises à jour.

## 85. Phase 5 — Administration avancée

- Modules.
- Thèmes.
- Sauvegardes.
- Diagnostic.
- Mises à jour CMS.
- AutoMod.
- Tickets.
- Audit.

## 86. Phase 6 — Temps réel et vocal

- WebSocket.
- Reverb.
- Pterodactyl.
- Workers.
- LiveKit.
- Vocal.
- Vidéo.
- Partage d'écran.

## 87. Phase 7 — Écosystème

- Components.
- Bots.
- Developer Portal.
- Marketplace.
- GitHub.
- Minecraft.
- Workspaces.

## 88. Phase 8 — Bêta

- Optimisation.
- Accessibilité.
- Tests sur appareils.
- Tests de charge.
- Audit de sécurité.
- Correction des régressions.
- Documentation.

## 89. Phase 9 — Version 1.0.0

- Stabilisation.
- Distribution.
- Maintenance.
- Support.
- Politique de confidentialité.
- Conditions.
- Infrastructure de production.

Ne pas développer toutes les phases simultanément.

Valider chaque étape avant de poursuivre les fonctionnalités dépendantes.

---

# PARTIE XIX — DOCUMENTATION ET GIT

## 90. Documentation

Maintenir :

- README.md.
- AGENTS.md.
- SPECIFICATION.md.
- PLAN.md.
- IMPLEMENT.md.
- PROGRESS.md.
- ROADMAP.md.
- CHANGELOG.md.
- SECURITY.md.
- CONTRIBUTING.md.

Documenter :

- Installation PHP.
- Configuration Apache.
- Configuration Nginx.
- MySQL.
- SMTP.
- Pterodactyl.
- WebSocket.
- LiveKit.
- API.
- Compilation Windows.
- Compilation Android.
- Compilation iOS.
- Signatures.
- GitHub Actions.
- Releases.
- Mises à jour.
- Sauvegardes.
- Restauration.
- Dépannage.

Ne pas choisir une licence définitive sans validation du propriétaire.

## 91. Commits

Utiliser Conventional Commits :

```text
feat:
fix:
perf:
refactor:
docs:
test:
build:
ci:
security:
chore:
```

Créer des commits cohérents.

Ne pas utiliser git push --force sur la branche principale.

Respecter les protections de branches.

Ne pas fusionner des modifications dont les validations obligatoires échouent.

## 92. Rapport de fin d'intervention

Présenter :

- Modifications réalisées.
- Fonctionnalités ajoutées.
- Bugs corrigés.
- Fichiers importants.
- Tests exécutés.
- Résultats.
- Compilation Windows.
- Compilation Android.
- Compilation iOS.
- Compilation CMS.
- Commit.
- Branche.
- Pull request.
- Workflows.
- Releases.
- Artefacts.
- Instructions d'installation.
- Limitations.
- Secrets manquants.
- Prochaines tâches.

Ne fournir que les liens et résultats réellement vérifiés.

---

# PARTIE XX — ORDRE D'EXÉCUTION IMMÉDIAT

## 93. Première mission

Commence immédiatement par :

1. Examiner le repository.
2. Identifier le code existant.
3. Préserver les fonctionnalités valides.
4. Créer AGENTS.md.
5. Créer SPECIFICATION.md.
6. Créer PLAN.md.
7. Créer IMPLEMENT.md.
8. Créer PROGRESS.md.
9. Initialiser le monorepo.
10. Créer les design tokens.
11. Définir OpenAPI.
12. Initialiser Laravel.
13. Initialiser l'installateur.
14. Initialiser MySQL.
15. Initialiser Tauri Windows.
16. Initialiser Flutter.
17. Créer les interfaces principales.
18. Créer les workflows GitHub Actions.
19. Vérifier les compilations de base.
20. Implémenter les comptes et profils.
21. Connecter les clients au backend.
22. Implémenter la messagerie minimale.
23. Exécuter les tests d'intégration.
24. Corriger les erreurs.
25. Générer les packages.
26. Publier une alpha uniquement si ses critères sont satisfaits.

## 94. Définition d'une première alpha fonctionnelle

La première alpha utilisable doit permettre :

- Télécharger le ZIP CMS.
- Installer le site via le navigateur.
- Configurer MySQL.
- Créer le fondateur.
- Accéder au panel.
- Installer l'application Windows via EXE.
- Installer l'application Android signée.
- Compiler l'application iOS.
- Installer l'IPA si la signature le permet.
- Sélectionner l'instance.
- Créer un compte.
- Se connecter.
- Modifier son profil.
- Personnaliser son thème.
- Ajouter un ami.
- Échanger des messages entre les clients validés.
- Gérer les erreurs réseau.
- Consulter les versions.
- Se déconnecter.

Le CMS doit être installable sans compilation locale des ressources.

Les applications doivent être optimisées.

Le backend PHP doit rester le centre unique de l'écosystème.

La priorité est la fiabilité, la sécurité, la qualité visuelle, la consommation raisonnable des ressources et la compatibilité multiplateforme.

Ne t'arrête pas à une proposition théorique lorsque les outils permettent l'implémentation.

Ne considère jamais une fonctionnalité comme terminée sans validation adaptée.

**FIN DU MASTER DEVELOPMENT PROMPT — AVENZIA SOCIALS MULTIPLATFORM**