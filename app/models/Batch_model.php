<?php

class Batch_model
{
  private $table = 'batch';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function jumlahBatch()
  {
    $this->db->query("
            SELECT COUNT(*) total
            FROM {$this->table}
        ");

    return $this->db->single()['total'];
  }

  public function getBatchPagination($limit, $offset)
  {
    $this->db->query("
            SELECT
                b.*,
                a.judul
            FROM {$this->table} b
            JOIN anime a
                ON b.id_anime = a.id_anime
            ORDER BY
                b.created_at DESC
            LIMIT :limit OFFSET :offset
        ");

    $this->db->bind(':limit', $limit, PDO::PARAM_INT);
    $this->db->bind(':offset', $offset, PDO::PARAM_INT);

    return $this->db->resultSet();
  }

  public function getBatchById($id)
  {
    $this->db->query("
            SELECT *
            FROM {$this->table}
            WHERE id_batch = :id
        ");

    $this->db->bind(':id', $id);

    return $this->db->single();
  }

  public function searchBatch($keyword, $limit, $offset)
  {
    $sql = "
            SELECT
                b.*,
                a.judul
            FROM {$this->table} b
            JOIN anime a
                ON b.id_anime = a.id_anime
            WHERE
                a.judul LIKE :keyword
                OR b.judul_batch LIKE :keyword
                OR b.rentang_episode LIKE :keyword
                OR b.server LIKE :keyword
                OR b.resolusi LIKE :keyword
            ORDER BY
                b.created_at DESC
            LIMIT :limit OFFSET :offset
        ";

    return $this->db->paginationSearch(
      $sql,
      $keyword,
      $limit,
      $offset
    );
  }

  public function jumlahSearchBatch($keyword)
  {
    $sql = "
            SELECT COUNT(*) total
            FROM {$this->table} b
            JOIN anime a
                ON b.id_anime = a.id_anime
            WHERE
                a.judul LIKE :keyword
                OR b.judul_batch LIKE :keyword
                OR b.rentang_episode LIKE :keyword
                OR b.server LIKE :keyword
                OR b.resolusi LIKE :keyword
        ";

    return $this->db->countSearch(
      $sql,
      $keyword
    );
  }

  public function tambahBatch($data)
  {
    $this->db->query("
            INSERT INTO {$this->table}
            (
                id_anime,
                judul_batch,
                rentang_episode,
                resolusi,
                server,
                link_download,
                ukuran_file,
                thumbnail,
                status
            )
            VALUES
            (
                :anime,
                :judul,
                :rentang,
                :resolusi,
                :server,
                :link,
                :ukuran,
                :thumbnail,
                :status
            )
        ");

    $this->db->bind(':anime', $data['id_anime']);
    $this->db->bind(':judul', $data['judul_batch']);
    $this->db->bind(':rentang', $data['rentang_episode']);
    $this->db->bind(':resolusi', $data['resolusi']);
    $this->db->bind(':server', $data['server']);
    $this->db->bind(':link', $data['link_download']);
    $this->db->bind(':ukuran', $data['ukuran_file']);
    $this->db->bind(':thumbnail', $data['thumbnail']);
    $this->db->bind(':status', $data['status']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function ubahBatch($data)
  {
    $this->db->query("
            UPDATE {$this->table}
            SET
                id_anime = :anime,
                judul_batch = :judul,
                rentang_episode = :rentang,
                resolusi = :resolusi,
                server = :server,
                link_download = :link,
                ukuran_file = :ukuran,
                thumbnail = :thumbnail,
                status = :status
            WHERE id_batch = :id
        ");

    $this->db->bind(':id', $data['id_batch']);
    $this->db->bind(':anime', $data['id_anime']);
    $this->db->bind(':judul', $data['judul_batch']);
    $this->db->bind(':rentang', $data['rentang_episode']);
    $this->db->bind(':resolusi', $data['resolusi']);
    $this->db->bind(':server', $data['server']);
    $this->db->bind(':link', $data['link_download']);
    $this->db->bind(':ukuran', $data['ukuran_file']);
    $this->db->bind(':thumbnail', $data['thumbnail']);
    $this->db->bind(':status', $data['status']);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusBatch($id)
  {
    $batch = $this->getBatchById($id);

    if ($batch) {
      if ($batch['thumbnail'] != 'default.png') {
        @unlink(
          '../public/images/batch/' .
            $batch['thumbnail']
        );
      }
    }

    $this->db->query("
            DELETE FROM {$this->table}
            WHERE id_batch = :id
        ");
    $this->db->bind(':id', $id);
    $this->db->execute();
    return $this->db->rowCount();
  }
}
