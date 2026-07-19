<?php

class AdminGenre extends Controller
{
  public function __construct()
  {
    Auth::check();
  }

  public function index()
  {
    $limit = 6;

    $page = isset($_GET['page'])
      ? (int) $_GET['page']
      : 1;

    if ($page < 1) {
      $page = 1;
    }
    
    $offset = ($page - 1) * $limit;
    
    $model = $this->model('Genre_model');
    
    $keyword = trim($_GET['keyword'] ?? '');

    if ($keyword != '') {
      $data['genre'] = $model->searchGenre(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchGenre($keyword);
    } else {
      $data['genre'] = $model->getGenrePagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahGenre();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;
    $data['jumlahHalaman'] = ceil($totalData / $limit);
    $data['nomorAwal'] = $offset + 1;

    $data['judul'] = "Data Genre";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar', $data);
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/genre/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    if ($this->model('Genre_model')->tambahGenre($_POST) > 0) {
      Flasher::setFlash(
        'Genre',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Genre',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminGenre');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Genre_model')->getGenreById($_POST['id'])
    );
  }

  public function ubah()
  {
    if ($this->model('Genre_model')->ubahGenre($_POST) > 0) {
      Flasher::setFlash(
        'Genre',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Genre',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminGenre');
    exit;
  }

  public function hapus($id)
  {
    if ($this->model('Genre_model')->hapusGenre($id) > 0) {
      Flasher::setFlash(
        'Genre',
        'berhasil dihapus.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Genre',
        'gagal dihapus.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminGenre');
    exit;
  }
}
