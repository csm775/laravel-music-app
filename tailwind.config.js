import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

// Direction artistique de Sahel Sound : toutes les couleurs se changent ici.
const sable = {
    50: '#FCF6E9',
    100: '#F5E6C8',
    200: '#EBD2A3',
    300: '#DDB87B',
    400: '#C59A5E',
    500: '#94703F',
    600: '#755331',
    700: '#5B3E27',
    800: '#42291B',
    900: '#2C1911',
    950: '#1B0E08',
};

const argile = {
    50: '#FBEDE4',
    100: '#F5D5C2',
    200: '#E9AE8F',
    300: '#DB8560',
    400: '#C9623B',
    500: '#B04A27',
    600: '#963A1D',
    700: '#782C17',
    800: '#5A2013',
    900: '#3E160D',
};

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            colors: {
                sable,
                argile,
                ocre: '#E79F36',
                // Les composants de Jetstream utilisent gray et indigo : on les
                // remplace pour que connexion, profil, etc. suivent la même DA.
                gray: sable,
                indigo: argile,
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                titre: ['"Bowlby One"', 'Impact', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms, typography],
};
