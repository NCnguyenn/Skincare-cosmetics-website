# Assignment 2 Criterion Context-Pack Design

## Goal

Create an English context pack for ChatGPT Work at `D:\BTEC\WDD\Project\docs\assignment-2`. The pack must help ChatGPT produce a complete, well-structured Assignment 2 report one criterion at a time without reading the whole repository.

The pack is not the report itself. It supplies verified project facts, relevant code paths, visual evidence, explanations of what the evidence demonstrates, suggested report structure, and warnings about unsupported claims.

## Source of truth

- Rubric: `C:\Users\CHI NGUYEN\Downloads\Assignment 2 guidance.docx`.
- Project evidence: `D:\BTEC\WDD\Project`.
- Criteria: P5, P6, M4, D2, P7, M5, and D3.
- Current source code and current executable tests take precedence over older narrative reports when they conflict.

The guidance mentions a generic fashion-sales scenario. The actual project is Lumenora, a branded beauty and skincare commerce website. Every guide must identify this adaptation explicitly.

## Deliverable architecture

```text
docs/assignment-2/
├── README.md
├── P5-design-document.md
├── P6-website-implementation.md
├── M4-implementation-justification.md
├── D2-design-development-evaluation.md
├── P7-test-plan.md
├── M5-qa-process-analysis.md
└── D3-test-results-evaluation.md
```

`README.md` routes ChatGPT Work to the correct criterion file. Each criterion guide must be independently understandable and must name only the additional files needed for that criterion.

## Common guide contract

Each criterion file will use this information architecture, adjusted only where a criterion needs a specialised evidence table:

```markdown
# Criterion [ID] Context Guide

## Exact criterion
## What this criterion requires
## Criterion boundary
## Verified project facts
## Relevant source files
## Visual and documentary evidence
## Detailed evidence notes
## What ChatGPT should explain
## Suggested report structure
## Claims and mistakes to avoid
## Minimal reading instructions
## Completion checklist
```

### Required level of detail

The guides must contain enough detail that ChatGPT does not need to rediscover the project:

- Code entries identify the file, its responsibility, the relevant functions or flows, and what claim the code can support.
- Wireframe and screenshot entries identify the page, major components, intended user flow, rubric relevance, and any privacy limitation.
- Test entries identify the test file or command, behaviour covered, evidence date/status, and whether the result is current, historical, blocked, or not run.
- Cross-criterion links explain why another context guide may be useful without requiring ChatGPT to read it by default.

The guides must not contain long report-ready introductions, conclusions, evaluative essays, or polished submission paragraphs. ChatGPT Work is responsible for converting the structured evidence into the final report narrative.

## Criterion-specific content

### P5 — Design document context

Provide the project scenario and brand facts, client/user requirement categories, functional and non-functional requirement evidence, actors and use-case groups, use-case diagram notes, and a structured wireframe catalogue. Wireframe notes may be detailed because P5 depends heavily on visual design evidence. Sensitive wireframes must be referenced without rendering unless a privacy-safe copy exists.

### P6 — Implementation context

Map HTML5, CSS3, JavaScript, PHP/MySQL, design principles, standards, responsive/accessibility practices, realistic content, and shared architecture to exact source files. Cover Home, Contact, Login, Register, Profile, and Cart with relevant implementation screenshots and detailed code/evidence notes. Do not write the P6 report prose.

### M4 — Design-versus-implementation context

Provide six exact wireframe/screenshot pairs for Home, Contact, Login, Register, Profile, and Cart. For each pair, record observable similarities, differences, likely evidence-backed reasons, affected source files, and questions ChatGPT should address. Avoid inventing user feedback or design rationale not recorded by the project.

### D2 — Design/development evaluation context

Catalogue evidence for evaluating the design document, development adherence, technical challenges, resolutions, outcomes, limitations, and future-process improvements. Challenges should include only those supported by repository evidence, such as data migration/reconciliation, canonical quoting, authentication boundaries, responsive interfaces, media activation rules, payment-webhook security, and browser-local storage.

### P7 — Test-plan context

Provide definitions/topics ChatGPT must research or cite, the required tester/type comparisons, test environment details, stable test-case IDs, test inputs, expected behaviour, relevant automated/manual evidence, and result status. Cover registration, login, UI, UX, responsive/accessibility, functionality, and performance review areas. Do not fabricate executed results.

### M5 — QA-process context

Map QA lifecycle stages to actual Lumenora artifacts: requirements/design review, implementation standards, static checks, service and contract tests, browser checks, regression, and release evidence. Explain what each artifact demonstrates and its limitation so ChatGPT can analyse the process.

### D3 — Test-result evaluation context

Provide a result-summary source map, strengths, failures/blockers, limitations, and recommendation inputs. Recommendations should be evidence-to-action mappings rather than finished evaluative paragraphs. Every recommendation must be traceable to a test result or verified limitation.

## Evidence and privacy rules

- Use repository-relative paths in the final guides.
- Embed relevant privacy-safe images with relative Markdown paths.
- When an image contains names, emails, phone numbers, addresses, order identifiers, bank details, tokens, or other sensitive values, keep it as a non-rendering evidence reference and state that it requires redaction before report use.
- Preserve real filename spelling inside paths, including `Usser`, `artide`, and `whishlist`; use correct English in prose.
- Explain what every image or code file proves; do not create unannotated file dumps.
- Do not expose `.env` values, credentials, webhook tokens, passwords, or personal data.
- Do not treat planned, blocked, failed, or unexecuted tests as passed.
- Do not claim user feedback unless a project artifact records it.
- Label historical reports and test results with their dates.

## ChatGPT Work usage model

```text
User asks ChatGPT Work to write criterion P6
    -> open docs/assignment-2/P6-website-implementation.md
    -> follow Minimal reading instructions
    -> inspect only the listed source files/images when more detail is needed
    -> use Suggested report structure
    -> check Claims and mistakes to avoid
    -> produce the final structured report content
```

The context guide should reduce repository reading, not eliminate evidence verification. ChatGPT may open a listed file when it needs exact code behaviour or a high-resolution visual.

## Handling missing or conflicting evidence

- Missing evidence: state what is absent and what nearest valid evidence exists.
- Misspelled filename: use the real path and correct the display wording.
- Historical/current conflict: prefer current code/test evidence and label the older snapshot.
- Environment-dependent test failure: record `Blocked` with the exact cause.
- Inferred design reason: label it as an inference and identify the supporting visible/code evidence.

## Verification

Before delivery:

1. Confirm the index and seven context guides exist.
2. Confirm every rubric bullet is mapped to a guide section or evidence item.
3. Resolve every embedded image and local link from both authoring and destination directories.
4. Confirm code, image, and test entries explain responsibility, relevance, and limitations.
5. Scan for report-ready essay prose and replace it with structured facts, instructions, or evidence notes.
6. Scan for unsupported claims, secrets, personal data exposure, stale counts, and accidental Vietnamese deliverable prose.
7. Confirm each guide contains a minimal-reading path and completion checklist.

## Out of scope

- Writing the final Assignment 2 report.
- Rewriting application code.
- Modifying original screenshots, mockups, wireframes, or the supplied DOCX.
- Inventing research, user feedback, test results, or technical challenges.
- Applying Word formatting, Harvard citations, front matter, conclusions, or final submission layout.
