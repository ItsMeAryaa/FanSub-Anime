<?php

class AdminDownload extends Controller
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

    $model = $this->model('Download_model');

    if ($keyword != '') {
      $data['download'] = $model->searchDownload(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchDownload(
        $keyword
      );
    } else {
      $data['download'] = $model->getDownloadPagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahDownload();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;

    $data['jumlahHalaman'] = ceil($totalData / $limit);

    $data['nomorAwal'] = $offset + 1;

    $data['episode'] = $this->model('Episode_model')->getEpisodeOption();

    $data['judul'] = "Data Download";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar', $data);
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/download/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    if ($this->model('Download_model')->tambahDownload($_POST) > 0) {
      Flasher::setFlash(
        'Download',
        'berhasil ditambahkan',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Download',
        'gagal ditambahkan',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminDownload');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Download_model')
        ->getDownloadById($_POST['id'])
    );
  }

  public function ubah()
  {
    if ($this->model('Download_model')->ubahDownload($_POST) > 0) {
      Flasher::setFlash(
        'Download',
        'berhasil diubah',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Download',
        'gagal diubah',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminDownload');
    exit;
  }

  public function hapus($id)
  {
    if ($this->model('Download_model')->hapusDownload($id) > 0) {
      Flasher::setFlash(
        'Download',
        'berhasil dihapus',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Download',
        'gagal dihapus',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminDownload');
    exit;
  }
}
