function initPengumuman() {
  const modal = document.getElementById("modalPengumuman");

  if (!modal) return;

  imagePreview("#gambar", "#previewPengumuman");

  modal.addEventListener("hidden.bs.modal", function () {
    $("#previewPengumuman").attr(
      "src",
      "http://localhost/fansubanime/public/images/pengumuman/default.png",
    );

    $("#gambar").val("");
  });

  $(".tombolTambahPengumuman").on("click", function () {
    $("#modalPengumumanLabel").text("Tambah Pengumuman");

    $("#formPengumuman").attr(
      "action",
      "http://localhost/fansubanime/public/AdminPengumuman/tambah",
    );

    $("#id_pengumuman").val("");
    $("#judul").val("");
    $("#isi").val("");
    $("#status").val("Publish");
    $("#gambar").val("");
    $("#gambar_lama").val("");

    $("#previewPengumuman").attr(
      "src",
      "http://localhost/fansubanime/public/images/pengumuman/default.png",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahPengumuman").on("click", function () {
    $("#modalPengumumanLabel").text("Ubah Pengumuman");

    $("#formPengumuman").attr(
      "action",
      "http://localhost/fansubanime/public/AdminPengumuman/ubah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminPengumuman/getUbah",

      method: "POST",

      data: {
        id: $(this).data("id"),
      },

      dataType: "json",

      success: function (data) {
        $("#id_pengumuman").val(data.id_pengumuman);
        $("#judul").val(data.judul);
        $("#isi").val(data.isi);
        $("#status").val(data.status);

        $("#gambar_lama").val(data.gambar);

        $("#previewPengumuman").attr(
          "src",
          "http://localhost/fansubanime/public/images/pengumuman/" +
            data.gambar,
        );
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Pengumuman?", "Pengumuman");
}
