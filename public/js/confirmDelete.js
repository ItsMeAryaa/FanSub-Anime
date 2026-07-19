function confirmDelete(selector, title, objectName) {
  $(document).on("click", selector, function (e) {
    e.preventDefault();

    Swal.fire({
      title,
      html: `${objectName} <b>${$(this).data("nama")}</b> akan dihapus.`,
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Ya",
      cancelButtonText: "Batal",
      confirmButtonColor: "#dc3545",
      cancelButtonColor: "#6c757d",
    }).then((result) => {
      if (result.isConfirmed) {
        location.href = $(this).attr("href");
      }
    });
  });
}
