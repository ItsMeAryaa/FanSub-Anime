<?php

class Anime extends Controller
{
  public function index()
  {
    $data['judul'] = 'Daftar Anime';
    $data['active'] = 'anime';

    $animeModel = $this->model('Anime_model');

    $keyword = trim($_GET['keyword'] ?? '');
    $genre   = trim($_GET['genre'] ?? '');
    $status  = trim($_GET['status'] ?? '');

    $data['anime'] = $animeModel->filterAnime(
      $keyword,
      $genre,
      $status
    );

    $data['breadcrumb'] = [
      [
        'title' => 'Anime',
        'url' => BASEURL . '/anime'
      ]
    ];

    $data['genre'] = $this->model('Genre_model')->getAllGenre();

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('anime/index', $data);
    $this->view('templates/footer');
  }

  public function detail($slug = '')
  {
    $animeModel = $this->model('Anime_model');

    $anime = $animeModel->getAnimeBySlug($slug);

    if (!$anime) {
      header('Location: ' . BASEURL . '/404');
      exit;
    }

    // Tambah views
    $animeModel->tambahViews($anime['id_anime']);

    $episodeModel = $this->model('Episode_model');

    $data['judul'] = $anime['judul'] . ' | FanSub Anime';
    $data['active'] = 'anime';

    $data['anime'] = $anime;
    $data['episode'] = $episodeModel->getEpisodeByAnime(
      $anime['id_anime']
    );

    $data['breadcrumb'] = [
      [
        'title' => 'Anime',
        'url' => BASEURL . '/anime'
      ],
      [
        'title' => $anime['judul']
      ]
    ];

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('anime/detail', $data);
    $this->view('templates/footer');
  }

  public function completed($page = 1)
  {
    $data['judul']  = 'Completed | FanSub Anime';
    $data['active'] = 'completed';

    $animeModel = $this->model('Anime_model');

    $limit = 12;

    $data['basePaginationUrl'] = BASEURL . '/anime/completed';

    $totalData = $animeModel->jumlahAnimeCompleted();

    $totalHalaman = ceil($totalData / $limit);

    $page = max(1, (int)$page);

    $offset = ($page - 1) * $limit;

    $data['anime'] = $animeModel->getAnimeCompletedPagination($limit, $offset);

    $data['pagination'] = BASEURL . '/anime/completed';

    $data['page'] = $page;
    $data['totalHalaman'] = $totalHalaman;
    $data['totalAnime'] = $totalData;

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('anime/completed', $data);
    $this->view('templates/footer');
  }

  public function ongoing($page = 1)
  {
    $data['judul'] = 'Ongoing | FanSub Anime';
    $data['active'] = 'ongoing';

    $animeModel = $this->model('Anime_model');

    $limit = 12;

    $data['basePaginationUrl'] = BASEURL . '/anime/ongoing';

    $totalData = $animeModel->jumlahAnimeOngoing();

    $totalHalaman = ceil($totalData / $limit);

    $page = max(1, (int)$page);

    $offset = ($page - 1) * $limit;

    $data['anime'] = $animeModel->getAnimeOngoingPagination($limit, $offset);

    $data['pagination'] = BASEURL . '/anime/ongoing';

    $data['page'] = $page;
    $data['totalHalaman'] = $totalHalaman;
    $data['totalAnime'] = $totalData;

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('anime/ongoing', $data);
    $this->view('templates/footer');
  }
}
