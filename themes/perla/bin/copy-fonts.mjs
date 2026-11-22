// Copies the self-hosted font files from @fontsource into assets/fonts (GDPR: no Google requests).
import { copyFileSync, mkdirSync } from 'node:fs';
import { dirname, join } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const out = join(root, 'assets/fonts');
mkdirSync(out, { recursive: true });
const files = [
	['cormorant-garamond', 'cormorant-garamond-latin-400-normal.woff2'],
	['cormorant-garamond', 'cormorant-garamond-latin-500-normal.woff2'],
	['cormorant-garamond', 'cormorant-garamond-latin-600-normal.woff2'],
	['cormorant-garamond', 'cormorant-garamond-latin-400-italic.woff2'],
	['jost', 'jost-latin-300-normal.woff2'],
	['jost', 'jost-latin-400-normal.woff2'],
	['jost', 'jost-latin-500-normal.woff2'],
	['jost', 'jost-latin-600-normal.woff2'],
];
for (const [pkg, file] of files) {
	copyFileSync(join(root, 'node_modules/@fontsource', pkg, 'files', file), join(out, file));
}
console.log(`Copied ${files.length} font files to assets/fonts`);
