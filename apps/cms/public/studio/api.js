const native = window.__TAURI__?.core;
const csrfMeta = document.querySelector('meta[name=csrf-token]');
let csrf = csrfMeta?.content;
let origin = '';
let token = '';

export const desktop = Boolean(native);
export function useToken(value = '') {
  token = value;
}
export async function connect(instance) {
  origin = instance;
  if (desktop) {
    await native.invoke('connect_instance', {instance});
  }
  return request('/.well-known/avenzia-socials');
}

export async function request(path, method = 'GET', body) {
  let response;
  if (desktop) {
    response = await native.invoke('api_request', {method, path, body: body ?? null, token: token || null});
  } else {
    const reply = await fetch(path, {
      method,
      credentials: 'same-origin',
      headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf},
      body: body === undefined ? undefined : JSON.stringify(body),
    });
    response = {status: reply.status, data: reply.status === 204 ? null : await reply.json()};
  }
  if (response.status < 200 || response.status >= 300) {
    const validation = Object.values(response.data?.errors ?? {}).flat();
    const error = new Error(validation[0] ?? response.data?.message ?? 'Le serveur n’a pas traité la demande.');
    error.status = response.status;
    throw error;
  }
  if (response.data?.csrf) csrf = response.data.csrf;
  return response.data;
}

export const api = (path, method, body) => request('/api/v1' + path, method, body);
export const signIn = (mode, body) => desktop
  ? api('/auth/' + mode, 'POST', {...body, device: 'Avenzia Windows'})
  : request('/session/' + mode, 'POST', body);
export const signOut = () => desktop ? api('/auth/logout', 'POST') : request('/session/logout', 'POST');
export const currentOrigin = () => origin;
