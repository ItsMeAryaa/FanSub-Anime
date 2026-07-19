function imagePreview(input, preview) {
  $(input).change(function () {
    const file = this.files[0];

    if (!file) return;

    const reader = new FileReader();

    reader.onload = function (e) {
      $(preview).attr("src", e.target.result);
    };

    reader.readAsDataURL(file);
  });
}
