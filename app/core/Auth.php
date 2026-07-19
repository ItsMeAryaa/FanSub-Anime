<?php

class Auth
{
  public static function check()
  {
    if (!isset($_SESSION['login'])) {
      header('Location: ' . BASEURL . '/login');
      exit;
    }
  }

  public static function isLogin()
  {
    return isset($_SESSION['login']);
  }

  public static function user()
  {
    return [
      'id_admin' => $_SESSION['id_admin'] ?? null,
      'nama'     => $_SESSION['nama'] ?? null,
    ];
  }
}
