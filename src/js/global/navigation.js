/**
 * Primary navigation disclosure.
 *
 * Without JavaScript the menu is always visible. With JavaScript the toggle
 * button is revealed and controls the menu on small screens.
 */
import { initMenuToggle } from '../utilities/menuToggle';

const toggle = document.querySelector('.site-navigation .menu-toggle');

if (toggle) {
	initMenuToggle(toggle);
}
