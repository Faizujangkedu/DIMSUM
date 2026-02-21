import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],

  theme: {
    extend: {
      fontFamily: {
        sans: ['Nunito', ...defaultTheme.fontFamily.sans],
      },
      colors: {
        orange: {
          50: '#fff7f0',
          100: '#ffe7d3',
          200: '#ffc99b',
          300: '#ffab63',
          400: '#ff7f1a', // 🔸 Warna utama (seperti pada desain Foodislice)
          500: '#f97316',
          600: '#ea580c',
          700: '#c2410c',
          800: '#9a3412',
          900: '#7c2d12',
        },
      },
      boxShadow: {
        soft: '0 2px 8px rgba(0, 0, 0, 0.05)',
        smooth: '0 4px 20px rgba(0, 0, 0, 0.08)',
      },
    },
  },

  plugins: [
    forms, // plugin bawaan Tailwind agar form input lebih bagus tampilannya
  ],
}
