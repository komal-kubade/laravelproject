/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
  ],
  theme: {
    extend: {},
  },
  // Safelist classes discovered across Blade/JS files so Tailwind keeps them
  safelist: [
    // Broad patterns to preserve utility classes used in templates and JS
    { pattern: /^(?:sm:|md:|lg:)?(?:bg|text|border|hover:bg|hover:underline|hover:text).*/ },
    { pattern: /^(?:sm:|md:|lg:)?(?:inset|top|right|bottom|left)-.*/ },
    { pattern: /^(?:sm:|md:|lg:)?(?:p|px|py|m|mt|mb|ml|mr)-.*/ },
    { pattern: /^(?:sm:|md:|lg:)?(?:max-w|w|h|text|grid-cols|space-x|space-y|sm:text|sm:rounded).*/ },
    'fixed','flex','items-center','justify-center','hidden','rounded','shadow-lg','container','mx-auto'
  ],
  plugins: [],
}
