<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

requireGuest();

$pageTitle = 'Login | Vehicle Maintenance Tracker';

$identifier = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $identifier = trim(getPostString('identifier'));
    $password = getPostString('password');

    if ($identifier === '' || $password === '') {
        $errors[] = 'Please enter your username or email and password.';
    }

    if (strlen($identifier) > 100
        || strlen($password) > 72
        || str_contains($password, "\0")) {
        $errors[] = 'Invalid username, email, or password.';
    }

    if (empty($errors)) {
        try {
            $connection = getDatabaseConnection();

            // Find the user by username or email address.
            $statement = $connection->prepare(
                'SELECT user_id, username, password_hash
                 FROM users
                 WHERE username = :username OR email = :email'
            );

            $statement->execute([
                'username' => $identifier,
                'email' => $identifier
            ]);

            $user = $statement->fetch();

            // Verify the submitted password against the stored hash.
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['username'] = $user['username'];

                // Rotate the CSRF token after authentication.
                unset($_SESSION['csrf_token']);

                header('Location: /');
                exit;
            }

            $errors[] = 'Invalid username, email, or password.';
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $errors[] = 'Login failed. Please try again later.';
        }
    }
}

require __DIR__ . '/includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Login</h1>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= escape($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="/login.php">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= escape(getCsrfToken()) ?>">

                    <div class="mb-3">
                        <label for="identifier" class="form-label">
                            Username or Email
                        </label>

                        <input type="text"
                               class="form-control"
                               id="identifier"
                               name="identifier"
                               value="<?= escape($identifier) ?>"
                               maxlength="100"
                               autocomplete="username"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">
                            Password
                        </label>

                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               autocomplete="current-password"
                               required>
                    </div>

                    <button type="submit"
                            class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

                <p class="text-center mt-3 mb-0">
                    Don't have an account?
                    <a href="/register.php">Register</a>
                </p>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>