<?php

class Genre_model
{
private $table = 'genre';
private $db;

public function __construct()
{
  $this->db = new Database;
}

public function getAllGenre()
{
  $this->db->query("SELECT * FROM {$this->table} ORDER BY nama_genre ASC");
  return $this->db->resultSet();
}

public function getGenreById($id)
{
  $this->db->query("SELECT * FROM {$this->table} WHERE id_genre = :id");
  $this->db->bind(':id', $id);
  return $this->db->single();
}

public function getGenreBySlug($slug)
{
  $this->db->query("
      SELECT *
      FROM {$this->table}
      WHERE slug = :slug
  ");

  $this->db->bind(':slug', $slug);

  return $this->db->single();
}

public function jumlahGenre()
{
  $this->db->query("SELECT COUNT(*) AS total FROM {$this->table}");
  return $this->db->single()['total'];
}

public function getGenrePagination($limit, $offset)
{
  $query = "SELECT *
            FROM {$this->table}
            ORDER BY nama_genre ASC
            LIMIT :limit OFFSET :offset";

  $this->db->query($query);

  $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
  $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

  return $this->db->resultSet();
}

public function tambahGenre($data)
{
  $slug = Slug::generateUnique(
    $this->db,
    $this->table,
    'slug',
    $data['nama_genre']
  );

  $query = "INSERT INTO {$this->table}
              (nama_genre, slug)
            VALUES
              (:nama_genre, :slug)";
  $this->db->query($query);
  $this->db->bind(':nama_genre', $data['nama_genre']);
  $this->db->bind(':slug', $slug);
  $this->db->execute();
  return $this->db->rowCount();
}

public function ubahGenre($data)
{
  $slug = Slug::generateUnique(
    $this->db,
    $this->table,
    'slug',
    $data['nama_genre'],
    'id_genre',
    $data['id_genre']
  );

  $query = "UPDATE {$this->table}
            SET
                nama_genre = :nama_genre,
                slug = :slug
            WHERE
                id_genre = :id";
  $this->db->query($query);
  $this->db->bind(':id', $data['id_genre']);
  $this->db->bind(':nama_genre', $data['nama_genre']);
  $this->db->bind(':slug', $slug);
  $this->db->execute();
  return $this->db->rowCount();
}

public function hapusGenre($id)
{
  $query = "DELETE FROM {$this->table}
                WHERE id_genre=:id";
  $this->db->query($query);
  $this->db->bind(':id', $id);
  $this->db->execute();
  return $this->db->rowCount();
}

public function getGenreOption()
{
  $this->db->query("
      SELECT id_genre, nama_genre
      FROM {$this->table}
      ORDER BY nama_genre ASC
  ");

  return $this->db->resultSet();
}

public function searchGenre($keyword, $limit, $offset)
{
  $sql = "
      SELECT *
      FROM {$this->table}
      WHERE nama_genre LIKE :keyword
      ORDER BY nama_genre
      LIMIT :limit OFFSET :offset
  ";

  return $this->db->paginationSearch(
    $sql,
    $keyword,
    $limit,
    $offset
  );
}

public function jumlahSearchGenre($keyword)
{
  $sql = "
      SELECT COUNT(*) total
      FROM {$this->table}
      WHERE nama_genre LIKE :keyword
  ";

  return $this->db->countSearch(
    $sql,
    $keyword
  );
}

public function getGenreHome($limit = 12)
{
  $this->db->query("
      SELECT
          g.*,
          COUNT(ag.id_anime) AS total_anime
      FROM {$this->table} g
      LEFT JOIN anime_genre ag
          ON g.id_genre = ag.id_genre
      GROUP BY g.id_genre
      ORDER BY
          total_anime DESC,
          g.nama_genre ASC
      LIMIT :limit
  ");

  $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

  return $this->db->resultSet();
}

public function getAnimeByGenre($slug)
{
  $this->db->query("
      SELECT
          a.*,
          COUNT(e.id_episode) AS total_episode
      FROM anime a
      INNER JOIN anime_genre ag
          ON a.id_anime = ag.id_anime
      INNER JOIN genre g
          ON ag.id_genre = g.id_genre
      LEFT JOIN episode e
          ON a.id_anime = e.id_anime
      WHERE g.slug = :slug
      GROUP BY a.id_anime
      ORDER BY
          a.rating DESC,
          a.judul ASC
  ");

  $this->db->bind(':slug', $slug);

  return $this->db->resultSet();
}
}
