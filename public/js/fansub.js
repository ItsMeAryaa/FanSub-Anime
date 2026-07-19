function initFansub() {
  const modal = document.getElementById("modalFansub");

  modal.addEventListener("hidden.bs.modal", function () {
    $("#previewLogo").attr(
      "src",
      "http://localhost/fansubanime/public/images/fansub/default.png",
    );

    $("#logo").val("");
  });

  imagePreview("#logo", "#previewLogo");

  $(".tombolTambahData").on("click", function () {
    $("#modalLabel").html("Tambah Fansub");

    $("#formFansub").attr(
      "action",
      "http://localhost/fansubanime/public/AdminFansub/tambah",
    );

    $("#id_fansub").val("");
    $("#nama_fansub").val("");
    $("#website").val("");

    $("#previewLogo").attr(
      "src",
      "http://localhost/fansubanime/public/images/fansub/default.png",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");
  });

  $(".tombolUbahData").on("click", function () {
    $("#modalLabel").html("Ubah Fansub");

    $("#formFansub").attr(
      "action",
      "http://localhost/fansubanime/public/AdminFansub/ubah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    const id = $(this).data("id");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminFansub/getUbah",
      method: "POST",
      data: {
        id: id,
      },
      dataType: "json",

      success: function (data) {
        $("#id_fansub").val(data.id_fansub);
        $("#nama_fansub").val(data.nama_fansub);
        $("#website").val(data.website);
        $("#logo_lama").val(data.logo);

        $("#previewLogo").attr(
          "src",
          "http://localhost/fansubanime/public/images/fansub/" + data.logo,
        );

        $("#nama_fansub").trigger("focus").select();
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Fansub?", "Fansub");
}
