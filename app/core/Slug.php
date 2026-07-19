<?php

class Slug
{
  public static function generate($text)
  {
    $text = preg_replace('/[^A-Za-z0-9-\s]/', '', $text);
    $text = strtolower($text);
    $text = preg_replace('/\s+/', '-', $text);
    $text = trim($text, '-');

    return $text;
  }

  public static function generateUnique(
    $db,
    $table,
    $slugColumn,
    $text,
    $idColumn = null,
    $ignoreId = null
  ) {
    $slug = self::generate($text);

    $originalSlug = $slug;

    $i = 1;

    while (true) {

      $query = "
                SELECT COUNT(*) AS total
                FROM {$table}
                WHERE {$slugColumn} = :slug
            ";

      if ($idColumn && $ignoreId) {
        $query .= " AND {$idColumn} != :ignore";
      }

      $db->query($query);

      $db->bind(':slug', $slug);

      if ($idColumn && $ignoreId) {
        $db->bind(':ignore', $ignoreId);
      }

      $result = $db->single();

      if ($result['total'] == 0) {
        return $slug;
      }

      $slug = $originalSlug . '-' . $i;

      $i++;
    }
  }
}
