<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g"><h3>概览</h3><div class="np-c">
  <p class="np-il-aca529">当前主题：<b>闪电 Lightning v<?php echo lightning_h($np['version']); ?></b>，启用中。上方标签按「概览 / 基础设置 / 首页头图 / 首页板块 / 列表与卡片 / 文章页 / 互动内容 / 优化与推广 / 工具」排列，每组就是一个页面上能看到的区域；改完点底部「保存设置」。</p>
  <div class="np-setup" id="npSetup">
    <div class="np-setup-h"><b>第一次用？先把这三件事做掉</b><button type="button" class="np-setup-x" id="npSetupClose">不再显示</button></div>
    <div class="np-setup-steps">
      <button type="button" class="np-step" data-tab="basic"><i>1</i><b>换掉默认 LOGO</b><span>上传透明底 PNG，或只改品牌文字</span></button>
      <button type="button" class="np-step" data-tab="home"><i>2</i><b>选首页显示哪些栏目</b><span>下拉添加，顺序就是前台从上到下</span></button>
      <button type="button" class="np-step" data-tab="seo"><i>3</i><b>填首页标题和描述</b><span>搜索结果里显示的那两行字</span></button>
    </div>
  </div>
  <table class="np-table">
    <tr><th class="np-il-957822">标签</th><th>包含</th></tr>
    <tr><td>概览</td><td>这一页：版本、快速上手、分组说明、运行环境建议</td></tr>
    <tr><td>基础设置</td><td>LOGO、搜索框、登录注册、夜间模式、悬浮按钮、页脚全部、统计代码</td></tr>
    <tr><td>首页头图</td><td>幻灯、小图文、热点推荐</td></tr>
    <tr><td>首页板块</td><td>栏目区块、栏目大卡、精选区、今日速览、介绍条、最新更新、排行</td></tr>
    <tr><td>列表与卡片</td><td>卡片上显示哪些信息、缩略图、日期块、每页篇数、页码数、视图切换</td></tr>
    <tr><td>文章页</td><td>封面与标题信息 · 正文排版 · 正文图片 · 文末（上下篇、相关、评论）· 右侧栏</td></tr>
    <tr><td>互动内容</td><td>标签云 · 留言本（含留言与评论的验证方式）· 友情链接</td></tr>
    <tr><td>SEO / 广告位</td><td>按页面分栏设置标题描述关键词 · 六个位置的广告代码</td></tr>
    <tr><td>站点地图 / 缓存</td><td>生成 sitemap、搜索引擎验证与提交 · 缓存清理</td></tr>
  </table>
  <p class="np-verline np-il-002535">版本：v<?php echo lightning_h($np['version']); ?> · 更新时间见 theme.xml</p>

  <h3 class="np-il-b89a77">运行环境建议</h3>
  <p class="np-il-2c0bd1">下列几项是主题正常显示与速度的前提，装好站点后建议逐项核对一遍；多数是服务器 / 面板设置，不归主题管。</p>
  <table class="np-table">
    <tr><th class="np-il-729192">项目</th><th class="np-il-291674">建议</th><th>说明</th></tr>
    <tr><td>PHP 版本</td><td>≥ 7.2，推荐 7.4 / 8.0 / 8.1</td><td>低于 7.2 无法运行；PHP 8 已测试通过。内存建议 128M 以上</td></tr>
    <tr><td>页面压缩</td><td>Nginx <code>gzip on;</code><br><code>gzip_types text/css application/javascript application/json image/svg+xml;</code></td><td>HTML 默认就压缩。开启后首页 HTML 实测从 57KB 降到 14KB（省 75%），CSS 同样受益。宝塔面板在「网站 → 设置 → 配置文件」里加</td></tr>
    <tr><td>伪静态</td><td>走 Z-Blog 规则：<code>if (!-f $request_filename){ rewrite (.*) /index.php; }</code></td><td>不配则文章、分类等地址 404。宝塔选「zblog」伪静态即可</td></tr>
    <tr><td>404 页面</td><td>注释掉 <code>error_page 404 /404.html;</code></td><td>不注释的话，主题的 404 页会被服务器默认页替换掉。Apache 无需设置</td></tr>
    <tr><td>目录权限</td><td>运行用户（www / apache）可写：<code>zb_users/cache</code>、<code>zb_users/data</code>、<code>zb_users/theme</code>、<code>zb_users/upload</code></td><td>缓存、缩略图、图片上传、后台保存设置都依赖这几个目录</td></tr>
    <tr><td>图片格式</td><td>内置配图已用 WebP（11 张合计 526KB，原 JPEG 1.54MB）</td><td>Chrome / Edge / Firefox / Safari 14+ 均支持；如挂 CDN，建议开自动 WebP / AVIF 转换。老版本浏览器会看不到内置配图，但不影响文字与功能</td></tr>
  </table>
</div></div>
