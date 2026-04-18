module.exports = {
  darkMode: "class",
  content: [
    "./index.php",
    "./404.php",
    "./500.php",
    "./auth/**/*.php",
    "./includes/404.php",
    "./includes/500.php",
    "./assets/js/public-announcements.js"
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: "#059669",
          dark: "#047857",
          light: "#34d399"
        },
        accent: {
          DEFAULT: "#f59e0b",
          dark: "#d97706"
        },
        ink: "#0f172a",
        dark: {
          bg: "#0f172a",
          surface: "#1e293b",
          border: "#334155"
        }
      }
    }
  }
};
