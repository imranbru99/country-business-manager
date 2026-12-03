# Harborwest

Harborwest in Accra: For local business in Accra, Harborwest uses Country Business Manager instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Harborwest](docs/screenshots/dashboard.svg)

Country Business Manager is the local business desk Harborwest runs in Accra, Ghana. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in GHS. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Harborwest
- Admin at `/admin` with a dashboard that counts every book in GHS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `HARB-0952`
- Three roles: owner, lead, and floor
- Sample rows that name Harborwest and are not the rows of another app
- Chat on the public site
- Ghana profile: GHS, VAT 15%, timezone Africa/Accra, locale en_GH, address 1052 Oxford Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Harborwest uses Country Business Manager to keep the day's work in Accra: the main record, the people who pay, the money in GHS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `HARB-0952`

This copy is seeded for Ghana (GHS, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Harborwest only.

## Books

### Country Business Manager

Table `b0952_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Desk note** (`desk_note`, text)
- **Reference** (`reference_code`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Country Business Manager record 1 · Amara Mensah Harborwest · Harborwest · 3728.00
- Country Business Manager record 2 · Chika Nkrumah Harborwest · Harborwest · 3752.00
- Country Business Manager record 3 · Kwame Mensah Harborwest · Harborwest · 3776.00
- Country Business Manager record 4 · Amina Nkrumah Harborwest · Harborwest · 3800.00

### Accounts · Country Business Manager

Table `b0952_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Due** (`due_on`, date)
- **Priority** (`priority_band`, select)
- **Handler** (`handler_name`, string)

Sample rows already loaded:

- Country Business Manager party 1 · Jelani Mensah Harborwest · Harborwest · 3739.00
- Country Business Manager party 2 · Zuri Nkrumah Harborwest · Harborwest · 3763.00
- Country Business Manager party 3 · Kofi Mensah Harborwest · Harborwest · 3787.00
- Country Business Manager party 4 · Ayo Nkrumah Harborwest · Harborwest · 3811.00

### Money · Harborwest

Table `b0952_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Receipt sent** (`receipt_sent`, bool)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Country Business Manager cash 1 · Imani Mensah Harborwest · Harborwest · 3750.00
- Country Business Manager cash 2 · Thabo Nkrumah Harborwest · Harborwest · 3774.00
- Country Business Manager cash 3 · Nia Mensah Harborwest · Harborwest · 3798.00
- Country Business Manager cash 4 · Sefu Nkrumah Harborwest · Harborwest · 3822.00

### Crew · Accra

Table `b0952_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Country Business Manager crew 1 · Amara Mensah Harborwest · Harborwest · 3761.00
- Country Business Manager crew 2 · Chika Nkrumah Harborwest · Harborwest · 3785.00
- Country Business Manager crew 3 · Kwame Mensah Harborwest · Harborwest · 3809.00
- Country Business Manager crew 4 · Amina Nkrumah Harborwest · Harborwest · 3833.00

### Suppliers · Country Business Manager

Table `b0952_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Lead days** (`lead_days`, int)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)

Sample rows already loaded:

- Country Business Manager supply 1 · Jelani Mensah Harborwest · Harborwest · 3772.00
- Country Business Manager supply 2 · Zuri Nkrumah Harborwest · Harborwest · 3796.00
- Country Business Manager supply 3 · Kofi Mensah Harborwest · Harborwest · 3820.00
- Country Business Manager supply 4 · Ayo Nkrumah Harborwest · Harborwest · 3844.00

### Diary · Harborwest

Table `b0952_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)

Sample rows already loaded:

- Country Business Manager diary 1 · Imani Mensah Harborwest · Harborwest · 3783.00
- Country Business Manager diary 2 · Thabo Nkrumah Harborwest · Harborwest · 3807.00
- Country Business Manager diary 3 · Nia Mensah Harborwest · Harborwest · 3831.00
- Country Business Manager diary 4 · Sefu Nkrumah Harborwest · Harborwest · 3855.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Harborwest Owner | admin@example.com | password | Every book, settings, and users |
| Amara Mensah Harborwest | manager@country-business-manager.test | password | Money, crew, and suppliers |
| Chika Nkrumah Harborwest | staff@country-business-manager.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Country Business Manager**. The first sample already there is “Country Business Manager record 1 · Amara Mensah Harborwest · Harborwest”.
3. The lead checks **Money · Harborwest** and marks what was paid.
4. Crew changes go on **Crew · Accra**. Supplier changes go on **Suppliers · Country Business Manager**.
5. The day closes with a line on **Diary · Harborwest**.
6. Settings is where the owner changes the logo, the Ghana tax, or the GHS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Harborwest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Harborwest uses it for the desk assistant: draft a reply, summarize **Diary · Harborwest**, or turn a local business note into a customer message in the language of Ghana.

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

Harborwest uses it when a GHS document has to print in the script Accra actually uses. An invoice prefix `HARB-0952`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Country Business Manager stay readable in the local script. A post, a knowledge article, or a record title from **Country Business Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Harborwest in Accra
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in GHS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ghana and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

