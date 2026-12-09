/**
 * Whether the user allows motion (no "reduce motion" preference).
 *
 * Usage: if ( isMotionOk() ) { runAnimation(); }
 *
 * @return {boolean} True when animations may run.
 */
const isMotionOk = () =>
	window.matchMedia('(prefers-reduced-motion: no-preference)').matches;

export default isMotionOk;
