// Menyalin TinyMCE (self-hosted, tanpa API key/CDN) dari node_modules ke
// public/vendor/tinymce supaya bisa disajikan sebagai berkas statis biasa,
// konsisten dengan arahan CSP (script-src 'self' + 'strict-dynamic').
// Dijalankan otomatis lewat npm "postinstall" setiap `npm install`.
import { cpSync, rmSync, existsSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const root = path.dirname(fileURLToPath(import.meta.url));
const sumber = path.join(root, '..', 'node_modules', 'tinymce');
const tujuan = path.join(root, '..', 'public', 'vendor', 'tinymce');

if (!existsSync(sumber)) {
    console.warn('[copy-tinymce] node_modules/tinymce tidak ditemukan, lewati.');
    process.exit(0);
}

rmSync(tujuan, { recursive: true, force: true });

const disalin = ['tinymce.min.js', 'icons', 'models', 'plugins', 'skins', 'themes', 'license.md'];
for (const nama of disalin) {
    const dari = path.join(sumber, nama);
    if (existsSync(dari)) {
        cpSync(dari, path.join(tujuan, nama), { recursive: true });
    }
}

console.log('[copy-tinymce] TinyMCE disalin ke public/vendor/tinymce.');
