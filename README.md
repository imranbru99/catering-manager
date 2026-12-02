# Velvetdesk

In Oslo, Velvetdesk runs Catering Manager as the daily book of the kitchen, from the first quote to the paid invoice.

![Dashboard of Velvetdesk](docs/screenshots/dashboard.svg)

Catering Manager is the restaurant desk Velvetdesk runs in Oslo, Norway. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in NOK. Tax is seeded as MVA at 25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Velvetdesk
- Admin at `/admin` with a dashboard that counts every book in NOK
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `VELV-0114`
- Three roles: owner, lead, and floor
- Sample rows that name Velvetdesk and are not the rows of another app
- Chat on the public site
- Norway profile: NOK, MVA 25%, timezone Europe/Oslo, locale nb_NO, address 214 Karl Johans gate
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Velvetdesk uses Catering Manager to keep the day's work in Oslo: the main record, the people who pay, the money in NOK, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, MVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `VELV-0114`

This copy is seeded for Norway (NOK, MVA 25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Velvetdesk only.

## Books

### Catering Manager

Table `b0114_record`.

- **Ticket** (`ticket_no`, string)
- **Table** (`table_code`, string)
- **Covers** (`cover_count`, int)
- **Channel** (`channel_name`, string)
- **Approved** (`approved_flag`, bool)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Catering Manager record 1 · Elena Moreau Velvetdesk · Velvetdesk · 2206.00
- Catering Manager record 2 · Jonas Costa Velvetdesk · Velvetdesk · 2230.00
- Catering Manager record 3 · Ines Moreau Velvetdesk · Velvetdesk · 2254.00
- Catering Manager record 4 · Hugo Costa Velvetdesk · Velvetdesk · 2278.00

### Accounts · Catering Manager

Table `b0114_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Catering Manager party 1 · Greta Moreau Velvetdesk · Velvetdesk · 2217.00
- Catering Manager party 2 · Luca Costa Velvetdesk · Velvetdesk · 2241.00
- Catering Manager party 3 · Freya Moreau Velvetdesk · Velvetdesk · 2265.00
- Catering Manager party 4 · Mateo Costa Velvetdesk · Velvetdesk · 2289.00

### Money · Velvetdesk

Table `b0114_cash`.

- **Money record** (`money_title`, string)
- **Due** (`due_on`, date)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Catering Manager cash 1 · Clara Moreau Velvetdesk · Velvetdesk · 2228.00
- Catering Manager cash 2 · Soren Costa Velvetdesk · Velvetdesk · 2252.00
- Catering Manager cash 3 · Petra Moreau Velvetdesk · Velvetdesk · 2276.00
- Catering Manager cash 4 · Nolan Costa Velvetdesk · Velvetdesk · 2300.00

### Crew · Oslo

Table `b0114_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Catering Manager crew 1 · Elena Moreau Velvetdesk · Velvetdesk · 2239.00
- Catering Manager crew 2 · Jonas Costa Velvetdesk · Velvetdesk · 2263.00
- Catering Manager crew 3 · Ines Moreau Velvetdesk · Velvetdesk · 2287.00
- Catering Manager crew 4 · Hugo Costa Velvetdesk · Velvetdesk · 2311.00

### Suppliers · Catering Manager

Table `b0114_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Minimum order** (`min_order`, int)
- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)

Sample rows already loaded:

- Catering Manager supply 1 · Greta Moreau Velvetdesk · Velvetdesk · 2250.00
- Catering Manager supply 2 · Luca Costa Velvetdesk · Velvetdesk · 2274.00
- Catering Manager supply 3 · Freya Moreau Velvetdesk · Velvetdesk · 2298.00
- Catering Manager supply 4 · Mateo Costa Velvetdesk · Velvetdesk · 2322.00

### Diary · Velvetdesk

Table `b0114_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Catering Manager diary 1 · Clara Moreau Velvetdesk · Velvetdesk · 2261.00
- Catering Manager diary 2 · Soren Costa Velvetdesk · Velvetdesk · 2285.00
- Catering Manager diary 3 · Petra Moreau Velvetdesk · Velvetdesk · 2309.00
- Catering Manager diary 4 · Nolan Costa Velvetdesk · Velvetdesk · 2333.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Velvetdesk Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Velvetdesk | manager@catering-manager.test | password | Money, crew, and suppliers |
| Jonas Costa Velvetdesk | staff@catering-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Catering Manager**. The first sample already there is “Catering Manager record 1 · Elena Moreau Velvetdesk · Velvetdesk”.
3. The lead checks **Money · Velvetdesk** and marks what was paid.
4. Crew changes go on **Crew · Oslo**. Supplier changes go on **Suppliers · Catering Manager**.
5. The day closes with a line on **Diary · Velvetdesk**.
6. Settings is where the owner changes the logo, the Norway tax, or the NOK label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Velvetdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Velvetdesk uses it for the desk assistant: draft a reply, summarize **Diary · Velvetdesk**, or turn a restaurant note into a customer message in the language of Norway.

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

Velvetdesk uses it when a NOK document has to print in the script Oslo actually uses. An invoice prefix `VELV-0114`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Catering Manager stay readable in the local script. A post, a knowledge article, or a record title from **Catering Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Velvetdesk in Oslo
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in NOK
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Norway and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

