# M5 Context Guide — Quality Assurance Process Analysis

## Exact criterion

Analyse the Quality Assurance process and review how it was implemented during the multipage website design and development stages. Explain QA importance and steps, identify the steps followed in the project, and use screenshots, logs or test reports as evidence.

## What this criterion requires

ChatGPT Work should analyse a lifecycle, not merely list test commands. Each QA step must connect an intended quality control to a real Lumenora artifact, what that artifact demonstrates, its limitation and how the process could improve.

## Criterion boundary

- P7 supplies the test plan/cases/logs.
- M5 analyses how quality was assured across design and development.
- D3 evaluates test outcomes and overall website success.

## QA versus testing

| Concept | Context input |
|---|---|
| Quality Assurance | preventive process: requirements, standards, reviews, controlled implementation, regression and release gates |
| Testing/Quality Control | product-focused checks that expose defects or verify behaviour |

The final report needs credible external sources for general QA definitions. Repository evidence supports how Lumenora applied the concepts.

## QA lifecycle evidence map

| Stage | Lumenora activity/evidence | What it demonstrates | Limitation/question for analysis |
|---|---|---|---|
| 1. Requirements review | Assignment rubric, P5 requirements/use-case model | functional scope and actors were made explicit | no recorded formal client sign-off |
| 2. Design review | User/Admin wireframes, use-case validation artifacts, design specifications | page structure and system behaviour were planned | some wireframes contain sensitive fixture data; medium fidelity cannot validate final interaction |
| 3. Implementation standards | shared header/footer/partials/CSS; service-layer PHP; migrations | reuse, consistency and separation of concerns | legacy large page files increase review effort |
| 4. Data/security controls | SQL constraints, CSRF/auth services, output escaping, `.env` config, generic webhook errors | preventive integrity/security controls | local configuration and environment remain deployment risks |
| 5. Static/contract checks | PHP syntax checks and PHP/JS contract tests | fast repeatable verification without full browser setup | contracts may miss integration/visual defects |
| 6. Service/API testing | auth, profile, address, quote, Checkout, orders, Admin tests | domain rules and failure paths are verified | database fixtures/environment can affect reproducibility |
| 7. Browser/UI testing | `scripts/check_user_ui.js`, `check_admin_ui.js` | journeys, redirects, images, runtime errors and overflow | default evidence is Chrome-focused |
| 8. Regression | product/card/navigation/catalog/security contracts | changes preserve established data/UI boundaries | suite maintenance must follow future changes |
| 9. Release evaluation | `docs/user-ui-stability-report.md`, Admin release-gate section | a dated evidence-based decision was recorded | historical snapshot is not a permanent guarantee |

## Current evidence inputs

| Evidence | Date/status | QA use |
|---|---|---|
| Four focused baseline contracts in P7 | Passed 2026-08-02 | current authentication/storage/global-chrome evidence |
| `docs/user-ui-stability-report.md` | dated 2026-07-19 with 2026-07-31 sync update | historical User/Admin release evidence |
| `docs/test-plans/2026-07-30-my-profile-ui.md` | dated manual plan | structured responsive/accessibility acceptance criteria |
| PHP tests under `tests/` | current source; results must be executed/recorded | service and contract coverage |
| Browser scripts | current source; runtime dependencies required | end-to-end UI coverage definition |

## Design-stage QA details

- **Use-case validation:** authoritative model and validation JSON check actor placement, boundary, relationship counts and diagram geometry.
- **Wireframe coverage:** User and Admin catalogues expose whether major requirements have a proposed page/workspace.
- **Design specifications/plans:** decisions for authentication, Checkout, Admin, responsive pages and visual consistency are recorded under `docs/superpowers/`.
- **Privacy finding:** populated wireframes show why evidence itself must be reviewed before report distribution.

## Development-stage QA details

- **Layered validation:** authentication forms have JavaScript feedback plus PHP validation and database rules.
- **Canonical calculations:** Cart and Checkout reuse `quoteCheckout()` rather than duplicating totals.
- **Data visibility rules:** active products require valid media; inactive records stay out of User catalog queries.
- **Authorization:** protected User/Admin routes check sessions, roles and profile state.
- **Regression gates:** small PHP/JS contracts protect navigation, storage, quoting, UI components and security configuration.

## Evidence cards ChatGPT can analyse

### Authentication validation

- Artifact: `js/auth-validation.js`, `lib/auth_service.php`, auth tests.
- Preventive control: shared validation rules and secure password handling.
- Detection: contract tests exercise valid/invalid inputs.
- Limitation: browser/client validation can be bypassed; server remains authoritative.

### Catalog/media quality

- Artifact: catalog services, migration `011_catalog_backend_sync.sql`, visibility/media tests.
- Preventive control: activation rule and data reconciliation.
- Detection: visibility/integrity contracts.
- Limitation: Admin still needs accurate media/content input.

### Commerce integrity

- Artifact: `lib/checkout_service.php`, Cart quote API and Checkout/order tests.
- Preventive control: one authoritative quote path and immutable order snapshots.
- Detection: quote/order regression cases.
- Limitation: external payment/network behaviour needs environment-specific testing.

### Responsive UI

- Artifact: shared CSS, profile test plan, browser scripts and screenshots.
- Preventive control: responsive patterns and shared components.
- Detection: desktop/mobile overflow, image and runtime checks.
- Limitation: broader browser/device/accessibility testing is still needed.

## What ChatGPT should analyse

- How QA began before testing through requirements/design controls.
- How preventive controls and detection tests complement each other.
- Which steps have strong traceable evidence and which rely on historical/manual artifacts.
- How regression gates supported iterative development.
- Gaps: formal client sign-off, broader browsers/devices, quantitative performance, accessibility tooling and independent tester evidence.

## Suggested report structure

1. QA definition, importance and QA-versus-testing.
2. QA lifecycle/steps.
3. Design-stage application.
4. Development-stage application.
5. Testing/regression/release evidence.
6. Effectiveness analysis.
7. Process limitations and improvement opportunities.

## Claims and mistakes to avoid

- Do not call every test a QA process by itself.
- Do not claim continuous integration unless a CI artifact exists.
- Do not claim independent QA/client testing without evidence.
- Preserve evidence dates and environment limitations.
- Do not say the current full suite passed unless it is actually rerun.
- Do not move the final pass/fail website-success evaluation from D3 into M5.

## Minimal reading instructions

1. Read this guide and P7.
2. Open `README.md` verification section and the dated stability report.
3. Inspect only one or two representative tests for each QA stage discussed.
4. Open browser scripts only to confirm their exact coverage.
5. Use design specs/plans only when tracing a specific design-stage decision.

## Completion checklist

- [ ] QA is defined and distinguished from testing with external sources.
- [ ] A clear QA lifecycle is presented.
- [ ] Design-stage and development-stage evidence are analysed.
- [ ] Screenshots/logs/tests/reports are linked to specific QA steps.
- [ ] Preventive and detection controls are distinguished.
- [ ] Evidence strengths and limitations are assessed.
- [ ] Historical/current evidence dates are preserved.
- [ ] Improvements are discussed without replacing D3 recommendations.
