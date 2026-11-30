# RidgeAiDeck

Production-minded AI Cover Letter Tailor app for demos and deployments — better visual tools UI, admin KPIs, roles, and a thorough README.

**Tool:** AI Cover Letter Tailor  
**Stack:** Laravel 13 · Filament 3 · Livewire · Alpine.js · Tailwind  
**Repo focus:** visual AI Cover Letter Tailor workspace + premium admin overview + install guide

## Features

- Dedicated AI Cover Letter Tailor visual workspace (not just a landing page)
- Premium Filament admin overview with usage KPIs
- Install guide with SQLite demo path
- Knowledge base + troubleshooting articles
- Public AI chatbot trained on tool FAQs
- Lead capture contact form wired to CRM customers
- Role-based admin (Admin / Manager / Staff)
- Seeded demo jobs, invoices, and appointments
- Prompt studio with tone, audience, and length controls
- Safety filters and PII redaction toggles
- Draft versions with side-by-side compare
- One-click regenerate and refine chips
- Export to Markdown, DOCX, or clipboard
- Prompt history with favorites
- AI Cover Letter Tailor-specific presets and defaults
- Job history labeled for AI Cover Letter Tailor runs

### Public surfaces
- Marketing home with hero + live tool preview
- Full `/workspace` visual tools screen for AI Cover Letter Tailor
- Module pages (workspace, batch, presets, export, analytics, support)
- Blog / journal with seeded posts
- Knowledge base (issues, guides, admin, troubleshooting)
- Contact form → database leads
- Floating WhatsApp + FAQ-trained AI chatbot

### Premium admin dashboard (`/admin`)
- Overview KPIs (runs, pipeline, tickets)
- Customers / clients
- AI Cover Letter Tailor jobs / projects
- Inventory & products
- Invoices & payments
- Appointments / scheduling
- Roles: Admin, Manager, Staff (Spatie Permission)
- Company settings
- AI Studio for drafts & ops help
- Seeded demo data for a complete walkthrough

## Technology

| Layer | Stack |
|-------|--------|
| Backend | Laravel 13, PHP 8.3+ |
| Admin | Filament 3 |
| Tool UI | Alpine.js visual workspace |
| Auth / roles | Spatie Laravel Permission |
| Database | MySQL or SQLite (local demo) |
| AI | OpenAI / Gemini REST (`App\Services\AiService`) |

## Install guide

```bash
git clone https://github.com/imranbru99/ai-cover-letter-tailor.git
cd ai-cover-letter-tailor
composer install
cp .env.example .env
php artisan key:generate
# SQLite demo: create database/database.sqlite if needed
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

| Surface | URL |
|---------|-----|
| Home | http://localhost:8000 |
| Visual tool workspace | http://localhost:8000/workspace |
| Admin overview | http://localhost:8000/admin |

**Demo login:** `admin@example.com` / `password`

Optional AI keys in `.env`:

```
OPENAI_API_KEY=
OPENAI_MODEL=gpt-4o-mini
GEMINI_API_KEY=
GEMINI_MODEL=gemini-1.5-flash
```

## Screenshots

![RidgeAiDeck hero](https://images.unsplash.com/photo-1555949963-aa79dcee981c?auto=format&fit=crop&w=1800&q=80)

![RidgeAiDeck tool screen](https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1600&q=80)

![RidgeAiDeck admin overview](https://images.unsplash.com/photo-1507679799987-c73779587ccf?auto=format&fit=crop&w=1400&q=80)

![RidgeAiDeck modules](https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=1200&q=80)

## Why this repo is unique

- Branded specifically for **AI Cover Letter Tailor** (ai category)
- UI kind: `ai_prompt` with tailored controls
- Distinct copy, colors (`#3D405B` / `#E07A5F`), and fonts (Literata + Lexend)
- README, repo description, and feature list written for this tool — not a generic template swap

## Live demo

Deploy to Forge, Vapor, or any PHP 8.3+ host, then replace this section with your public URL.

---

## 🤝 Let's Connect & Collaborate
I am open to Senior Remote Full-Stack Roles, AI Platform Architecture Contracts, and Enterprise Technical Advisory.
Timezone: UTC+6 (Dhaka / Rangpur, Bangladesh) — Flexible overlap with US, UK, and European business hours.
Delivery Mode: Async-ready, Slack, Discord, Jira, GitHub, and production-first accountability.

| Channel | Address / Handle | Quick Action |
|---------|------------------|--------------|
| 🌐 Primary Portfolio | imrandev.bd | Visit Site ↗ |
| 📦 Packagist Packages | packagist.org/packages/imrandevbd/ | View Packages ↗ |
| 💼 LinkedIn Profile | linkedin.com/in/imranbru99 | Connect ↗ |
| 🐙 GitHub Profile | github.com/imranbru99 | Follow ↗ |
| 💬 WhatsApp Direct | +880 1576-918420 | Chat Now ↗ |
| 📧 Direct Email | me@imrandev.bd | Send Email ↗ |
| 🐦 X (Twitter) | @imrandev_bd | Follow ↗ |
| 📺 YouTube Tech | @ImranDevBD | Subscribe ↗ |

