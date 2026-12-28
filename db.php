<?php
declare(strict_types=1);

/**
 * MySQL connection configuration for Hot and Tasty Roll (resturant_db).
 */
function get_db_connection(): mysqli
{
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = (int)(getenv('DB_PORT') ?: 3306);
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : '';
    $dbName = getenv('DB_NAME') ?: 'resturant_db';

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $conn = new mysqli($host, $user, $pass, $dbName, $port);
    $conn->set_charset('utf8mb4');

    return $conn;
}

/**
 * Read method: retrieve all records from the user_input table.
 *
 * @return array<int, array<string, mixed>>
 */
function get_all_user_inputs(): array
{
    $conn = get_db_connection();
    try {
        $result = $conn->query('SELECT `id`, `name`, `email`, `phone`, `inqariy`, `masg` FROM `user_input` ORDER BY `id` DESC');
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();
        return $rows;
    } finally {
        $conn->close();
    }
}

/**
 * Look up a staff user account by username for login verification.
 *
 * @return array<string, mixed>|null
 */
function find_user_by_username(string $username): ?array
{
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare('SELECT `id`, `username`, `password_hash` FROM `users` WHERE `username` = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    } finally {
        $conn->close();
    }
}

/**
 * Check whether an email already exists in singup_users.
 */
function email_exists_in_singup_users(string $email): bool
{
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare('SELECT `id` FROM `singup_users` WHERE `email` = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    } finally {
        $conn->close();
    }
}

/**
 * Insert a new customer record into singup_users.
 */
function create_singup_user(
    string $firstName,
    string $lastName,
    string $dob,
    string $email,
    string $plainPassword
): int {
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare(
            'INSERT INTO `singup_users` (`first_name`, `last_name`, `date_of_birth`, `email`, `password`, `reentered_password`) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('ssssss', $firstName, $lastName, $dob, $email, $hashedPassword, $hashedPassword);
        $stmt->execute();
        $insertId = $stmt->insert_id;
        $stmt->close();
        return $insertId;
    } finally {
        $conn->close();
    }
}

/**
 * Look up a registered user by email from singup_users.
 *
 * @return array<string, mixed>|null
 */
function find_singup_user_by_email(string $email): ?array
{
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare(
            'SELECT `id`, `first_name`, `last_name`, `email`, `password` FROM `singup_users` WHERE `email` = ? LIMIT 1'
        );
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    } finally {
        $conn->close();
    }
}

/**
 * Delete method: remove a single record from user_input by its id.
 */
function delete_user_input_by_id(int $id): bool
{
    if ($id <= 0) {
        return false;
    }
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare('DELETE FROM `user_input` WHERE `id` = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $deleted = $stmt->affected_rows > 0;
        $stmt->close();
        return $deleted;
    } finally {
        $conn->close();
    }
}

/**
 * Update a registered user's password in singup_users by email.
 */
function update_singup_user_password(string $email, string $plainPassword): bool
{
    $hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);
    $conn = get_db_connection();
    try {
        $stmt = $conn->prepare(
            'UPDATE `singup_users` SET `password` = ?, `reentered_password` = ? WHERE `email` = ? LIMIT 1'
        );
        $stmt->bind_param('sss', $hashedPassword, $hashedPassword, $email);
        $stmt->execute();
        $updated = $stmt->affected_rows > 0;
        $stmt->close();
        return $updated;
    } finally {
        $conn->close();
    }
}
