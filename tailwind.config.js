/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                // Arctic Bento Grid — Light palette
                canvas: '#F1F5F9',      // cool mist background
                card: '#FFFFFF',        // matte white
                frost: '#F8FAFC',       // soft frost nested surface
                'ink': '#0F172A',       // deep slate primary text
                'ink-soft': '#475569',  // secondary text (WCAG AA+)
                line: '#E2E8F0',        // hairline border
                'line-strong': '#CBD5E1',

                // Single quiet accent — Ice Teal (chosen)
                'ice': {
                    DEFAULT: '#0D9488',
                    dark: '#0F766E',
                    tint: '#F0FDFA',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace'],
                // Editorial redesign — Near-Black + Electric Coral
                syne: ['"Syne"', 'sans-serif'],
                inter: ['"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            borderRadius: {
                '2xl': '1rem',
            },
            boxShadow: {
                // thin, precise — NO heavy layered drop shadows
                hairline: '0 1px 2px rgba(15, 23, 42, 0.04)',
            },
        },
    },
    plugins: [],
};
