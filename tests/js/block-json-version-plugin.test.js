const { test } = require('node:test');
const assert = require('node:assert/strict');

const {
	computeBlockVersion,
	addVersionToBlockJson,
} = require('../../webpack-plugins/block-json-version-plugin');

test('version is deterministic and order independent', () => {
	const a = { name: 'index.js', source: 'console.log(1)' };
	const b = { name: 'style-index.css', source: '.a{}' };

	assert.equal(computeBlockVersion([a, b]), computeBlockVersion([b, a]));
	assert.match(computeBlockVersion([a, b]), /^[0-9a-f]{12}$/);
});

test('version changes when output changes', () => {
	assert.notEqual(
		computeBlockVersion([{ name: 'index.js', source: '1' }]),
		computeBlockVersion([{ name: 'index.js', source: '2' }])
	);
});

test('an explicit version in block.json is preserved', () => {
	const json = addVersionToBlockJson(
		'{"name":"jaws/x","version":"2.0.0"}',
		'abc'
	);
	assert.equal(JSON.parse(json).version, '2.0.0');
});

test('a missing version is added', () => {
	const json = addVersionToBlockJson('{"name":"jaws/x"}', 'abc123');
	assert.equal(JSON.parse(json).version, 'abc123');
	assert.ok(json.endsWith('\n'));
});
