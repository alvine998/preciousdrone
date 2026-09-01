/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Instrument Sans','Inter','system-ui','sans-serif'],
        display: ['Space Grotesk','Instrument Sans','sans-serif'],
        serif: ['Instrument Serif','serif'],
        mono: ['JetBrains Mono','monospace'],
      },
      colors: {
        ink: '#0a1628',
        muted: '#64748b',
        line: '#e2e8f0',
        paper: '#ffffff',
        brand: '#0284c7',
      }
    },
  },
  plugins: [],
}

