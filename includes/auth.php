<?php

declare(strict_types=1);

/**
 * Determines whether the current user is authenticated.
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

/**
 * Returns the authenticated user's ID.
 */
function getCurrentUserId(): ?int
{
    return isLoggedIn()
        ? (int) $_SESSION['user_id']
        : null;
}

/**
 * Restricts access to authenticated users.
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Restricts access to unauthenticated users.
 */
function requireGuest(): void
{
    if (isLoggedIn()) {
        header('Location: /');
        exit;
    }
}