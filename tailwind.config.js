import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    safelist: [
        { pattern: /border-(red|orange|blue|gray|purple|green|yellow)-(200|400)/ },
        { pattern: /bg-(red|orange|blue|gray|purple|green|yellow)-(50|100)/ },
        { pattern: /text-(red|orange|blue|gray|purple|green|yellow)-(400|500|600|700|800)/ },
        { pattern: /shadow-(red|orange|blue|yellow)-(200|300)/ },
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Hanken Grotesk', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                surface: {
                    DEFAULT: '#f8f9ff',
                    dim: '#cbdbf5',
                    bright: '#f8f9ff',
                    container: {
                        lowest: '#ffffff',
                        low: '#eff4ff',
                        DEFAULT: '#e5eeff',
                        high: '#dce9ff',
                        highest: '#d3e4fe',
                    },
                    tint: '#0053db',
                    variant: '#d3e4fe',
                },
                'on-surface': {
                    DEFAULT: '#0b1c30',
                    variant: '#434655',
                },
                'inverse-surface': '#213145',
                'inverse-on-surface': '#eaf1ff',
                outline: {
                    DEFAULT: '#737686',
                    variant: '#c3c6d7',
                },
                primary: {
                    DEFAULT: '#004ac6',
                    container: '#2563eb',
                    fixed: {
                        DEFAULT: '#dbe1ff',
                        dim: '#b4c5ff',
                    },
                },
                'on-primary': {
                    DEFAULT: '#ffffff',
                    container: '#eeefff',
                    fixed: {
                        DEFAULT: '#00174b',
                        variant: '#003ea8',
                    },
                },
                secondary: {
                    DEFAULT: '#712ae2',
                    container: '#8a4cfc',
                    fixed: {
                        DEFAULT: '#eaddff',
                        dim: '#d2bbff',
                    },
                },
                'on-secondary': {
                    DEFAULT: '#ffffff',
                    container: '#fffbff',
                    fixed: {
                        DEFAULT: '#25005a',
                        variant: '#5a00c6',
                    },
                },
                tertiary: {
                    DEFAULT: '#525657',
                    container: '#6b6e70',
                    fixed: {
                        DEFAULT: '#e0e3e5',
                        dim: '#c4c7c9',
                    },
                },
                sidebar: {
                    DEFAULT: '#0f1629',
                    active: 'rgba(37, 99, 235, 0.15)',
                },
            },
            boxShadow: {
                'ambient': '0 4px 20px rgba(0,0,0,0.05)',
                'ambient-lg': '0 8px 30px rgba(0,0,0,0.07)',
            },
            borderRadius: {
                'card': '1rem',
                'card-lg': '1.5rem',
            },
            spacing: {
                'gutter': '24px',
                'section': '40px',
            },
        },
    },

    plugins: [forms],
};
