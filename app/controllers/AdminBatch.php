<?php

class AdminBatch extends Controller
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

    $model = $this->model('Batch_model');

    if ($keyword != '') {
      $data['batch'] = $model->searchBatch(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchBatch(
        $keyword
      );
    } else {
      $data['batch'] = $model->getBatchPagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahBatch();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;

    $data['jumlahHalaman'] = ceil($totalData / $limit);

    $data['nomorAwal'] = $offset + 1;

    $data['anime'] = $this->model('Anime_model')
      ->getAnimeOption();

    $data['judul'] = "Data Batch";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar', $data);
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/batch/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    if ($_FILES['thumbnail']['error'] != 4) {
      $upload = Upload::image(
        'thumbnail',
        'batch'
      );

      if (!$upload) {
        Flasher::setFlash(
          'Thumbnail',
          'format harus JPG, PNG, WEBP dan maksimal 2MB.',
          'danger'
        );

        header('Location: ' . BASEURL . '/adminBatch');
        exit;
      }

      $_POST['thumbnail'] = $upload;
    } else {
      $_POST['thumbnail'] = 'default.png';
    }

    if ($this->model('Batch_model')->tambahBatch($_POST) > 0) {
      Flasher::setFlash(
        'Batch',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Batch',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminBatch');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Batch_model')
        ->getBatchById($_POST['id'])
    );
  }

  public function ubah()
  {
    $batch = $this->model('Batch_model')->getBatchById($_POST['id_batch']);

    if ($_FILES['thumbnail']['error'] != 4) {
      $upload = Upload::image(
        'thumbnail',
        'batch'
      );

      if (!$upload) {
        Flasher::setFlash(
          'Thumbnail',
          'format harus JPG, PNG, WEBP dan maksimal 2MB.',
          'danger'
        );

        header('Location: ' . BASEURL . '/adminBatch');
        exit;
      }

      if ($batch['thumbnail'] != 'default.png') {
        @unlink(
          '../public/images/batch/' .
            $batch['thumbnail']
        );
      }

      $_POST['thumbnail'] = $upload;
    } else {
      $_POST['thumbnail'] = $_POST['thumbnail_lama'];
    }

    if ($this->model('Batch_model')->ubahBatch($_POST) > 0) {
      Flasher::setFlash(
        'Batch',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Batch',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminBatch');
    exit;
  }

  public function hapus($id)
  {
    if ($this->model('Batch_model')->hapusBatch($id) > 0) {
      Flasher::setFlash(
        'Batch',
        'berhasil dihapus.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Batch',
        'gagal dihapus.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminBatch');
    exit;
  }
}
