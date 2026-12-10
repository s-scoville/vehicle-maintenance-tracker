<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Vehicle Maintenance Tracker';

require __DIR__ . '/includes/header.php';

?>

<h1>Vehicle Maintenance Tracker</h1>

<?php if (isset($_SESSION['user_id'])): ?>

    <p>Welcome, <?= escape($_SESSION['username']) ?>!</p>

    <a href="/change-password.php" class="btn btn-outline-secondary mb-3">
        Change Password
    </a>

    <form method="POST" action="/logout.php">

        <input type="hidden"
            name="csrf_token"
            value="<?= escape(getCsrfToken()) ?>">

        <button type="submit" class="btn btn-outline-danger">
            Logout
        </button>

    </form>

<?php else: ?>

    <p>Please log in or create an account to get started.</p>

    <a href="/login.php" class="btn btn-primary">
        Login
    </a>

    <a href="/register.php" class="btn btn-outline-secondary">
        Register
    </a>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>