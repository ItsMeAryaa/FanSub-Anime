function initGenre() {
  const modal = document.getElementById("modalGenre");

  modal.addEventListener("hidden.bs.modal", function () {
    $(".tombolTambahData").focus();

    $("#nama_genre").focus();
  });

  $(".tombolTambahData").on("click", function () {
    $("#modalLabel").html("Tambah Genre");

    $("#formGenre").attr(
      "action",
      "http://localhost/fansubanime/public/AdminGenre/tambah",
    );

    $("#id_genre").val("");
    $("#nama_genre").val("");

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahData").on("click", function () {
    $("#modalLabel").html("Ubah Genre");
    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");
    $("#formGenre").attr(
      "action",
      "http://localhost/fansubanime/public/AdminGenre/ubah",
    );

    const id = $(this).data("id");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminGenre/getUbah",

      data: {
        id: id,
      },

      method: "post",
      dataType: "json",

      success: function (data) {
        $("#id_genre").val(data.id_genre);
        $("#nama_genre").val(data.nama_genre);
        $("#nama_genre").trigger("focus").select();
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Genre?", "Genre");
}
