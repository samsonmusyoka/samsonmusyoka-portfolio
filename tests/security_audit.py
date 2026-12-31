#!/usr/bin/env python3
"""Focused static security audit for the portfolio codebase."""
from pathlib import Path
import re
import sys

root = Path(__file__).resolve().parents[1]
issues = []
php_files = [p for p in root.rglob('*.php') if '.tools' not in p.parts and 'vendor' not in p.parts]

for path in php_files:
    text = path.read_text(encoding='utf-8')
    if re.search(r'echo\s+\$_(?:GET|POST|REQUEST)', text):
        issues.append(f'{path}: direct superglobal output')
    if re.search(r'md5\s*\(', text):
        issues.append(f'{path}: MD5 usage')
    if re.search(r'password\s*=\s*[\'\"][^\'\"]+[\'\"]', text):
        issues.append(f'{path}: possible hardcoded password')

routes = (root / 'config/routes.php').read_text(encoding='utf-8')
for line in routes.splitlines():
    if "['POST'" in line and '/admin/' in line and 'login' not in line and 'CsrfMiddleware::class' not in line:
        issues.append('admin POST route without CSRF: ' + line.strip())

helpers = (root / 'app/helpers.php').read_text(encoding='utf-8')
if 'ENT_QUOTES | ENT_SUBSTITUTE' not in helpers:
    issues.append('global escaping helper is missing secure flags')

schema = (root / 'app/services/SchemaService.php').read_text(encoding='utf-8')
if 'JSON_HEX_TAG' not in schema:
    issues.append('JSON-LD escaping flags missing')

media = (root / 'config/media.php').read_text(encoding='utf-8')
for ext in ['jpg', 'png', 'webp', 'pdf', 'mp4', 'webm']:
    if f"'{ext}'" not in media:
        issues.append(f'media whitelist missing {ext}')

if issues:
    print('Security audit failures:')
    for issue in issues:
        print('-', issue)
    sys.exit(1)
print(f'Security audit passed: {len(php_files)} PHP files, admin CSRF routes, escaping, JSON-LD and upload whitelist checked.')
