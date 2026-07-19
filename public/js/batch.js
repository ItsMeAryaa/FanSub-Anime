function initBatch() {
  $("#thumbnail").on("change", function () {
    const file = this.files[0];

    if (!file) return;

    const reader = new FileReader();

    reader.onload = function (e) {
      $("#previewThumbnail").attr("src", e.target.result);
    };

    reader.readAsDataURL(file);
  });

  $(".tombolTambahBatch").on("click", function () {
    $("#modalBatchLabel").html("Tambah Batch");

    $("#formBatch").attr(
      "action",
      "http://localhost/fansubanime/public/AdminBatch/tambah",
    );

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");

    $("#formBatch")[0].reset();

    $("#id_batch").val("");

    $("#previewThumbnail").attr(
      "src",
      "http://localhost/fansubanime/public/images/batch/default.png",
    );
  });

  $(".tombolUbahBatch").on("click", function () {
    $("#modalBatchLabel").html("Ubah Batch");

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $("#formBatch").attr(
      "action",
      "http://localhost/fansubanime/public/AdminBatch/ubah",
    );

    const id = $(this).data("id");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminBatch/getUbah",
      data: {
        id: id,
      },

      method: "POST",
      dataType: "json",

      success: function (data) {
        $("#id_batch").val(data.id_batch);
        $("#id_anime").val(data.id_anime);
        $("#judul_batch").val(data.judul_batch);
        $("#rentang_episode").val(data.rentang_episode);
        $("#resolusi").val(data.resolusi);
        $("#server").val(data.server);
        $("#link_download").val(data.link_download);
        $("#ukuran_file").val(data.ukuran_file);
        $("#status").val(data.status);
        $("#thumbnail_lama").val(data.thumbnail);

        $("#previewThumbnail").attr(
          "src",
          "http://localhost/fansubanime/public/images/batch/" + data.thumbnail,
        );
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Batch?", "Batch");
}
