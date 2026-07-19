<?php

class Search extends Controller
{
  public function index()
  {
    $data['judul'] = 'Pencarian';
    $data['active'] = '';

    $keyword = trim($_GET['q'] ?? '');

    $animeModel = $this->model('Anime_model');

    $data['keyword'] = $keyword;

    if ($keyword != '') {

      $data['anime'] = $animeModel->searchAnimeUser($keyword);
    } else {

      $data['anime'] = [];
    }

    $data['pagination'] = BASEURL . '/search?q=' . urlencode($keyword) . '&page=';

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('search/index', $data);
    $this->view('templates/footer');
  }
}
