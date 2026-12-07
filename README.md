# QuickPOS – Landing Page

![CI](https://github.com/Kamilmohsinn/QuickPOS-1/actions/workflows/ci.yml/badge.svg)

A responsive, PHP-powered marketing landing page for **QuickPOS**, a fictional Point of Sale (POS) product.
Built for the **CS4002 Fundamentals of Software Project Management** semester project at FAST-NUCES CFD.
The work is planned in Jira (Scrum), built through a reviewed GitHub workflow, and checked by GitHub Actions CI.

> This is a landing page, not a working POS application. The contact form is validated on the server, and a successful submission is simulated. Nothing is stored or emailed.

## Group

| | |
|---|---|
| **Group ID** | 1 |
| **Member 1** | Kamil Mohsin – 22F-3713 – GitHub [Kamilmohsinn](https://github.com/Kamilmohsinn) |
| **Member 2** | Insbaat Rehan – 22F-3656 – GitHub [InsbaatRehan](https://github.com/InsbaatRehan) |
| **Jira project** | _link added after setup_ |
| **Repository** | <https://github.com/Kamilmohsinn/QuickPOS-1> |

## Features

| Section | What it contains |
|---|---|
| Navigation & Header | Brand logo, Features / Pricing / Contact links, Sign Up CTA, sticky header, accessible mobile menu |
| Hero | Headline, subheading, **Get Started** CTA, POS tablet mockup built in HTML/CSS |
| Features | Four cards with icons: Inventory, Analytics, Customers, Integrations |
| Pricing | Basic, Pro (highlighted) and Enterprise plans with CTAs (no payment processing) |
| Contact | Name, Email and Message form posted to PHP with server-side validation |
| Footer | Copyright, navigation links, social-link placeholders |

The contact form posts to `contact.php`, which:

1. accepts **POST** only,
2. checks a CSRF token and a hidden honeypot field,
3. validates input with `validate_contact()` in `src/ContactValidator.php` (required Name / Email / Message, email format through `filter_var`, length limits),
4. on errors, redirects back to `index.php#contact` with clear messages beside each field and the user's input kept in the form,
5. on success, redirects to `thank-you.php` (Post/Redirect/Get, so refreshing the page does not resubmit).

## Technologies

- PHP 8.1+ (no framework, no database, no Composer)
- HTML5, CSS3 (custom properties, Grid, Flexbox), vanilla JavaScript
- Jira Software (Scrum), Git + GitHub, GitHub Actions

## Project structure

```
QuickPOS/
├── index.php               # Landing page (assembles the sections)
├── contact.php             # POST handler: validation + redirect
├── thank-you.php           # Success page
├── includes/               # bootstrap (session, CSRF, helpers), <head>, closing tags
├── sections/               # header, hero, features, pricing, contact, footer
├── src/                    # helpers.php, ContactValidator.php (pure, unit-tested)
├── assets/css/             # one numbered stylesheet per section, loaded in order
├── assets/js/              # one numbered script per feature
├── tests/                  # Automated tests + runner
├── docs/PROJECT_GUIDE.md   # Jira backlog, sprint plan, branch/PR plan
└── .github/workflows/ci.yml
```

## Run locally

You need PHP 8.1 or newer. Check with `php -v`.

**Option A: PHP built-in server (recommended)**

```bash
git clone https://github.com/Kamilmohsinn/QuickPOS-1.git
cd QuickPOS-1
php -S localhost:8000
```

Open <http://localhost:8000>.

**Option B: XAMPP**

Copy the project folder into `C:\xampp\htdocs\`, start **Apache** in the XAMPP Control Panel, and open
<http://localhost/QuickPOS-1/>.

> If you use a minimal PHP install on Windows, enable `extension=mbstring` in `php.ini`. XAMPP enables it by default.

## Tests

The validation logic is kept separate from the page in `src/ContactValidator.php`, so it can be tested without filling in the form in a browser.

```bash
php tests/run_tests.php
```

Expected output:

```
QuickPOS test suite (PHP 8.x)

ContactValidatorTest.php
  PASS  Empty name is rejected
  PASS  Invalid email format is rejected
  PASS  Empty message is rejected
  PASS  Valid input is accepted
  ...
11 passed, 0 failed, 11 total
```

The runner exits with code **1** if any assertion fails, which also fails the CI job.

To lint every PHP file locally (Git Bash / Linux / macOS):

```bash
find . -name "*.php" -not -path "./vendor/*" -exec php -l {} \;
```

## Continuous Integration

`.github/workflows/ci.yml` runs on:

- pushes to `main`, `feature/**` and `bugfix/**` branches
- pull requests that target `main`
- manual runs (`workflow_dispatch`)

Steps on `ubuntu-latest`:

1. Check out the code (`actions/checkout`).
2. Set up PHP 8.2 (`shivammathur/setup-php`).
3. Run `php -l` on **every** `.php` file. Any syntax error fails the job.
4. Run `php tests/run_tests.php`. Any failed assertion fails the job.

Results are in the repository's **Actions** tab.

## Workflow conventions

- Branches: `feature/QP-<n>-short-name` and `bugfix/QP-<n>-short-name`
- Commits: `QP-<n>: Imperative summary`, for example `QP-12: Add server-side email validation`
- Pull requests: Jira key in the title, a summary of the changes, reviewed and approved by the other member, CI green before merge
- `main` is updated only through merged pull requests

See [docs/PROJECT_GUIDE.md](docs/PROJECT_GUIDE.md) for the backlog, sprint plan and work split.
