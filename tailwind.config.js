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
                // Dipakai halaman admin dan login bawaan Breeze
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                // Dipakai halaman toko (class: font-shop)
                shop: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Hijau toko: tombol utama, tautan aktif, penanda
                brand: {
                    50: '#ECF8F1',
                    100: '#D2F0DF',
                    200: '#A7E0C0',
                    300: '#6FCB9C',
                    400: '#3DB27B',
                    500: '#1F9A63',
                    600: '#167C4F',
                    700: '#136441',
                    800: '#115035',
                    900: '#0E422D',
                },
                // Latar halaman toko
                surface: '#F4F5F6',
            },
        },
    },

    plugins: [forms],
};