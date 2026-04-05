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
                'glow-indigo': '0 0 44px -10px rgba(99, 102, 241, 0.32)',
                'glow-cyan': '0 0 28px -8px rgba(34, 211, 238, 0.22)',
                'preview-avatar':
                    '0 0 0 1px rgba(99, 102, 241, 0.22), 0 0 36px -10px rgba(99, 102, 241, 0.28), 0 0 24px -12px rgba(34, 211, 238, 0.14)',
            },
            transitionDuration: {
                400: '400ms',
            },
        },
    },
    plugins: [],
};
