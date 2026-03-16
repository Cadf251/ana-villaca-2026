<?php

namespace App\Models;

use App\core\Container;
use Cadud\Helpers\Core\DbConn;
use Cadud\Helpers\Support\GenerateLog;
use Exception;

abstract class Model
{
  protected static string $table;
  protected static string $fields = "*";
  protected  static string $joins = "";

  public static function all(): array
  {
    return self::selectMany(
      "SELECT " . static::$fields
      .  "FROM " . static::$table
      .  static::$joins,
      [],
    );
  }

  public static function find(?int $id): ?static
  {
    if ($id === null) return null;

    return self::selectOne(
      "SELECT *
        FROM " . static::$table . "
        WHERE id = :id",
      [
        "id" => $id
      ]
    );
  }

  public static function findBy(string $field, mixed $value)
  {
    try {
      $array = DbConn::getInstance()->findBy(static::$table, $field, $value);
    } catch (Exception $e) {
      GenerateLog::log($e);
    }

    if (!$array || empty($array)) {
      return null;
    }

    return static::hydrate($array);
  }

  public static function selectOne(string $query, array $params)
  {
    try {
      $array = DbConn::getInstance()->execute($query, $params, DbConn::FETCH_ONE);
    } catch (Exception $e) {
      GenerateLog::log($e);
    }

    if (!$array || empty($array)) {
      return null;
    }

    return static::hydrate($array);
  }

  public static function selectMany(string $query, array $params)
  {
    try {
      $array = DbConn::getInstance()->execute($query, $params, DbConn::FETCH_ALL);
    } catch (Exception $e) {
      GenerateLog::log($e);
    }

    $result = [];

    foreach ($array as $row) {
      $result[] = static::hydrate($row);
    }

    return $result;
  }

  public abstract function save();

  public abstract function delete(int $id): void;

  protected abstract static function hydrate(array $row);
}
