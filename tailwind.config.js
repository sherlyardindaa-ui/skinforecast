import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                cream: {
                    50: '#fdfbf8',
                    100: '#fbf7f2',
                    200: '#f6eee8',
                },
                line: '#e9ded7',
                blush: {
                    100: '#f7edea',
                    200: '#f3e3e3',
                },
                dusty: {
                    300: '#dcc4c8',
                },
                maroon: {
                    500: '#a25368',
                    600: '#8b4457',
                    700: '#6f3447',
                },
                ink: '#382822',
                muted: '#79645d',
                sand: {
                    100: '#f7edda',
                    400: '#d5a06a',
                    700: '#8b632c',
                },
                                ok: {
                    50: '#eaf0e9',
                    500: '#647c70',
                    600: '#4f705c',
                },
                // Alias lama agar halaman sementara tetap tampil
                cocoa: {
                    700: '#79645d',
                    800: '#4d3a34',
                    900: '#382822',
                },
            },
        },
    },

    plugins: [forms],
};