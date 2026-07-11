<?php
declare(strict_types=1);

function utf8CharacterLength(string $value): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8');
    }

    $count = preg_match_all('/./us', $value, $matches);

    return $count === false ? strlen($value) : $count;
}

function utf8Uppercase(string $value): string {
    return function_exists('mb_strtoupper')
        ? mb_strtoupper($value, 'UTF-8')
        : strtoupper($value);
}

function utf8FirstCharacter(string $value): string {
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, 1, 'UTF-8');
    }

    return preg_match('/^./us', $value, $match) === 1 ? $match[0] : '';
}

function profileInitials(string $fullName): string {
    $parts = preg_split('/\s+/u', trim($fullName), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    $first = utf8FirstCharacter($parts[0] ?? 'U');
    $second = utf8FirstCharacter($parts[1] ?? '');

    return utf8Uppercase($first . $second);
}
