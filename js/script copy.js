document.addEventListener("DOMContentLoaded", () => {
  const hamburger = document.querySelector(".hamburger");
  const menu = document.querySelector(".menu");
  const overlay = document.querySelector(".overlay");

  if (!hamburger || !menu) return;

  hamburger.addEventListener("click", () => {
    menu.classList.toggle("open");
    overlay.classList.toggle("active");
    hamburger.classList.toggle("open");

    const expanded = hamburger.getAttribute("aria-expanded") === "true";
    hamburger.setAttribute("aria-expanded", !expanded);
  });

  overlay.addEventListener("click", closeMenu);

  document.querySelectorAll(".menu a").forEach(link => {
    link.addEventListener("click", closeMenu);
  });

  function closeMenu() {
    menu.classList.remove("open");
    overlay.classList.remove("active");
    hamburger.classList.remove("open");
    hamburger.setAttribute("aria-expanded", "false");
  }
});
