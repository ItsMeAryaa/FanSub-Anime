<?php

class Jadwal extends Controller
{
  public function index()
  {
    $data['judul'] = 'Jadwal';
    $data['active'] = 'jadwal';

    $data['jadwal'] = $this->model('Jadwal_model')
      ->getJadwalPerHari();

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('jadwal/index', $data);
    $this->view('templates/footer');
  }

  public function hari($hari)
  {
    $jadwalModel = $this->model('Jadwal_model');

    $data['judul'] = "Jadwal {$hari}";
    $data['active'] = 'jadwal';

    $data['hari'] = ucfirst($hari);

    $data['anime'] = $jadwalModel->getAnimeByHari($hari);

    $this->view('templates/header', $data);
    $this->view('templates/navbar', $data);
    $this->view('jadwal/detail', $data);
    $this->view('templates/footer');
  }
}
