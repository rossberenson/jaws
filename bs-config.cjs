/**
 * BrowserSync config for `npm run sync` / `npm run watch`.
 *
 * Proxies your local WordPress site and reloads on build or PHP changes.
 * Set WP_URL to your local site URL, e.g.:
 *   WP_URL=https://my-site.local npm run watch
 */
module.exports = {
	proxy: process.env.WP_URL || 'https://jaws.local',
	https: (process.env.WP_URL || 'https://').startsWith('https://'),
	open: false,
	notify: false,
	files: [
		'build/**/*.{css,js}',
		'**/*.php',
		'!node_modules/**',
		'!vendor/**',
	],
};
