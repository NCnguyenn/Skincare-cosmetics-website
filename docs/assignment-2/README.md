# Lumenora Assignment 2 — ChatGPT Work Context Pack

## Purpose

This directory is a compact evidence map for writing Assignment 2. It is **not** the finished report. Open the guide for the criterion being written, then inspect only the source files and images listed in its **Minimal reading instructions**.

The assignment guidance mentions a generic fashion-sales website. The implemented project is **Lumenora**, a branded beauty and skincare commerce website built with PHP, MySQL, HTML5, CSS3 and JavaScript.

## Criterion guides

| Criterion | Open first | Purpose |
|---|---|---|
| P5 | [P5-design-document.md](P5-design-document.md) | Requirements, actors, use cases and medium-fidelity wireframes |
| P6 | [P6-website-implementation.md](P6-website-implementation.md) | Implementation evidence, standards, technologies and mandatory pages |
| M4 | [M4-implementation-justification.md](M4-implementation-justification.md) | Wireframe-to-website comparisons and evidence-backed implementation decisions |
| D2 | [D2-design-development-evaluation.md](D2-design-development-evaluation.md) | Design/development evaluation inputs and technical challenge evidence |
| P7 | [P7-test-plan.md](P7-test-plan.md) | Testing theory topics, test cases, commands and result evidence |
| M5 | [M5-qa-process-analysis.md](M5-qa-process-analysis.md) | QA lifecycle mapped to actual project artifacts |
| D3 | [D3-test-results-evaluation.md](D3-test-results-evaluation.md) | Test-result evaluation inputs, limitations and recommendations |

## How ChatGPT Work should use a guide

1. Read the exact criterion and completion checklist.
2. Use **Verified project facts** as factual constraints, not as submission prose.
3. Follow **Minimal reading instructions** before opening other repository files.
4. Use the evidence notes to build a structured, original report section.
5. Inspect a listed source file when an exact implementation detail or quotation is needed.
6. Use the suggested outline, then check **Claims and mistakes to avoid**.
7. Add Harvard-style external sources for general definitions, standards and testing theory; repository paths are implementation evidence, not academic references.

## Common guide contract

Every criterion guide provides:

- the exact rubric meaning and criterion boundary;
- verified Lumenora facts;
- relevant source files and what each file proves;
- visual, documentary or test evidence;
- detailed evidence notes;
- instructions for what ChatGPT should explain;
- a suggested report structure;
- unsupported claims to avoid;
- a minimal-reading sequence;
- a completion checklist.

## Evidence hierarchy

Use evidence in this order:

1. Current application source and database migrations.
2. Current executable tests and their actual output.
3. Current screenshots/wireframes/mockups.
4. Dated project reports and historical plans/specifications.

If an older report conflicts with current code, describe the current implementation and label the older document as a historical snapshot.

## Privacy and accuracy rules

- Never copy `.env` values, passwords, webhook tokens, bank details or personal information into the report.
- Some supplied wireframes contain populated profile/order/payment examples. Those paths are recorded as non-rendering evidence references and require redaction before use in a distributable report.
- Do not claim user feedback unless a repository artifact records it.
- Do not mark a test as passed unless current output or a clearly dated report supports the result.
- Label inferred implementation reasons as inferences.
- Preserve real path spellings such as `Usser`, `artide` and `whishlist`; use correct English in the report text.

## Shared project facts

- Public discovery includes Home, Shop, Product, Quiz, Blog, Article, About, Contact, Cart, Wishlist, Login, Register and 404 pages.
- Protected flows include Checkout, Profile, Profile Setup, Order Detail and Order Success.
- Admin covers dashboard, catalog/taxonomy/media, orders, customers, content, shipping, promotions and settings.
- MySQL is authoritative for catalog, price, stock, shipping, promotion, tax, orders and payments.
- Cart and Wishlist store product IDs/quantities in browser storage; the server recalculates authoritative Cart/Checkout quotes.
- Checkout requires an authenticated, active customer with a completed profile and a non-empty valid Cart.
- The use-case model contains four actors and 74 use cases.

## Minimal-context examples

- Writing P5: open only P5, the use-case diagram and selected wireframes named by P5.
- Writing M4: open M4 first; then open only the six P5/P6 image pairs.
- Writing D3: open D3, P7 and M5; inspect raw tests only when a result needs confirmation.

## Pack limitation

This pack does not create the final introduction, conclusion, evaluation, Harvard references, Word formatting, figure list or table list. ChatGPT Work must produce those elements from the structured evidence and the assignment guidance.
