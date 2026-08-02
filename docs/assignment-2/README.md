# Lumenora Assignment 2 Criterion Knowledge Pack

## Purpose

This English knowledge pack organises evidence for Assignment 2 around the assessed criteria: P5, P6, M4, D2, P7, M5, and D3. It adapts the generic sales scenario in the rubric to Lumenora, a beauty and skincare commerce website; it must not describe Lumenora as a fashion store. Each criterion file is a self-contained, report-writing context package grounded in current repository evidence.

## How to use this pack

Start with the one file that matches the criterion being written. Read its `Rubric coverage`, `Minimal reading context`, and `Evidence limits` sections before opening the small set of linked source files and visual evidence. A criterion file may link to another file for orientation, but it must remain understandable without that other file.

Use current source code and executable test output as the primary evidence when they conflict with historical reports. Preserve dates on historical test and release evidence, and do not turn planned, blocked, failed, or unexecuted checks into passing results.

## Rubric map

| Criterion | Canonical file | Belongs in this file | Does not belong in this file |
| --- | --- | --- | --- |
| P5 | [P5-design-document.md](P5-design-document.md) | The design baseline: Lumenora scenario, requirements, actors, use cases, and wireframes. | Implementation or test results. |
| P6 | [P6-website-implementation.md](P6-website-implementation.md) | The implementation record: standards, technologies, mandatory pages, source evidence, and implemented screenshots. | Full design requirements catalogue or test-result evaluation. |
| M4 | [M4-implementation-justification.md](M4-implementation-justification.md) | Comparison of the P5 design baseline with the P6 implementation, including justified deviations. | Repeated full requirements or general technology description. |
| D2 | [D2-design-development-evaluation.md](D2-design-development-evaluation.md) | Evaluation of design and development decisions, challenges, outcomes, and improvements. | A substitute for the detailed test plan or overall test-result evaluation. |
| P7 | [P7-test-plan.md](P7-test-plan.md) | The test plan and test log: testing theory, testers, cases, expected results, and dated actual results. | Unsupported pass claims or broad QA-process analysis. |
| M5 | [M5-qa-process-analysis.md](M5-qa-process-analysis.md) | QA-process analysis: lifecycle, evidence, and the distinction between assurance and testing. | A duplicate of P7 test-case tables or D3’s final success judgement. |
| D3 | [D3-test-results-evaluation.md](D3-test-results-evaluation.md) | Test-result and overall-success evaluation, limitations, and prioritized recommendations. | Invented results, feedback, or unverified conclusions. |

P5 is the design baseline; P6 is the implementation record; M4 compares them. P7 is the test plan/log; M5 is the QA analysis. D2 evaluates design and development, while D3 evaluates test results and overall website success.

## Criterion dependencies

```text
P5 design baseline ──┐
                    ├── M4 implementation justification
P6 implementation ──┘

P5 + P6 ──> D2 design/development evaluation
P7 test plan/log ──> M5 QA-process analysis ──> D3 test-result and overall-success evaluation
```

These dependencies guide evidence flow only. Each criterion document must include sufficient context to be used independently.

## Evidence conventions

- Use repository-relative Markdown paths from `docs/assignment-2`; for example, `../../images/wireframe/Usser/Home.png`.
- Preserve real path spelling, including `Usser`, `artide`, and `whishlist`, while using correct English in prose.
- Every embedded figure needs a caption and an explanation of the rubric point it supports.
- Cite repository evidence by file path. Use Harvard-style citations only for external definitions or standards.
- Prefer current source and current executable tests over historical prose. Clearly label older reports as snapshots when they differ from current evidence.
- Keep `.env` values, credentials, webhook tokens, passwords, personal data, and other secrets out of the documents.
- Do not claim real user feedback without a repository artifact recording it.

## Repository facts used across criteria

- Lumenora is a branded beauty and skincare commerce website.
- MySQL is the authoritative record for catalog, pricing, stock, promotions, shipping, tax, orders, and payment records where current code supports those claims.
- Browser-local Cart and Wishlist storage are intentional limitations, not server-synchronised features.
- Existing reports can support claims, but current source code and executable tests take precedence over stale counts or statements.
- Missing visual, browser, server, database, or credential-dependent evidence must be identified precisely rather than inferred.

## Minimal-context workflow

1. Open the relevant file from the [Rubric map](#rubric-map).
2. Read its scope, `Rubric coverage`, `Minimal reading context`, and `Evidence limits` sections.
3. Inspect only the listed source files, images, and current test evidence.
4. Use linked criterion files only when a comparison or evaluation needs their context; do not perform a full-repository scan by default.
5. Record missing, blocked, or conflicting evidence explicitly and keep conclusions within what the repository proves.

## Known evidence limitations

The pack cannot manufacture absent screenshots, current browser results, database-backed runtime results, credentials, or user research. Evidence that depends on an unavailable server, database, browser, or authorised integration must be marked as blocked or not run with its exact reason. Historical reports are dated supporting evidence, not proof that the current implementation still has the same behaviour.
