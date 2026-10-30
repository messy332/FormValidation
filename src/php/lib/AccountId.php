<?php

final class AccountId
{
    private const MAX_NUMBER = 99999;

    private static function currentYear(PDO $pdo): int
    {
        return (int)$pdo->query('SELECT YEAR(CURRENT_DATE())')->fetchColumn();
    }

    private static function format(int $year, int $number): string
    {
        if ($number < 1 || $number > self::MAX_NUMBER) {
            throw new PDOException('The account ID sequence is outside the supported range.');
        }

        return $year . '-' . str_pad((string)$number, 4, '0', STR_PAD_LEFT);
    }

    public static function previewNextId(PDO $pdo): string
    {
        $year = self::currentYear($pdo);
        $stmt = $pdo->prepare(
            'SELECT last_number FROM account_id_sequence WHERE id_year = :year'
        );
        $stmt->execute([':year' => $year]);
        $lastNumber = $stmt->fetchColumn();

        return self::format($year, ($lastNumber === false ? 0 : (int)$lastNumber) + 1);
    }

    public static function reserveNextId(PDO $pdo): string
    {
        if (!$pdo->inTransaction()) {
            throw new LogicException('Account IDs must be reserved inside the account creation transaction.');
        }

        $year = self::currentYear($pdo);
        $insertSequence = $pdo->prepare(
            'INSERT IGNORE INTO account_id_sequence (id_year, last_number) VALUES (:year, 0)'
        );
        $insertSequence->execute([':year' => $year]);

        $lockSequence = $pdo->prepare(
            'SELECT last_number FROM account_id_sequence WHERE id_year = :year FOR UPDATE'
        );
        $lockSequence->execute([':year' => $year]);
        $number = (int)$lockSequence->fetchColumn() + 1;
        $id = self::format($year, $number);

        $reserve = $pdo->prepare(
            'INSERT INTO account_id_registry (id, id_year, id_number) VALUES (:id, :year, :number)'
        );
        $reserve->execute([
            ':id' => $id,
            ':year' => $year,
            ':number' => $number,
        ]);

        $updateSequence = $pdo->prepare(
            'UPDATE account_id_sequence SET last_number = :number WHERE id_year = :year'
        );
        $updateSequence->execute([
            ':number' => $number,
            ':year' => $year,
        ]);

        return $id;
    }
}
