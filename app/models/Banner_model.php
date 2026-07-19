<?php

class Banner_model
{
  private $table = 'banner';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function jumlahBanner()
  {
    $this->db->query("SELECT COUNT(*) total FROM {$this->table}");
    return $this->db->single()['total'];
  }

  public function getBannerPagination($limit, $offset)
  {
    $this->db->query("
            SELECT
                b.*,
                a.judul
            FROM {$this->table} b
            JOIN anime a
                ON a.id_anime = b.id_anime
            ORDER BY
                b.urutan ASC,
                b.created_at DESC
            LIMIT :limit OFFSET :offset
        ");

    $this->db->bind(':limit', $limit, PDO::PARAM_INT);
    $this->db->bind(':offset', $offset, PDO::PARAM_INT);

    return $this->db->resultSet();
  }

  public function getBannerById($id)
  {
    $this->db->query("
            SELECT *
            FROM {$this->table}
            WHERE id_banner = :id
        ");

    $this->db->bind(':id', $id);

    return $this->db->single();
  }

  public function searchBanner($keyword, $limit, $offset)
  {
    $sql = "
            SELECT
                b.*,
                a.judul
            FROM {$this->table} b
            JOIN anime a
                ON a.id_anime = b.id_anime
            WHERE
                b.judul_banner LIKE :keyword
                OR a.judul LIKE :keyword
            ORDER BY b.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

    return $this->db->paginationSearch(
      $sql,
      $keyword,
      $limit,
      $offset
    );
  }

  public function jumlahSearchBanner($keyword)
  {
    $sql = "
            SELECT COUNT(*) total
            FROM {$this->table} b
            JOIN anime a
                ON a.id_anime = b.id_anime
            WHERE
                b.judul_banner LIKE :keyword
                OR a.judul LIKE :keyword
        ";

    return $this->db->countSearch($sql, $keyword);
  }

  public function tambahBanner($data)
  {
    $query = "
            INSERT INTO {$this->table}
            (
                id_anime,
                judul_banner,
                gambar,
                status,
                urutan
            )
            VALUES
            (
                :anime,
                :judul,
                :gambar,
                :status,
                :urutan
            )
        ";

    $this->db->query($query);

    $this->db->bind(':anime', $data['id_anime']);
    $this->db->bind(':judul', $data['judul_banner']);
    $this->db->bind(':gambar', $data['gambar']);
    $this->db->bind(':status', $data['status']);
    $this->db->bind(':urutan', $data['urutan']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function ubahBanner($data)
  {
    $query = "
            UPDATE {$this->table}
            SET
              id_anime = :anime,
              judul_banner = :judul,
              gambar = :gambar,
              status = :status,
              urutan = :urutan
            WHERE id_banner = :id
        ";

    $this->db->query($query);

    $this->db->bind(':id', $data['id_banner']);
    $this->db->bind(':anime', $data['id_anime']);
    $this->db->bind(':judul', $data['judul_banner']);
    $this->db->bind(':gambar', $data['gambar']);
    $this->db->bind(':status', $data['status']);
    $this->db->bind(':urutan', $data['urutan']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusBanner($id)
  {
    $banner = $this->getBannerById($id);

    if ($banner) {
      if ($banner['gambar'] != 'default.png') {
        @unlink(
          '../public/images/banner/' . $banner['gambar']
        );
      }
    }

    $this->db->query("
            DELETE FROM {$this->table}
            WHERE id_banner=:id
        ");
    $this->db->bind(':id', $id);
    $this->db->execute();
    return $this->db->rowCount();
  }

  public function getBannerAktif($limit = 5)
  {
    $this->db->query("
        SELECT
            b.*,
            a.judul,
            a.slug,
            a.tipe,
            a.cover,
            a.rating,
            a.status AS status_anime,
            (
                SELECT e.slug
                FROM episode e
                WHERE e.id_anime = a.id_anime
                ORDER BY e.nomor_episode ASC
                LIMIT 1
            ) AS episode_slug
        FROM {$this->table} b
        INNER JOIN anime a
            ON a.id_anime = b.id_anime
        WHERE b.status = 'Aktif'
        ORDER BY
            b.urutan ASC,
            b.created_at DESC
        LIMIT :limit
    ");

    $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

    return $this->db->resultSet();
  }
}
