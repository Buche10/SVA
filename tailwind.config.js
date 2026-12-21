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
                // Cormorant Garamond solo para nombre de la firma, manifiesto y citas.
                serif: ['"Cormorant Garamond"', 'Georgia', ...defaultTheme.fontFamily.serif],
                sans: ['"Source Sans 3"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'sv-navy': {
                    900: '#141d33',
                    800: '#1e2b45',
                    700: '#26365a',
                    600: '#33477099',
                },
                'sv-navy-logo': '#2f3a4c',
                'sv-fondo': '#f7f5f1',
                'sv-bronce': '#b49372',
                // Dorado saturado: acento de energía sobre fondos azul marino (no usar sobre claro).
                'sv-oro': '#e8b130',
                'sv-bronce-texto': '#7d5f41',
                'sv-tinta-suave': '#5b6474',
                'sv-filete': '#dcd6cc',
            },
            borderRadius: {
                boton: '2px',
                tarjeta: '4px',
            },
        },
    },

    plugins: [forms],
};
