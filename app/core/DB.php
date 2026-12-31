<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;
use RuntimeException;

final class DB
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $driver = (string)config('db.driver');
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_STRINGIFY_FETCHES => false,
        ];
        if ($driver === 'mysql') {
            $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', config('db.host'), config('db.port'), config('db.database'), config('db.charset'));
        } elseif ($driver === 'pgsql') {
            $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', config('db.host'), config('db.port'), config('db.database'));
        } else {
            throw new RuntimeException('Unsupported database driver.');
        }

        try {
            self::$connection = new PDO($dsn, (string)config('db.username'), (string)config('db.password'), $options);
        } catch (PDOException $exception) {
            (new Logger())->error('Database connection failed', ['message' => $exception->getMessage()]);
            throw new RuntimeException('Database connection unavailable.', 0, $exception);
        }
        return self::$connection;
    }

    public static function select(string $sql, array $params = []): ?array
    {
        $statement = self::connection()->prepare($sql);
        $statement->execute($params);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public static function all(string $sql, array $params = []): array
    {
        $statement = self::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public static function scalar(string $sql, array $params = []): mixed
    {
        $statement = self::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchColumn();
    }

    public static function execute(string $sql, array $params = []): int
    {
        $statement = self::connection()->prepare($sql);
        $statement->execute($params);
        return $statement->rowCount();
    }

    public static function insert(string $table, array $data): int
    {
        if (!preg_match('/^[a-z_]+$/', $table)) {
            throw new RuntimeException('Invalid table name.');
        }
        $columns = array_keys($data);
        $quoted = array_map([self::class, 'quoteIdentifier'], $columns);
        $placeholders = array_map(static fn(string $column): string => ':' . $column, $columns);
        $sql = sprintf('INSERT INTO %s (%s) VALUES (%s)', $table, implode(',', $quoted), implode(',', $placeholders));
        if ((string)config('db.driver') === 'pgsql') {
            $sql .= ' RETURNING id';
        }
        $statement = self::connection()->prepare($sql);
        $statement->execute($data);
        if ((string)config('db.driver') === 'pgsql') {
            return (int)$statement->fetchColumn();
        }
        return (int)self::connection()->lastInsertId();
    }

    public static function update(string $table, int $id, array $data): int
    {
        if (!preg_match('/^[a-z_]+$/', $table)) {
            throw new RuntimeException('Invalid table name.');
        }
        $assignments = array_map(static fn(string $column): string => self::quoteIdentifier($column) . '=:' . $column, array_keys($data));
        $data['id'] = $id;
        return self::execute(sprintf('UPDATE %s SET %s WHERE id=:id', $table, implode(',', $assignments)), $data);
    }

    public static function quoteIdentifier(string $identifier): string
    {
        if (!preg_match('/^[a-z_]+$/', $identifier)) {
            throw new RuntimeException('Invalid database identifier.');
        }
        $quote = (string)config('db.driver') === 'pgsql' ? '"' : '`';
        return $quote . $identifier . $quote;
    }

    public static function transaction(callable $callback): mixed
    {
        $pdo = self::connection();
        $pdo->beginTransaction();
        try {
            $result = $callback($pdo);
            $pdo->commit();
            return $result;
        } catch (\Throwable $exception) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $exception;
        }
    }
}
