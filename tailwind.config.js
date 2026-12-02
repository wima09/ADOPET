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
            fontFamily: { sans: ['DM Sans', ...defaultTheme.fontFamily.sans] },
            colors: {
                forest: { DEFAULT: '#2F5D3A', dark: '#1F4128', light: '#E8F0E2' },
                bark:   { DEFAULT: '#8B5E3C', dark: '#5C3D2A', light: '#F1E6D6' },
                cream:  '#FAF5EC',
            },
        },
    },
    plugins: [forms],
};