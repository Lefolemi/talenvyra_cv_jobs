import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    primary: '#0C244D',    // Primer
                    secondary: '#7CB82A',  // Sekunder
                    tertiary: '#00A8B5',   // Tersier
                    dark: '#071630',       // Hover/Active Dark variant
                    light: '#F8FAFC',      // Page background
                },
                // CV Screening status pipeline palette
                applicant: {
                    new: '#3B82F6',        // Blue
                    screening: '#F59E0B',  // Amber
                    interview: '#8B5CF6',  // Purple
                    hired: '#7CB82A',      // Match Sekunder
                    rejected: '#EF4444',   // Red
                },
            },
        },
    },

    plugins: [forms],
};