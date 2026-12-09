/**
 * Add a "ready" class to <body> once the DOM is ready.
 */
function windowReady() {
	document.body.classList.add('ready');
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', windowReady);
} else {
	windowReady();
}
