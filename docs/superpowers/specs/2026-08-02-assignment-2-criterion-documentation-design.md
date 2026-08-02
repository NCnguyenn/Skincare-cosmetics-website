# Assignment 2 Criterion Documentation Design

## Goal

Create an English, criterion-isolated knowledge pack for the copied Lumenora project at `D:\BTEC\WDD\Project`. The pack must let a report-writing assistant work on one Assignment 2 criterion without reading the entire repository, while retaining direct links to the exact source files, visual evidence, test evidence, and existing project documents needed for that criterion.

## Source of truth

The rubric comes from `C:\Users\CHI NGUYEN\Downloads\Assignment 2 guidance.docx`. The assessed criteria are P5, P6, M4, D2, P7, M5, and D3. Claims about the implementation must be supported by files under `D:\BTEC\WDD\Project`; existing reports are supporting evidence, but current source code and executable tests take precedence when they disagree with an older report.

The rubric refers to a fashion-sales scenario, while the implemented project is Lumenora, a branded beauty and skincare commerce website. The criterion documents will explicitly adapt the generic sales scenario to Lumenora rather than falsely describing the implementation as a fashion store.

## Deliverable architecture

Create this directory and exactly these entry-point documents:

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

`README.md` is the navigation layer. It will contain the rubric map, document purposes, dependencies between criteria, evidence conventions, and instructions for minimal-context use. The seven criterion files are independently usable report-writing context packages. A criterion file may link to another criterion file, but it must not require that file for understanding its own rubric coverage.

## Common criterion document contract

Every criterion document will contain:

1. The criterion identifier and exact rubric meaning in clear English.
2. A short scope statement that excludes content belonging only to other criteria.
3. Report-ready English prose grounded in the actual Lumenora implementation.
4. A rubric coverage checklist or matrix mapping every requested point to the relevant section and evidence.
5. Embedded visual evidence using relative Markdown image paths when relevant.
6. A caption and analytical description for every embedded figure.
7. A focused source-evidence list containing only the files necessary to verify that criterion.
8. A `Minimal reading context` section telling a future assistant which small set of source files and images to open next.
9. An `Evidence limits` section for any statement that cannot be verified from the repository or current test output.

Relative links will be calculated from `docs/assignment-2/`. For example, a wireframe may be embedded as `../../images/wireframe/Usser/Home.png`. Existing directory and filename spelling, including `Usser`, `artide`, and `whishlist`, will be preserved in paths so links resolve correctly; polished prose will use the correct words “User”, “article”, and “wishlist”.

## Criterion boundaries

### P5 — Design document

P5 will introduce the Lumenora project scenario and brand, distinguish client requirements from user requirements, and provide complete functional and non-functional requirements. It will identify Visitor/Guest, Authenticated Customer, Admin, and SePay actors, describe their use cases, embed and explain `images/use-case/use-case.png`, and present the medium-fidelity wireframes under `images/wireframe/Admin` and `images/wireframe/Usser` in meaningful groups. It will describe shared structure and page-specific components without discussing implementation-test results.

### P6 — Website implementation

P6 will explain how the design document, branding principles, web standards, accessibility guidance, responsive design, HTML5, CSS3, JavaScript, PHP, and realistic database-backed content are reflected in the delivered multipage website. It will cover the six mandatory pages—Home, Contact, Login, Register, Profile, and Cart—and may reference other implemented pages as supporting breadth. It will embed and analyze the corresponding implemented-page images under `images/mockups` and cite the relevant PHP, CSS, JavaScript, database, and shared-component files.

### M4 — Implementation justification

M4 will compare the mandatory-page wireframes and implemented screenshots in paired subsections. Each comparison will state similarities, differences, deviations, the technical or usability reason for each meaningful change, and the resulting effect on consistency, user experience, and functionality. It will not repeat the full requirements catalogue from P5 or general technology description from P6.

### D2 — Design and development evaluation

D2 will evaluate the usefulness, strengths, and weaknesses of the design document; assess how closely development followed it; and analyze concrete technical challenges with repository evidence. Likely evidence areas include database migration from legacy JSON compatibility, canonical server-side quoting, authentication and protected routes, responsive User/Admin interfaces, product-media activation rules, SePay configuration and webhook security, and browser-local Cart/Wishlist limitations. Each challenge must state the problem, impact, resolution, evidence, outcome, and future improvement. Historical reports must be dated and reconciled with current code where necessary.

### P7 — Test plan

P7 will define testing, distinguish suitable testing types, and compare types of testers with advantages and disadvantages. It will provide detailed test-case and test-log tables for registration validation, login validation, UI, UX, responsive behavior, accessibility-oriented checks, functionality, and performance-related review areas. Expected results must be based on source behavior. Actual results must come from current executable tests or clearly dated existing evidence; unexecuted cases will be labelled accordingly rather than marked as passed.

### M5 — QA process analysis

M5 will explain QA and its importance, present a practical QA lifecycle, map that lifecycle to Lumenora’s design and development work, and analyze how automated PHP/JavaScript contract tests, browser smoke checks, code review evidence, design comparisons, database constraints, and release-gate reports contribute to quality. It will distinguish quality assurance from testing and include evidence paths for each applied step.

### D3 — Test result and website-success evaluation

D3 will summarize the executed test set, identify passed, failed, blocked, and not-run cases, analyze areas of strong performance, explain failures or environmental blockers, and evaluate overall website success after testing and debugging. It will present advantages, disadvantages, limitations, and prioritized actionable recommendations. Every recommendation will connect an observed issue to a specific improvement, expected benefit, and justification.

## Evidence flow

The documentation workflow is:

```text
Assignment rubric
    -> criterion checklist
    -> targeted repository inspection
    -> visual/source/test evidence map
    -> report-ready criterion narrative
    -> link and rubric-coverage validation
```

P5 establishes the design baseline. P6 records the implementation. M4 compares those two evidence sets. P7 records the test plan and results. M5 analyzes the process that produced and verified quality. D2 and D3 evaluate the accumulated design, development, and testing evidence without inventing missing facts.

## Evidence and accuracy rules

- Use repository-relative paths in the Markdown deliverables.
- Embed only relevant figures; do not dump every available image into every file.
- Explain what each figure proves and which rubric point it supports.
- Prefer current source code and current test output over historical prose.
- Preserve dates on existing test or release evidence.
- Never convert a planned, blocked, or unexecuted test into a pass.
- Never claim real user feedback unless a repository artifact records it.
- Identify browser-local Cart/Wishlist storage as an intentional limitation, not a server-synchronized feature.
- Identify MySQL as authoritative for catalog, pricing, stock, promotions, shipping, tax, orders, and payment records where supported by the current code.
- Keep credentials, webhook tokens, passwords, `.env` values, and personal data out of the documentation.
- Use Harvard-style citations only for external definitions or standards; repository evidence will be cited by file path rather than fabricated as an academic source.

## Handling gaps and conflicts

If an expected image is missing, the document will retain the rubric subsection, state the missing evidence precisely, and point to the nearest valid source evidence. If an image filename is misspelled, the link will use the real filename and the caption will use correct English. If source code and an older report disagree, the current implementation will be described and the historical report will be labelled as an earlier snapshot. If a test depends on an unavailable database, web server, browser, or credential, the result will be recorded as blocked with the exact reason.

## Verification

Before delivery:

1. Confirm all eight Markdown files exist in `docs/assignment-2/`.
2. Check that every P5/P6/M4/P7/M5/D2/D3 rubric bullet appears in the appropriate coverage matrix.
3. Resolve every local Markdown link and image path from the criterion file location.
4. Check that every embedded image exists and has a caption plus analytical description.
5. Verify source-file references exist and are limited to criterion-relevant evidence.
6. Scan for unsupported claims, placeholder text, secrets, accidental Vietnamese report prose, and stale project counts.
7. Run safe, relevant tests where the local environment permits and record exact results with dates.
8. Confirm that `README.md` routes a future assistant to one criterion without requiring a full-repository scan.

## Out of scope

This work does not rewrite application code, regenerate wireframes or mockups, modify the supplied Assignment DOCX, manufacture user research, or create the final formatted Word report. It prepares accurate Markdown source material for later report authoring.
