<?php

class AdminBanner extends Controller
{
  public function __construct()
  {
    Auth::check();
  }

  public function index()
  {
    $limit = 6;

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    if ($page < 1) {
      $page = 1;
    }

    $keyword = trim($_GET['keyword'] ?? '');

    $offset = ($page - 1) * $limit;

    $model = $this->model('Banner_model');

    if ($keyword != '') {

      $data['banner'] = $model->searchBanner(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchBanner($keyword);
    } else {

      $data['banner'] = $model->getBannerPagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahBanner();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;
    $data['jumlahHalaman'] = ceil($totalData / $limit);
    $data['nomorAwal'] = $offset + 1;

    $data['anime'] = $this->model('Anime_model')->getAnimeOption();

    $data['judul'] = 'Data Banner';

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar');
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/banner/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    $gambar = Upload::image(
      'gambar',
      'banner'
    );

    if ($gambar === false) {
      Flasher::setFlash(
        'Banner',
        'format gambar tidak valid atau ukuran melebihi 2 MB.',
        'danger'
      );

      header('Location: ' . BASEURL . '/AdminBanner');
      exit;
    }

    $_POST['gambar'] = $gambar;

    if ($this->model('Banner_model')->tambahBanner($_POST) > 0) {
      Flasher::setFlash(
        'Banner',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Banner',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/AdminBanner');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Banner_model')
        ->getBannerById($_POST['id'])
    );
  }

  public function ubah()
  {
    if ($_FILES['gambar']['error'] == 4) {
      $_POST['gambar'] = $_POST['gambar_lama'];
    } else {
      if ($_POST['gambar_lama'] != 'default.png') {
        @unlink('../public/images/banner/' . $_POST['gambar_lama']);
      }

      $_POST['gambar'] = Upload::image('gambar', 'banner');
    }

    if ($this->model('Banner_model')->ubahBanner($_POST) > 0) {
      Flasher::setFlash(
        'Banner',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Banner',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/AdminBanner');
    exit;
  }

  public function hapus($id)
  {
    if ($this->model('Banner_model')->hapusBanner($id) > 0) {
      Flasher::setFlash(
        'Banner',
        'berhasil dihapus',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Banner',
        'gagal dihapus',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/AdminBanner');
  }
}
