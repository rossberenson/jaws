const { test } = require('node:test');
const assert = require('node:assert/strict');

/**
 * Minimal DOM stand-ins: enough for initMenuToggle().
 *
 * @return {Object} Fake button, menu and document.
 */
const makeDom = () => {
	const listeners = { button: {}, doc: {} };
	const classes = new Set();
	const menu = {
		classList: {
			toggle: (name, force) =>
				force ? classes.add(name) : classes.delete(name),
			contains: (name) => classes.has(name),
		},
	};
	const doc = {
		getElementById: (id) => (id === 'primary-menu' ? menu : null),
		addEventListener: (type, fn) => (listeners.doc[type] = fn),
	};
	const attrs = { 'aria-controls': 'primary-menu' };
	const button = {
		hidden: true,
		ownerDocument: doc,
		focused: false,
		getAttribute: (name) => attrs[name] ?? null,
		setAttribute: (name, value) => (attrs[name] = value),
		addEventListener: (type, fn) => (listeners.button[type] = fn),
		focus() {
			this.focused = true;
		},
	};
	return { button, menu, listeners };
};

test('menu toggle manages aria-expanded and Escape', async () => {
	const { initMenuToggle } =
		await import('../../src/js/utilities/menuToggle.js');
	const { button, menu, listeners } = makeDom();

	initMenuToggle(button);

	assert.equal(button.hidden, false, 'button is revealed when JS runs');
	assert.equal(button.getAttribute('aria-expanded'), 'false');

	listeners.button.click();
	assert.equal(button.getAttribute('aria-expanded'), 'true');
	assert.ok(menu.classList.contains('is-open'));

	listeners.doc.keydown({ key: 'Escape' });
	assert.equal(button.getAttribute('aria-expanded'), 'false');
	assert.ok(!menu.classList.contains('is-open'));
	assert.ok(button.focused, 'focus returns to the toggle');
});

test('menu toggle does nothing without a target', async () => {
	const { initMenuToggle } =
		await import('../../src/js/utilities/menuToggle.js');
	const { button } = makeDom();
	button.setAttribute('aria-controls', 'missing');

	initMenuToggle(button);
	assert.equal(button.hidden, true);
});
