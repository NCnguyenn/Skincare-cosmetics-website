<?php
declare(strict_types=1);

require_once __DIR__ . '/text_service.php';

function validateProfileData(string $fullName, string $dateOfBirth, string $gender, string $phone): array {
    $fullName = trim($fullName);
    $dateOfBirth = trim($dateOfBirth);
    $gender = trim($gender);
    $phone = trim($phone);

    if ($fullName === '' || utf8CharacterLength($fullName) > 120) {
        return ['ok' => false, 'error' => 'Please enter your full name.'];
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $dateOfBirth);
    $errors = DateTimeImmutable::getLastErrors();
    if (
        !$date ||
        ($errors !== false && ($errors['warning_count'] || $errors['error_count'])) ||
        $date->format('Y-m-d') !== $dateOfBirth ||
        $date > new DateTimeImmutable('today')
    ) {
        return ['ok' => false, 'error' => 'Please enter a valid date of birth.'];
    }

    if (!in_array($gender, ['female', 'male', 'non_binary', 'other', 'prefer_not_to_say'], true)) {
        return ['ok' => false, 'error' => 'Please select a gender option.'];
    }

    if (!preg_match('/^\+?[0-9][0-9 .-]{7,28}$/', $phone)) {
        return ['ok' => false, 'error' => 'Please enter a valid phone number.'];
    }

    return ['ok' => true, 'data' => [
        'full_name' => $fullName,
        'date_of_birth' => $dateOfBirth,
        'gender' => $gender,
        'phone' => $phone,
    ]];
}

function findUserByIdForProfileUpdate(PDO $db, int $userId): ?array {
    $statement = $db->prepare("SELECT id FROM users WHERE id = ? AND status = 'active' LIMIT 1");
    $statement->execute([$userId]);

    return $statement->fetch() ?: null;
}

function updateUserProfile(
    PDO $db,
    int $userId,
    string $fullName,
    string $dateOfBirth,
    string $gender,
    string $phone,
    bool $markCompleted = false
): array {
    $validated = validateProfileData($fullName, $dateOfBirth, $gender, $phone);
    if (!$validated['ok']) {
        return $validated;
    }

    $data = $validated['data'];
    $sql = $markCompleted
        ? "UPDATE users SET full_name = ?, date_of_birth = ?, gender = ?, phone = ?, profile_completed = 1 WHERE id = ? AND status = 'active'"
        : "UPDATE users SET full_name = ?, date_of_birth = ?, gender = ?, phone = ? WHERE id = ? AND status = 'active'";
    try {
        $statement = $db->prepare($sql);
        $statement->execute([$data['full_name'], $data['date_of_birth'], $data['gender'], $data['phone'], $userId]);

        return findUserByIdForProfileUpdate($db, $userId)
            ? ['ok' => true]
            : ['ok' => false, 'error' => 'Your account is not available.'];
    } catch (Throwable $exception) {
        return ['ok' => false, 'error' => 'The profile could not be saved. Please try again.'];
    }
}
