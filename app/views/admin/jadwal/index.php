<div class="container-fluid py-4">
  <?php Flasher::flash(); ?>

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Jadwal</h2>

    <button
      class="btn btn-outline-warning tombolTambahJadwal"
      data-bs-toggle="modal"
      data-bs-target="#modalJadwal">
      <i class="bi bi-plus-circle"></i>
      Tambah Jadwal
    </button>
  </div>

  <div class="table-responsive">
    <table class="table table-hover align-middle">
      <thead>
        <tr>
          <th width="70">No</th>
          <th>Anime</th>
          <th width="180">Hari</th>
          <th width="170">Jam Rilis</th>
          <th width="120">Timezone</th>
          <th width="140" class="text-center">
            Aksi
          </th>
        </tr>
      </thead>

      <tbody>
        <?php
        $no = ($data['halamanAktif'] - 1) * 6 + 1;
        foreach ($data['jadwal'] as $jadwal):
        ?>
          <tr>
            <td><?= $no++; ?></td>

            <td>
              <strong><?= $jadwal['judul']; ?></strong>
            </td>

            <td>
              <?= $jadwal['hari']; ?>
            </td>

            <td>
              <?= date('H:i', strtotime($jadwal['jam_rilis'])); ?>
            </td>

            <td>
              <?= $jadwal['timezone']; ?>
            </td>

            <td class="text-center">
              <button
                class="btn btn-outline-primary btn-sm tombolUbahJadwal"
                data-id="<?= $jadwal['id_jadwal']; ?>"
                data-bs-toggle="modal"
                data-bs-target="#modalJadwal">
                <i class="bi bi-pencil-square"></i>
              </button>

              <a
                href="<?= BASEURL; ?>/adminJadwal/hapus/<?= $jadwal['id_jadwal']; ?>"
                class="btn btn-outline-danger btn-sm tombolHapus"
                data-nama="<?= $jadwal['judul']; ?>">
                <i class="bi bi-trash"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <nav class="mt-4">
      <ul class="pagination justify-content-center">

        <?php
        $current = $data['halamanAktif'];
        $total = $data['jumlahHalaman'];
        ?>

        <!-- Previous -->
        <?php if ($current > 1): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminJadwal?page=<?= $current - 1 ?>">
              <i class="bi bi-chevron-left"></i>
            </a>
          </li>
        <?php endif; ?>

        <!-- Halaman pertama -->
        <?php if ($current > 3): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminJadwal?page=1">
              1
            </a>
          </li>

          <?php if ($current > 4): ?>
            <li class="page-item disabled">
              <span class="page-link">...</span>
            </li>
          <?php endif; ?>
        <?php endif; ?>

        <!-- Nomor sekitar halaman aktif -->
        <?php
        $start = max(1, $current - 2);
        $end = min($total, $current + 2);

        for ($i = $start; $i <= $end; $i++):
        ?>
          <li class="page-item <?= ($i == $current) ? 'active' : ''; ?>">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminJadwal?page=<?= $i ?>">
              <?= $i ?>
            </a>
          </li>
        <?php endfor; ?>

        <!-- Halaman terakhir -->
        <?php if ($current < $total - 2): ?>
          <?php if ($current < $total - 3): ?>
            <li class="page-item disabled">
              <span class="page-link">...</span>
            </li>
          <?php endif; ?>

          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminJadwal?page=<?= $total ?>">
              <?= $total ?>
            </a>
          </li>
        <?php endif; ?>

        <!-- Next -->
        <?php if ($current < $total): ?>
          <li class="page-item">
            <a class="page-link"
              href="<?= BASEURL; ?>/adminJadwal?page=<?= $current + 1 ?>">
              <i class="bi bi-chevron-right"></i>
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>

<div
  class="modal fade"
  id="modalJadwal"
  tabindex="-1"
  aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5
          class="modal-title"
          id="modalJadwalLabel">
          Tambah Jadwal
        </h5>

        <button
          class="btn-close"
          data-bs-dismiss="modal">
        </button>
      </div>

      <form
        id="formJadwal"
        action="<?= BASEURL; ?>/AdminJadwal/tambah"
        method="POST">
        <div class="modal-body">
          <input
            type="hidden"
            id="id_jadwal"
            name="id_jadwal">

          <div class="mb-3">
            <label class="form-label">
              Anime
            </label>

            <select
              id="id_anime"
              name="id_anime"
              class="form-select"
              required>
              <option value="">
                -- Pilih Anime --
              </option>

              <?php foreach ($data['anime'] as $anime): ?>
                <option value="<?= $anime['id_anime']; ?>">
                  <?= $anime['judul']; ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">
              Hari
            </label>

            <select
              id="hari"
              name="hari"
              class="form-select">
              <option>Senin</option>
              <option>Selasa</option>
              <option>Rabu</option>
              <option>Kamis</option>
              <option>Jumat</option>
              <option>Sabtu</option>
              <option>Minggu</option>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label">
              Jam Rilis
            </label>

            <input
              type="time"
              id="jam_rilis"
              name="jam_rilis"
              class="form-control">
          </div>

          <div class="mb-3">
            <label class="form-label">
              Timezone
            </label>

            <select
              id="timezone"
              name="timezone"
              class="form-select">
              <option>WIB</option>
              <option>WITA</option>
              <option>WIT</option>
              <option>JST</option>
              <option>UTC</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">

          <button
            type="button"
            class="btn btn-outline-secondary"
            data-bs-dismiss="modal">
            Batal
          </button>

          <button
            type="submit"
            class="btn btn-outline-warning">
            Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>