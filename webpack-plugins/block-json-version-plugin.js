/**
 * Adds a deterministic "version" to every built blocks/<name>/block.json.
 *
 * WordPress uses block.json "version" for the ?ver= of block stylesheets
 * registered with `file:` paths. The version is a short hash of the block's
 * other built files, so it only changes when the block's output changes.
 * A "version" set in the source block.json is kept as-is.
 */
const crypto = require('crypto');
const path = require('path');

const PLUGIN_NAME = 'BlockJsonVersionPlugin';

/**
 * Compute a version hash from a block's built files.
 *
 * @param {Array<{name: string, source: string|Buffer}>} files Built files in the block directory (excluding block.json).
 * @return {string} 12 character hex hash.
 */
function computeBlockVersion(files) {
	const hash = crypto.createHash('sha256');

	[...files]
		.sort((a, b) => a.name.localeCompare(b.name))
		.forEach(({ name, source }) => {
			hash.update(name);
			hash.update('\0');
			hash.update(source);
			hash.update('\0');
		});

	return hash.digest('hex').slice(0, 12);
}

/**
 * Add a version to block.json content when it has none.
 *
 * @param {string} json    block.json content.
 * @param {string} version Version to add.
 * @return {string} Updated JSON (tab indented, trailing newline).
 */
function addVersionToBlockJson(json, version) {
	const data = JSON.parse(json);

	if (!data.version) {
		data.version = version;
	}

	return JSON.stringify(data, null, '\t') + '\n';
}

class BlockJsonVersionPlugin {
	apply(compiler) {
		const { Compilation, sources } = compiler.webpack;

		compiler.hooks.thisCompilation.tap(PLUGIN_NAME, (compilation) => {
			compilation.hooks.processAssets.tap(
				{
					name: PLUGIN_NAME,
					// After minification, so the hash reflects the final files.
					stage: Compilation.PROCESS_ASSETS_STAGE_OPTIMIZE_TRANSFER,
				},
				(assets) => {
					const names = Object.keys(assets);
					const blockJsonFiles = names.filter((name) =>
						/^blocks\/.+\/block\.json$/.test(name)
					);

					blockJsonFiles.forEach((blockJsonName) => {
						const dir = path.posix.dirname(blockJsonName) + '/';
						const files = names
							.filter(
								(name) =>
									name.startsWith(dir) &&
									name !== blockJsonName &&
									!name.endsWith('.map')
							)
							.map((name) => ({
								name: name.slice(dir.length),
								source: compilation
									.getAsset(name)
									.source.source(),
							}));

						const updated = addVersionToBlockJson(
							compilation
								.getAsset(blockJsonName)
								.source.source()
								.toString(),
							computeBlockVersion(files)
						);

						compilation.updateAsset(
							blockJsonName,
							new sources.RawSource(updated)
						);
					});
				}
			);
		});
	}
}

module.exports = BlockJsonVersionPlugin;
module.exports.computeBlockVersion = computeBlockVersion;
module.exports.addVersionToBlockJson = addVersionToBlockJson;
