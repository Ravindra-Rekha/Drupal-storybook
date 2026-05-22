module.exports = {
  stories: ["../web/themes/custom/**/*.stories.@(js|mdx)"],

  framework: {
    name: "@storybook/html-webpack5",
    options: {}
  },

  webpackFinal: async (config) => {

    config.module.rules.push({
      test: /\.twig$/,
      use: [
        {
          loader: "twig-loader"
        }
      ]
    });

    return config;
  }
};