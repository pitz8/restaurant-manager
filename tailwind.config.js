/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        // You can define your 'brand' color here as a fallback 
        // if you don't want to use the CSS variable for everything
        brand: 'var(--primary)',
      },
    },
  },
  plugins: [],
}