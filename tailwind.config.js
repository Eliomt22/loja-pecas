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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['"Barlow Condensed"', '"Arial Narrow"', 'sans-serif'],
            },
            colors: {
                red: { 100: '#fbe0e9', 400: '#e9628b', 600: '#d81b55', 700: '#b3123f', 800: '#8c0e31' },
                gray: {
                    100: '#c4c6ca', 200: '#dcdde0', 300: '#b3b5ba', 400: '#8f9097', 500: '#63636b',
                    600: '#44444a', 700: '#2c2c31', 800: '#1b1b1f', 900: '#0b0b0d',
                },
            },
        },
    },

    plugins: [forms],
};
