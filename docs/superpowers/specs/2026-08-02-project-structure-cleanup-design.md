# Lumenora Project Structure Cleanup Design

## Goal

Clean the Lumenora repository to a professional, readable structure by removing reproducible local data, obsolete prototypes, accidental work artifacts, and duplicate diagram outputs without changing application behavior.

## Safety boundaries

- Do not modify, move, delete, restore, or regenerate anything under `images/`.
- Preserve all existing uncommitted application source, configuration, migration, test, and documentation work unless a path is explicitly listed in this design.
- Inspect references before every tracked-file deletion or relocation.
- Use exact, validated absolute paths for recursive cleanup.
- Keep deletions recoverable through Git when the files are currently tracked.
- Compare the `images/` Git status before and after cleanup; the two snapshots must be identical.

## Cleanup scope

### Reproducible local data

Remove local data that is ignored by Git and can be recreated safely:

- `.tmp/`
- `sessions/`
- `node_modules/`
- `.antigravity/`
- `.antigravitycli/`
- `metadata.json`

Keep `.vscode/` because its small launch and settings files may still help local development. Keep empty repository-integration directories unless they contain confirmed disposable artifacts.

### Accidental work artifacts

Remove the following tracked scratch files from the repository root:

- `diff.txt`
- `diff2.txt`
- `php_diffs.txt`
- `test_script_initial.patch`

Remove `.superpowers/` because it contains agent progress ledgers, briefs, reports, and review diffs rather than application or product documentation. The existing `.gitignore` rule prevents those artifacts from returning.

### Obsolete prototype

Remove `react-backup/`. The deployed application is the PHP/MySQL implementation, no runtime source references this directory, and the old prototype remains recoverable from Git history.

Remove the stale React/Tailwind migration plan if its only remaining purpose is to analyze `react-backup/`; otherwise revise it so it does not claim that the removed directory is present.

### Root-level maintenance scripts

Move `generate_blog_seed.php` to `scripts/generate_blog_seed.php`. Update its project-root calculation from `__DIR__` to `dirname(__DIR__)`, preserving its input and output paths.

Remove `test_db.php`. It is an ad hoc diagnostic superseded by the maintained PHP tests and runtime verification scripts. Update `docs/database-implementation-report.md` so it does not direct readers to a removed root-level test file.

### Documentation organization

Move `md/2026-07-19-admin-implementation-plan.md` to `docs/superpowers/plans/2026-07-19-admin-implementation-plan.md`, provided the destination does not already exist. Remove the empty `md/` directory afterward.

Keep existing mockups and historical specs/plans unless they are explicitly named as duplicate use-case artifacts below.

### Use-case diagram consolidation

Keep the latest modular four-actor overview as the canonical diagram set:

- `docs/lumenora-use-case-overview-archify.json`
- `docs/lumenora-use-case-overview-archify.svg`
- `docs/lumenora-use-case-overview-archify.html`
- `docs/lumenora-use-case-overview-archify.png`
- `docs/lumenora-use-case-overview-validation.json`
- `scripts/lumenora-use-case-model.mjs`
- `scripts/build_lumenora_use_case_archify.mjs`
- `scripts/validate_lumenora_use_case_archify.mjs`
- `scripts/render_lumenora_use_case_archify.mjs`
- `docs/superpowers/specs/2026-08-01-lumenora-use-case-overview-archify-design.md`
- `docs/superpowers/plans/2026-08-01-lumenora-use-case-overview-archify-plan.md`

Remove prior drafts, alternative renderers, and duplicate generated outputs:

- `docs/lumenora-use-case-overview-archify-v2.*`
- `docs/lumenora-use-case.archify.json`
- `docs/lumenora-use-case.html`
- `docs/lumenora-use-case-preview.png`
- `docs/lumenora-use-case-uml*`
- `docs/lumenora-use-case-drawio.puml`
- `docs/lumenora_usecase_archify.html`
- `docs/lumenora_usecase_diagram.html`
- `docs/lumenora_usecase_uml.html`
- `docs/plantuml-drawio-smoke-test.puml`
- `scripts/build_lumenora_use_case_overview_archify_v2.mjs`
- `scripts/validate_lumenora_use_case_overview_archify_v2.mjs`
- `scripts/render_lumenora_use_case_overview_archify_v2.mjs`
- `scripts/build_usecase.js`
- `tests/lumenora_use_case_v2_bridge_test.mjs`
- `docs/superpowers/specs/2026-08-01-lumenora-comprehensive-use-case-diagram-design.md`
- `docs/superpowers/specs/2026-08-01-lumenora-use-case-actor-layout-design.md`
- `docs/superpowers/specs/2026-08-01-lumenora-use-case-archify-design.md`
- `docs/superpowers/plans/2026-08-01-lumenora-comprehensive-use-case-diagram.md`
- `docs/superpowers/plans/2026-08-01-lumenora-use-case-actor-layout.md`
- `docs/superpowers/plans/2026-08-01-lumenora-use-case-archify.md`

Before removing a globbed family, enumerate its exact matches and exclude the canonical set explicitly.

## Git ignore policy

Retain the current rules for credentials, dependencies, build output, sessions, local editor data, local tool metadata, `.tmp/`, `.superpowers/`, and worktrees. Add a rule only when a removed reproducible artifact is not already ignored. Do not add an ignore rule for canonical source or generated diagram deliverables that are meant to be versioned.

## Verification

1. Record the initial Git status entries under `images/` and compare them byte-for-byte with the final entries.
2. Verify every retained PHP file with `php -l`.
3. Run the maintained PHP test suite and script-based PHP tests.
4. Run the maintained JavaScript tests that do not require a live browser.
5. Before removing `node_modules/`, run the canonical use-case build, validation, and render checks; confirm their reports pass.
6. Check that no retained source or documentation references a removed path.
7. Confirm `git status --short` contains only the user's pre-existing work plus the intentional cleanup changes.
8. Report deleted, moved, retained, and skipped paths separately, including any verification limitation caused by local services.

## Expected result

The repository root contains only application entry points, configuration, data manifests, documentation, maintained tooling, and standard project metadata. Reproducible local data and obsolete artifacts are gone, the canonical use-case diagram has one source pipeline, and application behavior remains unchanged.
