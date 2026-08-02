# Assignment 2 ChatGPT Work Context Pack Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Create an English index and seven criterion context guides that let ChatGPT Work write the P5, P6, M4, D2, P7, M5, and D3 report sections without scanning the complete Lumenora repository.

**Architecture:** Each criterion file is a focused evidence router rather than a report draft. It maps rubric requirements to verified facts, relevant code, visual/test evidence, detailed evidence notes, writing instructions, a suggested outline, prohibited claims, minimal-reading instructions, and a completion checklist. Files are authored in `D:\laragon\www\Lumenora\docs\assignment-2`, verified there, and copied to `D:\BTEC\WDD\Project\docs\assignment-2`.

**Tech Stack:** Markdown, PowerShell file/link validation, existing PHP/JavaScript/MySQL source, existing PNG wireframes/mockups, existing test scripts and reports.

## Global Constraints

- Write the deliverables in English.
- Create exactly one index and seven criterion guides: P5, P6, M4, D2, P7, M5, and D3.
- The files are context/evidence guides for ChatGPT Work, not final report prose.
- Describe relevant code, flows, and wireframes in enough detail that ChatGPT can build a complete structured report.
- Use current code and current tests ahead of older reports when evidence conflicts.
- Identify Lumenora as beauty/skincare commerce, not fashion commerce.
- Use relative repository paths in the final context guides.
- Render only privacy-safe images. Keep sensitive visuals as non-rendering evidence references with a redaction warning.
- Do not expose credentials, tokens, personal data, `.env` values, passwords, or bank details.
- Do not manufacture user feedback, technical rationale, tests, failures, or passes.
- Do not modify application code, original images, the supplied DOCX, or existing project reports.
- The user explicitly chose Inline Execution in the current checkout; preserve all unrelated working-tree changes.

---

### Task 1: Convert README and P5 to the context-guide contract

**Files:**
- Modify: `D:\laragon\www\Lumenora\docs\assignment-2\README.md`
- Modify: `D:\laragon\www\Lumenora\docs\assignment-2\P5-design-document.md`
- Read evidence: `D:\BTEC\WDD\Project\README.md`
- Read evidence: `D:\BTEC\WDD\Project\scripts\lumenora-use-case-model.mjs`
- Read evidence: `D:\BTEC\WDD\Project\images\use-case\use-case.png`
- Read evidence: `D:\BTEC\WDD\Project\images\wireframe\Admin\*.png`
- Read evidence: `D:\BTEC\WDD\Project\images\wireframe\Usser\*.png`

**Interfaces:**
- Produces the common guide contract and P5 design baseline used by P6, M4, and D2.

- [ ] Rewrite README so it explains that these are ChatGPT Work context guides, shows the common section contract, and routes each criterion to the smallest additional evidence set.
- [ ] Replace P5 report-style prose with structured facts, requirement/evidence mappings, actor/use-case groups, a detailed wireframe catalogue, ChatGPT writing instructions, suggested outline, prohibited claims, minimal-reading instructions, and completion checklist.
- [ ] Preserve verified facts such as the four actors and modeled use-case counts, but avoid writing the final P5 narrative.
- [ ] Keep sensitive wireframes non-rendering and state that they require redaction before report inclusion.
- [ ] Run heading, image-path, local-link, privacy, and essay-prose audits.

Expected P5 top-level sections:

```markdown
# P5 Context Guide — Branded Multipage Website Design
## Exact criterion
## What this criterion requires
## Criterion boundary
## Verified project facts
## Requirements evidence map
## Actors and use-case evidence
## Wireframe evidence catalogue
## Relevant source files
## What ChatGPT should explain
## Suggested report structure
## Claims and mistakes to avoid
## Minimal reading instructions
## Completion checklist
```

---

### Task 2: Create the P6 implementation context guide

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\P6-website-implementation.md`
- Read: `index.php`, `contact.php`, `login.php`, `register.php`, `profile.php`, `cart.php`, `header.php`, `footer.php`
- Read: `js\auth-validation.js`, `js\storage.js`, `db.php`, relevant shared CSS
- Read images: `images\mockups\Usser\01_index.png`, `12_contact.png`, `14_login.png`, `register.png`, `16_profile.png`, `04_cart.png`

**Interfaces:**
- Consumes the P5 baseline and produces the implementation evidence set used by M4 and D2.

- [ ] Map HTML5, CSS3, JavaScript, PHP/MySQL, branding, responsive/accessibility practices, realistic data, and shared architecture to exact files and behaviours.
- [ ] Create one detailed evidence entry for each mandatory page: Home, Contact, Login, Register, Profile, and Cart.
- [ ] For every source entry, name responsibility, relevant flow/function, supported report claim, and reading priority.
- [ ] For every safe screenshot, describe visible components and the implementation evidence it supports; withhold sensitive screenshots from rendering.
- [ ] Add ChatGPT instructions, suggested report outline, mistakes to avoid, minimal reading, and checklist.
- [ ] Verify all local paths and ensure the guide does not become finished report prose.

---

### Task 3: Create the M4 design-versus-implementation context guide

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\M4-implementation-justification.md`
- Read: P5 and P6 context guides
- Compare six wireframe/screenshot pairs for Home, Contact, Login, Register, Profile, and Cart

**Interfaces:**
- Consumes P5/P6 evidence and produces comparison prompts used by D2.

- [ ] Record exact image pairs and affected source files.
- [ ] For each page, capture observable similarities, observable differences, evidence-backed or explicitly inferred reasons, expected usability/functionality effect, and questions ChatGPT must answer.
- [ ] Keep sensitive Profile evidence non-rendering unless privacy-safe.
- [ ] Add a cross-page consistency evidence table, suggested report structure, prohibited claims, minimal reading, and completion checklist.
- [ ] Verify all twelve pair paths exist even when a sensitive path is intentionally non-rendering.

---

### Task 4: Create the P7 testing context guide

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\P7-test-plan.md`
- Read: `tests\auth_page_contract_test.php`, `tests\auth_validation_js_test.js`, `tests\storage_sync_test.js`, `tests\global_chrome_contract_test.php`
- Read: `scripts\check_user_ui.js`, `docs\user-ui-stability-report.md`, `docs\test-plans\2026-07-30-my-profile-ui.md`

**Interfaces:**
- Produces stable test-case/evidence inputs consumed by M5 and D3.

- [ ] Explain which testing definitions/types/tester comparisons require external academic sources in the final report.
- [ ] Provide stable case IDs and structured inputs for registration, login, functionality, UI, UX, responsive/accessibility, compatibility, and performance review.
- [ ] Distinguish expected result, current executed result, historical result, blocked, and not run.
- [ ] Record the focused baseline results already observed on 2026-08-02: auth page, authentication JavaScript validation, storage normalization, and global chrome contracts passed.
- [ ] Name commands and evidence paths without fabricating browser or performance results.
- [ ] Add ChatGPT instructions, report outline, prohibited claims, minimal reading, and completion checklist.

---

### Task 5: Create the M5 QA-process context guide

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\M5-qa-process-analysis.md`
- Read: P7 context guide, README verification section, existing test scripts, browser-check scripts, and dated stability report

**Interfaces:**
- Consumes P7 evidence and produces the QA lifecycle/effectiveness inputs used by D3.

- [ ] Distinguish QA from testing.
- [ ] Map requirement review, design review, coding standards, static checks, contract tests, browser checks, regression, and release evaluation to exact Lumenora artifacts.
- [ ] For each QA stage, record activity, evidence path, what it demonstrates, limitation, and improvement question.
- [ ] Label historical evidence and current baseline evidence clearly.
- [ ] Add ChatGPT analysis prompts, report outline, prohibited claims, minimal reading, and completion checklist.

---

### Task 6: Create D2 and D3 evaluation context guides

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\D2-design-development-evaluation.md`
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\D3-test-results-evaluation.md`
- Read: P5, P6, M4, P7, and M5 guides plus their named evidence

**Interfaces:**
- D2 consumes design/implementation/comparison evidence.
- D3 consumes test/QA evidence.

- [ ] For D2, create evidence cards for design-document strengths/weaknesses, development adherence/deviations, and supported technical challenges. Each card records problem, impact, resolution, source evidence, outcome, remaining limitation, and questions for evaluation.
- [ ] For D2, include only supported challenges such as database reconciliation, canonical quote/order calculation, auth/profile boundaries, responsive UI, media activation, SePay security, and browser-local storage.
- [ ] For D3, provide result-source mapping, status aggregation instructions, success areas, failures/blockers, limitations, and evidence-to-recommendation cards.
- [ ] Ensure D3 recommendations remain inputs (`issue -> action -> benefit -> justification -> acceptance evidence`), not polished evaluation paragraphs.
- [ ] Add report outlines, prohibited claims, minimal reading, and completion checklists to both files.

---

### Task 7: Pack-wide verification and destination synchronization

**Files:**
- Validate: `D:\laragon\www\Lumenora\docs\assignment-2\*.md`
- Copy to: `D:\BTEC\WDD\Project\docs\assignment-2\*.md`

**Interfaces:**
- Consumes all eight completed authoring files and produces the destination context pack.

- [ ] Confirm exactly eight required Markdown files exist.
- [ ] Confirm every criterion guide contains the exact criterion, evidence map, detailed evidence notes, ChatGPT instructions, suggested structure, claims to avoid, minimal reading instructions, and completion checklist.
- [ ] Resolve all embedded images, non-rendering evidence paths, and local document links.
- [ ] Scan for secrets, personal-data rendering, unsupported passes, invented feedback, stale counts, and report-style essays.
- [ ] Confirm no application/source/image/report file changed as part of this context-pack implementation.
- [ ] Resolve the destination as exactly `D:\BTEC\WDD\Project\docs\assignment-2`, create it if absent, and copy the eight exact filenames.
- [ ] Re-run the required-file and path validation from the destination.

Required filenames:

```text
README.md
P5-design-document.md
P6-website-implementation.md
M4-implementation-justification.md
D2-design-development-evaluation.md
P7-test-plan.md
M5-qa-process-analysis.md
D3-test-results-evaluation.md
```
