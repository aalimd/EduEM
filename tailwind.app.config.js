module.exports = {
  darkMode: "class",
  content: [
    "./*.php",
    "./admin/**/*.php",
    "./api/**/*.php",
    "./certificates/**/*.php",
    "./forums/**/*.php",
    "./includes/**/*.php",
    "./instructor/**/*.php",
    "./mentor/**/*.php",
    "./student/**/*.php",
    "./supervisor/**/*.php",
    "./courses/**/*.php",
    "./assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        primary: "#2563eb",
        secondary: "#475569",
        dark: {
          bg: "#0f172a",
          surface: "#1e293b",
          border: "#334155"
        }
      },
      boxShadow: {
        glass: "0 8px 32px 0 rgba(31, 38, 135, 0.15)"
      }
    }
  }
};
