import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],
    corePlugins: { container: false },
    theme: {
        extend: {
            fontFamily: {
                sans: ['Nunito', 'Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
                display: ['Fredoka', 'Nunito', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                teal:   { DEFAULT: '#008088', dark: '#00666D', light: '#E0F1F2' },
                coral:  { DEFAULT: '#F85048', dark: '#C8352E', light: '#FEE9E7' },
                yellow: { DEFAULT: '#F8B018', dark: '#8A5B13', light: '#FEF1CF' },
                cream:  { DEFAULT: '#F8F0E0', light: '#FCF8EF', dark: '#EADFC8' },

                forest: { DEFAULT: '#008088', dark: '#00666D', light: '#E0F1F2' },
                bark:   { DEFAULT: '#F85048', dark: '#C8352E', light: '#EADFC8' },
            },
        },
    },
    plugins: [forms],
};