/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      colors: {
        elabel: {
          blue: '#0b33ff',
          dark: '#0827c7',
          soft: '#e8edff',
        },
      },
      boxShadow: {
        soft: '0 16px 38px rgba(16, 24, 40, 0.06)',
      },
    },
  },
  plugins: [],
}
