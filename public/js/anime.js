function initAnime() {
  const modal = document.getElementById("modalAnime");

  modal.addEventListener("hidden.bs.modal", function () {
    $(".tombolTambahData").focus();
  });

  imagePreview("#cover", "#previewCover");

  $(".tombolTambahAnime").on("click", function () {
    $("#modalAnimeLabel").text("Tambah Anime");

    $("#formAnime").attr(
      "action",
      "http://localhost/fansubanime/public/AdminAnime/tambah",
    );

    $("#id_anime").val("");

    $("#judul").val("");
    $("#id_fansub").val("");
    $("#status").val("Ongoing");
    $("#tipe").val("");
    $("#season").val("Winter");
    $("#tahun").val("");
    $("#studio").val("");
    $("#episode").val("");
    $("#rating").val("");
    $("#durasi").val("");
    $("#sinopsis").val("");

    $("#cover").val("");

    $("#previewCover").attr(
      "src",
      "http://localhost/fansubanime/public/images/cover/default.png",
    );

    $(".genre-check").prop("checked", false);

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahAnime").on("click", function () {
    $("#modalAnimeLabel").text("Ubah Anime");

    $("#formAnime").attr(
      "action",
      "http://localhost/fansubanime/public/AdminAnime/ubah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminAnime/getUbah",

      method: "POST",

      data: {
        id: $(this).data("id"),
      },

      dataType: "json",

      success: function (data) {
        console.log(data);

        $("#id_anime").val(data.id_anime);
        $("#judul").val(data.judul);
        $("#id_fansub").val(data.id_fansub);
        $("#status").val(data.status);
        $("#tipe").val(data.tipe);
        $("#season").val(data.season);
        $("#tahun").val(data.tahun);
        $("#studio").val(data.studio);
        $("#episode").val(data.episode);
        $("#rating").val(data.rating);
        $("#durasi").val(data.durasi);
        $("#sinopsis").val(data.sinopsis);

        $("#cover_lama").val(data.cover);

        $("#previewCover").attr(
          "src",
          "http://localhost/fansubanime/public/images/cover/" + data.cover,
        );

        $(".genre-check").prop("checked", false);

        data.genre.forEach(function (id) {
          $(".genre-check[value='" + id + "']").prop("checked", true);
        });
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Anime?", "Anime");
}
