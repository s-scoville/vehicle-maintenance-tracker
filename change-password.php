<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

// Require authentication.
if (!isset($_SESSION['user_id'])) {
    header('Location: /login.php');
    exit;
}

$pageTitle = 'Change Password | Vehicle Maintenance Tracker';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    // Validate submitted values.
    if (!is_string($currentPassword)
        || !is_string($newPassword)
        || !is_string($confirmPassword)) {
        $errors[] = 'Invalid password submission.';
    } else {
        if ($currentPassword === '') {
            $errors[] = 'Please enter your current password.';
        }

        if (strlen($newPassword) < 8) {
            $errors[] = 'Password is too short. Use at least 8 characters.';
        } elseif (strlen($newPassword) > 72) {
            $errors[] = 'Password is too long.';
        }

        if (str_contains($newPassword, "\0")) {
            $errors[] = 'Password contains an invalid character.';
        }

        if ($newPassword !== $confirmPassword) {
            $errors[] = 'New passwords do not match.';
        }

        if ($currentPassword === $newPassword) {
            $errors[] = 'Your new password must be different from your current password.';
        }
    }

    if (empty($errors)) {
        try {
            $connection = getDatabaseConnection();

            // Retrieve the authenticated user's password hash.
            $statement = $connection->prepare(
                'SELECT password_hash
                 FROM users
                 WHERE user_id = :user_id'
            );

            $statement->execute([
                'user_id' => $_SESSION['user_id']
            ]);

            $user = $statement->fetch();

            if (!$user || !password_verify(
                $currentPassword,
                $user['password_hash']
            )) {
                $errors[] = 'Your current password is incorrect.';
            } else {
                $passwordHash = password_hash(
                    $newPassword,
                    PASSWORD_DEFAULT
                );

                // Update the authenticated user's password.
                $statement = $connection->prepare(
                    'UPDATE users
                     SET password_hash = :password_hash
                     WHERE user_id = :user_id'
                );

                $statement->execute([
                    'password_hash' => $passwordHash,
                    'user_id' => $_SESSION['user_id']
                ]);

                session_regenerate_id(true);
                unset($_SESSION['csrf_token']);

                $success = true;
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Password change failed. Please try again later.';
        }
    }
}

require __DIR__ . '/includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Change Password</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>

                    <div class="alert alert-success" role="alert">
                        Your password has been changed successfully.
                    </div>

                    <a href="/" class="btn btn-primary">
                        Return to Home
                    </a>

                <?php else: ?>

                    <form method="POST" action="/change-password.php">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape(getCsrfToken()) ?>">

                        <div class="mb-3">
                            <label for="current_password" class="form-label">
                                Current Password
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="current_password"
                                   name="current_password"
                                   autocomplete="current-password"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">
                                New Password
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="new_password"
                                   name="new_password"
                                   minlength="8"
                                   maxlength="72"
                                   autocomplete="new-password"
                                   required>

                            <div class="form-text">
                                Use at least 8 characters.
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">
                                Confirm New Password
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="confirm_password"
                                   name="confirm_password"
                                   minlength="8"
                                   maxlength="72"
                                   autocomplete="new-password"
                                   required>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Change Password
                            </button>

                            <a href="/" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>

                    </form>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>