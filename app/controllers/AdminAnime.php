<?php

class AdminAnime extends Controller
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

    $model = $this->model('Anime_model');

    if ($keyword != '') {

      $data['anime'] = $model->searchAnime(
        $keyword,
        $limit,
        $offset
      );

      $totalData = $model->jumlahSearchAnime($keyword);
    } else {

      $data['anime'] = $model->getAnimePagination(
        $limit,
        $offset
      );

      $totalData = $model->jumlahAnime();
    }

    $data['keyword'] = $keyword;

    $data['halamanAktif'] = $page;
    $data['jumlahHalaman'] = ceil($totalData / $limit);

    $data['fansub'] = $this->model('Fansub_model')->getFansubOption();

    $data['genre'] = $this->model('Genre_model')->getGenreOption();

    $data['judul'] = "Data Anime";

    $data['menu'] = 'adminanime';

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar', $data);
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/anime/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    $cover = Upload::image('cover', 'cover');

    if ($cover === false) {
      Flasher::setFlash(
        'Cover',
        'harus berupa JPG, PNG atau WEBP maksimal 2 MB.',
        'danger'
      );

      header('Location: ' . BASEURL . '/adminAnime');
      exit;
    }

    $_POST['cover'] = $cover;

    $model = $this->model('Anime_model');

    if ($model->tambahAnime($_POST) > 0) {
      $idAnime = $model->getLastId();

      if (isset($_POST['genre'])) {
        $model->simpanGenre(
          $idAnime,
          $_POST['genre']
        );
      }

      Flasher::setFlash(
        'Anime',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Anime',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminAnime');
    exit;
  }

  public function getUbah()
  {
    $model = $this->model('Anime_model');
    $anime = $model->getAnimeById($_POST['id']);
    $genre = $model->getGenreAnime($_POST['id']);
    $anime['genre'] = array_column($genre, 'id_genre');
    echo json_encode($anime);
  }

  public function ubah()
  {
    $cover = $_POST['cover_lama'];

    if ($_FILES['cover']['error'] == 0) {
      $coverBaru = Upload::image('cover', 'cover');

      if ($coverBaru === false) {
        Flasher::setFlash(
          'Cover',
          'harus berupa JPG, PNG atau WEBP maksimal 2 MB.',
          'danger'
        );

        header('Location: ' . BASEURL . '/adminAnime');
        exit;
      }

      if ($cover != 'default.png') {
        unlink(
          "../public/images/cover/" . $cover
        );
      }

      $cover = $coverBaru;
    }

    $_POST['cover'] = $cover;

    $model = $this->model('Anime_model');

    if ($model->ubahAnime($_POST) >= 0) {
      $model->hapusGenreAnime(
        $_POST['id_anime']
      );

      if (isset($_POST['genre'])) {
        $model->simpanGenre(
          $_POST['id_anime'],
          $_POST['genre']
        );
      }

      Flasher::setFlash(
        'Anime',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Anime',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminAnime');
    exit;
  }

  public function hapus($id)
  {
    $model = $this->model('Anime_model');

    $anime = $model->getAnimeById($id);

    if (
      $anime['cover'] != 'default.png' &&
      file_exists("../public/images/cover/" . $anime['cover'])
    ) {
      unlink("../public/images/cover/" . $anime['cover']);
    }

    $model->hapusGenreAnime($id);

    if ($model->hapusAnime($id) > 0) {
      Flasher::setFlash(
        'Anime',
        'berhasil dihapus.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Anime',
        'gagal dihapus.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminAnime');
    exit;
  }
}
