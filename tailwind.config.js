/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                laravel: "#f05340",
            },
            fontFamily :   {
               "hanken-grotesk": ['Hanken Grotesk', 'sans-serif'],
            },
            fontsize: {
                '2xs': '0.125rem',
            }
        },
    },
    plugins: [],
}
