<?php

class Dashboard extends Controller
{
  public function __construct()
  {
    Auth::check();
  }

  public function index()
  {
    $model = $this->model('Dashboard_model');

    $data['judul'] = "Dashboard";
    $data['menu'] = "dashboard";

    $data['totalAnime']   = $model->totalAnime();
    $data['totalEpisode'] = $model->totalEpisode();
    $data['totalGenre']   = $model->totalGenre();
    $data['totalFansub']  = $model->totalFansub();

    $data['animeTerbaru'] = $model->animeTerbaru();

    $data['jadwalHariIni'] = $model->jadwalHariIni();

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar', $data);
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/dashboard/index', $data);
    $this->view('admin/templates/footer');
  }
}
