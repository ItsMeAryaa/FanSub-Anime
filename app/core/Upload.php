<?php

class Upload
{
  public static function image($inputName, $folder)
  {
    // Tidak ada file yang dipilih
    if ($_FILES[$inputName]['error'] == 4) {
      return 'default.png';
    }

    $namaFile = $_FILES[$inputName]['name'];
    $ukuran   = $_FILES[$inputName]['size'];
    $tmpName  = $_FILES[$inputName]['tmp_name'];

    // Ambil ekstensi
    $ext = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));

    // Validasi ekstensi
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {
      return false;
    }

    // Maksimal 2 MB
    if ($ukuran > 2 * 1024 * 1024) {
      return false;
    }

    // Nama baru
    $slug = Slug::generate(pathinfo($namaFile, PATHINFO_FILENAME));

    $namaBaru = $slug . '-' . date('YmdHis') . '.' . $ext;

    move_uploaded_file(
      $tmpName,
      "../public/images/{$folder}/{$namaBaru}"
    );

    return $namaBaru;
  }
}
