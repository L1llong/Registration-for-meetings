const { merge } = require('webpack-merge');
const { EsbuildPlugin } = require('esbuild-loader');
const baseConfig = require('./webpack.config.base');

const a = merge(baseConfig, {
    mode: 'production',
    optimization: {
        minimizer: [
            new EsbuildPlugin({
                css: true,
            }),
        ],
    },
});
console.log(a);
module.exports = a;
