function initBanner() {
  const modal = document.getElementById("modalBanner");

  if (!modal) return;

  imagePreview("#gambar", "#previewBanner");

  modal.addEventListener("hidden.bs.modal", function () {
    $(".tombolTambahBanner").focus();

    $("#previewBanner").attr(
      "src",
      "http://localhost/fansubanime/public/images/banner/default.png",
    );

    $("#gambar").val("");
  });

  $(".tombolTambahBanner").on("click", function () {
    $("#modalBannerLabel").text("Tambah Banner");

    $("#formBanner").attr(
      "action",
      "http://localhost/fansubanime/public/AdminBanner/tambah",
    );

    $("#id_banner").val("");
    $("#id_anime").val("");
    $("#judul_banner").val("");
    $("#status").val("Aktif");
    $("#urutan").val(1);

    $("#gambar").val("");
    $("#gambar_lama").val("");

    $("#previewBanner").attr(
      "src",
      "http://localhost/fansubanime/public/images/banner/default.png",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahBanner").on("click", function () {
    $("#modalBannerLabel").text("Ubah Banner");

    $("#formBanner").attr(
      "action",
      "http://localhost/fansubanime/public/AdminBanner/ubah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminBanner/getUbah",

      method: "POST",

      data: {
        id: $(this).data("id"),
      },

      dataType: "json",

      success: function (data) {
        $("#id_banner").val(data.id_banner);
        $("#id_anime").val(data.id_anime);
        $("#judul_banner").val(data.judul_banner);
        $("#status").val(data.status);
        $("#urutan").val(data.urutan);

        $("#gambar_lama").val(data.gambar);

        $("#previewBanner").attr(
          "src",
          "http://localhost/fansubanime/public/images/banner/" + data.gambar,
        );
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Banner?", "Banner");
}
