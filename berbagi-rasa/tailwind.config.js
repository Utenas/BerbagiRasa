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
<<<<<<< HEAD
                hijau: { DEFAULT: '#6F5846', tua: '#4F3E31' },
                latar: '#F2EADB',
                krem: '#E4D7C5',
                coklat: '#C7B09A',
                green: { 50: '#F7F1E6', 100: '#EADFCF' },
=======
                hijau: { DEFAULT: '#6B8E23', tua: '#4A6317' },
                latar: '#EEF2CC',
                krem: '#FAF6EC',
                coklat: '#D9C3A0',
>>>>>>> 189fa7ddc9abd6214849442431f88a77449aebd2
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
