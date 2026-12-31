#!/usr/bin/env python3
"""Generate the bundled, replaceable one-page CV PDF."""
from pathlib import Path
from reportlab.lib.pagesizes import A4
from reportlab.pdfgen import canvas
from reportlab.lib.colors import HexColor
from reportlab.lib.utils import simpleSplit

OUT = Path(__file__).resolve().parents[1] / "public/assets/docs/Samson-Musyoka-CV.pdf"
OUT.parent.mkdir(parents=True, exist_ok=True)
c = canvas.Canvas(str(OUT), pagesize=A4)
W, H = A4
navy, cyan, muted = HexColor("#07111f"), HexColor("#007ea7"), HexColor("#52657a")
c.setFillColor(navy); c.rect(0, H-150, W, 150, fill=1, stroke=0)
c.setFillColor(HexColor("#39d9ff")); c.setFont("Helvetica-Bold", 26); c.drawString(42, H-62, "Samson Musyoka")
c.setFillColor(HexColor("#ffffff")); c.setFont("Helvetica", 11); c.drawString(42, H-86, "Cloud Engineer, Automation Expert & ICT Consultant")
c.setFillColor(HexColor("#b9cadb")); c.setFont("Helvetica", 9); c.drawString(42, H-108, "Kenya / Remote  |  hello@samsonmusyoka.dev  |  linkedin.com/in/samsonmusyoka")

y = H-185

def heading(text):
    global y
    c.setFillColor(cyan); c.setFont("Helvetica-Bold", 10); c.drawString(42, y, text.upper()); y -= 17

def paragraph(text, size=9, leading=12):
    global y
    c.setFillColor(muted); c.setFont("Helvetica", size)
    for line in simpleSplit(text, "Helvetica", size, W-84):
        c.drawString(42, y, line); y -= leading
    y -= 7

def bullets(items):
    global y
    c.setFillColor(muted); c.setFont("Helvetica", 9)
    for item in items:
        lines = simpleSplit(item, "Helvetica", 9, W-105)
        c.drawString(44, y, "•")
        for line in lines:
            c.drawString(58, y, line); y -= 12
        y -= 3
    y -= 4

heading("Profile")
paragraph("Cloud and automation professional focused on secure, scalable and cost-aware infrastructure. Experienced across AWS, Azure and Google Cloud, Kubernetes, Terraform, CI/CD, n8n, Python, PHP and MySQL. Combines hands-on delivery with clear ICT advisory support.")
heading("Core Expertise")
bullets(["Cloud architecture, migration, landing zones and cost optimisation", "Kubernetes, Helm, Argo CD, Terraform and GitHub Actions", "n8n, Make, Zapier, Python and API workflow automation", "ICT audits, network design, cybersecurity posture and ISO 27001 readiness"])
heading("Selected Projects")
bullets(["Multi-Cloud Landing Zone for a Nairobi Fintech — Terraform, AWS and Azure; 38% cost reduction.", "Zero-Touch Employee Onboarding — n8n, Google Workspace and Slack; 14 hours saved weekly.", "Kubernetes Migration for a Logistics SaaS — EKS, Helm and Argo CD; 99.95% uptime.", "Farm-to-Table IoT Dashboard — MQTT, PHP API and Chart.js; 200 sensors.", "ISO 27001 Readiness Assessment — 120 controls and a six-week remediation roadmap.", "WhatsApp Business API Integration — PHP and Meta Cloud API; 40,000 messages monthly."])
heading("Ways of Working")
paragraph("Discovery-led delivery, documented architecture, least-privilege security, measurable outcomes and practical knowledge transfer. Available for select projects and remote collaborations worldwide.")
c.setFillColor(HexColor("#94a3b8")); c.setFont("Helvetica", 7.5); c.drawString(42, 30, "Replace this sample CV with your verified experience, certifications and contact details before public deployment.")
c.showPage(); c.save()
print(OUT)
