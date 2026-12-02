# Velvetlane

Dublin is where Velvetlane put Multi Store Manager. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Velvetlane](docs/screenshots/dashboard.svg)

Multi Store Manager is the retail desk Velvetlane runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetlane
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0014`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetlane and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 114 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetlane uses Multi Store Manager to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0014`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetlane only.

## Books

### Multi Store Manager

Table `b0014_record`.

- **Counter** (`counter_name`, string)
- **SKU** (`sku_code`, string)
- **Aisle** (`aisle_code`, string)
- **On hand** (`on_hand`, int)
- **Handler** (`handler_name`, string)
- **Window start** (`window_start`, datetime)

Sample rows already loaded:

- Multi Store Manager record 1 · Elena Moreau · Velvetlane · 306.00
- Multi Store Manager record 2 · Jonas Costa · Velvetlane · 330.00
- Multi Store Manager record 3 · Ines Moreau · Velvetlane · 354.00
- Multi Store Manager record 4 · Hugo Costa · Velvetlane · 378.00

### Accounts · Multi Store Manager

Table `b0014_party`.

- **Shopper** (`shopper_name`, string)
- **Loyalty code** (`loyalty_code`, string)
- **Visits** (`visit_count`, int)
- **Spend** (`lifetime_spend`, decimal)
- **Opened** (`opened_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Multi Store Manager party 1 · Greta Moreau · Velvetlane · 317.00
- Multi Store Manager party 2 · Luca Costa · Velvetlane · 341.00
- Multi Store Manager party 3 · Freya Moreau · Velvetlane · 365.00
- Multi Store Manager party 4 · Mateo Costa Velvetlane · Velvetlane · 389.00

### Money · Velvetlane

Table `b0014_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Multi Store Manager cash 1 · Clara Moreau · Velvetlane · 328.00
- Multi Store Manager cash 2 · Soren Costa · Velvetlane · 352.00
- Multi Store Manager cash 3 · Petra Moreau · Velvetlane · 376.00
- Multi Store Manager cash 4 · Nolan Costa · Velvetlane · 400.00

### Crew · Dublin

Table `b0014_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Multi Store Manager crew 1 · Elena Moreau Velvetlane · Velvetlane · 339.00
- Multi Store Manager crew 2 · Jonas Costa Velvetlane · Velvetlane · 363.00
- Multi Store Manager crew 3 · Ines Moreau Velvetlane · Velvetlane · 387.00
- Multi Store Manager crew 4 · Hugo Costa Velvetlane · Velvetlane · 411.00

### Suppliers · Multi Store Manager

Table `b0014_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Multi Store Manager supply 1 · Greta Moreau Velvetlane · Velvetlane · 350.00
- Multi Store Manager supply 2 · Luca Costa Velvetlane · Velvetlane · 374.00
- Multi Store Manager supply 3 · Freya Moreau Velvetlane · Velvetlane · 398.00
- Multi Store Manager supply 4 · Mateo Costa Velvetlane · Velvetlane · 422.00

### Diary · Velvetlane

Table `b0014_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)

Sample rows already loaded:

- Multi Store Manager diary 1 · Clara Moreau Velvetlane · Velvetlane · 361.00
- Multi Store Manager diary 2 · Soren Costa Velvetlane · Velvetlane · 385.00
- Multi Store Manager diary 3 · Petra Moreau Velvetlane · Velvetlane · 409.00
- Multi Store Manager diary 4 · Nolan Costa Velvetlane · Velvetlane · 433.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetlane Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Velvetlane | manager@multi-store-manager.test | password | Money, crew, and suppliers |
| Jonas Costa Velvetlane | staff@multi-store-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Store Manager**. The first sample already there is “Multi Store Manager record 1 · Elena Moreau · Velvetlane”.
3. The lead checks **Money · Velvetlane** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Multi Store Manager**.
5. The day closes with a line on **Diary · Velvetlane**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetlane.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetlane uses it for the desk assistant: draft a reply, summarize **Diary · Velvetlane**, or turn a retail note into a customer message in the language of Ireland.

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

Velvetlane uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `VELV-0014`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Store Manager stay readable in the local script. A post, a knowledge article, or a record title from **Multi Store Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetlane in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this retail desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

