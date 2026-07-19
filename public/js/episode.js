function initEpisode() {
  const modal = document.getElementById("modalEpisode");

  if (!modal) return;

  imagePreview("#thumbnail", "#previewThumbnail");

  modal.addEventListener("hidden.bs.modal", function () {
    $("#previewThumbnail").attr(
      "src",
      "http://localhost/fansubanime/public/images/thumbnail/default.png",
    );

    $("#thumbnail").val("");
  });

  $(".tombolTambahEpisode").on("click", function () {
    $("#modalEpisodeLabel").text("Tambah Episode");

    $("#formEpisode").attr(
      "action",
      "http://localhost/fansubanime/public/AdminEpisode/tambah",
    );

    $("#id_episode").val("");
    $("#id_anime").val("");
    $("#nomor_episode").val("");
    $("#judul_episode").val("");
    $("#tanggal_rilis").val("");
    $("#durasi").val("");
    $("#sinopsis").val("");
    $("#thumbnail").val("");

    $("#previewThumbnail").attr(
      "src",
      "http://localhost/fansubanime/public/images/thumbnail/default.png",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahEpisode").on("click", function () {
    $("#modalEpisodeLabel").text("Ubah Episode");

    $("#formEpisode").attr(
      "action",
      "http://localhost/fansubanime/public/AdminEpisode/ubah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminEpisode/getUbah",

      method: "POST",

      data: {
        id: $(this).data("id"),
      },

      dataType: "json",

      success: function (data) {
        $("#id_episode").val(data.id_episode);
        $("#id_anime").val(data.id_anime);
        $("#nomor_episode").val(data.nomor_episode);
        $("#judul_episode").val(data.judul_episode);
        $("#tanggal_rilis").val(data.tanggal_rilis);
        $("#durasi").val(data.durasi);
        $("#sinopsis").val(data.sinopsis);

        $("#thumbnail_lama").val(data.thumbnail);

        $("#previewThumbnail").attr(
          "src",
          "http://localhost/fansubanime/public/images/thumbnail/" +
            data.thumbnail,
        );
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Episode?", "Episode");
}
