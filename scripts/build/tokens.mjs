import { readFile, mkdir, writeFile } from 'node:fs/promises';

const root = new URL('../../', import.meta.url);
const tokens = JSON.parse(await readFile(new URL('packages/design-tokens/tokens.json', root), 'utf8'));
await mkdir(new URL('apps/cms/public/studio/', root), {recursive: true});
await mkdir(new URL('apps/mobile/lib/', root), {recursive: true});
const css = Object.entries(tokens).map(([name, value]) => `  --${name.replace(/[A-Z]/g, c => '-'+c.toLowerCase())}: ${value};`);
await writeFile(new URL('apps/cms/public/studio/tokens.css', root), `:root {\n${css.join('\n')}\n}\n`);
const dart = Object.entries(tokens).map(([name, value]) => `  static const ${name} = Color(0xFF${value.slice(1)});`);
await writeFile(new URL('apps/mobile/lib/tokens.dart', root), `import 'package:flutter/material.dart';\n\nabstract final class AvenziaColors {\n${dart.join('\n')}\n}\n`);
