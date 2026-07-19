<?php

class AdminStreaming extends Controller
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

    $model = $this->model('Streaming_model');

    if ($keyword != '') {
      $data['streaming'] = $model->searchStreaming(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchStreaming(
        $keyword
      );
    } else {
      $data['streaming'] = $model->getStreamingPagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahStreaming();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;

    $data['jumlahHalaman'] = ceil($totalData / $limit);

    $data['nomorAwal'] = $offset + 1;

    $data['episode'] = $this->model('Episode_model')
      ->getEpisodeOption();

    $data['judul'] = "Data Streaming";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar', $data);
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/streaming/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    if ($this->model('Streaming_model')->tambahStreaming($_POST) > 0) {
      Flasher::setFlash(
        'Streaming',
        'berhasil ditambahkan',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Streaming',
        'gagal ditambahkan',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminStreaming');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Streaming_model')
        ->getStreamingById($_POST['id'])
    );
  }

  public function ubah()
  {
    if ($this->model('Streaming_model')->ubahStreaming($_POST) > 0) {
      Flasher::setFlash(
        'Streaming',
        'berhasil diubah',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Streaming',
        'gagal diubah',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminStreaming');
    exit;
  }

  public function hapus($id)
  {
    if ($this->model('Streaming_model')->hapusStreaming($id) > 0) {
      Flasher::setFlash(
        'Streaming',
        'berhasil dihapus',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Streaming',
        'gagal dihapus',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminStreaming');
    exit;
  }
}
