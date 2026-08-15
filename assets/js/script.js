document.addEventListener("DOMContentLoaded", function () {
  // ==========================================
  // DARK / LIGHT MODE
  // ==========================================

  const themeToggle = document.getElementById("themeToggle");
  const themeIcon = document.getElementById("themeIcon");

  if (themeToggle) {
    // Load saved theme
    const savedTheme = localStorage.getItem("saims-theme");

    if (savedTheme === "dark") {
      document.body.classList.add("dark-mode");

      if (themeIcon) {
        themeIcon.classList.remove("bi-moon-fill");
        themeIcon.classList.add("bi-sun-fill");
      }
    }

    themeToggle.addEventListener("click", function () {
      document.body.classList.toggle("dark-mode");

      const isDark = document.body.classList.contains("dark-mode");

      if (isDark) {
        localStorage.setItem("saims-theme", "dark");

        if (themeIcon) {
          themeIcon.classList.remove("bi-moon-fill");
          themeIcon.classList.add("bi-sun-fill");
        }
      } else {
        localStorage.setItem("saims-theme", "light");

        if (themeIcon) {
          themeIcon.classList.remove("bi-sun-fill");
          themeIcon.classList.add("bi-moon-fill");
        }
      }
    });
  }
});
