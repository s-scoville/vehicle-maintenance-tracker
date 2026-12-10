<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

requireGuest();

$pageTitle = 'Register | Vehicle Maintenance Tracker';

$username = '';
$email = '';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrfToken();

    $username = trim(getPostString('username'));
    $email = trim(getPostString('email'));
    $password = getPostString('password');
    $confirmPassword = getPostString('confirm_password');

    // Validate username.
    if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $username)) {
        $errors[] = 'Username must contain 3-50 letters, numbers, or underscores.';
    }

    // Validate email address.
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Validate password.
    if (strlen($password) < 8) {
        $errors[] = 'Password is too short. Use at least 8 characters.';
    } elseif (strlen($password) > 72) {
        $errors[] = 'Password is too long.';
    }

    if (str_contains($password, "\0")) {
        $errors[] = 'Password contains an invalid character.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        try {
            $connection = getDatabaseConnection();

            // Check for an existing username or email address.
            $statement = $connection->prepare(
                'SELECT user_id
                 FROM users
                 WHERE username = :username OR email = :email'
            );

            $statement->execute([
                'username' => $username,
                'email' => $email
            ]);

            if ($statement->fetch()) {
                $errors[] = 'Username or email address is already registered.';
            } else {
                // Securely hash the password before storing it.
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

                $statement = $connection->prepare(
                    'INSERT INTO users (username, email, password_hash)
                     VALUES (:username, :email, :password_hash)'
                );

                $statement->execute([
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => $passwordHash
                ]);

                $success = true;
                $username = '';
                $email = '';
            }
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                $errors[] = 'Username or email address is already registered.';
            } else {
                error_log($exception->getMessage());
                $errors[] = 'Registration failed. Please try again later.';
            }
        }
    }
}

require __DIR__ . '/includes/header.php';

?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">

        <div class="card shadow-sm">
            <div class="card-body p-4">

                <h1 class="h3 mb-4">Create an Account</h1>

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
                        Your account has been created successfully.
                    </div>

                    <a href="/login.php" class="btn btn-primary">
                        Proceed to Login
                    </a>

                <?php else: ?>

                    <form method="POST" action="/register.php">

                        <input type="hidden"
                               name="csrf_token"
                               value="<?= escape(getCsrfToken()) ?>">

                        <div class="mb-3">
                            <label for="username" class="form-label">
                                Username
                            </label>

                            <input type="text"
                                   class="form-control"
                                   id="username"
                                   name="username"
                                   value="<?= escape($username) ?>"
                                   minlength="3"
                                   maxlength="50"
                                   pattern="[a-zA-Z0-9_]{3,50}"
                                   autocomplete="username"
                                   required>

                            <div class="form-text">
                                Letters, numbers, and underscores only.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   class="form-control"
                                   id="email"
                                   name="email"
                                   value="<?= escape($email) ?>"
                                   maxlength="100"
                                   autocomplete="email"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password
                            </label>

                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password"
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
                                Confirm Password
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

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Create Account
                        </button>

                    </form>

                    <p class="text-center mt-3 mb-0">
                        Already have an account?
                        <a href="/login.php">Login</a>
                    </p>

                <?php endif; ?>

            </div>
        </div>

    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>