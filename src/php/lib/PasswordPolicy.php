<?php

const PASSWORD_IN_USE_MESSAGE = 'This password is already in use. Please change the password.';

/**
 * Checks a candidate password against stored password hashes without exposing
 * or comparing plaintext passwords in the database.
 */
function passwordIsUsed(PDO $pdo, string $plainPassword, $excludeId = null, bool $includePending = true): bool
{
    $queries = [];
    $params = [];

    $signupSql = 'SELECT id, password FROM signup WHERE is_deleted = 0';
    if ($excludeId !== null) {
        $signupSql .= ' AND id != :password_exclude_id';
        $params[':password_exclude_id'] = (string) $excludeId;
    }
    $queries[] = [$signupSql, $params];

    if ($includePending) {
        $queries[] = ['SELECT id, password FROM pending_registrations', []];
    }

    foreach ($queries as [$sql, $queryParams]) {
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($queryParams);
        } catch (PDOException $exception) {
            // Older installations may not have the pending table yet.
            if (strpos($sql, 'pending_registrations') !== false) continue;
            throw $exception;
        }
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if (password_verify($plainPassword, $row['password'])) {
                return true;
            }
        }
    }

    return false;
}