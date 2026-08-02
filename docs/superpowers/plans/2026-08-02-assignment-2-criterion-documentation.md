# Assignment 2 Criterion Documentation Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build an English index and seven criterion-isolated Markdown knowledge files for P5, P6, M4, D2, P7, M5, and D3, then place the verified pack in `D:\BTEC\WDD\Project\docs\assignment-2`.

**Architecture:** Author and version the eight files under `D:\laragon\www\Lumenora\docs\assignment-2`, using `D:\BTEC\WDD\Project` as the evidence source of truth. Each criterion file is an independent context package with report-ready prose, criterion-specific evidence, relative image embeds, a rubric matrix, and a minimal-reading list. After repository validation and commits, copy the completed directory to the non-Git report project and validate every link again from the destination.

**Tech Stack:** Markdown, PowerShell path/link validation, PHP 8.3 contract tests, Node.js JavaScript tests, existing Lumenora PHP/MySQL/CSS/JavaScript sources and PNG evidence.

## Global Constraints

- The rubric source is `C:\Users\CHI NGUYEN\Downloads\Assignment 2 guidance.docx`.
- The assessed criteria are exactly P5, P6, M4, D2, P7, M5, and D3.
- Deliverable prose must be English; real filenames such as `Usser`, `artide`, and `whishlist` remain unchanged only inside paths.
- The implemented scenario is Lumenora beauty/skincare commerce; do not misrepresent it as a fashion store.
- Current source and current executable tests override stale counts or claims in historical reports.
- Use relative Markdown image paths from `docs/assignment-2`, for example `../../images/wireframe/Usser/Home.png`.
- Every embedded figure requires a caption and an explanation of the rubric point it supports.
- Every criterion file requires `Rubric coverage`, `Minimal reading context`, and `Evidence limits` sections.
- Never label a planned, blocked, failed, or unexecuted test as passed.
- Do not claim real user feedback unless a repository artifact records it.
- Do not expose `.env` contents, database credentials, webhook tokens, passwords, or personal data.
- Do not modify application code, supplied images, the Assignment DOCX, or existing reports.
- The destination `D:\BTEC\WDD\Project` is not a Git working tree. Git commits apply only to the authoring copies under `D:\laragon\www\Lumenora`.

## File Map

- Create `D:\laragon\www\Lumenora\docs\assignment-2\README.md`: rubric router, conventions, dependency map, and minimal-context entry point.
- Create `D:\laragon\www\Lumenora\docs\assignment-2\P5-design-document.md`: design baseline, requirements, use cases, and wireframes.
- Create `D:\laragon\www\Lumenora\docs\assignment-2\P6-website-implementation.md`: implementation principles, standards, technologies, mandatory pages, and screenshots.
- Create `D:\laragon\www\Lumenora\docs\assignment-2\M4-implementation-justification.md`: paired wireframe/implementation comparisons and justified deviations.
- Create `D:\laragon\www\Lumenora\docs\assignment-2\D2-design-development-evaluation.md`: design/development process evaluation and technical challenges.
- Create `D:\laragon\www\Lumenora\docs\assignment-2\P7-test-plan.md`: testing theory, tester comparison, test cases, and dated test logs.
- Create `D:\laragon\www\Lumenora\docs\assignment-2\M5-qa-process-analysis.md`: QA lifecycle and project-specific QA evidence analysis.
- Create `D:\laragon\www\Lumenora\docs\assignment-2\D3-test-results-evaluation.md`: result evaluation, overall success, limitations, and justified recommendations.
- Copy the completed directory to `D:\BTEC\WDD\Project\docs\assignment-2` after authoring verification.

---

### Task 1: Establish the rubric router and documentation contract

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\README.md`
- Reference: `D:\laragon\www\Lumenora\docs\superpowers\specs\2026-08-02-assignment-2-criterion-documentation-design.md`
- Reference: `C:\Users\CHI NGUYEN\Downloads\Assignment 2 guidance.docx`

**Interfaces:**
- Consumes: the approved design and seven rubric definitions.
- Produces: canonical filenames, criterion boundaries, evidence rules, dependency map, and navigation links used by all later tasks.

- [ ] **Step 1: Verify the deliverable directory does not already contain conflicting files**

Run:

```powershell
$docs = 'D:\laragon\www\Lumenora\docs\assignment-2'
if (Test-Path $docs) { Get-ChildItem -LiteralPath $docs -Force }
```

Expected: the directory is absent or contains no user-owned files. If it contains files, inspect and preserve them before continuing.

- [ ] **Step 2: Create the directory and README**

Use `apply_patch` to create `README.md` with these exact top-level sections:

```markdown
# Lumenora Assignment 2 Criterion Knowledge Pack
## Purpose
## How to use this pack
## Rubric map
## Criterion dependencies
## Evidence conventions
## Repository facts used across criteria
## Minimal-context workflow
## Known evidence limitations
```

The rubric map must link all seven criterion filenames and summarize what belongs and does not belong in each file. State that P5 is the design baseline, P6 the implementation record, M4 their comparison, P7 the test plan/log, M5 the QA analysis, D2 the design/development evaluation, and D3 the test-result/overall-success evaluation.

- [ ] **Step 3: Verify README routing**

Run:

```powershell
$readme = 'D:\laragon\www\Lumenora\docs\assignment-2\README.md'
$required = @('P5-design-document.md','P6-website-implementation.md','M4-implementation-justification.md','D2-design-development-evaluation.md','P7-test-plan.md','M5-qa-process-analysis.md','D3-test-results-evaluation.md')
$text = Get-Content -Raw -LiteralPath $readme
$missing = $required | Where-Object { $text -notmatch [regex]::Escape($_) }
if ($missing) { throw "README is missing routes: $($missing -join ', ')" }
```

Expected: exit `0` with no output.

- [ ] **Step 4: Commit the router**

```powershell
git add docs/assignment-2/README.md
git commit -m "docs: add Assignment 2 criterion index"
```

Expected: one commit containing only `README.md`.

---

### Task 2: Write P5 design-document context

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\P5-design-document.md`
- Read: `D:\BTEC\WDD\Project\README.md`
- Read: `D:\BTEC\WDD\Project\docs\superpowers\specs\2026-08-01-lumenora-use-case-overview-archify-design.md`
- Read: `D:\BTEC\WDD\Project\scripts\lumenora-use-case-model.mjs`
- Read images: `D:\BTEC\WDD\Project\images\use-case\use-case.png`
- Read images: `D:\BTEC\WDD\Project\images\wireframe\Admin\*.png`
- Read images: `D:\BTEC\WDD\Project\images\wireframe\Usser\*.png`

**Interfaces:**
- Consumes: P5 rubric and the repository’s design/use-case/wireframe evidence.
- Produces: the design baseline referenced by P6, M4, and D2.

- [ ] **Step 1: Inventory P5 visual evidence**

Run:

```powershell
Get-Item 'D:\BTEC\WDD\Project\images\use-case\use-case.png'
Get-ChildItem 'D:\BTEC\WDD\Project\images\wireframe\Admin' -Filter *.png | Sort-Object Name
Get-ChildItem 'D:\BTEC\WDD\Project\images\wireframe\Usser' -Filter *.png | Sort-Object Name
```

Expected: one use-case image, 13 Admin wireframes, and 17 User wireframes.

- [ ] **Step 2: Create the P5 file**

Use `apply_patch` and include these exact sections:

```markdown
# P5 — Branded Multipage Website Design Document
## Criterion statement
## Scope
## Project scenario and brand
## Stakeholders and target users
## Client requirements
## User requirements
## Functional requirements
## Non-functional requirements
## Actors and use cases
## Use-case diagram
## Medium-fidelity wireframe structure
## User wireframes
## Admin wireframes
## Shared components and navigation model
## Rubric coverage
## Minimal reading context
## Evidence limits
```

Use requirements tables with stable IDs (`FR-01`, `NFR-01`, `CR-01`, `UR-01`). Describe all four actors and group the 74 modeled use cases by discovery, account/commerce, profile/orders, Admin catalog, Admin operations, and payment integration rather than reproducing an unreadable flat list. Embed the use-case diagram and all rubric-relevant wireframes in logical page groups; every image must have a figure label, caption, and component analysis.

- [ ] **Step 3: Validate P5 coverage and image paths**

Run:

```powershell
$file = 'D:\laragon\www\Lumenora\docs\assignment-2\P5-design-document.md'
$required = @('Functional requirements','Non-functional requirements','Actors and use cases','Use-case diagram','User wireframes','Admin wireframes','Rubric coverage','Minimal reading context','Evidence limits')
$text = Get-Content -Raw -LiteralPath $file
$missing = $required | Where-Object { $text -notmatch [regex]::Escape($_) }
if ($missing) { throw "P5 missing sections: $($missing -join ', ')" }
[regex]::Matches($text,'!\[[^\]]*\]\(([^)]+)\)') | ForEach-Object {
    $path = [System.IO.Path]::GetFullPath((Join-Path (Split-Path $file) $_.Groups[1].Value))
    if (-not (Test-Path -LiteralPath $path)) { throw "Broken P5 image: $path" }
}
```

Expected: exit `0` with no output.

- [ ] **Step 4: Commit P5**

```powershell
git add docs/assignment-2/P5-design-document.md
git commit -m "docs: add P5 design evidence pack"
```

---

### Task 3: Write P6 implementation context

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\P6-website-implementation.md`
- Read: `D:\BTEC\WDD\Project\index.php`
- Read: `D:\BTEC\WDD\Project\contact.php`
- Read: `D:\BTEC\WDD\Project\login.php`
- Read: `D:\BTEC\WDD\Project\register.php`
- Read: `D:\BTEC\WDD\Project\profile.php`
- Read: `D:\BTEC\WDD\Project\cart.php`
- Read: `D:\BTEC\WDD\Project\header.php`
- Read: `D:\BTEC\WDD\Project\footer.php`
- Read: `D:\BTEC\WDD\Project\js\auth-validation.js`
- Read: `D:\BTEC\WDD\Project\js\storage.js`
- Read: `D:\BTEC\WDD\Project\css\global-chrome.css`
- Read: `D:\BTEC\WDD\Project\css\custom.css`
- Read: `D:\BTEC\WDD\Project\db.php`
- Read images: `D:\BTEC\WDD\Project\images\mockups\Usser\*.png`

**Interfaces:**
- Consumes: P5 design baseline and actual page/source evidence.
- Produces: implementation record referenced by M4 and D2.

- [ ] **Step 1: Confirm mandatory screenshots and sources**

Run:

```powershell
$root = 'D:\BTEC\WDD\Project'
$required = @('index.php','contact.php','login.php','register.php','profile.php','cart.php','images\mockups\Usser\01_index.png','images\mockups\Usser\12_contact.png','images\mockups\Usser\14_login.png','images\mockups\Usser\register.png','images\mockups\Usser\16_profile.png','images\mockups\Usser\04_cart.png')
$missing = $required | Where-Object { -not (Test-Path -LiteralPath (Join-Path $root $_)) }
if ($missing) { throw "P6 evidence missing: $($missing -join ', ')" }
```

Expected: exit `0` with no output.

- [ ] **Step 2: Create the P6 file**

Use `apply_patch` with these sections:

```markdown
# P6 — Branded Multipage Website Implementation
## Criterion statement
## Scope
## Implementation overview
## Brand implementation
## Design principles, standards, and guidelines
## Technology implementation
## Shared multipage architecture
## Home page
## Contact page
## Login page and JavaScript validation
## Register page and JavaScript validation
## Profile page
## Cart page
## Realistic content and data boundaries
## Responsive design and accessibility
## Additional implemented pages
## Rubric coverage
## Minimal reading context
## Evidence limits
```

For each mandatory page, embed the corresponding implemented screenshot, describe visible content and interactions, and cite the smallest relevant source set. Explain semantic HTML, centralized CSS, unobtrusive validation, server-side validation, session/auth boundaries, browser-local ID-only Cart/Wishlist storage, server quoting, and database-backed content only where the source supports those claims.

- [ ] **Step 3: Validate P6**

Use the P5 image-resolution command with `P6-website-implementation.md`, then check that all six mandatory page headings occur exactly once.

Expected: all image paths resolve and Home, Contact, Login, Register, Profile, and Cart are present.

- [ ] **Step 4: Commit P6**

```powershell
git add docs/assignment-2/P6-website-implementation.md
git commit -m "docs: add P6 implementation evidence pack"
```

---

### Task 4: Write M4 comparison and justification

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\M4-implementation-justification.md`
- Read: `D:\laragon\www\Lumenora\docs\assignment-2\P5-design-document.md`
- Read: `D:\laragon\www\Lumenora\docs\assignment-2\P6-website-implementation.md`
- Compare images: Home, Contact, Login, Register, Profile, and Cart under `D:\BTEC\WDD\Project\images\wireframe\Usser` and `images\mockups\Usser`

**Interfaces:**
- Consumes: P5 design evidence and P6 implementation evidence.
- Produces: criterion-specific comparison findings used by D2.

- [ ] **Step 1: Verify the six comparison pairs**

Use these exact pairs:

```text
Home:     wireframe/Usser/Home.png          -> mockups/Usser/01_index.png
Contact:  wireframe/Usser/contact.png       -> mockups/Usser/12_contact.png
Login:    wireframe/Usser/loginlogout.png   -> mockups/Usser/14_login.png
Register: wireframe/Usser/createAccount.png -> mockups/Usser/register.png
Profile:  wireframe/Usser/Myprofile.png     -> mockups/Usser/16_profile.png
Cart:     wireframe/Usser/cart.png          -> mockups/Usser/04_cart.png
```

Expected: all 12 images exist.

- [ ] **Step 2: Create the M4 file**

Include `Criterion statement`, `Scope`, six page-comparison sections, `Cross-page implementation decisions`, `Design consistency`, `User experience`, `Functional success`, `Rubric coverage`, `Minimal reading context`, and `Evidence limits`. Each page comparison must embed both images and include a table with `Design intention`, `Implemented result`, `Similarity/difference`, `Reason`, and `Effect`.

- [ ] **Step 3: Validate M4 pair coverage**

Check for exactly 12 image embeds and all six page headings. Inspect the prose for unsupported claims of user feedback; technical/usability justifications must be tied to visible or source evidence.

Expected: 12 valid image paths and six complete comparison tables.

- [ ] **Step 4: Commit M4**

```powershell
git add docs/assignment-2/M4-implementation-justification.md
git commit -m "docs: add M4 design implementation comparison"
```

---

### Task 5: Execute focused checks and write P7 test plan/log

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\P7-test-plan.md`
- Read: `D:\BTEC\WDD\Project\tests\auth_page_contract_test.php`
- Read: `D:\BTEC\WDD\Project\tests\auth_validation_js_test.js`
- Read: `D:\BTEC\WDD\Project\tests\storage_sync_test.js`
- Read: `D:\BTEC\WDD\Project\tests\global_chrome_contract_test.php`
- Read: `D:\BTEC\WDD\Project\scripts\check_user_ui.js`
- Read: `D:\BTEC\WDD\Project\docs\user-ui-stability-report.md`
- Read: `D:\BTEC\WDD\Project\docs\test-plans\2026-07-30-my-profile-ui.md`

**Interfaces:**
- Consumes: actual validation/UI test sources and dated release evidence.
- Produces: test-case IDs and current result categories consumed by M5 and D3.

- [ ] **Step 1: Run safe focused tests from the report project**

Run separately from `D:\BTEC\WDD\Project`:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\auth_page_contract_test.php
node tests\auth_validation_js_test.js
node tests\storage_sync_test.js
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' tests\global_chrome_contract_test.php
```

Expected: exit `0` for each available local test. Capture the exact output and date. If a runtime dependency is unavailable, record `Blocked` plus the exact environment error; do not substitute a pass.

- [ ] **Step 2: Create the P7 file**

Include:

```markdown
# P7 — Multipage Website Test Plan
## Criterion statement
## Scope
## Definition and purpose of testing
## Testing types
## Types of testers: advantages and disadvantages
## Test environment and entry criteria
## Key performance and quality areas
## Registration validation test cases and log
## Login validation test cases and log
## Functional test cases and log
## UI test cases and log
## UX test cases and log
## Responsive, accessibility, compatibility, and performance review
## Defect recording method
## Exit criteria
## Rubric coverage
## Minimal reading context
## Evidence limits
```

Use stable IDs (`REG-01`, `LOG-01`, `FUN-01`, `UI-01`, `UX-01`, `PERF-01`). Each row must include precondition, steps/input, expected result, actual result, status (`Pass`, `Fail`, `Blocked`, `Not run`), date, and evidence path. Include required negative validation cases, keyboard/mobile cases, overflow/broken-image/runtime-error checks, and qualitative performance checks without inventing laboratory metrics.

- [ ] **Step 3: Validate result integrity**

Search every `Pass` row and verify it points to current command output or a clearly dated existing report. Confirm the test tables include registration, login, UI, and UX as required by the rubric.

- [ ] **Step 4: Commit P7**

```powershell
git add docs/assignment-2/P7-test-plan.md
git commit -m "docs: add P7 test plan and evidence log"
```

---

### Task 6: Write M5 QA-process analysis

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\M5-qa-process-analysis.md`
- Read: `D:\laragon\www\Lumenora\docs\assignment-2\P7-test-plan.md`
- Read: `D:\BTEC\WDD\Project\README.md`
- Read: `D:\BTEC\WDD\Project\docs\user-ui-stability-report.md`
- Read: `D:\BTEC\WDD\Project\tests\*.php`
- Read: `D:\BTEC\WDD\Project\tests\*.js`
- Read: `D:\BTEC\WDD\Project\scripts\check_user_ui.js`
- Read: `D:\BTEC\WDD\Project\scripts\check_admin_ui.js`

**Interfaces:**
- Consumes: P7 test evidence and project quality gates.
- Produces: QA-process findings consumed by D3 recommendations.

- [ ] **Step 1: Map QA evidence to lifecycle stages**

Create an evidence map covering requirement review, design review, implementation standards, static checks, service/contract tests, browser/UI checks, defect correction/regression, and release evaluation. Use only existing artifacts and current test results.

- [ ] **Step 2: Create the M5 file**

Include `QA definition and importance`, `QA versus testing`, `QA lifecycle`, `QA steps applied to Lumenora`, `Design-stage QA`, `Development-stage QA`, `Testing and regression evidence`, `Release-gate evidence`, `Effectiveness and limitations`, `Rubric coverage`, `Minimal reading context`, and `Evidence limits`. For each QA step, state activity, project evidence, result, strength, limitation, and improvement.

- [ ] **Step 3: Validate M5 evidence**

Confirm every named QA step has at least one real repository path and that dated historical evidence remains dated. Confirm screenshots/logs/reports are described, not merely listed.

- [ ] **Step 4: Commit M5**

```powershell
git add docs/assignment-2/M5-qa-process-analysis.md
git commit -m "docs: add M5 QA process analysis"
```

---

### Task 7: Write D2 design/development evaluation

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\D2-design-development-evaluation.md`
- Read: P5, P6, and M4 files created by Tasks 2–4
- Read: `D:\BTEC\WDD\Project\docs\database-implementation-report.md`
- Read: `D:\BTEC\WDD\Project\docs\user-ui-stability-report.md`
- Read: `D:\BTEC\WDD\Project\lib\checkout_service.php`
- Read: `D:\BTEC\WDD\Project\lib\auth_service.php`
- Read: `D:\BTEC\WDD\Project\lib\admin_catalog_service.php`
- Read: `D:\BTEC\WDD\Project\js\storage.js`
- Read: `D:\BTEC\WDD\Project\sepay_webhook.php`
- Read: `D:\BTEC\WDD\Project\database\migrations\011_catalog_backend_sync.sql`

**Interfaces:**
- Consumes: design, implementation, comparison, and technical evidence.
- Produces: an evaluative account of process strengths, weaknesses, challenges, resolutions, and improvements.

- [ ] **Step 1: Build a challenge evidence matrix**

Cover at least: JSON-to-MySQL compatibility and data reconciliation; canonical server-side quote/order calculations; authentication/profile-complete Checkout boundaries; responsive User/Admin complexity; product activation/media integrity; SePay configuration/webhook security; and browser-local Cart/Wishlist limitations. Remove any challenge not supported by current code.

- [ ] **Step 2: Create the D2 file**

Include `Evaluation of the design document`, `Evaluation of the development process`, `Adherence and deviations`, `Technical challenges and resolutions`, `Evidence of challenge handling`, `Successes`, `Areas for improvement`, `Future-process recommendations`, `Rubric coverage`, `Minimal reading context`, and `Evidence limits`. Each challenge must use the structure `Problem -> Impact -> Resolution -> Evidence -> Outcome -> Remaining limitation`.

- [ ] **Step 3: Reconcile historical claims**

Check older product counts and project phases against current README/migration/source. State snapshot dates and use the current value when verified. Do not present a historical “pending” item as current if source proves it is implemented.

- [ ] **Step 4: Commit D2**

```powershell
git add docs/assignment-2/D2-design-development-evaluation.md
git commit -m "docs: add D2 design development evaluation"
```

---

### Task 8: Write D3 test-result and success evaluation

**Files:**
- Create: `D:\laragon\www\Lumenora\docs\assignment-2\D3-test-results-evaluation.md`
- Read: P7 and M5 files created by Tasks 5–6
- Read: `D:\BTEC\WDD\Project\docs\user-ui-stability-report.md`
- Read: current focused-test outputs from Task 5

**Interfaces:**
- Consumes: test IDs/statuses and QA findings.
- Produces: final evaluation and prioritized recommendations.

- [ ] **Step 1: Aggregate result statuses**

Create totals for `Pass`, `Fail`, `Blocked`, and `Not run` using only P7 rows. Keep current execution results separate from dated historical release-gate evidence.

- [ ] **Step 2: Create the D3 file**

Include `Test result summary`, `Passed areas`, `Failed or blocked areas`, `Cause analysis`, `Overall functionality and performance`, `Overall usability`, `Advantages`, `Disadvantages and limitations`, `Prioritized recommendations`, `Overall success verdict`, `Rubric coverage`, `Minimal reading context`, and `Evidence limits`. Recommendation rows must contain priority, observed issue, proposed action, expected benefit, justification, and acceptance evidence.

- [ ] **Step 3: Validate D3 reasoning**

Confirm status totals match P7, every failed/blocked case has a cause, every recommendation traces to a limitation/test result, and the final verdict is balanced rather than absolute.

- [ ] **Step 4: Commit D3**

```powershell
git add docs/assignment-2/D3-test-results-evaluation.md
git commit -m "docs: add D3 test results evaluation"
```

---

### Task 9: Finalize the index, run pack-wide validation, and synchronize the report copy

**Files:**
- Modify: `D:\laragon\www\Lumenora\docs\assignment-2\README.md`
- Validate: all eight authoring Markdown files
- Create destination copies: `D:\BTEC\WDD\Project\docs\assignment-2\*.md`

**Interfaces:**
- Consumes: all seven completed criterion packages.
- Produces: the final minimal-context router and verified destination pack.

- [ ] **Step 1: Finalize README evidence routing**

Add a table for each criterion containing: purpose, open this file first, additional source files only when needed, visual-evidence directory, and dependent criterion files. Add a workflow example showing that a P5 report-writing task opens P5 first and only the paths listed in its `Minimal reading context` section.

- [ ] **Step 2: Run the required-file and placeholder audit**

Run:

```powershell
$docs = 'D:\laragon\www\Lumenora\docs\assignment-2'
$required = @('README.md','P5-design-document.md','P6-website-implementation.md','M4-implementation-justification.md','D2-design-development-evaluation.md','P7-test-plan.md','M5-qa-process-analysis.md','D3-test-results-evaluation.md')
$missing = $required | Where-Object { -not (Test-Path -LiteralPath (Join-Path $docs $_)) }
if ($missing) { throw "Missing deliverables: $($missing -join ', ')" }
$markers = @('T' + 'BD','T' + 'ODO','Lorem' + ' ipsum','implement' + ' later','fill in' + ' details')
$bad = Get-ChildItem $docs -Filter *.md | Select-String -Pattern ($markers -join '|') -CaseSensitive:$false
if ($bad) { $bad; throw 'Placeholder text remains' }
```

Expected: exit `0` with no output.

- [ ] **Step 3: Run the pack-wide image-link audit**

Run:

```powershell
$docs = 'D:\laragon\www\Lumenora\docs\assignment-2'
Get-ChildItem $docs -Filter *.md | ForEach-Object {
    $file = $_
    $text = Get-Content -Raw -LiteralPath $file.FullName
    [regex]::Matches($text,'!\[[^\]]*\]\(([^)]+)\)') | ForEach-Object {
        $path = [System.IO.Path]::GetFullPath((Join-Path $file.DirectoryName $_.Groups[1].Value))
        if (-not (Test-Path -LiteralPath $path)) { throw "Broken image in $($file.Name): $path" }
    }
}
```

Expected: exit `0` with no output.

- [ ] **Step 4: Run the common-section and rubric-coverage audit**

Run:

```powershell
$docs = 'D:\laragon\www\Lumenora\docs\assignment-2'
Get-ChildItem $docs -Filter '*.md' | Where-Object Name -ne 'README.md' | ForEach-Object {
    $text = Get-Content -Raw -LiteralPath $_.FullName
    foreach ($section in @('Rubric coverage','Minimal reading context','Evidence limits')) {
        if ($text -notmatch [regex]::Escape($section)) { throw "$($_.Name) missing $section" }
    }
}
```

Expected: exit `0` with no output. Manually compare each rubric coverage matrix against P5/P6/M4/D2/P7/M5/D3 paragraphs extracted from the Assignment DOCX.

- [ ] **Step 5: Audit secrets, language, and unsupported claims**

Inspect all eight files for credential values, personal data, accidental Vietnamese report prose, undocumented “user feedback”, undated test passes, absolute image paths, and stale counts. Repository file paths may be absolute only in source-evidence lists when necessary; deliverable navigation and image embeds remain relative.

- [ ] **Step 6: Commit the finalized authoring pack**

```powershell
git add docs/assignment-2/README.md
git commit -m "docs: finalize Assignment 2 knowledge pack"
```

- [ ] **Step 7: Copy to the report project with explicit filesystem approval**

After resolving both absolute paths and confirming the destination is exactly under `D:\BTEC\WDD\Project\docs`, copy the eight Markdown files:

```powershell
$source = (Resolve-Path 'D:\laragon\www\Lumenora\docs\assignment-2').Path
$destinationRoot = (Resolve-Path 'D:\BTEC\WDD\Project\docs').Path
if ($destinationRoot -ne 'D:\BTEC\WDD\Project\docs') { throw "Unexpected destination: $destinationRoot" }
$destination = Join-Path $destinationRoot 'assignment-2'
New-Item -ItemType Directory -Force -Path $destination | Out-Null
$required = @('README.md','P5-design-document.md','P6-website-implementation.md','M4-implementation-justification.md','D2-design-development-evaluation.md','P7-test-plan.md','M5-qa-process-analysis.md','D3-test-results-evaluation.md')
foreach ($name in $required) {
    Copy-Item -LiteralPath (Join-Path $source $name) -Destination (Join-Path $destination $name) -Force
}
```

Expected: eight Markdown files in `D:\BTEC\WDD\Project\docs\assignment-2`.

- [ ] **Step 8: Re-run destination validation**

Run the required-file, placeholder, common-section, and image-link audits again with `$docs = 'D:\BTEC\WDD\Project\docs\assignment-2'`.

Expected: all eight files exist; every embedded image resolves from the destination; no placeholder or missing common section remains.

- [ ] **Step 9: Verify Git scope**

Run:

```powershell
git status --short
git log --oneline -9
```

Expected: the documentation commits contain only `docs/assignment-2/*.md`; pre-existing unrelated working-tree changes remain untouched.
