function initDownload() {
  const modal = document.getElementById("modalDownload");

  if (!modal) return;

  modal.addEventListener("hidden.bs.modal", function () {
    $(".tombolTambahDownload").focus();
  });

  $(".tombolTambahDownload").on("click", function () {
    $("#modalDownloadLabel").text("Tambah Download");

    $("#formDownload").attr(
      "action",
      "http://localhost/fansubanime/public/AdminDownload/tambah",
    );

    $("#id_download").val("");
    $("#id_episode").val("");
    $("#resolusi").val("480p");
    $("#server").val("");
    $("#link_download").val("");
    $("#ukuran").val("");

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahDownload").on("click", function () {
    $("#modalDownloadLabel").text("Ubah Download");

    $("#formDownload").attr(
      "action",
      "http://localhost/fansubanime/public/AdminDownload/ubah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminDownload/getUbah",

      method: "POST",

      data: {
        id: $(this).data("id"),
      },

      dataType: "json",

      success: function (data) {
        $("#id_download").val(data.id_download);
        $("#id_episode").val(data.id_episode);
        $("#resolusi").val(data.resolusi);
        $("#server").val(data.server);
        $("#link_download").val(data.link_download);
        $("#ukuran").val(data.ukuran);
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Download?", "Download");
}
