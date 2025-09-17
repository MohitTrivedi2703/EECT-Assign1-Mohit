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
            // We are adding a new colors object to override the defaults
            colors: {
                // This replaces the default 'blue' color palette
                blue: {
                    50: '#f7fafc',
                    100: '#edf2f7',
                    200: '#e2e8f0',
                    300: '#cbd5e0',
                    400: '#a0aec0',
                    500: '#718096',
                    600: '#4a5568',
                    700: '#2d3748',
                    800: '#1a202c',
                    900: '#171923',
                },
                // This replaces the default 'indigo' color palette used for buttons
                indigo: {
                    50: '#f7fafc',
                    100: '#edf2f7',
                    200: '#e2e8f0',
                    300: '#cbd5e0',
                    400: '#a0aec0',
                    500: '#718096',
                    600: '#4a5568', // A dark gray for buttons
                    700: '#2d3748', // A darker gray for button hover
                    800: '#1a202c', // Nearly black
                    900: '#171923', // Black
                }
            }
        },
    },

    plugins: [forms],
};
