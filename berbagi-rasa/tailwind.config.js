import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // Nama 'hijau' dipertahankan agar tidak perlu mengubah banyak file; isinya kini warna mocha.
                hijau: { DEFAULT: '#6F5846', tua: '#4F3E31' },
                latar: '#F2EADB',
                krem: '#E4D7C5',
                coklat: '#C7B09A',
                kopi: '#A68A72',
                green: { 50: '#F7F1E6', 100: '#EADFCF' },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
