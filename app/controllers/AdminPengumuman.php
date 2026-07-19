<?php

class AdminPengumuman extends Controller
{
  public function __construct()
  {
    Auth::check();
  }

  public function index()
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

    $model = $this->model('Pengumuman_model');

    if ($keyword != '') {

      $data['pengumuman'] = $model->searchPengumuman(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchPengumuman(
        $keyword
      );
    } else {

      $data['pengumuman'] = $model->getPengumumanPagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahPengumuman();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;

    $data['jumlahHalaman'] = ceil(
      $totalData / $limit
    );

    $data['nomorAwal'] = $offset + 1;

    $data['judul'] = "Data Pengumuman";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar');
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/pengumuman/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    $_POST['gambar'] = Upload::image(
      'gambar',
      'pengumuman'
    );

    if ($_POST['gambar'] === false) {
      Flasher::setFlash(
        'Pengumuman',
        'format gambar tidak valid.',
        'danger'
      );

      header('Location: ' . BASEURL . '/adminPengumuman');
      exit;
    }

    if ($this->model('Pengumuman_model')->tambahPengumuman($_POST) > 0) {
      Flasher::setFlash(
        'Pengumuman',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Pengumuman',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location:' . BASEURL . '/adminPengumuman');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Pengumuman_model')
        ->getPengumumanById($_POST['id'])
    );
  }

  public function ubah()
  {
    if ($_FILES['gambar']['error'] == 4) {
      $_POST['gambar'] =
        $_POST['gambar_lama'];
    } else {
      if ($_POST['gambar_lama'] != 'default.png') {
        @unlink(
          "../public/images/pengumuman/" .
            $_POST['gambar_lama']
        );
      }

      $_POST['gambar'] = Upload::image(
        'gambar',
        'pengumuman'
      );

      if ($_POST['gambar'] === false) {
        Flasher::setFlash(
          'Pengumuman',
          'format gambar tidak valid.',
          'danger'
        );

        header(
          'Location:' .
            BASEURL .
            '/adminPengumuman'
        );

        exit;
      }
    }

    if ($this->model('Pengumuman_model')->ubahPengumuman($_POST) > 0) {
      Flasher::setFlash(
        'Pengumuman',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Pengumuman',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location:' . BASEURL . '/adminPengumuman');
    exit;
  }

  public function hapus($id)
  {
    if ($this->model('Pengumuman_model')->hapusPengumuman($id) > 0) {
      Flasher::setFlash(
        'Pengumuman',
        'berhasil dihapus.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Pengumuman',
        'gagal dihapus.',
        'danger'
      );
    }

    header('Location:' . BASEURL . '/adminPengumuman');
    exit;
  }
}
