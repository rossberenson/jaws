/**
 * Site JS
 */
import './global';
import './template-tags';
import './blocks';

// Load components/**/script.js automatically.
const importAll = (context) => context.keys().forEach(context);
importAll(require.context('../../components/', true, /\/script\.js$/));
