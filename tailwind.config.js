import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Storefront design system. The admin panel uses Metronic and does not load this CSS.
 *
 * @type {import('tailwindcss').Config}
 */
export default {
    content: [
        './resources/views/storefront/**/*.blade.php',
        './resources/views/components/storefront/**/*.blade.php',
        './resources/views/errors/storefront.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                ink: {
                    DEFAULT: '#0b0d12',
                    soft: '#1f2430',
                },
                brand: {
                    50: '#eef2ff',
                    100: '#e0e7ff',
                    200: '#c7d2fe',
                    300: '#a5b4fc',
                    400: '#818cf8',
                    500: '#6366f1',
                    600: '#4f46e5',
                    700: '#4338ca',
                    800: '#3730a3',
                    900: '#312e81',
                },
            },
            maxWidth: {
                prose: '68ch',
            },
            letterSpacing: {
                tightest: '-0.035em',
            },
        },
    },

    plugins: [forms],
};
