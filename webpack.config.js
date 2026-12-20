// Import the original config from the @wordpress/scripts package.
const defaultConfig = require('@wordpress/scripts/config/webpack.config');

// With `--experimental-modules`, @wordpress/scripts exports an array:
// [ scriptConfig, moduleConfig ]. The module config builds `viewScriptModule`
// entries (e.g. the Priority Nav Menu block's view.js) and must be left as-is.
const [scriptConfig, ...otherConfigs] = Array.isArray(defaultConfig)
	? defaultConfig
	: [defaultConfig];

module.exports = [
	{
		...scriptConfig,
		entry: {
			// Blocks discovered through their block.json files.
			...scriptConfig.entry(),
			// Classic script entries for the core/navigation variation.
			'priority-plus-navigation': './src/priority-plus-navigation.js',
			'priority-plus-nav-editor': './src/priority-plus-nav-editor.js',
		},
		output: {
			...scriptConfig.output,
		},
	},
	...otherConfigs,
];
