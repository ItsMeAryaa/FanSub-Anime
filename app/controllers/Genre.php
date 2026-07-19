<?php

class Genre extends Controller
{
  public function index()
  {
    $data['judul']  = 'Genre | FanSub Anime';
    $data['active'] = 'genre';

    $genreModel = $this->model('Genre_model');

    $data['genre'] = $genreModel->getGenreHome();

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('genre/index', $data);
    $this->view('templates/footer');
  }

  public function detail($slug = '', $page = 1)
  {
    $genreModel = $this->model('Genre_model');

    $genre = $genreModel->getGenreBySlug($slug);

    if (!$genre) {
      header('Location: ' . BASEURL . '/404');
      exit;
    }

    $limit = 12;

    $totalData = $this->model('Anime_model')->jumlahAnimeByGenre($slug);

    $totalHalaman = ceil($totalData / $limit);

    $page = max(1, (int)$page);

    $offset = ($page - 1) * $limit;

    $data['judul'] = $genre['nama_genre'] . ' | FanSub Anime';
    $data['active'] = 'genre';

    $data['genre'] = $genre;

    $data['anime'] = $this->model('Anime_model')
      ->getAnimeByGenrePagination($slug, $limit, $offset);

    $data['page'] = $page;
    $data['totalHalaman'] = $totalHalaman;
    $data['basePaginationUrl'] = BASEURL . '/genre/detail/' . $slug;

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('genre/detail', $data);
    $this->view('templates/footer');
  }
}
