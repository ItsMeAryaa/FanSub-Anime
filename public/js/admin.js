const sidebar = document.querySelector(".sidebar ul");

if (sidebar) {
  const saved = localStorage.getItem("sidebar-scroll");

  if (saved !== null) {
    sidebar.scrollTop = parseInt(saved);
  }

  sidebar.addEventListener("scroll", () => {
    localStorage.setItem("sidebar-scroll", sidebar.scrollTop);
  });
}

$(function () {
  if ($("#modalGenre").length) {
    initGenre();
  }

  if ($("#modalFansub").length) {
    initFansub();
  }

  if ($("#modalAnime").length) {
    initAnime();
  }

  if ($("#modalEpisode").length) {
    initEpisode();
  }

  if ($("#modalJadwal").length) {
    initJadwal();
  }

  if ($("#modalDownload").length) {
    initDownload();
  }

  if ($("#modalBanner").length) {
    initBanner();
  }

  if ($("#modalPengumuman").length) {
    initPengumuman();
  }

  if ($("#modalBatch").length) {
    initBatch();
  }

  if ($("#modalStreaming").length) {
    initStreaming();
  }
});
