const install = document.querySelector('#altstore-install');
const archive = new URL(install.getAttribute('href'), window.location.origin);
const destination = new URL('altstore://install');
destination.searchParams.set('url', archive.href);
install.href = destination.href;
