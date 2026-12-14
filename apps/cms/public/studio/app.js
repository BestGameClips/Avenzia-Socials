import {api, connect, currentOrigin, desktop, signIn, signOut, useToken} from './api.js';

const root = document.querySelector('#root');
const dialog = document.querySelector('#dialog');
const toast = document.querySelector('#toast');
const s = {
  instance: null, me: null, page: 'home', conversation: null, conversations: [], communities: [],
  friends: [], messages: new Map(), drafts: new Map(), pending: new Map(), cursor: 0,
  before: null, generation: 0, failedPolls: 0, timer: null, menu: false,
};
const glyphs = {
  home: '<path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 21v-7h6v7"/>',
  people: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m20 0v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/><circle cx="9" cy="7" r="4"/>',
  layers: '<path d="m12 2 10 5-10 5L2 7zm10 10-10 5-10-5m20 5-10 5-10-5"/>',
  gear: '<circle cx="12" cy="12" r="3"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/><circle cx="12" cy="12" r="7"/>',
  plus: '<path d="M12 5v14M5 12h14"/>',
  hash: '<path d="M5 9h15M4 15h15M11 4 7 20m10-16-4 16"/>',
  close: '<path d="m6 6 12 12M18 6 6 18"/>',
  menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
  send: '<path d="m22 2-7 20-4-9-9-4 20-7ZM22 2 11 13"/>',
  shield: '<path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/><path d="m9 12 2 2 4-4"/>',
};
const icon = name => `<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${glyphs[name]}</svg>`;
const e = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
const avatar = name => `<span class="avatar" aria-hidden="true">${e([...String(name || 'A')].slice(0, 2).join('').toUpperCase())}</span>`;
const brand = `<span class="brand"><img src="./studio/mark.svg" alt=""><span>Avenzia Socials</span></span>`;
const art = `<div class="orbits" aria-hidden="true"><span></span><span></span><span></span><span></span><span></span><b>A</b><i></i><i></i><i></i></div>`;
const themes = {dark: 'Sombre', light: 'Clair', amoled: 'AMOLED', system: 'Automatique', glass: 'Glass'};
const items = {home: ['Accueil','home'], friends: ['Amis','people'], communities: ['Communautés','layers'], settings: ['Profil et préférences','gear'], panel: ['Panel fondateur','shield']};
const time = new Intl.DateTimeFormat('fr', {dateStyle: 'medium', timeStyle: 'short'});

function notice(message) {
  toast.textContent = message;
  toast.hidden = false;
  clearTimeout(notice.timer);
  notice.timer = setTimeout(() => { toast.hidden = true; }, 4200);
}

function showError(error, element) {
  const message = error.message || String(error);
  if (element) element.textContent = message;
  else notice(message);
}

function bindForm(container, action) {
  const form = container.querySelector('form');
  form.addEventListener('submit', async event => {
    event.preventDefault();
    const submit = form.querySelector('button[type=submit], button:not([type])');
    const errorBox = container.querySelector('.error');
    if (errorBox) errorBox.textContent = '';
    if (submit) submit.disabled = true;
    try {
      await action(Object.fromEntries(new FormData(form)), form);
    } catch (error) {
      showError(error, errorBox);
    } finally {
      if (submit) submit.disabled = false;
    }
  });
}

function authentication(mode = 'login', error = '') {
  document.documentElement.dataset.theme = 'dark';
  const registration = mode === 'register';
  const selection = mode === 'instance';
  const fields = selection
    ? `<label>Adresse de l’instance <input name="instance" type="url" required placeholder="https://socials.example.com" value="${e(currentOrigin())}"></label>`
    : `${registration ? '<label>Nom affiché <input name="name" autocomplete="name" required maxlength="64"></label><label>Pseudo <input name="username" autocomplete="username" required minlength="3" maxlength="32" pattern="[A-Za-z0-9_\\-]+"></label>' : ''}
      <label>Adresse e-mail <input name="email" type="email" autocomplete="email" required maxlength="254" placeholder="vous@exemple.fr"></label>
      <label>Mot de passe <input name="password" type="password" autocomplete="${registration ? 'new-password' : 'current-password'}" ${registration ? 'minlength="12"' : ''} maxlength="128" required></label>`;
  root.innerHTML = `<div class="auth">
    <section class="auth-art">${brand}${art}<div class="auth-copy"><h1>Connect.<br>Create. Together.</h1><p>Un espace pour vos amis, vos conversations et vos communautés.</p></div></section>
    <section class="auth-pane">
      <div class="stack"><p class="small muted">${e(s.instance?.name ?? 'Avenzia Socials')}</p>
      <h2>${selection ? 'Choisir une instance' : registration ? 'Créer un compte' : 'Bon retour !'}</h2>
      <p class="muted">${selection ? 'Saisissez l’adresse HTTPS de votre CMS Avenzia.' : registration ? 'Choisissez votre identifiant Avenzia.' : 'Connectez-vous pour retrouver votre espace.'}</p></div>
      <form>${fields}<p class="error" role="alert">${e(error)}</p><button class="btn primary">${selection ? 'Continuer' : registration ? 'Créer mon compte' : 'Se connecter'}</button></form>
      ${selection ? '' : registration ? '<p class="small muted">Déjà membre ? <button class="link" data-auth="login">Se connecter</button></p>' :
        s.instance?.registration_enabled ? '<p class="small muted">Nouveau sur Avenzia ? <button class="link" data-auth="register">Créer un compte</button></p>' : ''}
      ${desktop && !selection ? '<button class="link small" data-auth="instance">Changer d’instance</button>' : ''}
      <p class="small muted">${e(s.instance?.instance_version || '')}</p>
    </section>
  </div>`;
  root.querySelectorAll('[data-auth]').forEach(button => button.onclick = () => authentication(button.dataset.auth));
  bindForm(root, async data => {
    if (selection) {
      s.instance = await connect(data.instance.trim());
      authentication();
      return;
    }
    const result = await signIn(mode, data);
    useToken(result.token);
    await signedIn(result.user);
  });
}

async function list(path) {
  const first = await api(path);
  return first.data;
}

async function refreshLists() {
  const viewer = s.me?.id;
  const [conversations, communities, friends] = await Promise.all([
    list('/conversations'), list('/communities'), list('/friends'),
  ]);
  if (s.me?.id !== viewer) return;
  Object.assign(s, {conversations, communities, friends});
}

async function signedIn(user) {
  s.me = user;
  document.documentElement.dataset.theme = user.theme;
  render();
  try {
    await refreshLists();
    if (s.page === 'home') render();
  } catch (error) {
    showError(error);
  }
  schedule();
}

function navigation(page, symbol) {
  const [title] = items[page];
  return `<button class="btn ghost icon-btn" data-page="${page}" ${s.page === page ? 'aria-current="page"' : ''} aria-label="${title}" title="${title}">${icon(symbol)}</button>`;
}

function conversations(rows) {
  return rows.map(row => `<button data-chat="${row.id}" class="${s.conversation?.id === row.id ? 'active' : ''}">${row.peer ? avatar(row.name) : icon('hash')}${e(row.name)}</button>`).join('');
}

function sidebar() {
  const direct = s.conversations.filter(row => !row.community_id);
  return `<aside class="sidebar"><div class="side-head"><h2>${e(s.instance?.name ?? 'Avenzia Socials')}</h2><p class="muted">Espace personnel</p></div>
    <div class="side-scroll"><div class="side-heading">Messages privés<button class="btn ghost icon-btn" data-page="friends" aria-label="Ouvrir les amis" title="Ouvrir les amis">${icon('plus')}</button></div>
    <div class="side-list">${conversations(direct) || '<p class="small muted">Aucune conversation.</p>'}</div>
    ${s.communities.map(community => `<div class="side-heading">${e(community.name)}</div><div class="side-list">${conversations(s.conversations.filter(row => row.community_id === community.id))}</div>`).join('')}</div>
    <div class="userbar">${avatar(s.me.name)}<div><strong>${e(s.me.name)}</strong><span class="muted">@${e(s.me.username)}</span></div>
    <button class="btn ghost icon-btn" data-page="settings" title="Profil" aria-label="Profil">${icon('gear')}</button></div></aside>`;
}

function home() {
  return `<div class="wrap"><section class="welcome">${art}<h2>Bienvenue, ${e(s.me.name)}.</h2><p>Retrouvez vos conversations et vos communautés.</p></section>
    <div class="section-head"><h2>Messages privés</h2><button class="btn primary" data-page="friends">${icon('plus')} Ajouter un ami</button></div>
    <div class="grid">${s.conversations.filter(row => row.peer).map(row => `<article class="card row">${avatar(row.name)}<div><h3>${e(row.name)}</h3><p class="muted">@${e(row.peer.username)}</p></div><div class="spacer"></div><button class="btn" data-chat="${row.id}">Ouvrir</button></article>`).join('') || '<article class="card"><h3>Aucun message privé</h3><p class="muted">Ajoutez un ami pour commencer une conversation.</p></article>'}</div></div>`;
}

function friends() {
  return `<div class="wrap"><div class="section-head"><h2>Amis et invitations</h2><button class="btn primary" data-action="friend">Ajouter un ami</button></div>
  <div class="stack">${s.friends.map(({user, state}) => `<article class="card row">${avatar(user.name)}<div><h3>${e(user.name)}</h3><p class="muted">@${e(user.username)} · ${({accepted:'Ami', incoming:'Demande reçue', outgoing:'Demande envoyée'})[state]}</p></div><div class="spacer"></div>
  ${state === 'accepted' ? `<button class="btn primary" data-direct="${user.id}">Écrire</button>` : ''}
  ${state === 'incoming' ? `<button class="btn primary" data-accept="${user.id}">Accepter</button>` : ''}
  <button class="btn" data-remove="${user.id}">${state === 'accepted' ? 'Retirer' : state === 'incoming' ? 'Refuser' : 'Annuler'}</button>
  <button class="btn danger" data-block="${user.id}">Bloquer</button></article>`).join('') || '<article class="card"><p class="muted">Aucune amitié ni demande en attente.</p></article>'}</div>
  <p style="margin-top:16px"><button class="link small" data-action="blocks">Voir les comptes bloqués</button></p></div>`;
}

function communities() {
  return `<div class="wrap"><div class="section-head"><h2>Mes communautés</h2><div class="row"><button class="btn" data-action="join">Rejoindre</button><button class="btn primary" data-action="community">Créer</button></div></div>
    <div class="grid">${s.communities.map(community => `<article class="card stack"><div class="row">${avatar(community.name)}<h3>${e(community.name)}</h3></div><p class="muted">${e(community.description)}</p><div class="side-list">${conversations(s.conversations.filter(row => row.community_id === community.id))}</div>${community.owner_id === s.me.id ? `<div class="row"><button class="btn" data-invite="${community.id}">Inviter</button><button class="btn" data-channel="${community.id}">Créer un salon</button></div>` : ''}</article>`).join('') || '<article class="card"><p class="muted">Créez un espace privé ou rejoignez une communauté avec un code d’invitation.</p></article>'}</div></div>`;
}

function settings() {
  return `<div class="wrap"><div class="section-head"><h2>Mon compte</h2></div><div class="card profile stack">
    <div class="row">${avatar(s.me.name)}<div><h3>${e(s.me.name)}</h3><p class="muted">@${e(s.me.username)} · ${e(s.me.email)}</p></div></div>
    <form id="profile-form">
      <label>Nom affiché <input name="name" required maxlength="64" value="${e(s.me.name)}"></label>
      <label>Biographie <textarea name="bio" maxlength="320" rows="3">${e(s.me.bio)}</textarea></label>
      <label>Thème <select name="theme">${Object.entries(themes).map(([key,title]) => `<option value="${key}" ${key === s.me.theme ? 'selected' : ''}>${title}</option>`).join('')}</select></label>
      <p class="error" role="alert"></p><button class="btn primary">Enregistrer</button>
    </form>
    <div class="row"><button class="btn" data-action="versions">Versions</button><button class="btn danger" data-action="logout">Se déconnecter</button></div>
  </div></div>`;
}

function chat() {
  return `<section class="chat"><div class="timeline" tabindex="0" aria-label="Historique"></div><div class="composer"><form>
    <textarea name="body" rows="1" maxlength="4000" required aria-label="Écrire un message" placeholder="Écrire un message…">${e(s.drafts.get(s.conversation.id))}</textarea>
    <button class="btn primary icon-btn" type="submit" title="Envoyer" aria-label="Envoyer">${icon('send')}</button>
    </form><p class="error" role="alert"></p></div></section>`;
}

function render() {
  if (!s.me) return;
  const heading = s.page === 'chat' ? s.conversation?.name : items[s.page][0];
  const views = {home, friends, communities, settings, panel: () => '<div class="wrap stack" id="panel" aria-busy="true"><p class="muted">Chargement du panel…</p></div>'};
  root.innerHTML = `<div class="layout ${s.menu ? 'show-menu' : ''}">
    <nav class="rail" aria-label="Navigation principale"><span class="brand"><img alt="Avenzia Socials" src="./studio/mark.svg"></span>
    ${navigation('home','home')}${navigation('friends','people')}${navigation('communities','layers')}${s.me.founder ? navigation('panel','shield') : ''}
    <div class="spacer"></div>${navigation('settings','gear')}</nav>
    ${sidebar()}<section class="main"><header class="topbar"><div class="row"><button class="btn ghost icon-btn mobile-only" data-action="menu" aria-label="Afficher les conversations" aria-expanded="${s.menu}">${icon('menu')}</button><h1>${e(heading)}</h1></div>
    <span class="connection ${s.failedPolls ? 'offline' : ''}">${s.failedPolls ? 'Connexion interrompue' : 'Connecté'}</span></header>
    ${s.page === 'chat' ? chat() : `<div class="content">${views[s.page]()}</div>`}</section></div>`;
  if (s.page === 'settings') bindForm(root, async data => {
    s.me = await api('/users/me', 'PATCH', data);
    document.documentElement.dataset.theme = s.me.theme;
    render();
    notice('Profil enregistré.');
  });
  if (s.page === 'chat') bindChat();
  if (s.page === 'panel') loadPanel();
}

async function loadPanel() {
  const panel = root.querySelector('#panel');
  try {
    const data = await api('/panel');
    panel.innerHTML = `<div class="section-head"><h2>Vue d’ensemble</h2></div><div class="grid">${[
      ['Comptes', data.accounts], ['Communautés', data.communities], ['Messages', data.messages], ['Version CMS', data.version],
    ].map(([label, value]) => `<article class="card"><h3>${label}</h3><p class="muted">${e(value)}</p></article>`).join('')}</div>`;
  } catch (error) {
    panel.textContent = error.message;
  } finally {
    panel.removeAttribute('aria-busy');
  }
}

function showMessages(keepPosition = false) {
  const timeline = root.querySelector('.timeline');
  if (!timeline) return;
  const prev = timeline.scrollHeight;
  const top = timeline.scrollTop;
  const bottom = prev - top - timeline.clientHeight < 70;
  const ordered = [...s.messages.values()].sort((first, second) => first.id - second.id).filter(message => !message.deleted);
  timeline.innerHTML = `${s.before ? '<button class="btn" data-action="older">Afficher les messages précédents</button>' : ''}
  ${ordered.map(message => `<article class="message">${avatar(message.author.name)}<div><h3>${e(message.author.name)} <time datetime="${e(message.created_at)}">${time.format(new Date(message.created_at))}</time></h3>
  <p>${e(message.body)}</p>${message.author.id === s.me.id ? `<div class="message-actions"><button class="link" data-edit="${message.id}">Modifier</button><button class="link" data-delete="${message.id}">Supprimer</button></div>` : ''}</div></article>`).join('') ||
  '<p class="muted">Aucun message à afficher. Lancez la conversation.</p>'}`;
  if (keepPosition) timeline.scrollTop = timeline.scrollHeight - prev + top;
  else timeline.scrollTop = bottom ? timeline.scrollHeight : top;
}

function mergeMessages(messages) {
  for (const message of messages) {
    if ((s.messages.get(message.id)?.revision ?? 0) <= message.revision) s.messages.set(message.id, message);
  }
}

function bindChat() {
  const composer = root.querySelector('.composer');
  const input = composer.querySelector('textarea');
  const id = s.conversation.id;
  input.oninput = () => s.drafts.set(id, input.value);
  input.onkeydown = event => {
    if (event.key === 'Enter' && !event.shiftKey && !event.isComposing) {
      event.preventDefault();
      if (!composer.querySelector('button').disabled) input.form.requestSubmit();
    }
  };
  bindForm(composer, async ({body}) => {
    const text = body.trim();
    if (!text) return;
    let pending = s.pending.get(id);
    if (!pending || pending.body !== text) {
      pending = {body: text, client_id: crypto.randomUUID()};
      s.pending.set(id, pending);
    }
    const message = await api(`/conversations/${id}/messages`, 'POST', pending);
    s.pending.delete(id);
    if (s.drafts.get(id)?.trim() === text) s.drafts.delete(id);
    if (s.conversation?.id !== id) return;
    if (input.value.trim() === text) input.value = '';
    mergeMessages([message]);
    showMessages();
    const timeline = root.querySelector('.timeline');
    timeline.scrollTop = timeline.scrollHeight;
  });
  showMessages();
}

async function openChat(row) {
  if (!row) return;
  s.generation++;
  const generation = s.generation;
  Object.assign(s, {page: 'chat', conversation: row, messages: new Map(), cursor: 0, before: null, menu: false});
  render();
  const data = await api(`/conversations/${row.id}/messages`);
  if (generation !== s.generation) return;
  mergeMessages(data.data);
  s.cursor = data.cursor;
  s.before = data.before;
  showMessages();
  const timeline = root.querySelector('.timeline');
  timeline.scrollTop = timeline.scrollHeight;
  schedule();
}

function openDialog(title, body, action, label = 'Continuer') {
  dialog.innerHTML = `<div class="section-head"><h2>${e(title)}</h2><button class="btn ghost icon-btn" data-close aria-label="Fermer">${icon('close')}</button></div>
    ${action ? `<form>${body}<p class="error" role="alert"></p><button class="btn primary">${e(label)}</button></form>` : body}`;
  if (!dialog.open) dialog.showModal();
  dialog.querySelector('[data-close]').onclick = () => dialog.close();
  if (action) bindForm(dialog, async data => {
    await action(data);
    dialog.close();
  });
}

async function refresh() {
  await refreshLists();
  if (s.page !== 'chat') render();
}

async function action(button) {
  const d = button.dataset;
  if (d.page) {
    ++s.generation;
    Object.assign(s, {page: d.page, conversation: null, menu: false});
    render();
    schedule();
    if (d.page === 'friends' || d.page === 'communities') await refresh();
  } else if (d.chat) {
    await openChat(s.conversations.find(row => row.id === Number(d.chat)));
  } else if (d.direct) {
    const row = await api('/conversations', 'POST', {user_id: Number(d.direct)});
    await refreshLists();
    await openChat(row);
  } else if (d.accept || d.remove || d.block) {
    if (d.block) {
      openDialog('Bloquer ce compte ?', '<p class="muted">La relation d’amitié sera supprimée et les messages privés seront bloqués.</p>', async () => {
        await api('/blocks/' + d.block, 'PUT');
        await refresh();
      }, 'Bloquer');
    } else {
      await api('/friends/' + (d.accept || d.remove), d.accept ? 'PATCH' : 'DELETE');
      await refresh();
    }
  } else if (d.invite) {
    const result = await api(`/communities/${d.invite}/invites`, 'POST');
    openDialog('Code d’invitation', `<div class="stack"><p class="muted">Expire le ${time.format(new Date(result.expires_at))}.</p><code class="secret">${e(result.code)}</code></div>`);
  } else if (d.channel) {
    openDialog('Créer un salon', '<label>Nom <input name="name" required maxlength="64"></label>', async data => {
      await api(`/communities/${d.channel}/channels`, 'POST', data);
      await refresh();
    }, 'Créer');
  } else if (d.edit || d.delete) {
    const message = s.messages.get(Number(d.edit || d.delete));
    const conversation = s.conversation.id;
    openDialog(d.edit ? 'Modifier le message' : 'Supprimer le message ?', d.edit
      ? `<label>Message <textarea name="body" required maxlength="4000" rows="4">${e(message.body)}</textarea></label>`
      : '<p class="muted">Le texte sera effacé pour tous les membres de la conversation.</p>', async data => {
      const updated = await api(`/conversations/${conversation}/messages/${message.id}`, d.edit ? 'PATCH' : 'DELETE',
        d.edit ? {...data, revision:message.revision} : undefined);
      if (s.conversation?.id === conversation) {
        mergeMessages([updated]);
        showMessages();
      }
    }, d.edit ? 'Enregistrer' : 'Supprimer');
  } else if (d.action === 'menu') {
    s.menu = !s.menu;
    root.querySelector('.layout').classList.toggle('show-menu', s.menu);
    button.setAttribute('aria-expanded', s.menu);
  } else if (d.action === 'friend') {
    openDialog('Ajouter un ami', '<label>Pseudo exact <input name="username" required maxlength="32" placeholder="exemple"></label>', async data => {
      await api('/friends', 'POST', data);
      await refresh();
      notice('Demande enregistrée.');
    }, 'Envoyer la demande');
  } else if (d.action === 'blocks') {
    const rows = await list('/blocks');
    openDialog('Comptes bloqués', rows.map(user => `<div class="row"><span>@${e(user.username)}</span><div class="spacer"></div><button class="btn" data-unblock="${user.id}">Débloquer</button></div>`).join('') || '<p class="muted">Aucun compte bloqué.</p>');
    dialog.querySelectorAll('[data-unblock]').forEach(control => control.onclick = async () => {
      try {
        await api('/blocks/' + control.dataset.unblock, 'DELETE');
        control.parentElement.remove();
        notice('Compte débloqué.');
      } catch (error) { showError(error); }
    });
  } else if (d.action === 'community' || d.action === 'join') {
    const join = d.action === 'join';
    openDialog(join ? 'Rejoindre une communauté' : 'Créer une communauté',
      join ? '<label>Code d’invitation <input name="code" required minlength="32" maxlength="32"></label>'
           : '<label>Nom <input name="name" required maxlength="64"></label><label>Description <textarea name="description" rows="3" maxlength="320"></textarea></label>', async data => {
      await api(join ? '/invites/join' : '/communities', 'POST', data);
      await refresh();
    }, join ? 'Rejoindre' : 'Créer');
  } else if (d.action === 'older') {
    const generation = s.generation;
    const data = await api(`/conversations/${s.conversation.id}/messages?before=${s.before}`);
    if (generation !== s.generation) return;
    s.before = data.before;
    mergeMessages(data.data);
    showMessages(true);
  } else if (d.action === 'versions') {
    const data = await api('/apps/versions');
    openDialog('Versions', `<p class="muted">CMS ${e(data.current_instance)}.</p><p class="muted">Aucune version cliente publiée sur cette instance.</p>`);
  } else if (d.action === 'logout') {
    await signOut();
    if (!desktop) {
      location.reload();
      return;
    }
    useToken();
    clearTimeout(s.timer);
    Object.assign(s, {me:null, conversation:null, page:'home', conversations:[], friends:[], communities:[], generation:s.generation + 1});
    s.drafts.clear();
    s.pending.clear();
    s.messages.clear();
    authentication();
  }
}

root.addEventListener('click', event => {
  const button = event.target.closest('button');
  if (!s.me || !button || !Object.keys(button.dataset).length) return;
  button.disabled = true;
  action(button).catch(error => showError(error)).finally(() => { button.disabled = false; });
});

function status() {
  const indicator = root.querySelector('.connection');
  if (indicator) {
    indicator.classList.toggle('offline', Boolean(s.failedPolls));
    indicator.textContent = s.failedPolls ? 'Connexion interrompue' : 'Connecté';
  }
}

function schedule(delay) {
  clearTimeout(s.timer);
  if (!s.me || document.hidden) return;
  const interval = s.conversation ? 4000 : 20000;
  const backoff = s.failedPolls ? Math.min(60000, interval * 2 ** s.failedPolls) + Math.random() * 900 : interval;
  s.timer = setTimeout(poll, delay ?? backoff);
}
async function poll() {
  const generation = s.generation;
  let delay;
  try {
    if (s.conversation) {
      const data = await api(`/conversations/${s.conversation.id}/sync?cursor=${s.cursor}`);
      if (generation !== s.generation) return;
      s.cursor = data.cursor;
      if (data.data.length) {
        mergeMessages(data.data);
        showMessages();
      }
      if (data.has_more) delay = 100;
    } else {
      await refreshLists();
      if (generation !== s.generation) return;
      if (s.page === 'home' || s.page === 'friends' || s.page === 'communities') render();
    }
    s.failedPolls = 0;
  } catch (error) {
    if (generation !== s.generation) return;
    if (error.status === 401) {
      if (!desktop) return location.reload();
      useToken();
      s.me = null;
      s.drafts.clear();
      s.pending.clear();
      return authentication();
    }
    if (s.conversation && [403, 404].includes(error.status)) {
      s.conversations = s.conversations.filter(row => row.id !== s.conversation.id);
      Object.assign(s, {conversation:null, page:'home'});
      render();
      notice('Cette conversation est indisponible.');
    }
    s.failedPolls = Math.min(5, s.failedPolls + 1);
  }
  status();
  schedule(delay);
}

document.addEventListener('visibilitychange', () => schedule(document.hidden ? undefined : 100));
if (desktop) {
  authentication('instance');
} else {
  try {
    s.instance = await connect();
    try { await signedIn(await api('/users/me')); }
    catch (error) { authentication('login', error.status === 401 ? '' : error.message); }
  } catch (error) {
    authentication('login', error.message || String(error));
  }
}
if (!desktop && 'serviceWorker' in navigator) {
  navigator.serviceWorker.register('/sw.js').catch(() => {
    // The Web client still works in browsers that disable service workers.
  });
}
