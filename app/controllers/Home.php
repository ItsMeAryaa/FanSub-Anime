<?php

class Home extends Controller
{
  public function index()
  {
    $data['judul']  = 'Home | FanSub Anime';
    $data['active'] = 'home';

    $animeModel  = $this->model('Anime_model');
    $bannerModel = $this->model('Banner_model');
    $jadwalModel = $this->model('Jadwal_model');
    $genreModel  = $this->model('Genre_model');

    // Banner
    $data['banner'] = $bannerModel->getBannerAktif();

    // Anime
    $data['trending']  = $animeModel->getAnimePopuler(3);
    $data['terbaru']   = $animeModel->getAnimeTerbaru(8);
    $data['ongoing']   = $animeModel->getAnimeOngoing(8);
    $data['completed'] = $animeModel->getAnimeCompleted(8);

    // Jadwal
    $data['jadwal'] = $jadwalModel->getJadwalPerHari();

    // Genre
    $data['genre'] = $genreModel->getAllGenre();

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('home/index', $data);
    $this->view('templates/footer');
  }
}
