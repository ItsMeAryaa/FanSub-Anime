const BASEURL = "http://localhost/fansubanime/public";

function resetPreview(imgId, folder) {
  $("#" + imgId).attr("src", BASEURL + "/images/" + folder + "/default.png");
}
