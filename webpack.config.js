const defaultConfig = require('@wordpress/scripts/config/webpack.config');
const path = require('path');

module.exports = {
    ...defaultConfig,
    entry: {
        'challenge-data/build/index': path.resolve(__dirname, 'blocks/challenge-data/src/index.jsx'),
        'challenge-data/build/frontend': path.resolve(__dirname, 'blocks/challenge-data/src/frontend.jsx'),
    },
    output: {
        filename: '[name].js',
        path: path.resolve(__dirname, 'blocks'),
        clean: false, // Disable automatic cleaning to preserve JSX source files
    },
    plugins: defaultConfig.plugins.filter(
        plugin => plugin.constructor.name !== 'CleanWebpackPlugin'
    ),
};
