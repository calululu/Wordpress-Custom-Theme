const mobileMenu = document.querySelector(".pct_header__menu_mobile");
const hamburgerBtn = document.querySelector(".pct_header__mobile_button");
const subMenuBtn = document.querySelectorAll(".menu-toggle-btn");

// Menù logic
hamburgerBtn.addEventListener("click", () => {
  // hamburger btn animation
  hamburgerBtn.classList.toggle("pct_header__mobile--is-active");
  // menu Animation (level 1)
  mobileMenu.classList.toggle("pct_header__menu_mobile--open");
});

//submenu logic
subMenuBtn.forEach((btn) => {
  btn.addEventListener("click", (e) => {
    // gets the parent with the sub-menu class (if has sub-elements)
    if (e.target.parentElement) {
      const subMenu = e.target.parentElement?.querySelector(".sub-menu");
      // Toggle class to show and hide the submenu
      subMenu.classList.toggle("is-open");
      e.target.setAttribute(
        "aria-expanded",
        subMenu.classList.contains("is-open"),
      );
    }
  });
});
