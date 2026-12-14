# Installer Avenzia sur iPhone avec AltStore

L’IPA compilé pour iPhone ARM64 est dans l’artefact `avenzia-ios-altstore` de [Flutter iOS sur GitHub Actions](https://github.com/BestGameClips/Avenzia-Socials/actions/workflows/build-ios.yml). Décompresse l’artefact pour obtenir `Avenzia-iOS.ipa`. Le fichier est préparé pour une signature personnelle par AltStore.

## Préparer ton iPhone

1. Lance AltServer sur ton portable. Si AltStore Classic manque sur l’iPhone, branche-le en USB et installe AltStore depuis le menu AltServer. Saisis ton compte Apple uniquement dans AltServer ou AltStore. [Guide officiel AltStore Classic sur Windows](https://faq.altstore.io/altstore-classic/how-to-install-altstore-windows)
2. Effectue les étapes demandées sur l’iPhone pour activer le mode développeur et faire confiance à ton profil. Un compte Apple gratuit permet une signature personnelle limitée à sept jours. AltStore peut renouveler l’autorisation quand il rejoint AltServer. [Guide d’installation des apps](https://faq.altstore.io/altstore-classic/installing-apps)
3. Tu peux ouvrir directement le fichier dans l’app Fichiers et le partager avec AltStore, ou utiliser le parcours Safari ci-dessous.

## Installer depuis Safari et utiliser le serveur du PC

L’exemple utilise un PC Windows et une adresse locale `192.168.1.42`. Remplace cette adresse par l’IPv4 Wi-Fi ou Ethernet de ton PC, visible dans `ipconfig`. Ton iPhone et ton PC doivent être sur le même réseau.

1. Installe d’abord le CMS depuis le PC en suivant [le guide local](LOCAL.md). Dépose `Avenzia-iOS.ipa` dans `apps/cms/public/downloads/`, en créant le dossier si besoin.
2. Démarre la passerelle HTTPS locale et récupère son certificat racine public dans le terminal PowerShell :

   ```powershell
   $env:AVENZIA_LAN_HOST = "192.168.1.42"
   docker compose -f compose.yaml -f compose.ios.yaml up -d --wait
   docker compose -f compose.yaml -f compose.ios.yaml cp ios-https:/data/caddy/pki/authorities/local/root.crt ./avenzia-local-ca.crt
   ```

3. Transfère `avenzia-local-ca.crt` de ton PC vers ton iPhone. Installe le profil, puis active la confiance complète pour ce certificat dans **Réglages → Général → Informations → Réglages des certificats**. Le certificat racine à installer est celui exporté depuis ton propre serveur de développement. [Guide Apple](https://support.apple.com/fr-fr/102390)
4. Dans Safari sur l’iPhone, ouvre `https://192.168.1.42:3443/ios` et touche **Ouvrir dans AltStore**. Alternative dans AltStore Classic, ouvre **Mes apps**, appuie sur **+**, puis choisis l’IPA téléchargé.
5. Ouvre Avenzia, autorise l’accès au réseau local si iOS le demande et saisis `https://192.168.1.42:3443` comme instance.

Le portable doit garder AltServer actif pour signer l’installation. Le port 3443 est publié sur l’adresse locale indiquée. Si Windows demande l’accès réseau, autorise-le pour ton réseau privé. Le Web et l’API utilisés sur le PC restent accessibles à `http://localhost:3000`.

Pour un VPS, utilise un certificat HTTPS public et le même chemin `/ios` si tu choisis d’y placer l’IPA AltStore. TestFlight et les IPA de distribution Apple suivent leur propre procédure de signature.
