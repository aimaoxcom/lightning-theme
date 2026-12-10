# Lightning 闪电 · 更新日志

## 2.2.7 — 2026-12-10

- **后台改用 Z-Blog 原生横向标签页**：`div.content-box > ul.content-box-tabs > li > a.default-tab.current[href=#tab-key]` +
  `div.content-box-content > div.tab-content.default-tab#tab-key`，删掉自建的左侧竖排 `.np-side / .np-tab / .np-pane`
  与配套 `showTab()`；14 个页签一页一个 `div.tab-content#tab-[模块名]`，首个页签带 `current default-tab`，
  锚点统一 `#tab-[模块名]` 前缀，切页只切 `a.current` / `div.current`
- **样式 / 脚本彻底静态化**：`main-tab/style.php` → `style/admin.css`（纯 CSS，16KB），
  `main-tab/foot-js.php` → `script/admin.js`（纯 JS），后台页面正常 `<link>` / `<script>` 引入；
  原先散在 PHP 里的运行时数据收成模板里的一段 `window.NP_CFG = {...}`，JS 只读这个对象
- **页签拆分按官方《可拆分配置表单开发指导》落地**：`main.php` 只做「取配置 → 跑保存 / AJAX → 组装数据 →
  `admin_header` / `admin_top` → 按页签 `include __DIR__ . '/main-tab/[baz].php'`」；`main-tab/` 放在主题根目录，
  一页签一文件（14 个），文件里 HTML 全部写在 `<?php ?>` 代码块之外，不 echo 拼字符串；
  字段行统一走 `main-tab/row.php`，块（分组 / 进阶折叠）走 `main-tab/blocks.php`，每个片段带防直访守卫
- **零散 `echo` / `.` / `.=` 与单行 heredoc 清零**：后台输出侧不再有逐段拼接的 HTML 片段，
  原先 15 个单行 heredoc 与 19 处 `echo` 全部由「代码块外 HTML + include」承担
- **目录归位**：`main-tab/tabs.php` → `functions/settings-fields.php`，`main-tab/save.php` →
  `functions/settings-save.php`，`main-tab/ajax.php` → `functions/settings-ajax.php`，
  `main-tab/rows.php` 的行数据逻辑并入 `functions/settings.php`；根目录与 `main-tab/` 不再留纯 PHP 片段
- 后台搜索框、子页签（SEO 的 6 个分类）、进阶折叠、图片预览、缓存统计、站点地图生成等行为保持不变
- 版本 2.2.6 → 2.2.7，配置键无变化，升级不需要迁移
- 代码格式按 php-cs-fixer（@PSR12）与 ESLint 修正：`switch` 分支换行、函数左括号独立成行、`<?php` 后空行、
  `admin.js` 缩进与空 `catch` 补注释；`eslint.config.mjs` 补 `ActiveLeftMenu` 全局声明。纯格式变化，无功能改动

## 2.2.6 — 2026-12-10

- **修 `lightning_text_excerpt()` 正则报错**：`(?!/\1)` 里未转义的 `/` 被当成定界符，PCRE 提前截断报
  `Unknown modifier '\'`，打开带 `<script>/<style>` 的正文时会把 WARNING 升成错误页；已改为 `(?!\/\1)`

- **补齐拆分**：`like.php` 从主题根目录移入 `functions/like.php`，根目录只剩 `include.php` / `main.php` / `function.php`
  三个入口，符合 #140 拆分细则；文末点赞接口地址同步改为 `zb_users/theme/Lightning/functions/like.php`，
  引导改为 `dirname(__DIR__, 4)`，升到新目录后仍能定位站点根
- **防直访**：`function.php`、`functions/` 下全部文件、`main-tab/` 下四个纯 PHP 片段补 `defined('ZBP_PATH')` 守卫，
  直接访问不再输出任何内容
- **去掉 base64 上传**：后台图片上传改用标准 multipart（`act=upload`，`$_FILES` + `move_uploaded_file`），
  删除原 `upload64` 分支里的 `base64_decode` 与 `file_put_contents` 落盘，审核口径中的危险函数清零；
  上传、替换、删除均在本地环境实测通过
- **`theme.xml`**：删除 `advanced` 下的 `dependency` / `rewritefunctions` / `existsfunctions` / `conflict` 四个空节点
- 内联 `style` 复核：剩余 13 处均为动态值（PHP 输出、模板占位、CSS 变量），按口径判为可接受，未改
- 版本 2.2.5 → 2.2.6，功能与配置键无变化，升级不需要迁移
- 演示站：<https://lightning.aimaox.com/>（版本与本地环境一致，可直接点开核验前台与后台设置页）

## 2.2.5 — 2026-12-10

- 修复 2.2.4 拆分后「主题内图片路径判定」失效的问题：`lightning_webp_swap()` 原先用 `dirname(__FILE__)`
  定位主题目录，拆到 `functions/` 后基准目录变成 `functions/`，导致老配置里存的 `img/slider-1.jpg`
  找不到同名 `.webp`，轮播图与后台自定义图在升级站上显示为空白
- 现在主题根目录以 `LIGHTNING_PATH` 常量统一提供（在 `function.php` 里定义），路径判定恢复正常；
  2.2.4 之前的站点升级后无需手动改配置，旧的 `.jpg` 路径会自动落到同名 `.webp`
- `theme.xml` 作者统一为 Aimaox

## 2.2.4 — 2026-12-10

- 按 Z-BlogPHP 开发规范拆分文件结构：`include.php` 只留路径守卫、插件注册与卸载回调，
  函数统一经 `function.php` 引入 `functions/` 下的十个职责文件；`main.php` 只留引导段与三个辅助函数，
  页签定义、回显数据、AJAX 接口、表单保存、页面样式、页面主体、页内脚本分别落在 `main-tab/` 下
- 后台样式与页内脚本不再整段写在 `main.php` 里，改为片段文件引入；仍含少量随配置变化的 PHP 插值，
  故未拆成纯 CSS / JS 文件（拆成静态文件会丢掉这些变量）
- 复核 build / display 分流：仅友情链接为「纯由后台配置决定、不含域名、不随页面变化」的固定内容，
  继续在模板重建时注入；页脚链接（含站点域名，换域名后需重建才正确）、页脚 LOGO、favicon（按页面取值）、
  介绍区与固定页正文均保留运行期注入，实现口径写在 `functions/template.php` 注释里
- 本次为结构整改，前台样式、后台设置项与配置键、既有数据均不变，升级不需要迁移

## 2.2.3 — 2026-12-08

- robots.txt 是否输出改为跟随系统「允许搜索引擎收录」开关
- 版本号常量与 theme.xml 保持一致，后台不再手改
- 新增 host 一致性提示：站点域名与主题演示域名不一致时给一次提示

## 2.2.0 — 2026-12-08

- 新增声明框、文章分享、代码复制、长文折叠
- 后台增加「栏目区块」逐条配置：分类 ID + 自定义标题 + 排序
- 固定内容改为 build 缓存，首屏少查一次库

## 2.1.1 — 2026-12-06

- 修应用中心审核提出的十条（HTML 拼接改模板与 nowdoc、函数前缀、内联样式收编、var 整改）

## 2.0.5 — 2026-12-04

- 六组后台页签，逐项带说明
- 轮播、榜单、标签云、友链、页脚链接均在后台配置
- 主题作者统一为 Aimaox
