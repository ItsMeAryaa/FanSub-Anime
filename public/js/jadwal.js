function initJadwal() {
  const modal = document.getElementById("modalJadwal");

  if (!modal) return;

  modal.addEventListener("hidden.bs.modal", function () {
    $(".tombolTambahJadwal").focus();
  });

  $(".tombolTambahJadwal").on("click", function () {
    $("#modalJadwalLabel").text("Tambah Jadwal");

    $("#formJadwal").attr(
      "action",
      "http://localhost/fansubanime/public/AdminJadwal/tambah",
    );

    $("#id_jadwal").val("");
    $("#id_anime").val("");
    $("#hari").val("Senin");
    $("#jam_rilis").val("");
    $("#timezone").val("WIB");

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahJadwal").on("click", function () {
    $("#modalJadwalLabel").text("Ubah Jadwal");

    $("#formJadwal").attr(
      "action",
      "http://localhost/fansubanime/public/AdminJadwal/ubah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminJadwal/getUbah",
      method: "POST",
      data: {
        id: $(this).data("id"),
      },
      dataType: "json",

      success: function (data) {
        $("#id_jadwal").val(data.id_jadwal);
        $("#id_anime").val(data.id_anime);
        $("#hari").val(data.hari);
        $("#jam_rilis").val(data.jam_rilis);
        $("#timezone").val(data.timezone);
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Jadwal?", "Jadwal");
}
