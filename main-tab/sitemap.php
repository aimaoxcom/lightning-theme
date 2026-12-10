<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g">
  <h3>站点地图生成</h3>
  <div class="np-desc">选择范围后点生成，站点根目录只保留这一套：全站不分片，一份 sitemap.xml 装下全部文章（超过 sitemap 协议上限 50000 条才分片）；最近 1/7/30 天每份最多 2000 条，超出才分片并生成 sitemap.xml 总索引。上一次生成的其它范围文件会被清掉。</div>
  <div class="np-c">
    <div class="np-r"><div class="np-l">生成范围</div><div class="np-f">
      <select class="np-in" id="npSmSpan" name="np_sm_span">
        <option value="day"<?php if ($np['sm_span'] == "day") { ?> selected<?php } ?>>最近 1 天</option>
        <option value="week"<?php if ($np['sm_span'] == "week") { ?> selected<?php } ?>>最近 7 天</option>
        <option value="month"<?php if ($np['sm_span'] == "month") { ?> selected<?php } ?>>最近 30 天</option>
        <option value="all"<?php if ($np['sm_span'] == "all") { ?> selected<?php } ?>>全站全部生成</option>
      </select>
      <div class="np-help">建议日常生成「最近 1 天」，每周一次「最近 7 天」，内容多时定期跑「全站全部生成」</div>
    </div></div>
    <div class="np-r"><div class="np-l">站点地址</div><div class="np-f">
      <input class="np-in" type="text" name="np_site_host" value="<?php echo lightning_h($np['site_host']); ?>" placeholder="https://your-domain.com/">
      <div class="np-help">生成 sitemap 与后台预览用的完整地址，第一次保存会自动填好；换域名后记得改这里</div>
    </div></div>
    <div class="np-r"><div class="np-l">生成</div><div class="np-f">
      <button type="button" class="np-btn solid" id="npBuildSitemap">生成站点地图</button>
      <span class="np-help" id="npSmStatus">一份就是 sitemap.xml，超出上限才分片；生成结果见下方。</span>
    </div></div>
    <div class="np-il-d43169" id="npSmResult"></div>
    <div class="np-r np-il-5371db"><div class="np-l">当前地址</div><div class="np-f">
      <div class="np-help np-il-53896a" id="npSmLinks">
<?php if ($np['sitemap_links']['entry'] != "") { ?>
        <div><b>入口</b> <a href="<?php echo $np['sitemap_links']['entry']; ?>" target="_blank" rel="noopener"><?php echo lightning_h($np['sitemap_links']['entry']); ?></a> <button type="button" class="np-copy" data-copy="<?php echo $np['sitemap_links']['entry']; ?>">复制</button></div>
<?php } ?>
<?php if ($np['sitemap_links']['has']) { ?>
<?php foreach ($np['sitemap_links']['list'] as $u) { ?>
        <div><a href="<?php echo $u; ?>" target="_blank" rel="noopener"><?php echo lightning_h($u); ?></a> <button type="button" class="np-copy" data-copy="<?php echo $u; ?>">复制</button></div>
<?php } ?>
<?php } else { ?>
        <div class="np-note">还没有生成过站点地图</div>
<?php } ?>
      </div>
      <div class="np-help">每次生成只保留当前这一套：全站或没超过 2000 条的 1/7/30 天，只有一份 /sitemap.xml；超过上限才出现 sitemap-all-2.xml 之类的分片，并自动建索引。</div>
    </div></div>
  </div>
</div>

<div class="np-g">
  <h3>搜索引擎验证码</h3>
  <div class="np-desc">在这里填各平台给的验证值，主题会自动输出到前台 &lt;head&gt; 的验证 meta 标签。五家流程几乎一样：先在平台里添加站点 → 选「HTML 标签 / Meta 标记」验证 → 复制 content 值 → 粘到下面这里 → 保存设置 → 回平台点「验证」。验证通过后，再去下面的「提交到搜索引擎」提交 sitemap。</div>
  <div class="np-c">
    <div class="np-help np-il-a1e601">三条通用注意：① 只复制 content 后面引号里的那一串值，不要把整行 &lt;meta&gt; 标签一起粘进来；② 保存设置后必须回平台手动点一次「验证」，它不会自动通过；③ 验证要求站点能从公网访问——内网 IP、localhost、还没绑域名的新站都验不过，要等域名解析生效、外网能打开页面之后再验。</div>
<?php foreach ($np['opts']['verify'] as $vf) { ?>
    <div class="np-r"><div class="np-l"><?php echo lightning_h($vf['label']); ?></div><div class="np-f">
      <input class="np-in" type="text" name="<?php echo $vf['name']; ?>" value="<?php echo lightning_h($vf['value']); ?>">
      <div class="np-help"><?php echo lightning_h($vf['help']); ?></div>
    </div></div>
<?php } ?>
  </div>
</div>

<div class="np-g">
  <h3>提交到搜索引擎</h3>
  <div class="np-desc">把 sitemap 地址提交到各站长平台；百度还支持主动推送，可在下方复制待推送链接。</div>
  <div class="np-c">
    <table class="np-table">
      <tr><th class="np-il-66ee75">平台</th><th>入口</th><th class="np-il-3447b2">用途</th></tr>
<?php foreach ($np['opts']['submit'] as $s) { ?>
      <tr><td><?php echo lightning_h($s['n']); ?></td><td><a href="<?php echo $s['u']; ?>" target="_blank" rel="noopener"><?php echo lightning_h($s['u']); ?></a></td><td><?php echo lightning_h($s['d']); ?></td></tr>
<?php } ?>
    </table>
    <div class="np-r"><div class="np-l">百度推送 token</div><div class="np-f">
      <input class="np-in" type="text" name="np_baidu_token" value="<?php echo lightning_h($np['baidu_token']); ?>" placeholder="百度搜索资源平台 → 普通收录 → API 提交里的 token">
      <div class="np-help">获取路径：百度搜索资源平台 → 左侧「普通收录」→ 选「API 提交」→ 复制里面那串 token（形如 32 位字母数字）。填好后不用先保存，下面推送按钮会直接用输入框里的值去请求，省一步。</div>
    </div></div>
    <div class="np-r"><div class="np-l">主动推送</div><div class="np-f">
      <div class="rowline np-il-b1732b">
        <button type="button" class="np-btn solid" id="npPushRun">按今日配额推送</button>
        <span class="np-help np-il-1386d5" id="npPushLog"></span>
      </div>
      <div class="np-help">点一下，主题先问百度今天还剩多少条配额，再按剩余数量挑最新发布的文章推过去，推完直接告诉你成功几条、还剩几条。新站配额通常一天只有 10 条上下，推完就等明天；同一批文章重复推百度会直接忽略，白占配额。</div>
    </div></div>
    <div class="np-r"><div class="np-l">链接清单（手动提交用）</div><div class="np-f">
      <div class="rowline np-il-36eedc">
        <button type="button" class="np-btn ghost" id="npGetPush">生成最近 500 条链接</button>
        <button type="button" class="np-btn ghost" data-copy-target="npPushBox">复制全部</button>
      </div>
      <textarea class="np-il-d43169" id="npPushBox" rows="6" placeholder="点上方按钮生成，每行一条 URL" readonly></textarea>
      <div class="np-help">给不想用接口、想手动提交的人准备的：生成后复制走，粘到百度「普通收录 → 手动提交」或其他站长平台。</div>
    </div></div>
  </div>
</div>
