function initStreaming() {
  $(".tombolTambahStreaming").on("click", function () {
    $("#modalStreamingLabel").html("Tambah Streaming");

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-primary")
      .addClass("btn-outline-warning")
      .text("Simpan");

    $("#formStreaming").attr(
      "action",
      "http://localhost/fansubanime/public/AdminStreaming/tambah",
    );

    $("#id_streaming").val("");

    $("#formStreaming")[0].reset();
  });

  $(".tombolUbahStreaming").on("click", function () {
    $("#modalStreamingLabel").html("Ubah Streaming");

    $(".modal-footer button[type=submit]")
      .removeClass("btn-outline-warning")
      .addClass("btn-outline-primary")
      .text("Ubah");

    $("#formStreaming").attr(
      "action",
      "http://localhost/fansubanime/public/AdminStreaming/ubah",
    );

    const id = $(this).data("id");

    $.ajax({
      url: "http://localhost/fansubanime/public/AdminStreaming/getUbah",

      data: {
        id: id,
      },

      method: "POST",
      dataType: "json",

      success: function (data) {
        $("#id_streaming").val(data.id_streaming);
        $("#id_episode").val(data.id_episode);
        $("#server").val(data.server);
        $("#embed_url").val(data.embed_url);
        $("#urutan").val(data.urutan);
        $("#status").val(data.status);
      },
    });
  });

  confirmDelete(".tombolHapus", "Hapus Streaming?", "Streaming");
}
