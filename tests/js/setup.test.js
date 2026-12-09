const { test } = require('node:test');
const assert = require('node:assert/strict');

test('setup replacements rename every identifier consistently', async () => {
	const { buildReplacements, toSlug } = await import('../../setup/setup.mjs');
	const replacements = buildReplacements({
		themeName: 'Acme Site',
		slug: 'acme-site',
		vendor: 'acme',
		localUrl: 'acme.local',
	});
	const apply = (text) =>
		replacements.reduce(
			(out, [pattern, value]) => out.replace(pattern, value),
			text
		);

	assert.equal(toSlug(' Acme Site! '), 'acme-site');
	assert.equal(
		apply("esc_html__( 'Menu', 'jaws' )"),
		"esc_html__( 'Menu', 'acme-site' )"
	);
	assert.equal(
		apply('function jaws_setup() {'),
		'function acme_site_setup() {'
	);
	assert.equal(
		apply("wp_enqueue_style( 'jaws-styles' )"),
		"wp_enqueue_style( 'acme-site-styles' )"
	);
	assert.equal(
		apply('"name": "jaws/callout"'),
		'"name": "acme-site/callout"'
	);
	assert.equal(apply('Theme Name: JAWS'), 'Theme Name: Acme Site');
	assert.equal(apply('"justdev/jaws"'), '"acme/acme-site"');
	assert.equal(
		apply(
			'<property name="prefixes" type="array">\n\t\t\t\t<element value="jaws"/>'
		),
		'<property name="prefixes" type="array">\n\t\t\t\t<element value="acme_site"/>'
	);
	assert.equal(
		apply(
			'<property name="text_domain" type="array">\n\t\t\t\t<element value="jaws"/>'
		),
		'<property name="text_domain" type="array">\n\t\t\t\t<element value="acme-site"/>'
	);
	assert.equal(
		apply('make-pot . languages/jaws.pot --slug=jaws --domain=jaws'),
		'make-pot . languages/acme-site.pot --slug=acme-site --domain=acme-site'
	);
	// The old script produced a stray quote: 'acme-site-
	assert.doesNotMatch(apply("'jaws-critical'"), /''/);
});
