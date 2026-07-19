<?php

class AdminJadwal extends Controller
{
  public function __construct()
  {
    Auth::check();
  }

  public function index($page = 1)
  {
    $limit = 6;

    $page = isset($_GET['page'])
      ? (int)$_GET['page']
      : 1;

    if ($page < 1) {
      $page = 1;
    }

    $keyword = trim($_GET['keyword'] ?? '');

    $offset = ($page - 1) * $limit;

    $model = $this->model('Jadwal_model');

    if ($keyword != '') {

      $data['jadwal'] = $model->searchJadwal(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchJadwal($keyword);
    } else {

      $data['jadwal'] = $model->getJadwalPagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahJadwal();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;
    $data['jumlahHalaman'] = ceil($totalData / $limit);

    $data['anime'] = $this->model('Anime_model')
      ->getAnimeOption();

    $data['judul'] = "Data Jadwal";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar');
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/jadwal/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    if ($this->model('Jadwal_model')->tambahJadwal($_POST) > 0) {
      Flasher::setFlash(
        'Jadwal',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Jadwal',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminJadwal');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Jadwal_model')
        ->getJadwalById($_POST['id'])
    );
  }

  public function ubah()
  {
    if ($this->model('Jadwal_model')->ubahJadwal($_POST) > 0) {
      Flasher::setFlash(
        'Jadwal',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Jadwal',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminJadwal');
    exit;
  }

  public function hapus($id)
  {
    if ($this->model('Jadwal_model')->hapusJadwal($id) > 0) {
      Flasher::setFlash(
        'Jadwal',
        'berhasil dihapus.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Jadwal',
        'gagal dihapus.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminJadwal');
    exit;
  }
}
