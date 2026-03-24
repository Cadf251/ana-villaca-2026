<?php

namespace App\Repositories;

use Cadud\Helpers\Core\DbConn;
use Cadud\Helpers\Support\GenerateLog;
use Exception;

/**
 * Converte os dados do banco de dados para JSON em app/data; Carrega em si o JSON em formato de array para evitar buscas duplicadas
 */
class TextRepository
{
  private string $file = DATA . "/texts.json";
  private array $texts = [];

  private function getFromDb()
  {
    $conn = DbConn::getInstance();

    try {
      return $conn->execute(
        "SELECT * FROM `site_contents`",
        null,
        DbConn::FETCH_ALL
      );
    } catch (Exception $e) {
      GenerateLog::log($e);
    }
  }

  private function prepareData(array $texts): array
  {
    $clean = [];

    foreach ($texts as $row) {
      $clean[$row["view"]][$row["identifier"]] = $row["content"];
    }

    return $clean;
  }

  /**
   * Updates the JSON file with the content in the Database
   */
  public function update(): void
  {
    $result = $this->getFromDb();

    // We'll index the texts by view name
    $this->texts = $this->prepareData($result);

    // Encondes and put file
    $encoded_data = json_encode($this->texts, JSON_UNESCAPED_UNICODE);

    file_put_contents($this->file, $encoded_data);
  }

  /**
   * Loads the JSON file
   */
  public function load(): void
  {
    if (empty($this->texts)) {
      $content = file_get_contents($this->file);
      $this->texts = json_decode($content, true);
    }
  }

  /**
   * Gets the texts of a particular view
   * 
   * @param string $view The view name
   */
  public function getForView(string $view = "home"): array
  {
    $this->load();

    $global = $this->texts['global'];

    // Return the right key
    $particular = $this->texts[$view] ?? [];

    return array_merge($global, $particular);
  }
}
