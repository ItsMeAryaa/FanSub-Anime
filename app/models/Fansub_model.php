<?php

class Fansub_model
{
  private $table = 'fansub';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function getAllFansub()
  {
    $this->db->query("SELECT * FROM {$this->table} ORDER BY nama_fansub ASC");
    return $this->db->resultSet();
  }

  public function getFansubById($id)
  {
    $this->db->query("SELECT * FROM {$this->table} WHERE id_fansub = :id");
    $this->db->bind(':id', $id);
    return $this->db->single();
  }

  public function jumlahFansub()
  {
    $this->db->query("SELECT COUNT(*) AS total FROM {$this->table}");
    return $this->db->single()['total'];
  }

  public function getFansubPagination($limit, $offset)
  {
    $query = "SELECT *
              FROM {$this->table}
              ORDER BY nama_fansub ASC
              LIMIT :limit OFFSET :offset";

    $this->db->query($query);

    $this->db->bind(':limit', (int)$limit, PDO::PARAM_INT);
    $this->db->bind(':offset', (int)$offset, PDO::PARAM_INT);

    return $this->db->resultSet();
  }

  public function tambahFansub($data)
  {
    $slug = Slug::generateUnique(
      $this->db,
      $this->table,
      'slug',
      $data['nama_fansub']
    );

    $query = "INSERT INTO {$this->table}
                (nama_fansub, slug, website, logo)
              VALUES
                (:nama_fansub, :slug, :website, :logo)";
    $this->db->query($query);
    $this->db->bind(':nama_fansub', $data['nama_fansub']);
    $this->db->bind(':website', $data['website']);
    $this->db->bind(':logo', $data['logo']);
    $this->db->bind(':slug', $slug);
    $this->db->execute();
    return $this->db->rowCount();
  }

  public function ubahFansub($data)
  {
    $slug = Slug::generateUnique(
      $this->db,
      $this->table,
      'slug',
      $data['nama_fansub'],
      'id_fansub',
      $data['id_fansub']
    );

    $query = "UPDATE {$this->table}
              SET
                nama_fansub = :nama_fansub,
                slug = :slug,
                website = :website,
                logo = :logo
              WHERE id_fansub = :id";

    $this->db->query($query);

    $this->db->bind(':id', $data['id_fansub']);
    $this->db->bind(':nama_fansub', $data['nama_fansub']);
    $this->db->bind(':website', $data['website']);
    $this->db->bind(':logo', $data['logo']);
    $this->db->bind(':slug', $slug);

    $this->db->execute();

    return $this->db->rowCount();
  }

  public function hapusFansub($id)
  {
    $this->db->query("
        DELETE FROM {$this->table}
        WHERE id_fansub = :id
    ");
    $this->db->bind(':id', $id);
    $this->db->execute();

    return $this->db->rowCount();
  }

  public function getLogoById($id)
  {
    $this->db->query("SELECT logo FROM {$this->table} WHERE id_fansub = :id");
    $this->db->bind(':id', $id);

    return $this->db->single();
  }

  public function getFansubOption()
  {
    $this->db->query("
        SELECT id_fansub, nama_fansub
        FROM {$this->table}
        ORDER BY nama_fansub ASC
    ");

    return $this->db->resultSet();
  }
}
