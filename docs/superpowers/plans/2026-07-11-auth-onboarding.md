# Lumenora Auth and Onboarding Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace the demo account flow with database-backed registration, login, logout, and a mandatory profile-completion wizard.

**Architecture:** Keep request/page rendering in PHP pages and move account persistence, validation, session, and CSRF primitives into focused reusable libraries. PDO remains the only data access path; the session stores only `user_id` and the wizard persists profile fields in `users`.

**Tech Stack:** PHP 8.3, PDO MySQL 8.4 (Laragon), native PHP sessions, native password hashing, standalone PHP test scripts.

## Global Constraints

- Use prepared PDO statements only; never interpolate user data into SQL.
- Store passwords only through `password_hash(PASSWORD_DEFAULT)` and check them with `password_verify()`.
- Regenerate the session ID at authentication; keep only `user_id` in the session.
- Protect every state-changing browser form with a CSRF token.
- Registration requires email, password, confirmation, and terms acceptance; profile setup requires name, date of birth, gender, and phone.
- User identity and profile fields are read from `users`; no mock user or mock order data may drive the auth flow.

---

### Task 1: Auth service and security primitives

**Files:**
- Create: `lib/auth.php`
- Create: `lib/auth_service.php`
- Create: `tests/auth_service_test.php`

**Interfaces:**
- Produces `registerUser(PDO $db, string $email, string $password, string $confirmation, bool $acceptedTerms): array`.
- Produces `authenticateUser(PDO $db, string $email, string $password): ?array`.
- Produces `completeUserProfile(PDO $db, int $userId, string $fullName, string $dateOfBirth, string $gender, string $phone): array`.
- Produces `loginUser(int $userId): void`, `logoutUser(): void`, `currentUserId(): ?int`, `csrfToken(): string`, `verifyCsrfToken(?string $token): bool`.

- [ ] **Step 1: Write failing service tests**

```php
assertTrue(registerUser($db, 'phase1@example.test', 'correct horse battery', 'correct horse battery', true)['ok']);
assertTrue(password_verify('correct horse battery', $storedHash));
assertSame(null, authenticateUser($db, 'phase1@example.test', 'wrong password'));
assertTrue(completeUserProfile($db, $userId, 'Mai Nguyen', '1999-01-02', 'female', '0901234567')['ok']);
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php tests/auth_service_test.php`

Expected: failure because `lib/auth_service.php` does not exist.

- [ ] **Step 3: Implement minimal service and session helpers**

```php
$statement = $db->prepare('INSERT INTO users (email, password_hash, terms_accepted_at) VALUES (?, ?, NOW())');
$statement->execute([$email, password_hash($password, PASSWORD_DEFAULT)]);
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php tests/auth_service_test.php`

Expected: all cases pass and the database transaction rolls back.

### Task 2: Database-backed registration, login, and logout

**Files:**
- Modify: `register.php`
- Modify: `login.php`
- Create: `logout.php`
- Modify: `header.php`
- Test: `tests/auth_service_test.php`

**Interfaces:**
- Consumes the Task 1 service and session helpers.
- Produces a guest-only registration/login flow; successful registration redirects to `profile-setup.php`; a logout POST destroys the authenticated session.

- [ ] **Step 1: Extend failing tests for email collision and credential rejection**

```php
assertFalse(registerUser($db, 'phase1@example.test', 'valid password', 'valid password', true)['ok']);
assertSame(null, authenticateUser($db, 'missing@example.test', 'valid password'));
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php tests/auth_service_test.php`

Expected: duplicate email behavior is not yet represented.

- [ ] **Step 3: Implement form handlers**

```php
if ($result['ok']) {
    loginUser($result['user_id']);
    header('Location: profile-setup.php');
    exit;
}
```

- [ ] **Step 4: Run test and PHP lint**

Run: `php tests/auth_service_test.php; php -l login.php; php -l register.php; php -l logout.php`

Expected: test success and no syntax errors.

### Task 3: Mandatory profile-completion wizard and routing

**Files:**
- Create: `profile-setup.php`
- Modify: `profile.php`
- Modify: `header.php`
- Test: `tests/auth_service_test.php`

**Interfaces:**
- Consumes `currentUserId()`, `findUserById(PDO, int): ?array`, and `completeUserProfile(...)`.
- Produces an authenticated wizard that writes `full_name`, `date_of_birth`, `gender`, `phone`, and `profile_completed = 1`, then redirects to `index.php`.

- [ ] **Step 1: Write failing profile test**

```php
assertSame(1, (int) $row['profile_completed']);
assertSame('Mai Nguyen', $row['full_name']);
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php tests/auth_service_test.php`

Expected: profile state is not updated.

- [ ] **Step 3: Implement profile setup handler and guards**

```php
if ((int) $user['profile_completed'] !== 1) {
    header('Location: profile-setup.php');
    exit;
}
```

- [ ] **Step 4: Run full verification**

Run: `php tests/auth_service_test.php; php -l lib/auth.php; php -l lib/auth_service.php; php -l login.php; php -l register.php; php -l logout.php; php -l profile-setup.php; php -l profile.php; php -l header.php`

Expected: service tests pass and every changed PHP file has no syntax errors.
