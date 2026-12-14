<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#09090F">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Avenzia Socials</title>
  <link rel="icon" href="./studio/mark.svg" type="image/svg+xml">
  <link rel="manifest" href="./studio/manifest.webmanifest">
  <link rel="stylesheet" href="./studio/tokens.css">
  <link rel="stylesheet" href="./studio/style.css">
  <script type="module" src="./studio/app.js"></script>
</head>
<body>
  <main id="root" aria-live="polite">
    <div class="loading"><img src="./studio/mark.svg" alt="" width="42" height="42"><p>Ouverture d’Avenzia…</p></div>
  </main>
  <dialog id="dialog"></dialog>
  <div id="toast" role="status" hidden></div>
  <noscript>Activez JavaScript pour accéder à la messagerie Avenzia.</noscript>
</body>
</html>
