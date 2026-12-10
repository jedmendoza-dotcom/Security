<?php
/**
 * php/db.php - one shared PDO connection.
 * EVERY query uses PREPARED STATEMENTS (protection 1): the input travels
 * separately from the SQL text, so it can never change the query.
 */
declare(strict_types=1);

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $c = app_config('db');
    try {
        $dsn = 'mysql:host=' . $c['host'] . ';dbname=' . $c['name'] . ';charset=utf8mb4';
        $pdo = new PDO($dsn, $c['user'], $c['pass']);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);   // real prepared statements
    } catch (PDOException $ex) {
        fail_page('The system is temporarily unavailable.', 503, 'DB connect failed: ' . $ex->getMessage());
    }
    return $pdo;
}

/** PHP creates every timestamp (Philippine time), so MySQL's clock never matters. */
function now_str(?int $ts = null): string
{
    return date('Y-m-d H:i:s', $ts ?? time());
}

function q(string $sql, array $params = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}

function q_one(string $sql, array $params = []): ?array
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

function q_all(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

function q_val(string $sql, array $params = [])
{
    $v = q($sql, $params)->fetchColumn();
    return $v === false ? null : $v;
}
