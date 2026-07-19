<?php

class AdminFansub extends Controller
{
  public function __construct()
  {
    Auth::check();
  }

  public function index($page = 1)
  {
    $limit = 6;

    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

    if ($page < 1) {
      $page = 1;
    }

    $offset = ($page - 1) * $limit;

    $model = $this->model('Fansub_model');

    $data['fansub'] = $model->getFansubPagination($limit, $offset);

    $totalData = $model->jumlahFansub();

    $data['halamanAktif'] = $page;
    $data['jumlahHalaman'] = ceil($totalData / $limit);

    $data['nomorAwal'] = $offset + 1;

    $data['judul'] = "Data Fansub";

    $this->view('admin/templates/header', $data);
    $this->view('admin/templates/sidebar', $data);
    $this->view('admin/templates/navbar', $data);
    $this->view('admin/fansub/index', $data);
    $this->view('admin/templates/footer');
  }

  public function tambah()
  {
    $logo = Upload::image('logo', 'fansub');

    if ($logo === false) {
      Flasher::setFlash(
        'Logo',
        'Logo harus berupa JPG, JPEG, PNG, WEBP dan maksimal 2 MB.',
        'danger'
      );

      header('Location: ' . BASEURL . '/adminFansub');
      exit;
    }

    $_POST['logo'] = $logo;

    if ($this->model('Fansub_model')->tambahFansub($_POST) > 0) {
      Flasher::setFlash(
        'Fansub',
        'berhasil ditambahkan.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Fansub',
        'gagal ditambahkan.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminFansub');
    exit;
  }

  public function getUbah()
  {
    echo json_encode(
      $this->model('Fansub_model')->getFansubById($_POST['id'])
    );
  }

  public function ubah()
  {
    // pakai logo lama dulu
    $logo = $_POST['logo_lama'];

    // kalau user upload logo baru
    if ($_FILES['logo']['error'] != 4) {
      $upload = Upload::image('logo', 'fansub');

      if ($upload === false) {
        Flasher::setFlash(
          'Logo',
          'harus JPG, JPEG, PNG, WEBP dan maksimal 2 MB.',
          'danger'
        );

        header('Location: ' . BASEURL . '/adminFansub');
        exit;
      }

      // hapus logo lama
      if (
        $_POST['logo_lama'] != 'default.png' &&
        file_exists('../public/images/fansub/' . $_POST['logo_lama'])
      ) {
        unlink('../public/images/fansub/' . $_POST['logo_lama']);
      }

      $logo = $upload;
    }

    $_POST['logo'] = $logo;

    if ($this->model('Fansub_model')->ubahFansub($_POST) > 0) {
      Flasher::setFlash(
        'Fansub',
        'berhasil diubah.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Fansub',
        'gagal diubah.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminFansub');
    exit;
  }

  public function hapus($id)
  {
    $fansub = $this->model('Fansub_model')->getLogoById($id);

    // Hapus file jika bukan default
    if (
      $fansub &&
      $fansub['logo'] != 'default.png' &&
      file_exists("../public/images/fansub/" . $fansub['logo'])
    ) {
      unlink("../public/images/fansub/" . $fansub['logo']);
    }

    if ($this->model('Fansub_model')->hapusFansub($id) > 0) {
      Flasher::setFlash(
        'Fansub',
        'berhasil dihapus.',
        'success'
      );
    } else {
      Flasher::setFlash(
        'Fansub',
        'gagal dihapus.',
        'danger'
      );
    }

    header('Location: ' . BASEURL . '/adminFansub');
    exit;
  }
}
