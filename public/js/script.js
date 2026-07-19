const overlay = document.getElementById("searchOverlay");

document.getElementById("openSearch").onclick = () => {
  overlay.classList.add("show");

  overlay.querySelector("input").focus();
};

overlay.onclick = function (e) {
  if (e.target === overlay) {
    overlay.classList.remove("show");
  }
};

const navbar = document.getElementById("navbarNav");
const toggle = document.getElementById("navbarToggle");

navbar.addEventListener("show.bs.collapse", () => {
  toggle.classList.add("active");
});

navbar.addEventListener("hide.bs.collapse", () => {
  toggle.classList.remove("active");
});
