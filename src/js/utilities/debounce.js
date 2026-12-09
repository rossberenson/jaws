/**
 * Debounce a function.
 *
 * @param {(...args: unknown[]) => void} func    Function to debounce.
 * @param {number}                       [delay] Delay in milliseconds. Default 100.
 * @return {(...args: unknown[]) => void} Debounced function.
 */
const debounce = (func, delay = 100) => {
	let timer;

	return function (...args) {
		clearTimeout(timer);
		timer = setTimeout(() => func.apply(this, args), delay);
	};
};

export default debounce;
