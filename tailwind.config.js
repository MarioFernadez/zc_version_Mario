import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                'primary': '#B51D04',
                'on-primary': '#FFFFFF',
                'primary-container': '#D9381E',
                'on-primary-container': '#FFFCFF',
                'secondary': '#006A63',
                'on-secondary': '#FFFFFF',
                'secondary-container': '#99EFE5',
                'on-secondary-container': '#004D47',
                'tertiary': '#111827',
                'on-tertiary': '#FFFFFF',
                'surface': '#FFFFFF',
                'surface-container-lowest': '#FFFFFF',
                'surface-container-low': '#F7F7F5',
                'surface-container': '#F0EFEA',
                'surface-container-high': '#E6E4DD',
                'surface-container-highest': '#DCD9D0',
                'on-surface': '#111827',
                'on-surface-variant': '#4B5563',
                'outline': '#71717A',
                'outline-variant': '#E4E4E7',
                'inverse-surface': '#111827',
                'inverse-on-surface': '#F9FAFB',
            },
            fontFamily: {
                sans: ['"Instrument Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Space Grotesk"', ...defaultTheme.fontFamily.sans],
                headline: ['"Space Grotesk"', ...defaultTheme.fontFamily.sans],
                title: ['"Instrument Sans"', ...defaultTheme.fontFamily.sans],
                body: ['"Instrument Sans"', ...defaultTheme.fontFamily.sans],
                label: ['"Instrument Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"Space Mono"', ...defaultTheme.fontFamily.mono],
            },
        },
    },

    plugins: [forms, typography],
};
