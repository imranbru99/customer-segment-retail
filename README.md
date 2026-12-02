# Brightworks

Brightworks in Medellin: For retail in Medellin, Brightworks uses Customer Segment Retail instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Brightworks](docs/screenshots/dashboard.svg)

Customer Segment Retail is the retail desk Brightworks runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Brightworks
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BRIG-0056`
- Three roles: owner, lead, and floor
- Sample rows that name Brightworks and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 156 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Brightworks uses Customer Segment Retail to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BRIG-0056`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Brightworks only.

## Books

### Customer Segment Retail

Table `b0056_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **Taxable** (`taxable_item`, bool)
- **Window end** (`window_end`, datetime)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Customer Segment Retail record 1 · Mateo Pereira Brightworks · Brightworks · 1104.00
- Customer Segment Retail record 2 · Sofia Silva Brightworks · Brightworks · 1128.00
- Customer Segment Retail record 3 · Camila Pereira Brightworks · Brightworks · 1152.00
- Customer Segment Retail record 4 · Andre Silva Brightworks · Brightworks · 1176.00

### Accounts · Customer Segment Retail

Table `b0056_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Last visit** (`last_visit_on`, date)
- **Contact** (`contact_name`, string)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Customer Segment Retail party 1 · Lucia Pereira Brightworks · Brightworks · 1115.00
- Customer Segment Retail party 2 · Diego Silva Brightworks · Brightworks · 1139.00
- Customer Segment Retail party 3 · Valentina Pereira Brightworks · Brightworks · 1163.00
- Customer Segment Retail party 4 · Noah Silva Brightworks · Brightworks · 1187.00

### Money · Brightworks

Table `b0056_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Customer Segment Retail cash 1 · Isabella Pereira Brightworks · Brightworks · 1126.00
- Customer Segment Retail cash 2 · Leo Silva Brightworks · Brightworks · 1150.00
- Customer Segment Retail cash 3 · Maya Pereira Brightworks · Brightworks · 1174.00
- Customer Segment Retail cash 4 · Owen Silva Brightworks · Brightworks · 1198.00

### Crew · Medellin

Table `b0056_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Customer Segment Retail crew 1 · Mateo Pereira Brightworks · Brightworks · 1137.00
- Customer Segment Retail crew 2 · Sofia Silva Brightworks · Brightworks · 1161.00
- Customer Segment Retail crew 3 · Camila Pereira Brightworks · Brightworks · 1185.00
- Customer Segment Retail crew 4 · Andre Silva Brightworks · Brightworks · 1209.00

### Suppliers · Customer Segment Retail

Table `b0056_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Customer Segment Retail supply 1 · Lucia Pereira Brightworks · Brightworks · 1148.00
- Customer Segment Retail supply 2 · Diego Silva Brightworks · Brightworks · 1172.00
- Customer Segment Retail supply 3 · Valentina Pereira Brightworks · Brightworks · 1196.00
- Customer Segment Retail supply 4 · Noah Silva Brightworks · Brightworks · 1220.00

### Diary · Brightworks

Table `b0056_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **File reference** (`attachment_ref`, string)

Sample rows already loaded:

- Customer Segment Retail diary 1 · Isabella Pereira Brightworks · Brightworks · 1159.00
- Customer Segment Retail diary 2 · Leo Silva Brightworks · Brightworks · 1183.00
- Customer Segment Retail diary 3 · Maya Pereira Brightworks · Brightworks · 1207.00
- Customer Segment Retail diary 4 · Owen Silva Brightworks · Brightworks · 1231.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Brightworks Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Pereira Brightworks | manager@customer-segment-retail.test | password | Money, crew, and suppliers |
| Sofia Silva Brightworks | staff@customer-segment-retail.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Customer Segment Retail**. The first sample already there is “Customer Segment Retail record 1 · Mateo Pereira Brightworks · Brightworks”.
3. The lead checks **Money · Brightworks** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Customer Segment Retail**.
5. The day closes with a line on **Diary · Brightworks**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Brightworks.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Brightworks uses it for the desk assistant: draft a reply, summarize **Diary · Brightworks**, or turn a retail note into a customer message in the language of Colombia.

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

Brightworks uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `BRIG-0056`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Customer Segment Retail stay readable in the local script. A post, a knowledge article, or a record title from **Customer Segment Retail** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Brightworks in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

