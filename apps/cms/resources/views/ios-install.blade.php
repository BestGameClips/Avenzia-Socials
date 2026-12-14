<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Installer Avenzia sur iPhone</title>
  <link rel="icon" href="/studio/mark.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/studio/tokens.css">
  <link rel="stylesheet" href="/studio/style.css">
  @if ($ipaAvailable)
  <script type="module" src="/studio/ios-install.js"></script>
  @endif
</head>
<body>
<main class="setup">
  <a class="brand" href="/"><img alt="" src="/studio/mark.svg"> Avenzia Socials</a>
  <section class="card stack">
    <h1>Installer sur iPhone</h1>
    @if ($ipaAvailable)
      <p class="muted">Ouvre AltStore avec AltServer actif sur ton ordinateur. AltStore prépare la signature sur ton iPhone avec ton compte Apple.</p>
      <a class="btn primary" id="altstore-install" href="/downloads/Avenzia-iOS.ipa">Ouvrir dans AltStore</a>
      <p><a href="/downloads/Avenzia-iOS.ipa" download>Télécharger l’IPA</a></p>
    @else
      <p class="muted">Le fichier IPA sera disponible ici après son ajout par la personne qui gère l’instance.</p>
    @endif
  </section>
</main>
</body>
</html>
