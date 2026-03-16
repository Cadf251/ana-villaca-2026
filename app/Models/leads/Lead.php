<?php

namespace App\Models\leads;

use App\Models\Model;
use Cadud\Helpers\Core\DbConn;
use Cadud\Helpers\Formatters\Formatter;
use Cadud\Helpers\Support\GenerateLog;
use DateTime;
use Exception;

class Lead extends Model
{
  public DateTime $created_at;

  protected static string $table = "leads";

  protected array $fillable = ["name", "email", "phone"];
  protected array $fillableUtm = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'keyword'];
  protected array $fillableResponses = [];

  public function __construct(
    public ?int $id = null,
    public ?string $name = null,
    public ?string $email = null,
    public ?string $phone = null,
    public array $responses = [],
    public array $utm_data = [],
    ?DateTime $created_at = null
  )
  {
    $this->id = $id;
    $this->setName($name);
    $this->email = $email;
    $this->setPhone($phone);
    $this->responses = $responses;
    $this->utm_data = $utm_data;
    $this->created_at = $created_at ?? new DateTime();
  }

  public function fill(array $data)
  {
    foreach ($data as $key => $value) {
      if (in_array($key, $this->fillable)) {
        if ($key === "name") $this->setName($value);
        if ($key === "phone") $this->setPhone($value);
        else $this->$key = $value;
        continue;
      }

      if (in_array($key, $this->fillableResponses)) {
        $this->responses[$key] = $value;
      }

      if (in_array($key, $this->fillableUtm)) {
        $this->utm_data[$key] = $value;
      }
    }
  }

  public function setName(?string $name)
  {
    if ($name === null) {
      $this->name = null;
      return;
    }
    $this->name = Formatter::name($name);
  }

  public function setPhone(?string $phone)
  {
    if ($phone === null) {
      $this->phone = null;
      return;
    }
    $this->phone = Formatter::phoneToInternational($phone);
  }

  public function getPhoneForInput()
  {
    return Formatter::phoneToLocal($this->phone);
  }
  
  public function save()
  {
    $basic_data = [
      "name" => $this->name,
      "email" => $this->email,
      "phone" => $this->phone,
      "utm_data" => $this->getUtmData(),
    ];

    if ($this->id === null) {
      // Create
      DbConn::getInstance()->insert(self::$table, [
        ...$basic_data,
        "created_at" => $this->created_at
      ]);

      $this->id = DbConn::getInstance()->getLastInsertId();
    } else {
      // Update
      DbConn::getInstance()->update(self::$table, [
        ...$basic_data,
        "responses" => $this->getResponses(),
      ], $this->id);
    }
  }

  protected static function hydrate(array $row): self
  {
    $responses = json_decode($row["responses"] ?? '[]', true);
    $utm_data  = json_decode($row["utm_data"] ?? '[]', true);

    return new self(
      $row["id"],
      $row["name"],
      $row["email"],
      $row["phone"],
      $responses,
      $utm_data,
      new DateTime($row["created_at"]),
    );
  }

  public static function findByEmail(string $email): ?Lead
  {
    return self::findBy("email", $email);
  }

  public function delete(int $id): void
  {
    throw new \Exception('Not implemented');
  }

  public function jsonOrNullGetter(array $data): ?string
  {
    if (empty($data)) return null;

    return json_encode($data, JSON_UNESCAPED_UNICODE);
  }

  public function getResponses(): ?string
  {
    return $this->jsonOrNullGetter($this->responses);
  }

  public function getUtmData(): ?string
  {
    return $this->jsonOrNullGetter($this->utm_data);
  }
}