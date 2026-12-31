import js from '@eslint/js';
import eslintConfigPrettier from 'eslint-config-prettier';
import prettierPlugin from 'eslint-plugin-prettier';
import vuePlugin from 'eslint-plugin-vue';
import globals from 'globals';

export default [
  {
    ignores: ['public/**', 'bootstrap/**', 'vendor/**', 'storage/**'],
  },
  js.configs.recommended,
  ...vuePlugin.configs['flat/recommended'],
  eslintConfigPrettier,
  {
    files: ['resources/**/*.{js,vue}'],
    plugins: { prettier: prettierPlugin },
    languageOptions: {
      globals: { ...globals.browser },
    },
    rules: {
      'vue/camelcase': ['error'],
      'vue/require-v-for-key': ['error'],
      'vue/no-unused-properties': ['error'],
      'vue/no-v-html': 'off',
      'vue/multi-word-component-names': 'off',
      'prettier/prettier': ['error'],
      'vue/require-default-prop': 'off',
      'vue/singleline-html-element-content-newline': 0,
      'vue/component-name-in-template-casing': ['error'],
      'vue/attribute-hyphenation': 'off',
      'vue/no-multi-spaces': ['error'],
    },
  },
];
