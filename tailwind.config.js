/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                'fs-bg': '#0B0F1A',
                'fs-primary': '#6366F1',
                'fs-accent': '#22D3EE',
            },
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                'glow-indigo': '0 0 40px -8px rgba(99, 102, 241, 0.35)',
                'glow-cyan': '0 0 24px -6px rgba(34, 211, 238, 0.25)',
            },
            transitionDuration: {
                400: '400ms',
            },
        },
    },
    plugins: [],
};
