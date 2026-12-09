/**
 * Rename the starter theme for a new project: `npm run config`.
 *
 * Replaces the theme name, text domain, PHP function prefix, CSS/handle
 * prefix, block namespace, Composer package name and BrowserSync URL.
 * Run it once, on a fresh copy, before making other changes. Review the
 * result with `git diff`, then run `npm run build`.
 */
import fs from 'node:fs';
import path from 'node:path';
import readline from 'node:readline/promises';
import { stdin as input, stdout as output } from 'node:process';
import { fileURLToPath } from 'node:url';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');

const IGNORED_DIRS = new Set([
	'.git',
	'node_modules',
	'vendor',
	'build',
	'tgmpa',
]);
const TEXT_EXTENSIONS = new Set([
	'.php',
	'.js',
	'.mjs',
	'.cjs',
	'.json',
	'.scss',
	'.css',
	'.md',
	'.xml',
	'.dist',
	'.pot',
]);
const SKIP_FILES = new Set([
	'setup/setup.mjs',
	'package-lock.json',
	'composer.lock',
]);

/**
 * @param {string} value Text.
 * @return {string} lower-case-with-dashes.
 */
export const toSlug = (value) =>
	value
		.trim()
		.toLowerCase()
		.replace(/[^a-z0-9]+/g, '-')
		.replace(/^-+|-+$/g, '');

/**
 * Build the ordered list of replacements. More specific patterns come first.
 *
 * @param {Object} answers           Answers.
 * @param {string} answers.themeName Theme name.
 * @param {string} answers.slug      Slug (text domain, handles, block namespace).
 * @param {string} answers.vendor    Composer vendor.
 * @param {string} answers.localUrl  Local URL without protocol.
 * @return {Array<[RegExp, string]>} Replacements.
 */
export const buildReplacements = ({ themeName, slug, vendor, localUrl }) => {
	const prefix = slug.replace(/-/g, '_');

	return [
		[/^Theme Name: .*$/m, `Theme Name: ${themeName}`],
		[/"justdev\/jaws"/g, `"${vendor}/${slug}"`],
		[/jaws\.local/g, localUrl],
		[/\bjaws\.pot\b/g, `${slug}.pot`],
		[/\bJAWS_/g, `${prefix.toUpperCase()}_`],
		[/\bjaws_/g, `${prefix}_`],
		[/\bjaws-/g, `${slug}-`],
		[/\bjaws\//g, `${slug}/`],
		[/@package jaws\b/g, `@package ${prefix}`],
		// PHPCS function prefix (underscores), before the generic text domain rule.
		[
			/(<property name="prefixes" type="array">\s*<element value=")jaws("\/>)/,
			`$1${prefix}$2`,
		],
		// Text domain, PHPCS prefix and other quoted identifiers.
		[/(['"])jaws\1/g, `$1${slug}$1`],
		[/Text Domain: jaws/g, `Text Domain: ${slug}`],
		[/--slug=jaws --domain=jaws/g, `--slug=${slug} --domain=${slug}`],
	];
};

/**
 * @param {string} dir Directory.
 * @return {string[]} Text files to process (relative paths).
 */
const collectFiles = (dir) => {
	const files = [];

	for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
		const fullPath = path.join(dir, entry.name);
		const relative = path
			.relative(root, fullPath)
			.split(path.sep)
			.join('/');

		if (entry.isDirectory()) {
			if (!IGNORED_DIRS.has(entry.name)) {
				files.push(...collectFiles(fullPath));
			}
		} else if (
			TEXT_EXTENSIONS.has(path.extname(entry.name)) &&
			!SKIP_FILES.has(relative)
		) {
			files.push(relative);
		}
	}

	return files;
};

const main = async () => {
	const rl = readline.createInterface({ input, output });
	const ask = async (question, fallback) =>
		(await rl.question(`${question} (${fallback}): `)).trim() || fallback;

	const themeName = await ask('Theme name', 'JAWS');
	const slug = toSlug(
		await ask('Theme slug / text domain', toSlug(themeName))
	);
	if (!/^[a-z][a-z0-9-]*$/.test(slug)) {
		console.error(
			`Invalid slug "${slug}". Use letters, numbers and dashes.`
		);
		rl.close();
		process.exitCode = 1;
		return;
	}

	const vendor = toSlug(await ask('Composer vendor name', 'justdev'));
	const localUrl = await ask('Local URL without protocol', `${slug}.local`);
	rl.close();

	const replacements = buildReplacements({
		themeName,
		slug,
		vendor,
		localUrl,
	});
	let changed = 0;

	for (const file of collectFiles(root)) {
		const fullPath = path.join(root, file);
		const original = fs.readFileSync(fullPath, 'utf8');
		const updated = replacements.reduce(
			(content, [pattern, replacement]) =>
				content.replace(pattern, replacement),
			original
		);

		if (updated !== original) {
			fs.writeFileSync(fullPath, updated);
			changed++;
			console.log(`Updated ${file}`);
		}
	}

	if (fs.existsSync(path.join(root, 'languages/jaws.pot'))) {
		fs.renameSync(
			path.join(root, 'languages/jaws.pot'),
			path.join(root, `languages/${slug}.pot`)
		);
	}

	console.log(
		`\nDone: ${changed} files updated. Review with "git diff", then run "npm run build" and "npm run build:pot".`
	);
};

if (process.argv[1] === fileURLToPath(import.meta.url)) {
	main();
}
