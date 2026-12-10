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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    50: '#eef4ff',
                    100: '#d7e5ff',
                    200: '#b8d0fa',
                    300: '#8fb1ed',
                    500: '#1857c0',
                    600: '#164aa3',
                    700: '#123d87',
                    900: '#0b2456',
                },
                rosebrand: {
                    50: '#fff1f1',
                    100: '#ffe1e2',
                    500: '#e33b43',
                    600: '#d52e3b',
                    700: '#b91c2c',
                },
            },
        },
    },

    plugins: [forms],
};
