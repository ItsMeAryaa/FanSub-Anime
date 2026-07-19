<?php

class Flasher
{
  public static function setFlash($pesan, $aksi, $tipe)
  {
    $_SESSION['flash'] = [
      'pesan' => $pesan,
      'aksi'  => $aksi,
      'tipe'  => $tipe
    ];
  }

  public static function flash()
  {
    if (isset($_SESSION['flash'])) {

      $flash = $_SESSION['flash'];

      $icon = match ($flash['tipe']) {
        'success' => 'bi-check-circle-fill',
        'danger'  => 'bi-x-circle-fill',
        'warning' => 'bi-exclamation-triangle-fill',
        'info'    => 'bi-info-circle-fill',
        default   => 'bi-bell-fill'
      };

      echo '
        <div class="alert alert-' . $flash['tipe'] . ' alert-dismissible fade show d-flex align-items-center" role="alert">
            <i class="bi ' . $icon . ' me-2"></i>
            <div>
                <strong>' . $flash['pesan'] . '</strong> ' . $flash['aksi'] . '
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>';

      unset($_SESSION['flash']);
    }
  }
}
