<?php

class AdminEpisode extends Controller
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

    $model = $this->model('Episode_model');

    $keyword = trim($_GET['keyword'] ?? '');

    if ($keyword != '') {

      $data['episode'] = $model->searchEpisode(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchEpisode($keyword);
    } else {

      $data['episode'] = $model->getEpisodePagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahEpisode();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;
    $data['jumlahHalaman'] = ceil($totalData / $limit);

    $data['animeOption'] = $this->model('Anime_model')->getAnimeOption();

    $data['judul'] = "Data Episode";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar');
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/episode/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    $thumbnail = Upload::image(
      'thumbnail',
      'thumbnail'
    );

    if ($thumbnail === false) {
      Flasher::setFlash(
        'Thumbnail',
        'tidak valid.',
        'danger'
      );

      header('Location: ' . BASEURL . '/adminEpisode');
      exit;
    }

    $_POST['thumbnail'] = $thumbnail;

    if ($this->model('Episode_model')->tambahEpisode($_POST)) {
      Flasher::setFlash(
        'Episode',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Episode',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminEpisode');
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Episode_model')
        ->getEpisodeById($_POST['id'])
    );
  }

  public function ubah()
  {
    if ($_FILES['thumbnail']['error'] == 4) {
      $_POST['thumbnail'] = $_POST['thumbnail_lama'];
    } else {
      $thumbnail = Upload::image(
        'thumbnail',
        'episode'
      );

      if ($thumbnail === false) {
        Flasher::setFlash(
          'Thumbnail',
          'tidak valid.',
          'danger'
        );

        header('Location:' . BASEURL . '/adminEpisode');
        exit;
      }

      if ($_POST['thumbnail_lama'] != 'default.png') {
        @unlink(
          '../public/images/episode/' .
            $_POST['thumbnail_lama']
        );
      }
      $_POST['thumbnail'] = $thumbnail;
    }

    if ($this->model('Episode_model')->ubahEpisode($_POST)) {
      Flasher::setFlash(
        'Episode',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Episode',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location:' . BASEURL . '/adminEpisode');
  }

  public function hapus($id)
  {
    if ($this->model('Episode_model')->hapusEpisode($id)) {
      Flasher::setFlash(
        'Episode',
        'berhasil dihapus.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Episode',
        'gagal dihapus.',
        'danger'
      );
    }

    header('Location:' . BASEURL . '/adminEpisode');
  }
}
