<?php

class Login extends Controller
{
  public function index()
  {
    if (isset($_SESSION['login'])) {
      header('Location: ' . BASEURL . '/dashboard');
      exit;
    }

    $data['judul'] = 'Login Admin';

    $this->view('templates/header', $data);
    $this->view('login/index');
    $this->view('templates/footer');
  }

  public function prosesLogin()
  {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $admin = $this->model('Admin_model')->login($username);

    if ($admin) {
      if (password_verify($password, $admin['password'])) {

        $_SESSION['login'] = true;
        $_SESSION['id_admin'] = $admin['id_admin'];
        $_SESSION['nama'] = $admin['nama'];

        header('Location: ' . BASEURL . '/dashboard');
        exit;
      }
    }

    header('Location: ' . BASEURL . '/login');
    exit;
  }

  public function logout()
  {
    session_destroy();
    header('Location: ' . BASEURL);
    exit;
  }
}
