<?php

class Admin_model
{
  private $table = 'admin';
  private $db;

  public function __construct()
  {
    $this->db = new Database;
  }

  public function login($username)
  {
    $query = "SELECT * FROM {$this->table} WHERE username = :username";

    $this->db->query($query);
    $this->db->bind(':username', $username);

    return $this->db->single();
  }
}
