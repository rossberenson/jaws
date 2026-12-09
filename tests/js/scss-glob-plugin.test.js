const { test } = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const os = require('node:os');
const path = require('node:path');

const ScssGlobPlugin = require('../../webpack-plugins/scss-glob-plugin');

const { buildContent, createNamespace, findComponentFiles } = ScssGlobPlugin;

const makeTheme = (files) => {
	const dir = fs.mkdtempSync(path.join(os.tmpdir(), 'jaws-glob-'));
	files.forEach((file) => {
		fs.mkdirSync(path.dirname(path.join(dir, file)), { recursive: true });
		fs.writeFileSync(path.join(dir, file), '');
	});
	return dir;
};

test('createNamespace produces valid Sass namespaces', () => {
	assert.equal(
		createNamespace('../../../components/site-header/Header_Main'),
		'components-site-header-header-main'
	);
});

test('findComponentFiles skips partials and is sorted', () => {
	const dir = makeTheme([
		'components/zeta.scss',
		'components/alpha/alpha.scss',
		'components/alpha/_partial.scss',
	]);

	assert.deepEqual(findComponentFiles(dir, 'components/**/*.scss'), [
		'components/alpha/alpha.scss',
		'components/zeta.scss',
	]);
});

test('buildContent is deterministic and has no timestamp', () => {
	const files = ['components/b.scss', 'components/a.scss'];
	const first = buildContent(
		files,
		'src/scss/components/_components-auto.scss',
		'components/**/*.scss'
	);
	const second = buildContent(
		files,
		'src/scss/components/_components-auto.scss',
		'components/**/*.scss'
	);

	assert.equal(first, second);
	assert.doesNotMatch(first, /Generated at|\d{4}-\d{2}-\d{2}T/);
	assert.match(
		first,
		/@use '\.\.\/\.\.\/\.\.\/components\/b' as components-b;/
	);
});

test('buildContent handles no component files', () => {
	assert.match(
		buildContent([], 'src/scss/x.scss', 'components/**/*.scss'),
		/No component styles found/
	);
});

test('generate() only writes when content changes', () => {
	const dir = makeTheme(['components/a.scss']);
	const plugin = new ScssGlobPlugin({ baseDir: dir });

	assert.equal(plugin.generate(), true);
	assert.equal(plugin.generate(), false);

	fs.writeFileSync(path.join(dir, 'components/b.scss'), '');
	assert.equal(plugin.generate(), true);
});
