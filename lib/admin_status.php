<?php
declare(strict_types=1);

function adminAllowedOrderTransitions(): array {
    return [
        'pending' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
    ];
}

function adminCanTransitionOrder(string $from, string $to): bool {
    $allowed = adminAllowedOrderTransitions();
    return in_array($to, $allowed[$from] ?? [], true);
}
