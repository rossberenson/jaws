/**
 * Render an icon from the theme's SVG sprite (build/images/icons/sprite.svg).
 *
 * Icons are decorative by default. Pass `title` to expose the icon to
 * assistive technology with an accessible name.
 *
 * @param {Object} props          Component props.
 * @param {string} props.name     Icon name (the SVG filename without extension).
 * @param {string} [props.title]  Accessible name. Omit for decorative icons.
 * @param {number} [props.width]  Width.
 * @param {number} [props.height] Height.
 * @return {Element} SVG element.
 */
export function Icon({ name, title, width, height, ...rest }) {
	const a11yProps = title
		? { role: 'img', 'aria-label': title }
		: { 'aria-hidden': 'true', focusable: 'false' };

	return (
		<svg
			{...rest}
			{...a11yProps}
			className={`icon icon-${name}`}
			width={width}
			height={height}
		>
			{title && <title>{title}</title>}
			<use href={`#${name}`} />
		</svg>
	);
}
