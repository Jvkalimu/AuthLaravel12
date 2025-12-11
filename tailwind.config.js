/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.{blade.php,js,ts,vue,jsx,tsx}',
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php'
  ],
  theme: {
    extend: {},
  },
 plugins: {
        "@tailwindcss/postcss": {},
        autoprefixer: {},
    },
};
