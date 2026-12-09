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
                display: ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
                arabic: ['Amiri', 'serif'],
            },

            colors: {
                // Latar kertas hangat (cream) untuk seluruh aplikasi.
                cream: {
                    50: '#fefcf8',
                    100: '#faf6ee',
                    200: '#f3ecdf',
                    300: '#e9decc',
                    400: '#d9c8ae',
                },

                // Aksen utama: terracotta / tanah liat yang tenang.
                clay: {
                    50: '#fbf4f1',
                    100: '#f7e7e0',
                    200: '#efcec0',
                    300: '#e3ac97',
                    400: '#d4856a',
                    500: '#c26647',
                    600: '#a94f33',
                    700: '#8c3e28',
                    800: '#733524',
                    900: '#5f2e20',
                },

                // Aksen sekunder: sage / hijau zaitun yang menenangkan.
                sage: {
                    50: '#f4f7f2',
                    100: '#e6ede1',
                    200: '#cddcc4',
                    300: '#aac39c',
                    400: '#83a672',
                    500: '#638a52',
                    600: '#4c6f3e',
                    700: '#3d5833',
                    800: '#33472c',
                    900: '#2b3c26',
                },
            },

            boxShadow: {
                soft: '0 1px 2px rgba(68, 52, 39, 0.04), 0 18px 40px -24px rgba(68, 52, 39, 0.22)',
                lift: '0 2px 4px rgba(68, 52, 39, 0.05), 0 28px 60px -30px rgba(68, 52, 39, 0.32)',
            },

            borderRadius: {
                '4xl': '2rem',
            },

            keyframes: {
                'box-pop': {
                    '0%': { opacity: '0', transform: 'translateY(18px) scale(0.94)' },
                    '100%': { opacity: '1', transform: 'translateY(0) scale(1)' },
                },
                'item-emerge': {
                    '0%': { opacity: '0', transform: 'translateY(64px) scale(0.6)' },
                    '72%': { opacity: '1' },
                    '100%': { opacity: '1', transform: 'translateY(0) scale(1)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0) rotate(0deg)' },
                    '50%': { transform: 'translateY(-8px) rotate(1.5deg)' },
                },
            },

            animation: {
                'box-pop': 'box-pop 0.7s cubic-bezier(0.22, 1, 0.36, 1) both',
                'item-emerge': 'item-emerge 0.8s cubic-bezier(0.22, 1, 0.36, 1) both',
                float: 'float 6s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
