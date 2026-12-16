// Os arquivos distribuídos em public/lib permitem abrir a UI sem Node ou CDN.
import { mkdir, copyFile } from 'node:fs/promises';
const files = {
    'bootstrap/dist/css/bootstrap.min.css': 'bootstrap.min.css',
    'bootstrap/dist/js/bootstrap.bundle.min.js': 'bootstrap.bundle.min.js',
    'bootstrap-icons/font/bootstrap-icons.min.css': 'icons.css',
    'bootstrap-icons/font/fonts/bootstrap-icons.woff2': 'fonts/bootstrap-icons.woff2',
    'bootstrap-icons/font/fonts/bootstrap-icons.woff': 'fonts/bootstrap-icons.woff',
    '@fontsource-variable/manrope/files/manrope-latin-wght-normal.woff2': 'fonts/manrope.woff2',
    'chart.js/dist/chart.umd.min.js': 'chart.js',
    'bootstrap/LICENSE':'licenses/bootstrap.txt', 'bootstrap-icons/LICENSE':'licenses/icons.txt',
    'chart.js/LICENSE.md':'licenses/chart.txt', '@fontsource-variable/manrope/LICENSE':'licenses/manrope.txt',
};
for (const dir of ['fonts','licenses']) await mkdir('public/lib/'+dir,{recursive:true});
for (const [source, dest] of Object.entries(files)) await copyFile('node_modules/'+source, 'public/lib/'+dest);
for (const file of ['app.js', 'app.css']) {
    const type = file.split('.')[1];
    await copyFile('resources/'+type+'/'+file,'public/'+file);
}
