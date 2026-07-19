<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../lib/auth.php';
require_once __DIR__ . '/../lib/admin_auth.php';

$adminUser = isset($adminUser) && is_array($adminUser) ? $adminUser : requireAdminUser(getDB());
$adminPageTitle = trim((string) ($adminPageTitle ?? 'Admin Dashboard'));
$adminBreadcrumbs = is_array($adminBreadcrumbs ?? null) ? $adminBreadcrumbs : [];
$adminEscape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" class="no-js">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $adminEscape($adminPageTitle); ?> · Lumenora Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/custom.css?v=<?php echo filemtime(__DIR__ . '/../css/custom.css'); ?>">
  <link rel="stylesheet" href="../css/admin.css?v=<?php echo filemtime(__DIR__ . '/../css/admin.css'); ?>">
</head>
<body class="admin-body">
  <div class="admin-shell" data-admin-shell>
    <?php require __DIR__ . '/partials/sidebar.php'; ?>
    <div class="admin-workspace">
      <?php require __DIR__ . '/partials/topbar.php'; ?>
      <main class="admin-main" id="main-content">
