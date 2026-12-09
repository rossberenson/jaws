/**
 * ACF blocks are registered in PHP (block.json + ACF). This entry only exists so
 * webpack compiles the block's styles:
 * - style.scss  -> style-index.css (front end and editor)
 * - editor.scss -> index.css (editor only)
 */
import './style.scss';
import './editor.scss';
