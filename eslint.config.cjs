/**
 * ESLint flat config. Extends the `@wordpress/scripts` defaults
 * (`@wordpress/eslint-plugin` recommended + Babel parser).
 */
const globals = require('globals');
const wpConfig = require('@wordpress/scripts/config/eslint.config.cjs');

module.exports = [
	...wpConfig,
	{
		ignores: ['languages/**', 'tgmpa/**'],
	},
	{
		rules: {
			'no-console': 'warn',
			// `@wordpress/*` packages are provided by WordPress at runtime (webpack
			// externals mapped to wp.* globals), so they are not npm dependencies.
			'import/no-unresolved': ['error', { ignore: ['^@wordpress/'] }],
			'import/no-extraneous-dependencies': [
				'error',
				{ packageDir: __dirname },
			],
		},
		settings: {
			'import/core-modules': [
				'@wordpress/block-editor',
				'@wordpress/blocks',
				'@wordpress/components',
				'@wordpress/data',
				'@wordpress/dom-ready',
				'@wordpress/element',
				'@wordpress/hooks',
				'@wordpress/i18n',
			],
		},
	},
	{
		// Build tooling, setup script and tests run in Node.
		files: [
			'*.{js,cjs,mjs}',
			'webpack-plugins/**/*.js',
			'setup/**/*.mjs',
			'tests/**/*.{js,mjs}',
		],
		languageOptions: {
			globals: globals.node,
		},
		rules: {
			'no-console': 'off',
			'import/no-extraneous-dependencies': 'off',
		},
	},
];
