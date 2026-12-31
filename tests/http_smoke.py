#!/usr/bin/env python3
"""End-to-end HTTP smoke tests against a running local server and seeded DB."""
import json
import html
import re
import sys
import urllib.error
import urllib.parse
import urllib.request
from http.cookiejar import CookieJar

BASE = sys.argv[1] if len(sys.argv) > 1 else 'http://127.0.0.1:8080'
jar = CookieJar()
opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar))
failures = []
checks = 0


def request(path, data=None, headers=None):
    encoded = None if data is None else urllib.parse.urlencode(data).encode()
    req = urllib.request.Request(BASE + path, data=encoded, headers=headers or {})
    try:
        with opener.open(req, timeout=20) as response:
            return response.status, response.read().decode('utf-8', 'replace'), response.headers
    except urllib.error.HTTPError as error:
        return error.code, error.read().decode('utf-8', 'replace'), error.headers


def check(condition, label):
    global checks
    checks += 1
    print(('PASS ' if condition else 'FAIL ') + label)
    if not condition:
        failures.append(label)


def csrf(html):
    match = re.search(r'name="_token" value="([^"]+)"', html)
    if not match:
        raise RuntimeError('CSRF token not found')
    return match.group(1)


status, home, _ = request('/')
check(status == 200, 'Homepage returns 200')
check('Samson Musyoka' in home and 'Cloud Engineer' in home, 'Homepage is server-rendered with identity copy')
check('/assets/img/brand-logo.png' in home, 'Homepage renders the uploaded brand logo')
check('https://x.com/skmusyoka_' in home, 'Homepage renders the correct X profile')
check('<link rel="canonical"' in home and 'property="og:title"' in home and 'name="twitter:card"' in home, 'Homepage includes canonical and social metadata')
check('application/ld+json' in home, 'Homepage includes JSON-LD')
graphs = re.findall(r'<script type="application/ld\+json">(.*?)</script>', home, re.S)
check(bool(graphs), 'Homepage JSON-LD script is present')
if graphs:
    graph = json.loads(graphs[0])
    types = {node.get('@type') for node in graph.get('@graph', [])}
    check({'Person', 'ProfessionalService', 'WebSite', 'FAQPage'}.issubset(types), 'Homepage graph has required connected nodes')
    organization = next((node for node in graph['@graph'] if node.get('@type') == 'ProfessionalService'), {})
    person = next((node for node in graph['@graph'] if node.get('@type') == 'Person'), {})
    check(str(organization.get('logo', '')).endswith('/assets/img/brand-logo.png'), 'Schema uses the uploaded brand logo')
    check('https://x.com/skmusyoka_' in person.get('sameAs', []), 'Schema uses the correct X profile')

for path, needle in [('/services/cloud-engineering', 'Cloud Engineering'), ('/projects/multi-cloud-landing-zone', 'Multi-Cloud Landing Zone'), ('/blog/zero-touch-onboarding', 'Zero-Touch Employee Onboarding'), ('/case-studies/fintech-cloud-cost-optimisation', 'Nairobi Fintech')]:
    status, body, _ = request(path)
    check(status == 200 and needle in body, f'{path} renders complete content')

status, body, _ = request('/sitemap.xml')
check(status == 200 and '/projects/multi-cloud-landing-zone' in body and '/blog/zero-touch-onboarding' in body, 'Dynamic sitemap includes projects and posts')
status, body, _ = request('/robots.txt')
check(status == 200 and 'Disallow: /admin' in body and 'Sitemap:' in body, 'robots.txt blocks admin and links sitemap')
status, body, _ = request('/definitely-missing')
check(status == 404 and '404 — Page not found' in body, 'Unknown page returns helpful HTTP 404')

status, contact, _ = request('/contact')
token = csrf(contact)
status, _, _ = request('/contact', {
    '_token': token, 'name': 'HTTP Smoke Test', 'email': 'smoke@example.com',
    'phone': '', 'company': 'Test Company', 'service_interest': 'Cloud Engineering',
    'message': 'This is an automated end-to-end contact form validation message.', 'website': '',
})
check(status in (200, 301, 302, 303, 307, 308), 'Contact form accepts valid CSRF and redirects after submission')

status, login, _ = request('/admin/login')
token = csrf(login)
status, _, headers = request('/admin/login', {'_token': token, 'email': 'admin@samsonmusyoka.dev', 'password': 'ChangeMe!2026'})
check(status in (200, 301, 302, 303, 307, 308), 'Seeded admin can log in')
status, dashboard, _ = request('/admin')
check(status == 200 and 'Dashboard' in dashboard, 'Authenticated admin dashboard renders')

status, editor, _ = request('/admin/homepage')
check(status == 200 and 'Homepage Editor' in editor, 'Homepage editor renders for authenticated admin')
token = csrf(editor)
availability_match = re.search(r'id="hero-availability"[^>]*value="([^"]*)"', editor)
original_availability = html.unescape(availability_match.group(1)) if availability_match else 'Available for select projects'
status, _, _ = request('/admin/homepage', {
    '_token': token,
    'content[brand][name]': 'Samson Musyoka',
    'content[hero][availability]': 'HTTP Smoke Availability',
    'content[hero][heading_before]': 'I design, automate and secure',
})
check(status in (200, 301, 302, 303, 307, 308), 'Admin can save homepage content')
status, updated_home, _ = request('/')
check('HTTP Smoke Availability' in updated_home, 'Homepage displays saved admin content')
status, editor, _ = request('/admin/homepage')
token = csrf(editor)
request('/admin/homepage', {
    '_token': token,
    'content[brand][name]': 'Samson Musyoka',
    'content[hero][availability]': original_availability,
    'content[hero][heading_before]': 'I design, automate and secure',
})

status, new_project, _ = request('/admin/projects/new')
token = csrf(new_project)
status, _, _ = request('/admin/projects', {
    '_token': token, 'title': 'HTTP Smoke Project', 'slug': 'http-smoke-project', 'client': 'Test Client',
    'year': '2026', 'category': 'Cloud', 'service_slug': 'cloud-engineering',
    'summary': 'A project created by the automated HTTP smoke suite.', 'body': '## Challenge\n\nTest body.',
    'tech_stack': '["PHP","MySQL"]', 'metrics': '{"uptime":"99.9%"}', 'live_url': '', 'repo_url': '',
    'is_featured': '1', 'is_published': '1', 'published_at': '2026-12-31T12:00',
    'meta_title': 'HTTP Smoke Project | Samson Musyoka', 'meta_description': 'Automated project publishing validation.',
})
check(status in (200, 301, 302, 303, 307, 308), 'Admin can create and publish a project')
status, project, _ = request('/projects/http-smoke-project')
check(status == 200 and 'HTTP Smoke Project' in project, 'New project appears publicly')
status, sitemap, _ = request('/sitemap.xml')
check('/projects/http-smoke-project' in sitemap, 'New project appears in sitemap after cache purge')

print(f'\n{checks} checks, {len(failures)} failures.')
sys.exit(1 if failures else 0)
