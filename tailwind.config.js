import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * Storefront design system. The admin panel uses Metronic and does not load this CSS.
 *
 * Palette: warm neutrals (canvas, line, muted) with a single calm cyan accent.
 *
 * @type {import('tailwindcss').Config}
 */
export default {
    content: [
        './resources/views/storefront/**/*.blade.php',
        './resources/views/components/storefront/**/*.blade.php',
        './resources/views/errors/storefront.blade.php',
        './resources/js/storefront.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                ink: {
                    DEFAULT: '#1e1c19',
                    soft: '#3a3631',
                },
                muted: {
                    DEFAULT: '#6b645b',
                    soft: '#948c82',
                },
                canvas: {
                    DEFAULT: '#f7f4ef',
                    soft: '#fbf9f6',
                    deep: '#efe9e1',
                },
                line: {
                    DEFAULT: '#e8e1d7',
                    soft: '#f0ebe4',
                    strong: '#d8cfc3',
                },
                brand: {
                    50: '#eef8fc',
                    100: '#d8eff8',
                    200: '#b2ddf0',
                    300: '#7fc5e5',
                    400: '#44a9d5',
                    500: '#1f91c1',
                    600: '#137ba7',
                    700: '#106487',
                    800: '#12526e',
                    900: '#11455c',
                },
            },
            borderRadius: {
                card: '1.375rem',
            },
            boxShadow: {
                card: '0 1px 2px rgba(30, 28, 25, 0.04), 0 10px 28px -14px rgba(30, 28, 25, 0.14)',
                'card-hover': '0 2px 4px rgba(30, 28, 25, 0.05), 0 22px 44px -18px rgba(30, 28, 25, 0.24)',
                soft: '0 1px 2px rgba(30, 28, 25, 0.05)',
            },
            maxWidth: {
                prose: '68ch',
            },
            letterSpacing: {
                tightest: '-0.035em',
            },
            transitionTimingFunction: {
                soft: 'cubic-bezier(0.22, 1, 0.36, 1)',
            },
        },
    },

    plugins: [forms],
};
