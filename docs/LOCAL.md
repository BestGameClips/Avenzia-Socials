# Avenzia Socials sur ton PC

Installe [Git](https://git-scm.com/downloads) et [Docker Desktop](https://www.docker.com/products/docker-desktop/), puis démarre Docker Desktop. Dans le terminal du dossier où tu veux mettre le projet :

```powershell
git clone https://github.com/BestGameClips/Avenzia-Socials.git
cd Avenzia-Socials
docker compose up --build -d --wait
docker compose ps
```

Le premier démarrage télécharge les images et les dépendances Composer. Le code de `apps/cms` vient du dossier du PC : modifier le PHP, les vues ou le JavaScript dans ton éditeur actualise l’application locale. Après une modification de `composer.lock`, exécute `docker compose restart web`.

## Installer le CMS local

1. Ouvre [http://localhost:3000/install](http://localhost:3000/install).
2. Après le démarrage du service Web, récupère le jeton dans le terminal avec la commande ci-dessous et colle-le dans l’assistant.
3. À l’étape **Base de données**, utilise l’hôte `db`, le port `3306`, la base et l’utilisateur `avenzia` et le mot de passe local `avenzia-local-dev`.
4. À l’étape **Instance**, saisis `http://localhost:3000`. Crée ton compte fondateur, puis termine l’installation.

```powershell
docker compose exec web sed -n 's/^AVENZIA_SETUP_TOKEN=//p' storage/app/private/local-bootstrap.env
```

| Accès | URL |
|---|---|
| Web | [http://localhost:3000](http://localhost:3000) |
| État de l’API | [http://localhost:3000/api/v1/status](http://localhost:3000/api/v1/status) |
| Découverte | [http://localhost:3000/.well-known/avenzia-socials](http://localhost:3000/.well-known/avenzia-socials) |
| Instance à saisir dans l’émulateur Android | `http://10.0.2.2:3000` |

`docker compose stop` arrête les conteneurs. `docker compose up -d` les relance avec les mêmes données et comptes. Le port du Web est lié à la boucle locale du PC et la base reste sur le réseau interne Docker. Le fichier Compose et ses identifiants sont destinés au développement local.

Si le port 3000 est déjà pris, définis `$env:AVENZIA_PORT = "3001"` dans PowerShell **avant la première installation**, puis remplace 3000 par 3001 dans les adresses. L’installateur enregistre cette adresse dans la configuration de l’instance.

## Android Emulator

1. Télécharge [Android Studio](https://developer.android.com/studio), avec Android Emulator et Android SDK Platform-Tools.
2. Dans **Device Manager**, crée un appareil virtuel de type Pixel et démarre-le. Prends une image x86_64 sur un PC Intel ou AMD.
3. Dans [Flutter Android sur GitHub Actions](https://github.com/BestGameClips/Avenzia-Socials/actions/workflows/build-android.yml), télécharge l’artefact `avenzia-android-debug` d’une exécution récente. Décompresse-le et glisse `app-debug.apk` dans la fenêtre de l’émulateur.
4. Ouvre Avenzia Socials et saisis `http://10.0.2.2:3000`. Dans Android Emulator, `10.0.2.2` est l’adresse de bouclage de la machine hôte. Connecte-toi avec le même compte que dans le navigateur local.

L’APK debug autorise HTTP uniquement sur l’adresse de l’hôte de l’émulateur. Le client de distribution requiert HTTPS. Les builds continuent dans GitHub Actions, avec un déclenchement manuel dans **Run workflow** si nécessaire. [Documentation Android Emulator](https://developer.android.com/studio/run/managing-avds)

## Reprendre avec Codex sur ton PC

Dans l’app de bureau, ajoute un projet local en ouvrant le dossier **Avenzia-Socials** cloné. Utilise ce projet pour travailler en mode **Local**. Le code du chat Cloud se retrouve dans Git, et le document [PROGRESS.md](../PROGRESS.md) reprend son contexte. Pour un nouveau chat dans le projet local, tu peux coller :

> Reprends Avenzia Socials dans ce dépôt. Lis AGENTS.md, PROGRESS.md et docs/LOCAL.md. Utilise le CMS local et son API v1 pour le développement, garde les builds sur GitHub Actions et prépare le passage sur VPS avec docs/VPS.md.

La fonction **Handoff** documentée déplace une conversation entre un checkout local et un worktree de l’app. Un nouveau chat dans le projet permet de reprendre ce travail Cloud sur ton PC à partir des fichiers du dépôt. [Documentation Codex](https://developers.openai.com/codex/app/worktrees)

## iPhone

Pour installer Avenzia depuis Safari avec AltServer et utiliser le serveur de ton PC sur l’iPhone, suis [le guide iOS et AltStore](IOS-ALTSTORE.md).

## Passer sur un VPS

Suis [le guide VPS](VPS.md) quand l’instance locale est prête à être mise en ligne.
