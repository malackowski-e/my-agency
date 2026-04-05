/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./index.html",
    "./src/**/*.{js,jsx,ts,tsx}",
  ],

  safelist: [
    "neon-icon",
    "service-card",
    "service-pop",
    "service-flip",

    // Анимации формы
    "animate-from-top",
    "animate-from-bottom",
    "animate-from-left",
    "animate-from-right",
    "animate-from-top-left",
    "animate-scale-in",
    "animate-button-pop",
  ],

  theme: {
    extend: {
      colors: {
        dark: "#0B0E13",
        card: "#151A22",
        accent: "#55F0FF", // фирменный голубой
      },

      fontFamily: {
        title: ["Russo One", "sans-serif"],
        text: ["Exo 2", "sans-serif"],
      },

      // ============================================
      // 🎬 КИНОШНЫЕ, МЕДЛЕННЫЕ АНИМАЦИИ
      // ============================================
      keyframes: {
        "from-top": {
          "0%": {
            opacity: "0",
            transform: "translateY(-110px) scale(0.92)",
            filter: "blur(12px)",
          },
          "100%": {
            opacity: "1",
            transform: "translateY(0) scale(1)",
            filter: "blur(0)",
          },
        },

        "from-bottom": {
          "0%": {
            opacity: "0",
            transform: "translateY(110px) scale(0.92)",
            filter: "blur(12px)",
          },
          "100%": {
            opacity: "1",
            transform: "translateY(0) scale(1)",
            filter: "blur(0)",
          },
        },

        "from-left": {
          "0%": {
            opacity: "0",
            transform: "translateX(-140px) scale(0.92)",
            filter: "blur(10px)",
          },
          "100%": {
            opacity: "1",
            transform: "translateX(0) scale(1)",
            filter: "blur(0)",
          },
        },

        "from-right": {
          "0%": {
            opacity: "0",
            transform: "translateX(140px) scale(0.92)",
            filter: "blur(10px)",
          },
          "100%": {
            opacity: "1",
            transform: "translateX(0) scale(1)",
            filter: "blur(0)",
          },
        },

        "from-top-left": {
          "0%": {
            opacity: "0",
            transform: "translate(-120px, -110px) scale(0.88)",
            filter: "blur(14px)",
          },
          "100%": {
            opacity: "1",
            transform: "translate(0, 0) scale(1)",
            filter: "blur(0)",
          },
        },

        "scale-in": {
          "0%": {
            opacity: "0",
            transform: "scale(0.65)",
            filter: "blur(14px)",
          },
          "100%": {
            opacity: "1",
            transform: "scale(1)",
            filter: "blur(0)",
          },
        },

        "button-pop": {
          "0%": { opacity: "0", transform: "scale(0.55)" },
          "70%": { opacity: "1", transform: "scale(1.1)" },
          "100%": { transform: "scale(1)" },
        },
      },

      // ============================================
      // 🕙 Замедленные версии анимаций (2–2.5 сек)
      // ============================================
      animation: {
        "from-top":
          "from-top 2.2s cubic-bezier(0.16, 1, 0.3, 1) forwards",
        "from-bottom":
          "from-bottom 2.2s cubic-bezier(0.16, 1, 0.3, 1) forwards",
        "from-left":
          "from-left 2.4s cubic-bezier(0.16, 1, 0.3, 1) forwards",
        "from-right":
          "from-right 2.4s cubic-bezier(0.16, 1, 0.3, 1) forwards",
        "from-top-left":
          "from-top-left 2.5s cubic-bezier(0.16, 1, 0.3, 1) forwards",
        "scale-in":
          "scale-in 2s cubic-bezier(0.16, 1, 0.3, 1) forwards",
        "button-pop":
          "button-pop 1.6s cubic-bezier(.25,1,.5,1) forwards",
      },
    },
  },

  plugins: [],
};
