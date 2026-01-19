/** @type {import('tailwindcss').Config} */
const defaultTheme = require("tailwindcss/defaultTheme");
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                "primary-green": "#2d5016",
                "secondary-green": "#4a7c2c",
                "accent-green": "#7fb069",
                "light-green": "#c7e8ac",
                "earth-brown": "#8b7355",
                "warm-beige": "#f5f1e8",
                cream: "#fffef7",
                terracotta: "#d97757",
            },
            fontFamily: {
                playfair: ["Playfair Display", "serif"],
                sans: ["DM Sans", "sans-serif"],
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [],
};
