import fs from 'fs';
import path from 'path';

const targetDir = './resources/js/Pages';
const output = new Set();

function walk(dir) {
    for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
        const full = path.join(dir, entry.name);
        if (entry.isDirectory()) walk(full);
        else if (entry.name.endsWith('.vue')) extractFromVue(full);
    }
}

function extractFromVue(filePath) {
    const content = fs.readFileSync(filePath, 'utf8');
    const templateMatch = content.match(/<template[^>]*>([\s\S]*?)<\/template>/i);
    if (!templateMatch) return;

    const template = templateMatch[1];

    // 1. Plain text between HTML tags: >Some Text<
    for (const m of template.matchAll(/>\s*([^<>{}\n][^<>{}]*?)\s*</g)) {
        const text = m[1].trim();
        if (text.length > 1 && /[A-Za-z]/.test(text) && !text.startsWith('&')) {
            output.add(text);
        }
    }

    // 2. Common UI attributes: placeholder="...", title="...", label="...", aria-label="..."
    for (const m of template.matchAll(/\b(?:placeholder|title|label|aria-label)="([^"{}]+)"/g)) {
        const text = m[1].trim();
        if (text.length > 1 && /[A-Za-z]/.test(text)) {
            output.add(text);
        }
    }
}

walk(targetDir);

const json = {};
for (const str of [...output].sort()) {
    json[str] = str;
}

fs.writeFileSync('extracted-en.json', JSON.stringify(json, null, 4), 'utf8');
console.log(`Extracted ${output.size} unique strings to extracted-en.json`);