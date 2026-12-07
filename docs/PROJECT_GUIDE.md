# QuickPOS – Project Management Guide

This guide is the plan for the Jira and GitHub parts of the project (Parts B, C and D).
The issue keys below assume the Jira project key is **QP**. Jira assigns the real numbers when you create the issues, so update the keys in branch names and commits to match.

**Roles** (change these to suit your group):

- **Member A, Lead developer:** repo and Jira setup, header, hero, contact form and PHP validation, thank-you page, tests, CI, responsive QA
- **Member B, Content sections:** features, pricing, footer, and code review of every Member A pull request

Both members review each other's pull requests.

---

## 1. Jira setup (Task 4)

1. Go to jira.atlassian.com, choose the **Free** plan, and create a **Scrum** project named `QuickPOS – <GroupID>` with key `QP`.
2. Invite the other member and the instructor/TA: **Project settings → Access → Add people**.
3. Confirm the board columns are **To Do → In Progress → Done**.
4. Connect GitHub: **Apps → Explore more apps → GitHub for Jira**, install it on the GitHub organisation or account, and select the repository. Once connected, branch names, commits and PR titles that contain `QP-n` show up in that issue's **Development** panel.

## 2. Epics

| Key | Epic | Website section |
|---|---|---|
| QP-1 | Navigation & Header | `sections/header.php` |
| QP-2 | Hero | `sections/hero.php` |
| QP-3 | Features | `sections/features.php` |
| QP-4 | Pricing | `sections/pricing.php` |
| QP-5 | Contact | `sections/contact.php`, `contact.php`, `src/ContactValidator.php`, `thank-you.php` |
| QP-6 | Footer | `sections/footer.php` |
| QP-7 | Testing & CI | `tests/`, `.github/workflows/ci.yml` |

## 3. User stories

For each story, fill in in Jira: Description (the "As a…" text), Acceptance criteria, Priority, Story points, Assignee, Parent epic, and Sprint.

| # | Story (As a…, I want…, so that…) | Epic | Pts | Priority | Owner | Sprint |
|---|---|---|---|---|---|---|
| S1 | As a visitor, I want a header with the QuickPOS brand and links to Features, Pricing and Contact, so that I can jump to what I need. | QP-1 | 3 | High | A | 1 |
| S2 | As a mobile visitor, I want a collapsible menu, so that navigation fits on a small screen. | QP-1 | 2 | Medium | A | 1 |
| S3 | As a visitor, I want a clear headline, subheading and **Get Started** button, so that I understand the product immediately. | QP-2 | 3 | High | A | 1 |
| S4 | As a visitor, I want to see what the POS looks like, so that I can judge whether it suits my store. | QP-2 | 5 | High | A | 1 |
| S5 | As a store owner, I want feature cards with icons, so that I can quickly see what QuickPOS does. | QP-3 | 3 | High | B | 1 |
| S6 | As a store owner, I want to compare Basic, Pro and Enterprise plans, so that I can choose one for my budget. | QP-4 | 3 | High | B | 2 |
| S7 | As a visitor, I want a contact form with Name, Email and Message, so that I can ask the team a question. | QP-5 | 2 | High | A | 2 |
| S8 | As a visitor, I want clear error messages when I submit invalid details, so that I know what to fix. | QP-5 | 5 | Highest | A | 2 |
| S9 | As a visitor, I want a thank-you confirmation after a valid submission, so that I know my message was received. | QP-5 | 2 | Medium | A | 2 |
| S10 | As a visitor, I want a footer with links, copyright and social profiles, so that I can find more information. | QP-6 | 2 | Medium | B | 2 |
| S11 | As a developer, I want automated tests for the contact validation, so that regressions are caught. | QP-7 | 3 | High | A | 2 |
| S12 | As a developer, I want CI to lint PHP and run tests on every push and PR, so that broken code never reaches main. | QP-7 | 3 | High | A | 2 |
| S13 | As a visitor on any device, I want the page to fit my screen without horizontal scrolling, so that it is easy to read. | QP-7 | 3 | Medium | A | 2 |

### Example acceptance criteria (copy into Jira)

**S8: Server-side validation** (5 points, Highest priority, Member A)

- **Given** the Name field is empty, **when** I submit, **then** I see "Please enter your name." beside the field.
- **Given** the email is `ayesha@`, **when** I submit, **then** I see a "valid email address" message.
- **Given** the Message field is empty, **when** I submit, **then** I see "Please enter a message."
- After an error, the values I already typed are still in the form.
- Validation runs in PHP (`contact.php`) even if browser validation is bypassed.
- Validation logic sits in `src/ContactValidator.php` so it can be unit-tested.

**S1: Header navigation** (3 points, High priority, Member A)

- The brand logo and "QuickPOS" name appear at the top left and link to the top of the page.
- The Features, Pricing and Contact links scroll to their sections.
- The **Sign Up** button scrolls to Pricing.
- The header stays visible (sticky) while scrolling.
- Every link can be reached with the keyboard and shows a visible focus outline.

### Tasks and subtasks (examples)

- **Tasks:** QP-T1 *Create GitHub repo, README and .gitignore* (A) · QP-T2 *Set up PHP structure: bootstrap, head and foot includes* (B) · QP-T3 *Connect GitHub for Jira* (A) · QP-T4 *Prepare evidence report* (both)
- **Subtasks:**
  - under S8: *Write `validate_contact()`* · *Wire `contact.php` POST handler* · *Show field errors in form*
  - under S11: *Write 4 required tests* · *Add edge-case tests*
  - under S12: *Write `ci.yml`* · *Verify a failing run* · *Verify the passing run on main*

## 4. Sprints (Task 5)

| Sprint | Dates | Sprint goal | Stories |
|---|---|---|---|
| Sprint 1 | 23–29 Nov 2026 | "A visitor can open the QuickPOS page, navigate it, and understand the product from the header, hero and features." | T1, T2, T3, S1–S5 (19 pts) |
| Sprint 2 | 30 Nov–6 Dec 2026 | "A visitor can compare plans and send a validated contact message, and every change is checked by CI." | S6–S13, T4 (23 pts) |

Rules:

- Move an issue to **Done** only after its pull request is merged.
- If something isn't finished at sprint end, choose **Move to next sprint** when completing the sprint. Do not mark it Done.

## 5. Branch → PR plan (Tasks 8 and 9)

Each row is one branch and one pull request. The author opens the PR, the **other member reviews it** (leaves at least one real comment and approves), CI must be green, then it is merged.

| Branch | Files it adds | Author | Reviewer |
|---|---|---|---|
| `main` (initial commit only) | `README.md`, `.gitignore`, `index.php` skeleton, `includes/*`, base CSS | A | – |
| `feature/QP-n-ci-pipeline` | `.github/workflows/ci.yml` | A | B |
| `feature/QP-n-header-nav` | `sections/header.php`, header CSS, `assets/js/main.js` | A | B |
| `feature/QP-n-hero-mockup` | `sections/hero.php`, hero and mockup CSS | A | B |
| `feature/QP-n-feature-cards` | `sections/features.php`, features CSS | **B** | A |
| `feature/QP-n-pricing` | `sections/pricing.php`, pricing CSS | **B** | A |
| `feature/QP-n-footer` | `sections/footer.php`, footer CSS | **B** | A |
| `feature/QP-n-contact-validation` | `src/ContactValidator.php`, `contact.php`, `sections/contact.php`, form CSS | A | B |
| `feature/QP-n-tests` | `tests/*` (includes the real CI failure → fix) | A | B |
| `feature/QP-n-thank-you` | `thank-you.php`, success CSS | A | B |
| `feature/QP-n-responsive` | media queries, plus fixes found in testing | A | B |

Replace each `QP-n` with the real Jira key of the matching story.

> **Merge CI early.** Merge the `ci.yml` file in the first or second PR, so that every later PR shows a CI check.

Commit message examples:

```
QP-15: Add validate_contact() with required-field checks
QP-15: Validate email format with filter_var
QP-15: Keep old input and show errors after redirect
```

Make several small commits per branch rather than one big one.

## 6. Real CI failure and fix (Task 14)

The fair way to get a genuine failed run is to write the test before the code that makes it pass:

1. On `feature/QP-18-tests-ci`, add a test for a rule the validator doesn't have yet, for example "a message shorter than 10 characters is rejected". Push it. CI goes **red**, showing `FAIL Message shorter than the minimum is rejected`.
2. Commit the fix to `src/ContactValidator.php` (`QP-18: Enforce minimum message length`) and push again. CI goes **green**.
3. Take screenshots of both runs in the Actions tab. A bug you hit by accident is also fine; log it as a Jira **Bug** with steps to reproduce.

## 7. Retrospective template (Task 6)

For each sprint, write:

- **What went well:**
- **Problems encountered:**
- **One concrete action for the next sprint:** (for example, "Open PRs before 6 pm so the reviewer has time the same day")

## 8. Evidence checklist

- [ ] Desktop full-page screenshot, plus mobile at 375 px (with the menu open) and tablet at 768 px
- [ ] Contact form: screenshot of the error state and screenshot of the thank-you page
- [ ] Jira: epics, backlog, 2 story details, both sprint plans, active board, both sprint reports or burndowns, any bugs
- [ ] Jira issue whose Development panel shows the branch, commits and PR
- [ ] GitHub: README, branch list, commit history with keys, 4 or more merged PRs with reviews, contributors graph
- [ ] Actions: workflow file, one failed run, the fixed run, and a green run on `main`
- [ ] ZIP of the source code and a PDF or Word report labelled Parts A–E and Tasks 1–16
