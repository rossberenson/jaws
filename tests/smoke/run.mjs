/**
 * Template smoke tests against a real WordPress install, without activating
 * the theme or writing to the database.
 *
 *   WP_PATH=/path/to/wordpress npm run test:smoke
 *
 * WP_PATH defaults to the WordPress root three levels up (wp-content/themes/<theme>).
 * Set WP_CLI to override the WP-CLI command, e.g. for Local by Flywheel:
 *   WP_CLI='php -d mysqli.default_socket=/path/to/mysqld.sock /usr/local/bin/wp'
 */
import { execFileSync } from 'node:child_process';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import assert from 'node:assert/strict';

const themeDir = path.resolve(
	path.dirname(fileURLToPath(import.meta.url)),
	'../..'
);
const wpPath = process.env.WP_PATH || path.resolve(themeDir, '../../..');
const [cmd, ...cmdArgs] = (process.env.WP_CLI || 'wp')
	.match(/(?:[^\s']+|'[^']*')+/g)
	.map((part) => part.replace(/^'|'$/g, ''));

const render = (url) => {
	const outputText = execFileSync(
		cmd,
		[
			...cmdArgs,
			`--path=${wpPath}`,
			`--require=${path.join(themeDir, 'tests/smoke/bootstrap.php')}`,
			'eval-file',
			path.join(themeDir, 'tests/smoke/render.php'),
			url,
		],
		{ encoding: 'utf8', maxBuffer: 20 * 1024 * 1024 }
	);
	return JSON.parse(outputText.slice(outputText.indexOf('{')));
};

const themeErrors = (report) =>
	report.errors.filter(
		(error) => error.includes(themeDir) || error.includes('/themes/')
	);

const pageChecks = (report) => {
	const { html } = report;
	assert.match(
		html,
		/<a class="skip-link screen-reader-text" href="#main">/,
		'skip link'
	);
	assert.match(
		html,
		/<main id="main" class="site-main">/,
		'skip link target'
	);
	assert.equal(
		(html.match(/<main\b/g) || []).length,
		1,
		'exactly one <main>'
	);
	assert.equal((html.match(/<h1\b/g) || []).length, 1, 'exactly one <h1>');
	assert.match(html, /<header class="site-header">/, 'site header');
	assert.match(html, /<footer class="site-footer">/, 'site footer');
	assert.match(
		html,
		/id=["']jaws-critical-inline-css["']/,
		'critical CSS inlined'
	);
	assert.match(
		html,
		/build\/index\.css\?ver=[0-9a-f]{20}/,
		'hashed stylesheet version'
	);
	// Attribute order differs between WordPress versions, so check the tag's parts.
	const scriptTag =
		html.match(/<script\b[^>]*id=["']jaws-scripts-js["'][^>]*>/)?.[0] ?? '';
	assert.match(
		scriptTag,
		/build\/index\.js\?ver=[0-9a-f]{20}/,
		'hashed script version'
	);
	assert.match(scriptTag, /\sdefer[\s>=]/, 'deferred script');
	assert.doesNotMatch(html, /rel="preload"/, 'no redundant preloads');
	assert.doesNotMatch(
		html,
		/Site Header|Site Footer|text-domain/,
		'no placeholders'
	);
	assert.doesNotMatch(
		html,
		/<span class="wp-block-/,
		'no block-in-span wrappers'
	);
	assert.doesNotMatch(
		html,
		/pingback/,
		'no pingback link (XML-RPC disabled)'
	);
	assert.doesNotMatch(
		html,
		/\/build\/(admin|editor)\./,
		'no admin/editor assets on the front end'
	);
	assert.deepEqual(themeErrors(report), [], 'no PHP notices from the theme');
};

const cases = [
	['/', (r) => assert.match(r.html, /class="[^"]*\bhome\b/)],
	[
		'/?p=1',
		(r) => {
			assert.equal(r.template, 'single.php');
			assert.match(r.html, /property="og:type" content="article"/);
			assert.match(
				r.html,
				/<time class="entry-date published" datetime=/
			);
		},
	],
	['/?page_id=2', (r) => assert.equal(r.template, 'page.php')],
	[
		'/?cat=1',
		(r) => {
			assert.equal(r.template, 'archive.php');
			assert.doesNotMatch(r.html, /Category:/, 'archive prefix removed');
		},
	],
	[
		'/?s=hello',
		(r) => {
			assert.equal(r.template, 'search.php');
			assert.match(r.html, /Search results for:/);
		},
	],
	[
		'/?s=zzzz-no-results-zzzz',
		(r) => assert.match(r.html, /nothing matched your search/),
	],
	[
		'/?p=999999999',
		(r) => {
			assert.equal(r.status, 404);
			assert.equal(r.template, '404.php');
			assert.doesNotMatch(r.html, /og:title/, 'no OG tags on 404');
		},
	],
];

let failed = 0;

for (const [url, check] of cases) {
	try {
		const report = render(url);
		pageChecks(report);
		check(report);
		console.log(`ok   ${url} (${report.template})`);
	} catch (error) {
		failed++;
		console.error(`FAIL ${url}\n     ${error.message}`);
	}
}

try {
	const report = render('BLOCKS');
	// jaws/acf-section is only registered while ACF PRO is active.
	assert.ok(report.registered.includes('jaws/callout'));
	assert.match(
		report.html,
		/<div class="[^"]*\bwp-block-jaws-callout\b[^"]*">/
	);
	assert.match(report.html, /<div class="wp-block-list"><ul/);
	assert.deepEqual(themeErrors(report), []);
	console.log(`ok   blocks (registered: ${report.registered.join(', ')})`);
} catch (error) {
	failed++;
	console.error(`FAIL blocks\n     ${error.message}`);
}

if (failed) {
	console.error(`\n${failed} smoke test(s) failed.`);
	process.exitCode = 1;
} else {
	console.log('\nAll smoke tests passed.');
}
