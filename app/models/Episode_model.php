<?php

class Episode_model
{
  private $table = 'episode';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllEpisode()
  {
    $this->db->query("SELECT * FROM {$this->table} ORDER BY judul_episode ASC");
    return $this->db->resultSet();
  }

  public function jumlahEpisode()
  {
    $this->db->query("
        SELECT COUNT(*) AS total
        FROM {$this->table}
    ");

    return $this->db->single()['total'];
  }

  public function getEpisodePagination($limit, $offset)
  {
    $this->db->query("
        SELECT
            e.*,
            a.judul
        FROM {$this->table} e
        JOIN anime a
            ON e.id_anime = a.id_anime
        ORDER BY
            a.judul ASC,
            e.nomor_episode ASC
        LIMIT :limit
        OFFSET :offset
    ");

    $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
    $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

    return $this->db->resultSet();
  }

  public function getEpisodeById($id)
  {
    $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE id_episode = :id
    ");

    $this->db->bind(':id', $id);

    return $this->db->single();
  }

  public function tambahEpisode($data)
  {
    $slug = Slug::generateUnique(
      $this->db,
      'episode',
      'slug',
      $data['judul_episode']
    );

    $query = "
        INSERT INTO {$this->table}
        (
            id_anime,
            nomor_episode,
            judul_episode,
            slug,
            tanggal_rilis,
            durasi,
            thumbnail,
            sinopsis
        )
        VALUES
        (
            :anime,
            :nomor,
            :judul,
            :slug,
            :rilis,
            :durasi,
            :thumbnail,
            :sinopsis
        )
    ";

    $this->db->query($query);

    $this->db->bind(':anime', $data['id_anime']);
    $this->db->bind(':nomor', $data['nomor_episode']);
    $this->db->bind(':judul', $data['judul_episode']);
    $this->db->bind(':slug', $slug);
    $this->db->bind(':rilis', $data['tanggal_rilis']);
    $this->db->bind(':durasi', $data['durasi']);
    $this->db->bind(':thumbnail', $data['thumbnail']);
    $this->db->bind(':sinopsis', $data['sinopsis']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function ubahEpisode($data)
  {
    $slug = Slug::generateUnique(
      $this->db,
      $this->table,
      'slug',
      $data['judul_episode'],
      $data['id_episode']
    );

    $query = "
        UPDATE {$this->table}
        SET
            id_anime = :anime,
            nomor_episode = :nomor,
            judul_episode = :judul,
            slug = :slug,
            tanggal_rilis = :tanggal,
            durasi = :durasi,
            thumbnail = :thumbnail,
            sinopsis = :sinopsis
        WHERE id_episode = :id
    ";

    $this->db->query($query);

    $this->db->bind(':id', $data['id_episode']);
    $this->db->bind(':anime', $data['id_anime']);
    $this->db->bind(':nomor', $data['nomor_episode']);
    $this->db->bind(':judul', $data['judul_episode']);
    $this->db->bind(':slug', $slug);
    $this->db->bind(':tanggal', $data['tanggal_rilis']);
    $this->db->bind(':durasi', $data['durasi']);
    $this->db->bind(':thumbnail', $data['thumbnail']);
    $this->db->bind(':sinopsis', $data['sinopsis']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusEpisode($id)
  {
    $episode = $this->getEpisodeById($id);

    if (
      $episode &&
      $episode['thumbnail'] != 'default.png'
    ) {
      @unlink('../public/images/thumbnail/' . $episode['thumbnail']);
    }

    $this->db->query("
        DELETE FROM episode
        WHERE id_episode=:id
    ");

    $this->db->bind(':id', $id);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function searchEpisode($keyword, $limit, $offset)
  {
    $sql = "
        SELECT *
        FROM {$this->table}
        WHERE judul_episode LIKE :keyword
        ORDER BY judul_episode
        LIMIT :limit OFFSET :offset
    ";

    return $this->db->paginationSearch(
      $sql,
      $keyword,
      $limit,
      $offset
    );
  }

  public function jumlahSearchEpisode($keyword)
  {
    $sql = "
        SELECT COUNT(*) total
        FROM {$this->table}
        WHERE judul_episode LIKE :keyword
    ";

    return $this->db->countSearch(
      $sql,
      $keyword
    );
  }

  public function getEpisodeOption()
  {
    $this->db->query("
        SELECT id_episode, judul_episode, nomor_episode
        FROM {$this->table}
        ORDER BY judul_episode ASC
    ");

    return $this->db->resultSet();
  }

  public function getEpisodeByAnime($idAnime)
  {
    $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE id_anime = :id
        ORDER BY nomor_episode ASC
    ");

    $this->db->bind(':id', $idAnime);

    return $this->db->resultSet();
  }

  public function getEpisodeBySlug($slug)
  {
    $this->db->query("
        SELECT
            e.*,
            a.id_anime,
            a.judul,
            a.slug AS anime_slug,
            a.cover,
            a.status,
            a.rating
        FROM {$this->table} e
        INNER JOIN anime a
            ON e.id_anime = a.id_anime
        WHERE e.slug = :slug
        LIMIT 1
    ");

    $this->db->bind(':slug', $slug);

    return $this->db->single();
  }

  public function getEpisodeLain($idAnime)
  {
    $this->db->query("
        SELECT
            id_episode,
            nomor_episode,
            judul_episode,
            thumbnail,
            slug
        FROM {$this->table}
        WHERE id_anime = :anime
        ORDER BY nomor_episode ASC
    ");

    $this->db->bind(':anime', $idAnime);

    return $this->db->resultSet();
  }

  public function getEpisodeSebelumnya($idAnime, $nomor)
  {
    $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE
            id_anime = :anime
            AND nomor_episode < :nomor
        ORDER BY nomor_episode ASC
        LIMIT 1
    ");

    $this->db->bind(':anime', $idAnime);
    $this->db->bind(':nomor', $nomor);

    return $this->db->single();
  }

  public function getEpisodeBerikutnya($idAnime, $nomor)
  {
    $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE
            id_anime = :anime
            AND nomor_episode > :nomor
        ORDER BY nomor_episode ASC
        LIMIT 1
    ");

    $this->db->bind(':anime', $idAnime);
    $this->db->bind(':nomor', $nomor);

    return $this->db->single();
  }

  public function getEpisodeSidebar($id_anime, $episode)
  {
    $this->db->query("
        SELECT *
        FROM episode
        WHERE id_anime = :anime
        ORDER BY nomor_episode ASC
        LIMIT 10
    ");

    $this->db->bind(':anime', $id_anime);

    return $this->db->resultSet();
  }
}
