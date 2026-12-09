/**
 * Extends the `@wordpress/scripts` webpack config.
 */
const fs = require('fs');
const path = require('path');
const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const CopyPlugin = require('copy-webpack-plugin');
// v5 is ESM-only, so require() returns the module namespace.
const SVGSpritemapPlugin = require('svg-spritemap-webpack-plugin').default;
const ScssGlobPlugin = require('./webpack-plugins/scss-glob-plugin');
const BlockJsonVersionPlugin = require('./webpack-plugins/block-json-version-plugin');

const iconsDir = path.resolve(__dirname, 'src/images/icons');
const hasIcons =
	fs.existsSync(iconsDir) &&
	fs.readdirSync(iconsDir).some((file) => file.endsWith('.svg'));

module.exports = {
	...defaultConfig,

	entry: () => ({
		// Blocks discovered from src/blocks/**/block.json.
		...defaultConfig.entry(),
		// Theme entry points.
		index: './src/index.js',
		critical: './src/critical.js',
		editor: './src/editor.js',
		admin: './src/admin.js',
	}),

	output: {
		...defaultConfig.output,
		clean: true,
	},

	stats: 'minimal',

	plugins: [
		...defaultConfig.plugins,

		// Generate src/scss/components/_components-auto.scss from components/**/*.scss.
		new ScssGlobPlugin(),

		// Copy static images and fonts as-is.
		new CopyPlugin({
			patterns: [
				{
					from: '**/*.{jpg,jpeg,png,gif,webp,avif,svg}',
					to: 'images/[path][name][ext]',
					context: path.resolve(__dirname, 'src/images'),
					noErrorOnMissing: true,
				},
				{
					from: '**/*.{woff,woff2}',
					to: 'fonts/[path][name][ext]',
					context: path.resolve(__dirname, 'src/fonts'),
					noErrorOnMissing: true,
				},
			],
		}),

		// Build images/icons/sprite.svg from src/images/icons/*.svg (only when icons exist).
		hasIcons &&
			new SVGSpritemapPlugin('src/images/icons/*.svg', {
				output: {
					filename: 'images/icons/sprite.svg',
					svg4everybody: false,
				},
				sprite: {
					prefix: false,
				},
			}),

		// Add a content-hash "version" to built block.json files for cache busting.
		new BlockJsonVersionPlugin(),
	].filter(Boolean),
};
