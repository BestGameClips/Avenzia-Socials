<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Installer Avenzia Socials</title>
  <link rel="icon" href="/studio/mark.svg" type="image/svg+xml">
  <link rel="stylesheet" href="/studio/tokens.css">
  <link rel="stylesheet" href="/studio/style.css">
</head>
<body>
<main class="setup">
  <a class="brand" href="/install"><img alt="" src="/studio/mark.svg"> Avenzia Socials</a>
  <section class="card stack">
    <p class="small muted">Installation · Étape {{ $step }} sur {{ count($steps) }}</p>
    <progress value="{{ $step }}" max="{{ count($steps) }}" aria-label="Progression de l’installation"></progress>
    <h1>{{ $steps[$step - 1] }}</h1>
    @if($errors->any())
      <ul class="error" role="alert">
        @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
      </ul>
    @endif
    <form method="post" action="/install">
      @csrf
      <input type="hidden" name="step" value="{{ $step }}">
      @switch($step)
        @case(1)
          <p class="muted">Configurez le CMS et créez le compte fondateur. Le jeton se trouve dans la configuration de l’hébergement.</p>
          <label>Jeton d’installation <input name="token" type="password" maxlength="512" autocomplete="off" required></label>
          @break
        @case(2)
        @case(3)
          <ul class="checks">
            @foreach($checks as $check => $available)
              <li><span>{{ $check }}</span><strong class="{{ $available ? '' : 'error' }}">{{ $available ? 'Disponible' : 'Requis' }}</strong></li>
            @endforeach
          </ul>
          @break
        @case(4)
          <p class="muted">Préparez une base vide et un compte MySQL ou MariaDB dédié.</p>
          <label>Hôte <input name="db_host" value="{{ old('db_host', '127.0.0.1') }}" required></label>
          <label>Port <input name="db_port" type="number" value="{{ old('db_port', 3306) }}" min="1" max="65535" required></label>
          <label>Base <input name="db_name" value="{{ old('db_name') }}" required></label>
          <label>Utilisateur <input name="db_user" value="{{ old('db_user') }}" autocomplete="username" required></label>
          <label>Mot de passe <input name="db_password" type="password" autocomplete="new-password" required></label>
          @break
        @case(5)
          <label>Nom de l’instance <input name="name" value="{{ old('name', 'Avenzia Socials') }}" required maxlength="64"></label>
          <label>Adresse publique <input name="url" type="url" value="{{ old('url', request()->getSchemeAndHttpHost()) }}" required></label>
          <label class="check"><input name="registration" type="checkbox" value="1" checked> Autoriser les inscriptions</label>
          @break
        @case(6)
          <label>Nom affiché <input name="name" required maxlength="64"></label>
          <label>Pseudo <input name="username" required minlength="3" maxlength="32" autocomplete="username"></label>
          <label>Adresse e-mail <input name="email" type="email" required maxlength="254"></label>
          <label>Mot de passe <input name="password" type="password" minlength="12" maxlength="128" autocomplete="new-password" required></label>
          <label>Confirmer <input name="password_confirmation" type="password" minlength="12" maxlength="128" autocomplete="new-password" required></label>
          @break
        @case(7)
          <p class="muted">Mode Standalone. Les clients synchronisent les messages par HTTPS. Le vocal et les services complémentaires sont désactivés dans cette version.</p>
          @break
        @case(8)
          <p class="muted">Les comptes, amis, communautés privées et messages textuels sont fournis par le CMS.</p>
          @break
        @case(9)
          <p class="muted">L’installation va créer les tables et activer le compte fondateur. L’assistant se fermera à la fin de l’opération.</p>
          @break
      @endswitch
      <button class="btn primary">{{ $step === 9 ? 'Installer le CMS' : 'Continuer' }}</button>
    </form>
  </section>
</main>
</body>
</html>
