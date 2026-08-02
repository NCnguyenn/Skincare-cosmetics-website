# Lumenora Project Structure Cleanup Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Remove obsolete and reproducible project artifacts, consolidate documentation tooling, and leave a clean PHP/MySQL repository without changing `images/` or application behavior.

**Architecture:** Treat cleanup as a sequence of guarded transformations: capture the dirty-worktree baseline, prove the retained diagram pipeline works, remove reproducible local data, reorganize or remove tracked artifacts, consolidate the diagram family, then compare the final tree and test results to the baseline. Every destructive command resolves and validates its exact path inside the workspace and rejects any path under `images/`.

**Tech Stack:** PowerShell, Git, PHP 8.3, Node.js, Puppeteer, inline SVG/HTML.

## Global Constraints

- Do not modify, move, delete, restore, or regenerate anything under `images/`.
- Preserve all pre-existing uncommitted work outside paths explicitly named in the design spec.
- Use `D:\laragon\www\Lumenora` as the validated workspace root.
- Run the canonical diagram pipeline before deleting `node_modules/`.
- Stage only cleanup paths; never use `git add -A` or `git add .`.
- If a pre-existing modified file receives a cleanup edit, review and stage only the cleanup hunk.
- The final `git status --porcelain=v1 -- images` output must exactly equal the baseline snapshot.

---

## File structure

- Delete: `.tmp/`, `sessions/`, `node_modules/`, `.antigravity/`, `.antigravitycli/`, `metadata.json`
- Delete: `.superpowers/`, `react-backup/`
- Delete: `diff.txt`, `diff2.txt`, `php_diffs.txt`, `test_script_initial.patch`, `test_db.php`
- Delete: `docs/LUMENORA_REACT_TAILWIND_MIGRATION_PLAN.md`
- Move: `generate_blog_seed.php` to `scripts/generate_blog_seed.php`
- Move: `md/2026-07-19-admin-implementation-plan.md` to `docs/superpowers/plans/2026-07-19-admin-implementation-plan.md`
- Modify: `docs/database-implementation-report.md`
- Keep: canonical `docs/lumenora-use-case-overview-archify.*`, its validation report, and four modular scripts
- Delete: superseded UML, Draw.io, Archify v2, smoke-test, and alternative use-case artifacts listed in Task 4
- Delete: superseded use-case specs and plans listed in Task 4
- Keep unchanged: `.vscode/`, application code, application tests, unrelated documentation, and all of `images/`

### Task 1: Capture safeguards and verify the retained diagram pipeline

**Files:**
- Read: `images/` Git status only; do not read or mutate image contents
- Read: `package.json`
- Read: `scripts/lumenora-use-case-model.mjs`
- Read: `scripts/build_lumenora_use_case_archify.mjs`
- Read: `scripts/validate_lumenora_use_case_archify.mjs`
- Read: `scripts/render_lumenora_use_case_archify.mjs`
- Generate temporarily: `C:\tmp\lumenora-cleanup-status-before.txt`
- Generate temporarily: `C:\tmp\lumenora-cleanup-images-before.txt`
- Generate temporarily: `C:\tmp\lumenora-cleanup-size-before.json`

**Interfaces:**
- Produces: immutable baseline snapshots used by Task 5.
- Produces: a passing canonical model/build/validation/render result before dependency cleanup.

- [ ] **Step 1: Record the full and image-only Git baselines**

Run:

```powershell
$workspaceRoot = (Resolve-Path 'D:\laragon\www\Lumenora').Path
if ($workspaceRoot -ne 'D:\laragon\www\Lumenora') { throw "Unexpected workspace: $workspaceRoot" }
git status --porcelain=v1 | Set-Content -LiteralPath 'C:\tmp\lumenora-cleanup-status-before.txt' -Encoding utf8
git status --porcelain=v1 -- images | Set-Content -LiteralPath 'C:\tmp\lumenora-cleanup-images-before.txt' -Encoding utf8
$sizeTargets = @('.tmp','sessions','node_modules','.antigravity','.antigravitycli','metadata.json','diff.txt','diff2.txt','php_diffs.txt','test_script_initial.patch','.superpowers','react-backup')
$sizes = foreach ($target in $sizeTargets) {
    if (Test-Path -LiteralPath $target) {
        $item = Get-Item -LiteralPath $target -Force
        $bytes = if ($item.PSIsContainer) { (Get-ChildItem -LiteralPath $item.FullName -Recurse -Force -File -ErrorAction SilentlyContinue | Measure-Object Length -Sum).Sum } else { $item.Length }
        [pscustomobject]@{ path = $target; bytes = [long]$bytes }
    }
}
$sizes | ConvertTo-Json | Set-Content -LiteralPath 'C:\tmp\lumenora-cleanup-size-before.json' -Encoding utf8
```

Expected: both files exist; the image snapshot records the user's current image changes without altering them.

- [ ] **Step 2: Run the canonical diagram generator**

Run:

```powershell
node scripts/build_lumenora_use_case_archify.mjs
```

Expected: exits `0` and reports the non-v2 JSON, SVG, and HTML paths under `docs/`.

- [ ] **Step 3: Run semantic and geometry validation**

Run:

```powershell
node scripts/validate_lumenora_use_case_archify.mjs
```

Expected: exits `0`; `docs/lumenora-use-case-overview-validation.json` has `"status": "pass"` and an empty `errors` array.

- [ ] **Step 4: Render and verify the canonical PNG**

Run:

```powershell
node scripts/render_lumenora_use_case_archify.mjs
```

Expected: exits `0`, records zero page/runtime errors, and writes `docs/lumenora-use-case-overview-archify.png`.

- [ ] **Step 5: Confirm the safety snapshot is still stable**

Run:

```powershell
$currentImages = git status --porcelain=v1 -- images
$baselineImages = Get-Content -LiteralPath 'C:\tmp\lumenora-cleanup-images-before.txt'
if (Compare-Object $baselineImages $currentImages) { throw 'images/ changed during baseline verification' }
```

Expected: no output and exit code `0`.

### Task 2: Remove reproducible local data

**Files:**
- Delete: `.tmp/`
- Delete: `sessions/`
- Delete: `node_modules/`
- Delete: `.antigravity/`
- Delete: `.antigravitycli/`
- Delete: `metadata.json`

**Interfaces:**
- Consumes: the successful diagram checks from Task 1.
- Produces: a workspace without ignored runtime caches, installed dependencies, or local AI-tool metadata.

- [ ] **Step 1: Verify every recursive-delete target**

Run:

```powershell
$workspaceRoot = (Resolve-Path 'D:\laragon\www\Lumenora').Path
$relativeTargets = @('.tmp', 'sessions', 'node_modules', '.antigravity', '.antigravitycli')
$resolvedTargets = foreach ($relative in $relativeTargets) {
    $candidate = [System.IO.Path]::GetFullPath((Join-Path $workspaceRoot $relative))
    if (-not $candidate.StartsWith($workspaceRoot + [System.IO.Path]::DirectorySeparatorChar, [System.StringComparison]::OrdinalIgnoreCase)) { throw "Outside workspace: $candidate" }
    if ($candidate -match '[\\/]images([\\/]|$)') { throw "Protected images path: $candidate" }
    $candidate
}
$resolvedTargets
```

Expected: exactly five absolute paths below `D:\laragon\www\Lumenora`, none containing an `images` path segment.

- [ ] **Step 2: Remove the validated directories and metadata file**

Resolve and validate the same exact targets again immediately before deletion:

```powershell
$workspaceRoot = (Resolve-Path 'D:\laragon\www\Lumenora').Path
$relativeTargets = @('.tmp', 'sessions', 'node_modules', '.antigravity', '.antigravitycli')
$resolvedTargets = foreach ($relative in $relativeTargets) {
    $candidate = [System.IO.Path]::GetFullPath((Join-Path $workspaceRoot $relative))
    if (-not $candidate.StartsWith($workspaceRoot + [System.IO.Path]::DirectorySeparatorChar, [System.StringComparison]::OrdinalIgnoreCase)) { throw "Outside workspace: $candidate" }
    if ($candidate -match '[\\/]images([\\/]|$)') { throw "Protected images path: $candidate" }
    $candidate
}
foreach ($target in $resolvedTargets) {
    if (Test-Path -LiteralPath $target) { Remove-Item -LiteralPath $target -Recurse -Force }
}
$metadataPath = [System.IO.Path]::GetFullPath((Join-Path $workspaceRoot 'metadata.json'))
if ($metadataPath -ne 'D:\laragon\www\Lumenora\metadata.json') { throw "Unexpected metadata path: $metadataPath" }
if (Test-Path -LiteralPath $metadataPath) { Remove-Item -LiteralPath $metadataPath -Force }
```

Expected: all six paths are absent; `package.json` and `package-lock.json` remain.

- [ ] **Step 3: Verify ignored data is gone and images are unchanged**

Run:

```powershell
@('.tmp','sessions','node_modules','.antigravity','.antigravitycli','metadata.json') | ForEach-Object {
    if (Test-Path -LiteralPath $_) { throw "Cleanup target remains: $_" }
}
$currentImages = git status --porcelain=v1 -- images
$baselineImages = Get-Content -LiteralPath 'C:\tmp\lumenora-cleanup-images-before.txt'
if (Compare-Object $baselineImages $currentImages) { throw 'images/ changed during local-data cleanup' }
```

Expected: no output and exit code `0`.

### Task 3: Clean tracked root artifacts and organize maintained files

**Files:**
- Delete: `diff.txt`
- Delete: `diff2.txt`
- Delete: `php_diffs.txt`
- Delete: `test_script_initial.patch`
- Delete: `.superpowers/`
- Delete: `react-backup/`
- Delete: `docs/LUMENORA_REACT_TAILWIND_MIGRATION_PLAN.md`
- Delete: `test_db.php`
- Move: `generate_blog_seed.php` to `scripts/generate_blog_seed.php`
- Move: `md/2026-07-19-admin-implementation-plan.md` to `docs/superpowers/plans/2026-07-19-admin-implementation-plan.md`
- Modify: `docs/database-implementation-report.md`

**Interfaces:**
- Produces: `scripts/generate_blog_seed.php`, which resolves `blogs.json` and `database/seeds/002_blog.sql` from the repository root.
- Produces: the Admin implementation plan under the existing documentation hierarchy.

- [ ] **Step 1: Run a structure assertion and observe the expected failure**

Run:

```powershell
$obsolete = @('diff.txt','diff2.txt','php_diffs.txt','test_script_initial.patch','.superpowers','react-backup','docs/LUMENORA_REACT_TAILWIND_MIGRATION_PLAN.md','test_db.php')
$present = $obsolete | Where-Object { Test-Path -LiteralPath $_ }
if ($present) { throw "Obsolete paths still present: $($present -join ', ')" }
```

Expected: FAIL listing the obsolete paths.

- [ ] **Step 2: Delete the exact tracked artifacts**

Use an exact-path patch or `git rm` limited to:

```powershell
git rm -- diff.txt diff2.txt php_diffs.txt test_script_initial.patch test_db.php docs/LUMENORA_REACT_TAILWIND_MIGRATION_PLAN.md
git rm -r -- .superpowers react-backup
```

Expected: only the named tracked paths are staged as deleted.

- [ ] **Step 3: Move the maintained generator and Admin plan**

Run:

```powershell
git mv -- generate_blog_seed.php scripts/generate_blog_seed.php
git mv -- md/2026-07-19-admin-implementation-plan.md docs/superpowers/plans/2026-07-19-admin-implementation-plan.md
```

Then change the generator's root declaration to:

```php
$rootDir = dirname(__DIR__);
```

Expected: `md/` is empty and disappears from Git; both destinations exist.

- [ ] **Step 4: Update the historical database report**

Replace:

```markdown
- Chạy thử nghiệm file `test_db.php` xác nhận trả về đúng 18 sản phẩm, 8 bài blog.
```

with:

```markdown
- Bản kiểm tra cơ sở dữ liệu ban đầu xác nhận 18 sản phẩm và 8 bài blog; các kiểm thử duy trì hiện nằm trong `tests/` và `scripts/test_*.php`.
```

Expected: no retained documentation references `test_db.php` as a runnable file.

- [ ] **Step 5: Verify the reorganized files**

Run:

```powershell
& 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe' -l scripts/generate_blog_seed.php
$generator = Get-Content -Raw scripts/generate_blog_seed.php
if ($generator -notmatch [regex]::Escape('$rootDir = dirname(__DIR__);')) { throw 'Generator root path was not updated' }
if (-not (Test-Path 'docs/superpowers/plans/2026-07-19-admin-implementation-plan.md')) { throw 'Admin plan move failed' }
if (Get-ChildItem -Force md -ErrorAction SilentlyContinue) { throw 'md directory is not empty' }
```

Expected: PHP reports no syntax errors and all structure assertions pass.

- [ ] **Step 6: Review and commit only Task 3 paths**

Run `git diff --` with the exact Task 3 paths. Stage only those paths; for `docs/database-implementation-report.md`, stage only the single cleanup hunk so the user's pre-existing synchronization update is not captured accidentally. Commit:

```powershell
git commit -m "chore: remove obsolete project artifacts"
```

Expected: the commit contains root cleanup, prototype removal, the two moves, and only the report reference change.

### Task 4: Consolidate use-case diagram artifacts

**Files:**
- Keep: `docs/lumenora-use-case-overview-archify.json`
- Keep: `docs/lumenora-use-case-overview-archify.svg`
- Keep: `docs/lumenora-use-case-overview-archify.html`
- Keep: `docs/lumenora-use-case-overview-archify.png`
- Keep: `docs/lumenora-use-case-overview-validation.json`
- Keep: `scripts/lumenora-use-case-model.mjs`
- Keep: `scripts/build_lumenora_use_case_archify.mjs`
- Keep: `scripts/validate_lumenora_use_case_archify.mjs`
- Keep: `scripts/render_lumenora_use_case_archify.mjs`
- Keep: `docs/superpowers/specs/2026-08-01-lumenora-use-case-overview-archify-design.md`
- Keep: `docs/superpowers/plans/2026-08-01-lumenora-use-case-overview-archify-plan.md`
- Delete: all exact paths in Steps 2 and 3 below

**Interfaces:**
- Consumes: the passing canonical results from Task 1.
- Produces: one versionless, modular four-actor diagram pipeline with reproducible HTML, SVG, PNG, JSON, and validation output.

- [ ] **Step 1: Assert that duplicate variants currently exist**

Run:

```powershell
$duplicates = @(
'docs/lumenora-use-case-overview-archify-v2-validation.json','docs/lumenora-use-case-overview-archify-v2.html','docs/lumenora-use-case-overview-archify-v2.json','docs/lumenora-use-case-overview-archify-v2.png','docs/lumenora-use-case-overview-archify-v2.svg',
'docs/lumenora-use-case.archify.json','docs/lumenora-use-case.html','docs/lumenora-use-case-preview.png','docs/lumenora-use-case-uml-dark-preview.png','docs/lumenora-use-case-uml-preview.png','docs/lumenora-use-case-uml.html','docs/lumenora-use-case-uml.puml','docs/lumenora-use-case-drawio.puml','docs/lumenora_usecase_archify.html','docs/lumenora_usecase_diagram.html','docs/lumenora_usecase_uml.html','docs/plantuml-drawio-smoke-test.puml'
)
$present = $duplicates | Where-Object { Test-Path -LiteralPath $_ }
if (-not $present) { throw 'Expected duplicate diagram fixtures were not found' }
$present
```

Expected: prints the exact duplicate files and no canonical non-v2 overview path.

- [ ] **Step 2: Remove duplicate diagram outputs and sources**

Delete only the `$duplicates` paths from Step 1 plus:

```text
scripts/build_lumenora_use_case_overview_archify_v2.mjs
scripts/validate_lumenora_use_case_overview_archify_v2.mjs
scripts/render_lumenora_use_case_overview_archify_v2.mjs
scripts/build_usecase.js
tests/lumenora_use_case_v2_bridge_test.mjs
```

Expected: every listed path is absent and all canonical keep-paths still exist.

- [ ] **Step 3: Remove superseded diagram design history**

Delete only:

```text
docs/superpowers/specs/2026-08-01-lumenora-comprehensive-use-case-diagram-design.md
docs/superpowers/specs/2026-08-01-lumenora-use-case-actor-layout-design.md
docs/superpowers/specs/2026-08-01-lumenora-use-case-archify-design.md
docs/superpowers/plans/2026-08-01-lumenora-comprehensive-use-case-diagram.md
docs/superpowers/plans/2026-08-01-lumenora-use-case-actor-layout.md
docs/superpowers/plans/2026-08-01-lumenora-use-case-archify.md
```

Expected: the canonical overview spec and plan remain.

- [ ] **Step 4: Verify one canonical pipeline remains**

Run:

```powershell
$canonical = @(
'docs/lumenora-use-case-overview-archify.json','docs/lumenora-use-case-overview-archify.svg','docs/lumenora-use-case-overview-archify.html','docs/lumenora-use-case-overview-archify.png','docs/lumenora-use-case-overview-validation.json',
'scripts/lumenora-use-case-model.mjs','scripts/build_lumenora_use_case_archify.mjs','scripts/validate_lumenora_use_case_archify.mjs','scripts/render_lumenora_use_case_archify.mjs',
'docs/superpowers/specs/2026-08-01-lumenora-use-case-overview-archify-design.md','docs/superpowers/plans/2026-08-01-lumenora-use-case-overview-archify-plan.md'
)
$missing = $canonical | Where-Object { -not (Test-Path -LiteralPath $_) }
if ($missing) { throw "Missing canonical files: $($missing -join ', ')" }
```

Expected: no output and exit code `0`.

- [ ] **Step 5: Stage and commit the canonical pipeline and consolidation**

Stage only the canonical paths, `package.json`, `package-lock.json`, and deletions named in Task 4. Review `git diff --cached --name-status`, then commit:

```powershell
git commit -m "docs: consolidate use-case diagram artifacts"
```

Expected: one canonical diagram family is versioned; no unrelated application changes are included.

### Task 5: Run final repository verification

**Files:**
- Verify: all retained `*.php` outside `images/`
- Verify: `tests/*.php`
- Verify: `scripts/test_*.php`
- Verify: JavaScript unit/contract tests that do not require installed browser dependencies
- Compare: `C:\tmp\lumenora-cleanup-images-before.txt`

**Interfaces:**
- Consumes: completed Tasks 1–4.
- Produces: evidence that cleanup preserved behavior and did not change `images/`.

- [ ] **Step 1: Lint every retained PHP file**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
$phpFiles = Get-ChildItem -Recurse -File -Filter *.php | Where-Object { $_.FullName -notmatch '[\\/]images[\\/]' }
foreach ($file in $phpFiles) {
    & $php -l $file.FullName
    if ($LASTEXITCODE) { throw "PHP lint failed: $($file.FullName)" }
}
```

Expected: every file reports `No syntax errors detected`.

- [ ] **Step 2: Run maintained PHP tests**

Run:

```powershell
$php = 'D:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe'
Get-ChildItem tests -Filter *.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
Get-ChildItem scripts -Filter test_*.php | ForEach-Object { & $php $_.FullName; if ($LASTEXITCODE) { throw "Failed: $($_.Name)" } }
```

Expected: all tests pass. If a live database or web server is unavailable, record the exact failing test and error separately; do not describe it as a cleanup regression without evidence.

- [ ] **Step 3: Run dependency-free JavaScript tests**

Run:

```powershell
node tests/storage_sync_test.js
node tests/checkout_js_test.js
```

Expected: both exit `0`.

- [ ] **Step 4: Check for stale references to removed paths**

Run:

```powershell
$searchFiles = Get-ChildItem -Recurse -File | Where-Object {
    $_.FullName -notmatch '[\\/](images|\.git)[\\/]' -and $_.Length -lt 3MB
}
$patterns = @('diff.txt','diff2.txt','php_diffs.txt','test_script_initial.patch','test_db.php','react-backup','lumenora-use-case-overview-archify-v2','lumenora_usecase_archify','lumenora_usecase_diagram','lumenora_usecase_uml','plantuml-drawio-smoke-test')
$hits = $searchFiles | Select-String -SimpleMatch -Pattern $patterns -ErrorAction SilentlyContinue
$unexpected = $hits | Where-Object { $_.Path -notmatch '2026-08-02-project-structure-cleanup(?:-design)?\.md$' }
if ($unexpected) { $unexpected; throw 'Stale references remain' }
```

Expected: no unexpected references.

- [ ] **Step 5: Prove `images/` is unchanged**

Run:

```powershell
$baselineImages = Get-Content -LiteralPath 'C:\tmp\lumenora-cleanup-images-before.txt'
$currentImages = git status --porcelain=v1 -- images
$difference = Compare-Object $baselineImages $currentImages
if ($difference) { $difference; throw 'Protected images/ status changed' }
```

Expected: no output and exit code `0`.

- [ ] **Step 6: Review the final change set**

Run:

```powershell
git status --short
git diff --stat
git diff --check
```

Expected: no whitespace errors; the status contains the user's pre-existing work plus only the cleanup changes documented above.

- [ ] **Step 7: Report cleanup results**

Read `C:\tmp\lumenora-cleanup-size-before.json`, sum its `bytes` values, and report the result as approximate reclaimed disk space. Report four groups: deleted local/generated data, deleted tracked artifacts, moved/retained canonical files, and skipped or environment-dependent verification. Include the explicit result of the `images/` comparison.
