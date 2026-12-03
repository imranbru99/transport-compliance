# Primeline

Primeline keeps Transport Compliance on one screen so a transport team in Toronto can see jobs, stock, and cash together.

![Dashboard of Primeline](docs/screenshots/dashboard.svg)

Transport Compliance is the transport desk Primeline runs in Toronto, Canada. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CAD. Tax is seeded as HST at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primeline
- Admin at `/admin` with a dashboard that counts every book in CAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0467`
- Three roles: owner, lead, and floor
- Sample rows that name Primeline and are not the rows of another app
- Chat on the public site
- Canada profile: CAD, HST 13%, timezone America/Toronto, locale en_CA, address 567 Queen Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primeline uses Transport Compliance to keep the day's work in Toronto: the main record, the people who pay, the money in CAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, HST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0467`

This copy is seeded for Canada (CAD, HST 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primeline only.

## Books

### Transport Compliance

Table `b0467_record`.

- **Control** (`control_name`, string)
- **Rule reference** (`rule_ref`, string)
- **Next due** (`next_due`, date)
- **Departed** (`departed_at`, datetime)
- **Delivered** (`delivered`, bool)
- **Quantity** (`quantity_count`, int)

Sample rows already loaded:

- Transport Compliance record 1 · Mateo Almeida Primeline · Primeline · 4113.00
- Transport Compliance record 2 · Sofia Costa Primeline · Primeline · 4137.00
- Transport Compliance record 3 · Camila Almeida Primeline · Primeline · 4161.00
- Transport Compliance record 4 · Andre Costa Primeline · Primeline · 4185.00

### Accounts · Transport Compliance

Table `b0467_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Owner** (`owner_name`, string)
- **Channel** (`channel_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Transport Compliance party 1 · Lucia Almeida Primeline · Primeline · 4124.00
- Transport Compliance party 2 · Diego Costa Primeline · Primeline · 4148.00
- Transport Compliance party 3 · Valentina Almeida Primeline · Primeline · 4172.00
- Transport Compliance party 4 · Noah Costa Primeline · Primeline · 4196.00

### Money · Primeline

Table `b0467_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Transport Compliance cash 1 · Isabella Almeida Primeline · Primeline · 4135.00
- Transport Compliance cash 2 · Leo Costa Primeline · Primeline · 4159.00
- Transport Compliance cash 3 · Maya Almeida Primeline · Primeline · 4183.00
- Transport Compliance cash 4 · Owen Costa Primeline · Primeline · 4207.00

### Crew · Toronto

Table `b0467_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Review** (`review_on`, date)

Sample rows already loaded:

- Transport Compliance crew 1 · Mateo Almeida Primeline · Primeline · 4146.00
- Transport Compliance crew 2 · Sofia Costa Primeline · Primeline · 4170.00
- Transport Compliance crew 3 · Camila Almeida Primeline · Primeline · 4194.00
- Transport Compliance crew 4 · Andre Costa Primeline · Primeline · 4218.00

### Suppliers · Transport Compliance

Table `b0467_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Preferred** (`preferred`, bool)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Transport Compliance supply 1 · Lucia Almeida Primeline · Primeline · 4157.00
- Transport Compliance supply 2 · Diego Costa Primeline · Primeline · 4181.00
- Transport Compliance supply 3 · Valentina Almeida Primeline · Primeline · 4205.00
- Transport Compliance supply 4 · Noah Costa Primeline · Primeline · 4229.00

### Diary · Primeline

Table `b0467_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Location** (`location_name`, string)
- **Closed** (`closed_flag`, bool)
- **Witness** (`witness_name`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Transport Compliance diary 1 · Isabella Almeida Primeline · Primeline · 4168.00
- Transport Compliance diary 2 · Leo Costa Primeline · Primeline · 4192.00
- Transport Compliance diary 3 · Maya Almeida Primeline · Primeline · 4216.00
- Transport Compliance diary 4 · Owen Costa Primeline · Primeline · 4240.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primeline Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Almeida Primeline | manager@transport-compliance.test | password | Money, crew, and suppliers |
| Sofia Costa Primeline | staff@transport-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Transport Compliance**. The first sample already there is “Transport Compliance record 1 · Mateo Almeida Primeline · Primeline”.
3. The lead checks **Money · Primeline** and marks what was paid.
4. Crew changes go on **Crew · Toronto**. Supplier changes go on **Suppliers · Transport Compliance**.
5. The day closes with a line on **Diary · Primeline**.
6. Settings is where the owner changes the logo, the Canada tax, or the CAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primeline.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primeline uses it for the desk assistant: draft a reply, summarize **Diary · Primeline**, or turn a transport note into a customer message in the language of Canada.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Primeline uses it when a CAD document has to print in the script Toronto actually uses. An invoice prefix `PRIM-0467`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Transport Compliance stay readable in the local script. A post, a knowledge article, or a record title from **Transport Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primeline in Toronto
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this transport desk
- Print a Unicode PDF of a record in CAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Canada and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

