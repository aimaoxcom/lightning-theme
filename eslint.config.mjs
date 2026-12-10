/**
 * 本地 ESLint 配置（zbp-app-lint 的 caller config）
 *
 * 与官方内置配置（config/eslint.config.mjs）相比只改一项：
 * quotes 允许单引号 —— 本主题既有代码统一用单引号包裹 HTML 片段，
 * 若改双引号会使大量字符串内的 HTML 属性被迫转义，反而降低可读性。
 * 其余规则（indent / semi / no-undef / no-empty 等）与官方保持一致。
 *
 * 说明：@eslint/js 与 globals 由 zbp-app-lint 在运行时安装，
 * 因此这里优先按常规解析，失败时回退到 Action 目录的 node_modules。
 */
import { createRequire } from 'node:module';

const require = createRequire(import.meta.url);
const actionPath = process.env.GITHUB_ACTION_PATH || '';

function loadModule(name) {
    try {
        return require(name);
    } catch (err) {
        if (actionPath) {
            return require(`${actionPath}/node_modules/${name}`);
        }
        throw err;
    }
}

const globals = loadModule('globals');
const pluginJs = loadModule('@eslint/js');

export default [
    {
        ignores: [
            '**/node_modules/**',
            '**/vendor/**',
            '**/.history/**',
            '**/dist/**',
            'eslint.config.mjs',
        ],
    },
    {
        languageOptions: {
            globals: {
                ...globals.browser,
                'ActiveLeftMenu': 'readonly',
                '$': 'readonly',
                'ajaxurl': 'readonly',
                'bloghost': 'readonly',
                'ClipboardJS': 'readonly',
                'editor_api': 'readonly',
                'GetCookie': 'readonly',
                'jQuery': 'readonly',
                'module': 'readonly',
                'SetCookie': 'readonly',
                'zbp': 'readonly',
            },
        },
    },
    pluginJs.configs.recommended,
    {
        rules: {
            'indent': ['error', 2, { 'SwitchCase': 1 }],
            'linebreak-style': ['error', 'unix'],
            'quotes': ['error', 'single'],
            'semi': ['error', 'always'],
            'spaced-comment': ['error', 'always', { 'line': { 'markers': ['!', '#', '/'] } }],
            'no-useless-escape': 0,
            'comma-dangle': [1, 'always-multiline'],
            'arrow-parens': [1, 'as-needed', { 'requireForBlockBody': true }],
            'no-unused-vars': [1, { 'args': 'none', 'caughtErrors': 'none' }],
            'space-before-function-paren': [1, { 'anonymous': 'never', 'asyncArrow': 'always', 'named': 'never' }],
            'no-irregular-whitespace': [2, { 'skipStrings': true, 'skipRegExps': true }],
        },
    },
];
