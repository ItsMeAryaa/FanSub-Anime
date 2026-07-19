<?php

class Dashboard_model
{
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function totalAnime()
  {
    return $this->db->queryCount("SELECT COUNT(*) FROM anime");
  }

  public function totalEpisode()
  {
    return $this->db->queryCount("SELECT COUNT(*) FROM episode");
  }

  public function totalGenre()
  {
    return $this->db->queryCount("SELECT COUNT(*) FROM genre");
  }

  public function totalFansub()
  {
    return $this->db->queryCount("SELECT COUNT(*) FROM fansub");
  }

  public function animeTerbaru()
  {
    $this->db->query("
            SELECT judul
            FROM anime
            ORDER BY created_at DESC
            LIMIT 5
        ");

    return $this->db->resultSet();
  }

  public function jadwalHariIni()
  {
    $hari = [
      "Sunday"    => "Minggu",
      "Monday"    => "Senin",
      "Tuesday"   => "Selasa",
      "Wednesday" => "Rabu",
      "Thursday"  => "Kamis",
      "Friday"    => "Jumat",
      "Saturday"  => "Sabtu"
    ];

    $today = $hari[date('l')];

    $this->db->query("
            SELECT
                a.judul,
                j.jam_rilis,
                j.timezone
            FROM jadwal j
            JOIN anime a
                ON a.id_anime = j.id_anime
            WHERE j.hari = :hari
            ORDER BY j.jam_rilis
        ");

    $this->db->bind(':hari', $today);

    return $this->db->resultSet();
  }
}
