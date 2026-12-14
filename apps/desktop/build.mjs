import { cp, mkdir, readFile, writeFile } from 'node:fs/promises';

const file = path => new URL(path, import.meta.url);
await mkdir(file('dist'), {recursive: true});
const shell = await readFile(file('../cms/resources/views/studio.blade.php'), 'utf8');
await writeFile(file('dist/index.html'), shell
  .replace('<meta name="csrf-token" content="{{ csrf_token() }}">', '')
  .replace('<link rel="manifest" href="./studio/manifest.webmanifest">', ''));
await cp(file('../cms/public/studio/'), file('dist/studio/'), {recursive: true});
