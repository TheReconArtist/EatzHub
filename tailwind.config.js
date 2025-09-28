import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './public/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#8cc63f',
                    dark: '#7ab832',
                    light: '#9dd158',
                },
                secondary: {
                    DEFAULT: '#667eea',
                    dark: '#5a67d8',
                    light: '#7c8cf0',
                },
                accent: {
                    DEFAULT: '#764ba2',
                    dark: '#6b4190',
                    light: '#8355b4',
                },
            },
            backgroundImage: {
                'hero-gradient': 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                'hero-gradient-alt': 'linear-gradient(135deg, #8cc63f 0%, #7ab832 100%)',
                'footer-gradient': 'linear-gradient(135deg, #2d3748 0%, #1a202c 100%)',
            },
            animation: {
                'fade-in-up': 'fadeInUp 0.6s ease-out',
            },
            keyframes: {
                fadeInUp: {
                    '0%': {
                        opacity: '0',
                        transform: 'translateY(30px)',
                    },
                    '100%': {
                        opacity: '1',
                        transform: 'translateY(0)',
                    },
                },
            },
        },
    },

    plugins: [forms],
};
