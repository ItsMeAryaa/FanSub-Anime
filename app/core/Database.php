<?php

class Database
{
  private $host   = DB_HOST;
  private $user   = DB_USER;
  private $pass   = DB_PASS;
  private $dbname = DB_NAME;

  private $dbh;
  private $stmt;

  public function __construct()
  {
    $dsn = 'mysql:host=' . $this->host . ';dbname=' . $this->dbname;
    $options = [
      PDO::ATTR_PERSISTENT => true,
      PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ];

    try {
      $this->dbh = new PDO($dsn, $this->user, $this->pass, $options);
    } catch (PDOException $e) {
      die($e->getMessage());
    }
  }

  public function query($sql)
  {
    $this->stmt = $this->dbh->prepare($sql);
  }

  public function bind($param, $value, $type = null)
  {
    if (is_null($type)) {
      switch (true) {
        case is_int($value):
          $type = PDO::PARAM_INT;
          break;
        case is_bool($value):
          $type = PDO::PARAM_BOOL;
          break;
        case is_null($value):
          $type = PDO::PARAM_NULL;
          break;
        default:
          $type = PDO::PARAM_STR;
          break;
      }
    }

    $this->stmt->bindValue($param, $value, $type);
  }

  public function execute()
  {
    return $this->stmt->execute();
  }

  public function resultSet()
  {
    $this->execute();
    return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  public function single()
  {
    $this->execute();
    return $this->stmt->fetch(PDO::FETCH_ASSOC);
  }

  public function rowCount()
  {
    return $this->stmt->rowCount();
  }

  public function queryCount($sql)
  {
    $this->stmt = $this->dbh->query($sql);
    return $this->stmt->fetchColumn();
  }

  public function paginationSearch($sql, $keyword, $limit, $offset)
  {
    $this->query($sql);

    $this->bind(':keyword', '%' . $keyword . '%');
    $this->bind(':limit', (int)$limit, PDO::PARAM_INT);
    $this->bind(':offset', (int)$offset, PDO::PARAM_INT);

    return $this->resultSet();
  }

  public function countSearch($sql, $keyword)
  {
    $this->query($sql);

    $this->bind(':keyword', '%' . $keyword . '%');

    return $this->single()['total'];
  }
}
