# Velvetpost

In Mexico City, Velvetpost runs Multi Farm Manager as the daily book of the farm, from the first quote to the paid invoice.

![Dashboard of Velvetpost](docs/screenshots/dashboard.svg)

Multi Farm Manager is the agriculture desk Velvetpost runs in Mexico City, Mexico. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MXN. Tax is seeded as IVA at 16%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetpost
- Admin at `/admin` with a dashboard that counts every book in MXN
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0514`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetpost and are not the rows of another app
- Chat on the public site
- Mexico profile: MXN, IVA 16%, timezone America/Mexico_City, locale es_MX, address 614 Avenida Reforma
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetpost uses Multi Farm Manager to keep the day's work in Mexico City: the main record, the people who pay, the money in MXN, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0514`

This copy is seeded for Mexico (MXN, IVA 16%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetpost only.

## Books

### Multi Farm Manager

Table `b0514_record`.

- **Field** (`field_code`, string)
- **Crop or herd** (`crop_name`, string)
- **Irrigated** (`irrigated`, bool)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Multi Farm Manager record 1 · Mateo Santos Velvetpost · Velvetpost · 206.00
- Multi Farm Manager record 2 · Sofia Oliveira Velvetpost · Velvetpost · 230.00
- Multi Farm Manager record 3 · Camila Santos Velvetpost · Velvetpost · 254.00
- Multi Farm Manager record 4 · Andre Oliveira Velvetpost · Velvetpost · 278.00

### Accounts · Multi Farm Manager

Table `b0514_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Credit ok** (`credit_ok`, bool)
- **Window start** (`window_start`, datetime)
- **Window end** (`window_end`, datetime)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Multi Farm Manager party 1 · Lucia Santos Velvetpost · Velvetpost · 217.00
- Multi Farm Manager party 2 · Diego Oliveira Velvetpost · Velvetpost · 241.00
- Multi Farm Manager party 3 · Valentina Santos Velvetpost · Velvetpost · 265.00
- Multi Farm Manager party 4 · Noah Oliveira Velvetpost · Velvetpost · 289.00

### Money · Velvetpost

Table `b0514_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Multi Farm Manager cash 1 · Isabella Santos Velvetpost · Velvetpost · 228.00
- Multi Farm Manager cash 2 · Leo Oliveira Velvetpost · Velvetpost · 252.00
- Multi Farm Manager cash 3 · Maya Santos Velvetpost · Velvetpost · 276.00
- Multi Farm Manager cash 4 · Owen Oliveira Velvetpost · Velvetpost · 300.00

### Crew · Mexico City

Table `b0514_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Multi Farm Manager crew 1 · Mateo Santos Velvetpost · Velvetpost · 239.00
- Multi Farm Manager crew 2 · Sofia Oliveira Velvetpost · Velvetpost · 263.00
- Multi Farm Manager crew 3 · Camila Santos Velvetpost · Velvetpost · 287.00
- Multi Farm Manager crew 4 · Andre Oliveira Velvetpost · Velvetpost · 311.00

### Suppliers · Multi Farm Manager

Table `b0514_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Multi Farm Manager supply 1 · Lucia Santos Velvetpost · Velvetpost · 250.00
- Multi Farm Manager supply 2 · Diego Oliveira Velvetpost · Velvetpost · 274.00
- Multi Farm Manager supply 3 · Valentina Santos Velvetpost · Velvetpost · 298.00
- Multi Farm Manager supply 4 · Noah Oliveira Velvetpost · Velvetpost · 322.00

### Diary · Velvetpost

Table `b0514_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Location** (`location_name`, string)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Next step** (`next_step`, string)

Sample rows already loaded:

- Multi Farm Manager diary 1 · Isabella Santos Velvetpost · Velvetpost · 261.00
- Multi Farm Manager diary 2 · Leo Oliveira Velvetpost · Velvetpost · 285.00
- Multi Farm Manager diary 3 · Maya Santos Velvetpost · Velvetpost · 309.00
- Multi Farm Manager diary 4 · Owen Oliveira Velvetpost · Velvetpost · 333.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetpost Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Velvetpost | manager@multi-farm-manager.test | password | Money, crew, and suppliers |
| Sofia Oliveira Velvetpost | staff@multi-farm-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Multi Farm Manager**. The first sample already there is “Multi Farm Manager record 1 · Mateo Santos Velvetpost · Velvetpost”.
3. The lead checks **Money · Velvetpost** and marks what was paid.
4. Crew changes go on **Crew · Mexico City**. Supplier changes go on **Suppliers · Multi Farm Manager**.
5. The day closes with a line on **Diary · Velvetpost**.
6. Settings is where the owner changes the logo, the Mexico tax, or the MXN label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetpost.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetpost uses it for the desk assistant: draft a reply, summarize **Diary · Velvetpost**, or turn a agriculture note into a customer message in the language of Mexico.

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

Velvetpost uses it when a MXN document has to print in the script Mexico City actually uses. An invoice prefix `VELV-0514`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Multi Farm Manager stay readable in the local script. A post, a knowledge article, or a record title from **Multi Farm Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetpost in Mexico City
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this agriculture desk
- Print a Unicode PDF of a record in MXN
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Mexico and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

