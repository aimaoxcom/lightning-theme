<?php

/**
 * 本地 PHP-CS-Fixer 配置（zbp-app-lint 的 caller config）
 *
 * 取舍说明：
 * 官方内置配置启用 @PSR12 + @PhpCsFixer 全量规则，其中 yoda_style、
 * array_syntax、explicit_indirect_variable、phpdoc_add_missing_param_annotation
 * 等会改写本主题数千行 PHP（语义等价但改动面过大，且 yoda 风格对中文团队可读性差）。
 * 本文件改用行业公认的 @PSR12 作为基线，保留真正有价值的基础规范。
 */

declare(strict_types=1);

use PhpCsFixer\Config;
use PhpCsFixer\Finder;

$target = getenv('ZBP_LINT_PATH');

if (false === $target || '' === $target) {
    $target = getcwd();
}

$finder = (new Finder())
    ->in($target)
    ->exclude([
        'vendor',
        'node_modules',
        '.history',
    ]);

return (new Config())
    ->setRiskyAllowed(true)
    ->setRules([
        '@PSR12' => true,
        'no_trailing_whitespace' => true,
        'single_blank_line_at_eof' => true,
        'indentation_type' => true,

        // 主题文件多为 PHP 与 HTML 混排，braces 会把页内单行控制结构
        // 拆成多行且缩进与周边 HTML 错位，故关闭。
        'braces' => false,
    ])
    ->setFinder($finder);
