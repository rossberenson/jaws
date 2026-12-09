/**
 * Wire a disclosure button to the element named by its aria-controls.
 *
 * - Toggles aria-expanded and an `is-open` class on the controlled element.
 * - Escape closes the menu and returns focus to the button.
 *
 * @param {HTMLButtonElement} button Toggle button with aria-controls.
 */
export function initMenuToggle(button) {
	const target = button.ownerDocument.getElementById(
		button.getAttribute('aria-controls')
	);

	if (!target) {
		return;
	}

	const setOpen = (open) => {
		button.setAttribute('aria-expanded', String(open));
		target.classList.toggle('is-open', open);
	};

	button.hidden = false;
	setOpen(false);

	button.addEventListener('click', () => {
		setOpen(button.getAttribute('aria-expanded') !== 'true');
	});

	button.ownerDocument.addEventListener('keydown', (event) => {
		if (
			event.key === 'Escape' &&
			button.getAttribute('aria-expanded') === 'true'
		) {
			setOpen(false);
			button.focus();
		}
	});
}
