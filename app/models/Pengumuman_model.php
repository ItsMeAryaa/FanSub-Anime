<?php

class Pengumuman_model
{
  private $table = 'pengumuman';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function jumlahPengumuman()
  {
    $this->db->query("
            SELECT COUNT(*) total
            FROM {$this->table}
        ");

    return $this->db->single()['total'];
  }

  public function getPengumumanPagination($limit, $offset)
  {
    $this->db->query("
            SELECT *
            FROM {$this->table}
            ORDER BY created_at DESC
            LIMIT :limit OFFSET :offset
        ");

    $this->db->bind(':limit', $limit, PDO::PARAM_INT);
    $this->db->bind(':offset', $offset, PDO::PARAM_INT);

    return $this->db->resultSet();
  }

  public function getPengumumanById($id)
  {
    $this->db->query("
            SELECT *
            FROM {$this->table}
            WHERE id_pengumuman=:id
        ");

    $this->db->bind(':id', $id);

    return $this->db->single();
  }

  public function searchPengumuman($keyword, $limit, $offset)
  {
    $sql = "
            SELECT *
            FROM {$this->table}
            WHERE
                judul LIKE :keyword
                OR isi LIKE :keyword
            ORDER BY created_at DESC
            LIMIT :limit OFFSET :offset
        ";

    return $this->db->paginationSearch(
      $sql,
      $keyword,
      $limit,
      $offset
    );
  }

  public function jumlahSearchPengumuman($keyword)
  {
    $sql = "
            SELECT COUNT(*) total
            FROM {$this->table}
            WHERE
                judul LIKE :keyword
                OR isi LIKE :keyword
        ";

    return $this->db->countSearch(
      $sql,
      $keyword
    );
  }

  public function tambahPengumuman($data)
  {

    $slug = Slug::generateUnique(
      $this->db,
      $this->table,
      'slug',
      $data['judul']
    );

    $this->db->query("
            INSERT INTO {$this->table}
            (
                judul,
                slug,
                isi,
                gambar,
                status
            )
            VALUES
            (
                :judul,
                :slug,
                :isi,
                :gambar,
                :status
            )
        ");

    $this->db->bind(':judul', $data['judul']);
    $this->db->bind(':slug', $slug);
    $this->db->bind(':isi', $data['isi']);
    $this->db->bind(':gambar', $data['gambar']);
    $this->db->bind(':status', $data['status']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function ubahPengumuman($data)
  {

    $slug = Slug::generateUnique(
      $this->db,
      $this->table,
      'slug',
      $data['judul'],
      'id_pengumuman',
      $data['id_pengumuman']
    );

    $this->db->query("
            UPDATE {$this->table}
            SET
                judul = :judul,
                slug = :slug,
                isi = :isi,
                gambar = :gambar,
                status = :status
            WHERE
                id_pengumuman = :id
        ");

    $this->db->bind(':id', $data['id_pengumuman']);
    $this->db->bind(':judul', $data['judul']);
    $this->db->bind(':slug', $slug);
    $this->db->bind(':isi', $data['isi']);
    $this->db->bind(':gambar', $data['gambar']);
    $this->db->bind(':status', $data['status']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusPengumuman($id)
  {
    $pengumuman = $this->getPengumumanById($id);

    if ($pengumuman) {
      if ($pengumuman['gambar'] != 'default.png') {
        @unlink(
          "../public/images/pengumuman/" .
            $pengumuman['gambar']
        );
      }
    }

    $this->db->query("DELETE FROM {$this->table} WHERE id_pengumuman = :id");

    $this->db->bind(':id', $id);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function getPengumumanHome($limit = 3)
  {
    $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE status = 'Publish'
        ORDER BY created_at DESC
        LIMIT :limit
    ");

    $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

    return $this->db->resultSet();
  }

  public function getPengumumanBySlug($slug)
  {
    $this->db->query("
        SELECT *
        FROM {$this->table}
        WHERE slug = :slug
        LIMIT 1
    ");

    $this->db->bind(':slug', $slug);

    return $this->db->single();
  }

  public function getPengumumanTerbaru($id, $limit = 5)
  {
    $this->db->query("
        SELECT
            id_pengumuman,
            judul,
            slug,
            created_at
        FROM {$this->table}
        WHERE
            status = 'Publish'
            AND id_pengumuman <> :id
        ORDER BY created_at DESC
        LIMIT :limit
    ");

    $this->db->bind(':id', $id);
    $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);

    return $this->db->resultSet();
  }
}
