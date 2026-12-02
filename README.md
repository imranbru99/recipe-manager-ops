# Civicdesk

Riyadh is where Civicdesk put Recipe Manager. The desk covers the sale, the work, the stock, and the staff rota.

![Dashboard of Civicdesk](docs/screenshots/dashboard.svg)

Recipe Manager is the restaurant desk Civicdesk runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Civicdesk
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `CIVI-0118`
- Three roles: owner, lead, and floor
- Sample rows that name Civicdesk and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 218 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Civicdesk uses Recipe Manager to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `CIVI-0118`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Civicdesk only.

## Books

### Recipe Manager

Table `b0118_record`.

- **Recipe** (`recipe_name`, string)
- **Portions** (`portion_count`, int)
- **Food cost** (`food_cost`, decimal)
- **Approved** (`approved_dish`, bool)
- **Pass note** (`pass_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Recipe Manager record 1 · Omar Khan Civicdesk · Civicdesk · 2282.00
- Recipe Manager record 2 · Layla Nasser Civicdesk · Civicdesk · 2306.00
- Recipe Manager record 3 · Hassan Khan Civicdesk · Civicdesk · 2330.00
- Recipe Manager record 4 · Yara Nasser Civicdesk · Civicdesk · 2354.00

### Accounts · Recipe Manager

Table `b0118_party`.

- **Guest** (`guest_name`, string)
- **Favourite dish** (`favourite_dish`, string)
- **Usual covers** (`cover_count`, int)
- **Guest note** (`guest_note`, text)
- **Amount** (`money_amount`, decimal)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Recipe Manager party 1 · Karim Khan Civicdesk · Civicdesk · 2293.00
- Recipe Manager party 2 · Hiba Nasser Civicdesk · Civicdesk · 2317.00
- Recipe Manager party 3 · Samir Khan Civicdesk · Civicdesk · 2341.00
- Recipe Manager party 4 · Dina Nasser Civicdesk · Civicdesk · 2365.00

### Money · Civicdesk

Table `b0118_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Method** (`method_name`, select)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Recipe Manager cash 1 · Rashid Khan Civicdesk · Civicdesk · 2304.00
- Recipe Manager cash 2 · Salma Nasser Civicdesk · Civicdesk · 2328.00
- Recipe Manager cash 3 · Farid Khan Civicdesk · Civicdesk · 2352.00
- Recipe Manager cash 4 · Amira Nasser Civicdesk · Civicdesk · 2376.00

### Crew · Riyadh

Table `b0118_crew`.

- **Person** (`crew_name`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Recipe Manager crew 1 · Omar Khan Civicdesk · Civicdesk · 2315.00
- Recipe Manager crew 2 · Layla Nasser Civicdesk · Civicdesk · 2339.00
- Recipe Manager crew 3 · Hassan Khan Civicdesk · Civicdesk · 2363.00
- Recipe Manager crew 4 · Yara Nasser Civicdesk · Civicdesk · 2387.00

### Suppliers · Recipe Manager

Table `b0118_supply`.

- **Supplier** (`supplier_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Recipe Manager supply 1 · Karim Khan Civicdesk · Civicdesk · 2326.00
- Recipe Manager supply 2 · Hiba Nasser Civicdesk · Civicdesk · 2350.00
- Recipe Manager supply 3 · Samir Khan Civicdesk · Civicdesk · 2374.00
- Recipe Manager supply 4 · Dina Nasser Civicdesk · Civicdesk · 2398.00

### Diary · Civicdesk

Table `b0118_diary`.

- **Entry** (`entry_title`, string)
- **Follow up** (`follow_up_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Recipe Manager diary 1 · Rashid Khan Civicdesk · Civicdesk · 2337.00
- Recipe Manager diary 2 · Salma Nasser Civicdesk · Civicdesk · 2361.00
- Recipe Manager diary 3 · Farid Khan Civicdesk · Civicdesk · 2385.00
- Recipe Manager diary 4 · Amira Nasser Civicdesk · Civicdesk · 2409.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Civicdesk Owner | admin@example.com | password | Every book, settings, and users |
| Omar Khan Civicdesk | manager@recipe-manager-ops.test | password | Money, crew, and suppliers |
| Layla Nasser Civicdesk | staff@recipe-manager-ops.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Recipe Manager**. The first sample already there is “Recipe Manager record 1 · Omar Khan Civicdesk · Civicdesk”.
3. The lead checks **Money · Civicdesk** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · Recipe Manager**.
5. The day closes with a line on **Diary · Civicdesk**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Civicdesk.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Civicdesk uses it for the desk assistant: draft a reply, summarize **Diary · Civicdesk**, or turn a restaurant note into a customer message in the language of Saudi Arabia.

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

Civicdesk uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `CIVI-0118`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Recipe Manager stay readable in the local script. A post, a knowledge article, or a record title from **Recipe Manager** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Civicdesk in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this restaurant desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

