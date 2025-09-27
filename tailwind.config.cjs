// tailwind.config.cjs
const defaultTheme = require('tailwindcss/defaultTheme');
const forms = require('@tailwindcss/forms');
const flowbite = require('flowbite/plugin');

module.exports = {
  content: [
    // Blade views (semua subfolder)
    './resources/views//*.blade.php',

    // JS / Vue / React (semua subfolder)
    './resources/js//*.js',
    './resources/js//*.vue',
    './resources/js//*.jsx',
    './resources/js//*.tsx',

    // Vendor & compiled views
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',

    // Flowbite JS (penting agar class yang muncul via JS tidak di-purge)
    './node_modules/flowbite//*.js',
  ],

  theme: {
    extend: {
      fontFamily: {
        sans: ['Figtree', ...defaultTheme.fontFamily.sans],
      },
    },
  },

  plugins: [
    forms,
    flowbite,
  ],
};