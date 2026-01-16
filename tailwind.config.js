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
                primary: {
                    DEFAULT: '#4A90E2',
                    light: '#EBF4FF',
                    dark: '#2D5B9A',
                },
                accent: {
                    red: '#FF5C5C',
                    purple: '#6C5CE7',
                    green: '#00B894',
                    yellow: '#FDCB6E',
                },
                ui: {
                    white: '#FFFFFF',
                    soft: '#F8FAFC',
                    dark: '#1E293B',
                    muted: '#64748B',
                }
            },
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
            },
            animation: {
                'bounce-slow': 'bounce 3s infinite',
            }
        },
    },

    plugins: [forms],
};
