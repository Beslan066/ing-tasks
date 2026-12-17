import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Models/**/*.php'
    ],
safelist: [
        'bg-red-500',
        'bg-orange-500',
        'bg-amber-500',
        'bg-yellow-500',
        'bg-lime-500',
        'bg-green-500',
        'bg-emerald-500',
        'bg-teal-500',
        'bg-cyan-500',
        'bg-sky-500',
        'bg-blue-500',
        'bg-indigo-500',
        'bg-purple-500',
        'bg-fuchsia-500',
        'bg-pink-500',
        'bg-rose-500',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: '#f0fdf4',
                    100: '#dcfce7',
                    200: 'rgba(16, 185, 129, 0.20)',
                    300: 'rgba(16, 185, 129, 0.40)',
                    400: 'rgba(16, 185, 129, 0.60)',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#047857',
                    900: '#065f46',
                },
                // purple: {
                //     50: '#f0fdf4',
                //     100: '#dcfce7',
                //     200: '#bbf7d0',
                //     300: '#86efac',
                //     400: '#4ade80',
                //     500: '#16a34a',
                //     600: '#15803d',
                //     700: '#166534',
                //     800: '#14532d',
                //     900: '#052e16',
                // },
                brown: {
                    50: '#fdf7f2',
                    100: '#f9eee5',
                    200: '#f2d9c5',
                    300: '#e7bd9a',
                    400: '#da9c6a',
                    500: '#c47c45',
                    600: '#a66238',
                    700: '#854e2e',
                    800: '#6a3e25',
                    900: '#3d2416',
                },
                sidebar: {
                    bg: '#1a1f2e',
                    text: '#94a3b8',
                    active: '#ffffff',
                    hover: '#2d3447',
                },
            },
            animation: {
                'slide-in': 'slideIn 0.3s ease-out',
                'pulse-glow': 'pulseGlow 2s infinite',
            },
            keyframes: {
                slideIn: {
                    '0%': { transform: 'translateX(-20px)', opacity: '0' },
                    '100%': { transform: 'translateX(0)', opacity: '1' },
                },
                pulseGlow: {
                    '0%, 100%': { opacity: '1' },
                    '50%': { opacity: '0.7' },
                },
            },
        },
    },

    plugins: [
        forms({
            strategy: 'class',
        }),
    ],
};
