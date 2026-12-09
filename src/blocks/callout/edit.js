/**
 * Editor UI for the Callout block.
 */
import { __ } from '@wordpress/i18n';
import { useBlockProps, useInnerBlocksProps } from '@wordpress/block-editor';

const TEMPLATE = [
	[
		'core/paragraph',
		{ placeholder: __('Write the callout message…', 'jaws') },
	],
];

const ALLOWED_BLOCKS = [
	'core/heading',
	'core/paragraph',
	'core/list',
	'core/buttons',
];

/**
 * @return {Element} Block editor markup.
 */
export default function Edit() {
	const blockProps = useBlockProps({ className: 'jaws-callout' });
	const innerBlocksProps = useInnerBlocksProps(blockProps, {
		template: TEMPLATE,
		allowedBlocks: ALLOWED_BLOCKS,
	});

	return <div {...innerBlocksProps} />;
}
