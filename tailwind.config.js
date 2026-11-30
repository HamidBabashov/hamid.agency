import forms from '@tailwindcss/forms';

/**
 * Bütün rənglər resources/css/app.css faylındakı :root CSS dəyişənlərindən gəlir.
 * Burada heç bir sərt rəng kodu yoxdur — Tailwind sinifləri (bg-blue, text-red, border-line ...)
 * yalnız var(--...) dəyərlərinə çevrilir. Şəffaflıq (bg-red/10) color-mix() ilə hesablanır.
 */
const token = (name) => ({ opacityValue }) =>
    opacityValue === undefined || opacityValue === '1'
        ? `var(--${name})`
        : `color-mix(in srgb, var(--${name}) calc(${opacityValue} * 100%), transparent)`;

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        container: {
            center: true,
            padding: { DEFAULT: '1rem', sm: '1.5rem', lg: '2rem' },
            screens: { '2xl': '1280px' },
        },
        // Yalnız layihənin rəng sistemi — Tailwind-in standart palitrası söndürülüb
        colors: {
            transparent: 'transparent',
            current: 'currentColor',
            inherit: 'inherit',
            blue: { DEFAULT: token('blue'), 600: token('blue-600'), soft: token('blue-soft') },
            red: { DEFAULT: token('red'), dark: token('red-dark') },
            black: { DEFAULT: token('black'), 2: token('black-2') },
            bg: token('bg'),
            surface: token('surface'),
            fg: token('text'),
            muted: token('muted'),
            line: token('line'),
            white: token('white'),
            whatsapp: token('whatsapp'),
        },
        borderRadius: {
            none: '0',
            DEFAULT: 'var(--radius)',
            lg: 'var(--radius-lg)',
            full: '9999px',
        },
        boxShadow: {
            none: 'none',
            DEFAULT: 'var(--shadow)',
            hover: 'var(--shadow-hover)',
        },
        extend: {
            fontFamily: {
                sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [forms],
};
