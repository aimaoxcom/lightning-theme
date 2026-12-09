<div class="np-brandbar">
  <span class="np-bl"><svg viewBox="0 0 24 24"><path d="M13.2 2 4.8 13.2h5.1L9.6 22l9-12h-5.4L13.2 2z"/></svg></span>
  <span class="np-bn">闪电 Lightning</span>
  <span class="np-bv">v<?php echo lightning_h($version); ?></span>
  <span class="np-bd">主题设置 · 前台内容与此处同步</span>
</div>
<div class="np-shell">
  <aside class="np-side">
    <div class="np-search"><i></i><input type="search" id="npSetSearch" placeholder="搜索设置，如 备案 / 幻灯 / 摘要" autocomplete="off"></div>
    <div class="np-help np-il-35ff70" id="npSearchEmpty">没有匹配的设置项，换个词试试。</div>
    <nav>
<?php foreach ($tab_groups as $np_gname => $np_gkeys) { ?>
      <div class="np-ng"><div class="np-ng-t"><?php echo lightning_h($np_gname); ?></div>
<?php foreach ($np_gkeys as $np_gtk) { ?>
        <button type="button" class="np-tab<?php echo $np_gtk === 'overview' ? ' is-on' : ''; ?>" data-tab="<?php echo $np_gtk; ?>"><span><?php echo lightning_h($tab_names[$np_gtk]); ?></span><span class="np-tb-n" hidden></span></button>
<?php } ?>
      </div>
<?php } ?>
    </nav>
  </aside>
  <div class="np-main">
<form class="np-set" id="npForm" method="post" action="" enctype="multipart/form-data">
<input type="hidden" name="csrfToken" value="<?php echo lightning_h($zbp->GetCSRFToken()); ?>">
<input type="hidden" name="np_save" value="1">
<?php if ($msg !== '') { echo lightning_mold($np_t_msg_ok, array('msg' => lightning_h($msg))); } ?>

<div class="np-pane is-on" data-pane="overview">
  <div class="np-g"><h3>概览</h3><div class="np-c">
    <p class="np-il-aca529">当前主题：<b>闪电 Lightning v<?php echo lightning_h($version); ?></b>，启用中。左边按「首页 / 列表与卡片 / 文章页 / 互动内容 / 优化与推广 / 工具」分成几组，每组就是一个页面上能看到的区域，点进去后同一件事的设置都框在一个彩色框里；一时找不到就用上面的搜索框，改完点底部「保存设置」。</p>
    <div class="np-setup" id="npSetup">
      <div class="np-setup-h"><b>第一次用？先把这三件事做掉</b><button type="button" class="np-setup-x" id="npSetupClose">不再显示</button></div>
      <div class="np-setup-steps">
        <button type="button" class="np-step" data-tab="basic"><i>1</i><b>换掉默认 LOGO</b><span>上传透明底 PNG，或只改品牌文字</span></button>
        <button type="button" class="np-step" data-tab="home"><i>2</i><b>选首页显示哪些栏目</b><span>下拉添加，顺序就是前台从上到下</span></button>
        <button type="button" class="np-step" data-tab="seo"><i>3</i><b>填首页标题和描述</b><span>搜索结果里显示的那两行字</span></button>
      </div>
    </div>
    <table class="np-table">
      <tr><th class="np-il-957822">分组</th><th>包含</th></tr>
      <tr><td>开始</td><td>概览</td></tr>
      <tr><td>首页</td><td>基础设置（LOGO、搜索框、登录注册、夜间模式、悬浮按钮、页脚全部）· 首页头图（幻灯、小图文、热点推荐）· 首页板块（栏目区块、栏目大卡、精选区、今日速览、介绍条、最新更新、排行）</td></tr>
      <tr><td>列表与卡片</td><td>卡片显示（卡片上显示哪些信息、缩略图、日期块）· 栏目页设置（每页篇数、页码数、视图切换）</td></tr>
      <tr><td>文章页</td><td>封面与标题信息 · 正文排版 · 正文图片 · 文末（上下篇、相关、评论）· 右侧栏</td></tr>
      <tr><td>互动内容</td><td>标签云 · 留言本（含留言与评论的验证方式）· 友情链接</td></tr>
      <tr><td>优化与推广</td><td>SEO（进去后按「基础设置 / 栏目页 / 内容页 / 标签页 / 搜索页 / 归档页 / 关键词与分享」横向分栏）· 广告位（六个位置各一块）</td></tr>
      <tr><td>工具</td><td>站点地图 · 缓存与维护</td></tr>
    </table>
    <p class="np-verline np-il-002535">版本：v<?php echo lightning_h($version); ?> · 更新时间见 theme.xml</p>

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
</div>

<?php
$np_ad_demo = array(
    'ad_head'       => array('c' => '#ff6a00', 'bg' => '#fff1e8', 'h' => 90,  'name' => '顶部横幅 · 全站',            'size' => '1200×90'),
    'ad_hero'       => array('c' => '#1677ff', 'bg' => '#eaf2ff', 'h' => 90,  'name' => '首页头图下方 · 首页第1页',    'size' => '1168×90'),
    'ad_list'       => array('c' => '#00a870', 'bg' => '#e8f7f0', 'h' => 90,  'name' => '列表页插入 · 首页第2页起/栏目页', 'size' => '1168×90'),
    'ad_art_top'    => array('c' => '#722ed1', 'bg' => '#f3edff', 'h' => 250, 'name' => '文章顶部 · 文章页',            'size' => '800×250'),
    'ad_art_bottom' => array('c' => '#eb2f96', 'bg' => '#ffeaf5', 'h' => 250, 'name' => '文章底部 · 文章页',            'size' => '800×250'),
    'ad_foot'       => array('c' => '#d48806', 'bg' => '#fff8e6', 'h' => 90,  'name' => '页脚上方 · 全站',              'size' => '1200×90'),
);
$np_t_ad_demo = <<<'HTML'
<div class="np-il-87f40b"><span class="np-il-dbe070">{name} · {size}</span><span class="np-il-04b6ab">占位示例，可直接替换为真实广告代码</span></div>
HTML;
$np_ad_demo_code = array();
foreach ($np_ad_demo as $dk => $dm) {
    $np_ad_demo_code[$dk] = lightning_mold($np_t_ad_demo, array('name' => $dm['name'], 'size' => $dm['size']));
}
?>
<?php foreach ($tabs as $tk => $tab) { ?>
<div class="np-pane" data-pane="<?php echo $tk; ?>">
  <div class="np-g">
    <h3><?php echo lightning_h($tab['title']); ?></h3>
    <div class="np-desc"><?php echo lightning_h($tab['desc']); ?></div>
    <div class="np-c">
    <?php if ($tk === 'maint') {
        $np_cs = lightning_cache_stat(lightning_cache_dir('cover'));
        $np_ts = lightning_cache_stat(lightning_cache_dir('thumb'));
        $np_ps = lightning_cache_stat(lightning_cache_dir('compiled'));
        $np_hsize = function ($b) {
            $b = (float) $b;
            if ($b >= 1048576) {
                return round($b / 1048576, 1) . ' MB';
            }
            if ($b >= 1024) {
                return round($b / 1024, 1) . ' KB';
            }
            return (int) $b . ' B';
        };
    ?>
      <div class="np-r">
        <div class="np-l">缓存占用</div>
        <div class="np-f">
          <table class="np-table np-il-d03123">
            <tr><th class="np-il-957822">类型</th><th class="np-il-c78f49">文件数</th><th class="np-il-ee0435">占用</th><th>说明</th></tr>
            <tr><td>文章封面</td><td id="npCsCoverN"><?php echo (int) $np_cs['n']; ?></td><td id="npCsCoverS"><?php echo lightning_h($np_hsize($np_cs['size'])); ?></td><td>正文首图裁成的文章页大图</td></tr>
            <tr><td>卡片缩略图</td><td id="npCsThumbN"><?php echo (int) $np_ts['n']; ?></td><td id="npCsThumbS"><?php echo lightning_h($np_hsize($np_ts['size'])); ?></td><td>列表、首页、相关文章的小图</td></tr>
            <tr><td>模板编译缓存</td><td id="npCsTplN"><?php echo (int) $np_ps['n']; ?></td><td id="npCsTplS"><?php echo lightning_h($np_hsize($np_ps['size'])); ?></td><td>模板编译结果，改动模板后可清理；清空后会立即自动重建，所以数量不会归零</td></tr>
          </table>
          <div class="rowline np-il-0b3064">
            <button type="button" class="np-btn" data-np-cache="cover">清封面缓存</button>
            <button type="button" class="np-btn" data-np-cache="thumb">清缩略图缓存</button>
            <button type="button" class="np-btn" data-np-cache="compiled">清模板编译缓存</button>
            <button type="button" class="np-btn danger" data-np-cache="all">全部清理</button>
            <span class="np-help np-il-1386d5" id="npCacheLog"></span>
          </div>
          <div class="np-help">清理不影响原图与文章内容，删掉的文件下次访问按需重新生成。换图后前台仍是旧封面、或调了缩略图尺寸感觉没生效时，点「清封面缓存」或「清缩略图缓存」即可。模板编译缓存清掉后会立即自动重建，前台不会中断。</div>
        </div>
      </div>
    <?php } ?>
    <?php
    $np_adv = isset($tab['adv']) ? (array) $tab['adv'] : array();
    $np_adv_open = false;
    $np_adv_closed = false;
    $np_subs = isset($tab['sub']) ? (array) $tab['sub'] : array();
    $np_sub_cur = '';
    if ($np_subs) {
        $np_sub_items = '';
        $np_sub_i = 0;
        foreach ($np_subs as $sk => $sv) {
            $np_sub_items .= lightning_mold($np_t_sub_btn, array(
                'on'    => $np_sub_i === 0 ? ' is-on' : '',
                'key'   => lightning_h($sk),
                'title' => lightning_h($sv['title']),
                'dot'   => $sk === 'base' ? '' : '<i class="np-subdot"></i>',
            ));
            $np_sub_i++;
        }
        echo lightning_mold($np_t_subs_box, array('items' => $np_sub_items));
    }
    foreach ($tab['fields'] as $k => $f) {
        $t = $f['t'];
        if ($t === 'pages') {
            $np_tone = !empty($f['tone']) ? ' np-grp-' . preg_replace('/[^a-z]/', '', (string) $f['tone']) : '';
            $np_grp_help = !empty($f['help']) ? lightning_mold($np_t_grp_help, array('help' => lightning_h($f['help']))) : '';
            echo lightning_mold($np_t_grp_head, array('tone' => $np_tone, 'label' => lightning_h($f['label']), 'help' => $np_grp_help));
            ?>
          <ul class="np-pages-list">
            <?php foreach (lightning_footer_page_defs() as $np_nm => $np_al) { $np_pg = lightning_footer_find_page($np_al, $np_nm); ?>
            <li>
              <span class="np-pg-name"><?php echo lightning_h($np_nm); ?></span>
              <?php if ($np_pg) { ?>
                <span class="np-pg-ok">已生成</span>
                <a class="np-pg-link" href="<?php echo lightning_h($np_pg->Url); ?>" target="_blank" rel="noopener"><?php echo lightning_h($np_pg->Url); ?></a>
                <button type="button" class="np-copy" data-copy="<?php echo lightning_h($np_pg->Url); ?>">复制</button>
              <?php } else { ?>
                <span class="np-pg-no">未生成</span>
              <?php } ?>
            </li>
            <?php } ?>
          </ul>
          <div class="rowline np-il-3bb4f8">
            <button type="button" class="np-btn solid" id="npPageSeed">生成缺失页面</button>
            <span class="np-help np-il-1386d5" id="npPageSeedLog"></span>
          </div>
            <?php
            echo $np_t_div_end;
            continue;
        }
        if ($t === 'seed') {
            ?>
      <div class="np-r">
        <div class="np-l"><?php echo lightning_h($f['label']); ?></div>
        <div class="np-f">
          <div class="rowline np-il-72fafc">
            <button type="button" class="np-btn solid" data-np-seed>给空摘要的文章补一次</button>
            <span class="np-help np-il-1386d5" id="npSeedLog"></span>
          </div>
          <div class="np-help"><?php echo lightning_h($f['help']); ?></div>
        </div>
      </div>
            <?php
            continue;
        }
        // 分组框：把同一组开关框起来，和上面的字段区分开
        if ($t === 'group_begin') {
            $np_tone = !empty($f['tone']) ? ' np-grp-' . preg_replace('/[^a-z]/', '', (string) $f['tone']) : '';
            $np_grp_help = !empty($f['help']) ? lightning_mold($np_t_grp_help, array('help' => lightning_h($f['help']))) : '';
            echo lightning_mold($np_t_grp_head, array('tone' => $np_tone, 'label' => lightning_h($f['label']), 'help' => $np_grp_help));
            continue;
        }
        if ($t === 'group_end') {
            echo $np_t_div_end;
            continue;
        }
        $val = lightning_v($cfg, $def, $k);
        $np_sub_g = isset($f['g']) ? $f['g'] : '';
        if ($np_subs && $np_sub_g !== '' && $np_sub_g !== $np_sub_cur) {
            if ($np_sub_cur !== '') {
                echo $np_t_div_end;
            }
            $np_sv = isset($np_subs[$np_sub_g]) ? $np_subs[$np_sub_g] : array('title' => $np_sub_g, 'tip' => '');
            echo lightning_mold($np_t_subpane, array(
                'on'  => $np_sub_cur === '' ? ' is-on' : '',
                'sub' => lightning_h($np_sub_g),
            ));
            if ($np_sub_g !== 'base' && !empty($np_sv['tip'])) {
                echo lightning_mold($np_t_subtip, array('tip' => lightning_h($np_sv['tip'])));
            }
            $np_sub_cur = $np_sub_g;
        }
        $np_is_adv = in_array($k, $np_adv, true);
        if ($np_is_adv && !$np_adv_open) {
            echo lightning_mold($np_t_adv_open, array('n' => count($np_adv)));
            $np_adv_open = true;
        }
        if (!$np_is_adv && $np_adv_open && !$np_adv_closed) {
            echo $np_t_details_end;
            $np_adv_closed = true;
        }
        ?>
      <div class="np-r">
        <div class="np-l"><?php echo lightning_h($f['label']); ?></div>
        <div class="np-f">
        <?php if ($t === 'switch') { ?>
          <input type="hidden" name="np_<?php echo $k; ?>" value="0">
          <label class="np-sw"><input type="checkbox" name="np_<?php echo $k; ?>" value="1" data-np-cb="<?php echo $k; ?>"<?php echo $val === '1' ? ' checked' : ''; ?>> 开启</label>
        <?php } elseif ($t === 'select') { ?>
          <select class="np-in" name="np_<?php echo $k; ?>">
            <?php foreach ($f['options'] as $ov => $ol) { echo lightning_mold($np_t_option, array('v' => lightning_h($ov), 'sel' => $val === $ov ? ' selected' : '', 'label' => lightning_h($ol))); } ?>
          </select>
        <?php } elseif ($t === 'urls') { ?>
          <div class="np-il-6d5673" id="npSubRows">
            <input type="hidden" name="np_sub_has" value="1">
            <?php
            $cur_urls = preg_split('/\r\n|\r|\n/', (string) ($val === '' ? '' : $val));
            $np_sub_pairs = array();
            for ($si = 0; $si < 2; $si++) {
                $cu = isset($cur_urls[$si]) ? trim($cur_urls[$si]) : '';
                $cp = '';
                if (strpos($cu, '|') !== false) {
                    $kv = explode('|', $cu, 2);
                    $cu = $kv[0];
                    $cp = $kv[1];
                }
                $np_sub_pairs[$si] = array($cu, $cp);
            }
            for ($si = 0; $si < 2; $si++) {
                $cu = $np_sub_pairs[$si][0];
                $cp = $np_sub_pairs[$si][1]; ?>
            <div class="np-rep">
              <div class="rowline">
                <span class="np-il-30888a">第 <?php echo $si + 1; ?> 条</span>
                <span class="np-thumb" data-np-sub-thumb="<?php echo $si; ?>" style="<?php echo $cp !== '' ? 'background-image:url(' . lightning_h(lightning_sub_prev_url($cp, $theme_url)) . ')' : ''; ?>"></span>
                <input class="np-il-890011" type="text" name="np_sub_url[]" value="<?php echo lightning_h($cu); ?>" placeholder="网址，如 /post/5356.html 或 /about.html">
                <input class="np-il-07f6e7" type="text" name="np_sub_img[]" value="<?php echo lightning_h($cp); ?>" data-np-sub-img="<?php echo $si; ?>" placeholder="封面图（可选，留空自动取首图）">
                <button type="button" class="np-btn" data-np-up="sub_new">上传</button>
                <button type="button" class="np-btn ghost" data-np-clearsub>清空封面</button>
              </div>
              <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="sub_new">
            </div>
            <?php } ?>
          </div>
        <?php } elseif ($t === 'catrows') { ?>
          <div class="np-il-6d5673" id="npCatRows">
            <input type="hidden" name="np_cat_has" value="1">
            <?php foreach ($cat_rows as $r) { ?>
            <div class="np-rep">
              <div class="rowline">
                <span class="np-ord np-il-ced524">≡</span>
                <select class="np-il-ad96b6" name="np_cat_id[]">
                  <option value="0">选择分类…</option>
                  <?php foreach ($cate_options as $cid => $clabel) { echo lightning_mold($np_t_option, array('v' => $cid, 'sel' => (int) $r['id'] === $cid ? ' selected' : '', 'label' => lightning_h($clabel))); } ?>
                </select>
                <input class="np-il-168e84" type="text" name="np_cat_title[]" value="<?php echo lightning_h($r['title']); ?>" placeholder="自定义标题（留空用分类名）">
                <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
                <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
                <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              </div>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddCat">+ 添加栏目</button>
          </div>
        <?php } elseif ($t === 'links') { ?>
          <div class="np-il-6d5673" id="npFootRows">
            <input type="hidden" name="np_foot_has" value="1">
            <?php foreach ($foot_rows as $r) { ?>
            <div class="np-rep rowline np-foot-row">
              <input type="text" name="np_foot_name[]" value="<?php echo lightning_h($r['name']); ?>" placeholder="名称，如「关于我们」">
              <input type="text" name="np_foot_url[]" value="<?php echo lightning_h($r['url']); ?>" placeholder="网址，如 /about.html（可留空）">
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddFoot">+ 添加一行</button>
          </div>
        <?php } elseif ($t === 'hoturls') { ?>
          <div class="np-il-6d5673" id="npHotRows">
            <input type="hidden" name="np_hot_has" value="1">
            <?php foreach ($hot_rows as $hi => $hu) { ?>
            <div class="np-rep rowline">
              <span class="np-ord np-il-ced524">≡</span>
              <input class="np-il-7b62ef" type="text" name="np_hot_url[]" value="<?php echo lightning_h($hu); ?>" placeholder="文章网址，如 /post/5356.html">
              <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
              <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddHot">+ 添加一条</button>
            <div class="np-help np-il-9e3c4c">当前 <?php echo count(array_filter($hot_rows, 'strlen')); ?> 条；全部删除后恢复为按阅读量自动取。</div>
          </div>
        <?php } elseif ($t === 'todayrows') { ?>
          <div class="np-il-6d5673" id="npTodayRows">
            <input type="hidden" name="np_today_has" value="1">
            <?php foreach ($today_rows as $tu) { ?>
            <div class="np-rep rowline">
              <span class="np-ord np-il-ced524">≡</span>
              <input class="np-il-7b62ef" type="text" name="np_today_url[]" value="<?php echo lightning_h($tu); ?>" placeholder="文章或页面网址，如 /post/5356.html">
              <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
              <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddToday">+ 添加一条</button>
            <div class="np-help np-il-9e3c4c">当前 <?php echo count(array_filter($today_rows, 'strlen')); ?> 条，最多 9 条；全部删除后自动取今天最新发布。</div>
          </div>
        <?php } elseif ($t === 'pickrows') { ?>
          <div class="np-il-6d5673" id="npPickRows">
            <input type="hidden" name="np_pick_has" value="1">
            <?php foreach ($pick_rows as $pu) { ?>
            <div class="np-rep rowline">
              <span class="np-ord np-il-ced524">≡</span>
              <input class="np-il-57f686" type="text" name="np_pick_url[]" value="<?php echo lightning_h($pu); ?>" placeholder="文章或页面网址，如 /post/5356.html">
              <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
              <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddPick">+ 添加一条</button>
            <div class="np-help np-il-9e3c4c">当前 <?php echo count(array_filter($pick_rows, 'strlen')); ?> 条，最多 8 条；全部删除后首页不显示精选区。</div>
          </div>
        <?php } elseif ($t === 'leadrows') { ?>
          <div class="np-il-6d5673" id="npLeadRows">
            <input type="hidden" name="np_lead_has" value="1">
            <?php foreach ($lead_rows as $r) {
                $np_lc = $r['cover'] !== '' ? (preg_match('#^(https?:)?//#i', $r['cover']) ? $r['cover'] : $theme_url . ltrim($r['cover'], '/')) : '';
            ?>
            <div class="np-rep np-lead-row">
              <div class="rowline">
                <span class="np-thumb" style="<?php echo $np_lc !== '' ? 'background-image:url(' . lightning_h($np_lc) . ')' : ''; ?>"></span>
                <select class="np-il-d757dd" name="np_lead_zone[]">
                  <option value="">选择区块…</option>
                  <?php foreach ($lead_zone_opts as $zk => $zl) { echo lightning_mold($np_t_option, array('v' => lightning_h($zk), 'sel' => $r['zone'] === $zk ? ' selected' : '', 'label' => lightning_h($zl))); } ?>
                </select>
                <input class="np-il-3658d0" type="text" name="np_lead_aid[]" value="<?php echo $r['aid'] > 0 ? (int) $r['aid'] : ''; ?>" placeholder="文章 ID">
                <input class="np-il-83713f" type="text" name="np_lead_cover[]" value="<?php echo lightning_h($r['cover']); ?>" placeholder="封面地址（可空）" data-np-lead-cover>
                <button type="button" class="np-btn" data-np-up="lead_new">上传封面</button>
                <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="lead_new">
              </div>
              <div class="rowline np-il-d43169">
                <input type="text" name="np_lead_title[]" value="<?php echo lightning_h($r['title']); ?>" placeholder="自定义标题（可空，空着用文章标题）">
                <input type="text" name="np_lead_url[]" value="<?php echo lightning_h($r['url']); ?>" placeholder="自定义链接（可空，如 /post/5356.html）">
                <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              </div>
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddLead">+ 添加一个区块的大卡</button>
            <div class="np-help np-il-9e3c4c">同一区块只保留一行，后填的覆盖前面的；全部删除则所有大卡都按默认取第一篇。</div>
          </div>
        <?php } elseif ($t === 'textarea') { ?>
          <textarea name="np_<?php echo $k; ?>" rows="4"><?php echo lightning_h($val); ?></textarea>
        <?php } elseif ($t === 'code') { ?>
          <textarea name="np_<?php echo $k; ?>" rows="4" spellcheck="false"><?php echo lightning_h($val); ?></textarea>
          <?php if (isset($np_ad_demo[$k])) { $dm = $np_ad_demo[$k]; ?>
          <div class="np-adfill">
            <span class="np-adsw" style="background:<?php echo lightning_h($dm['c']); ?>" title="该广告位的示例色"></span>
            <button type="button" class="np-btn" data-np-fillad="<?php echo $k; ?>">一键填充示例色块</button>
            <span class="np-admeta"><?php echo lightning_h($dm['name']); ?> · <?php echo lightning_h($dm['size']); ?></span>
          </div>
          <?php } ?>
        <?php } elseif ($t === 'logorows') { ?>
          <div class="np-il-6d5673" id="npLogoRows">
            <input type="hidden" name="np_flogo_has" value="1">
            <?php foreach ($logo_rows as $r) { ?>
            <?php $rimg_url = $r['img'] === '' ? '' : (strpos($r['img'], 'http') === 0 ? $r['img'] : $theme_url . ltrim($r['img'], '/')); ?>
            <div class="np-rep rowline np-logo-row">
              <span class="np-logo-pick"><span class="np-logo-box<?php echo $rimg_url === '' ? ' is-empty' : ''; ?>" data-np-logo-thumb title="点击换图"><?php if ($rimg_url !== '') { ?><img src="<?php echo lightning_h($rimg_url); ?>" alt="" /><?php } ?></span></span>
              <input type="hidden" name="np_flogo_img[]" value="<?php echo lightning_h($r['img']); ?>" data-np-logo-path>
              <input type="text" name="np_flogo_name[]" value="<?php echo lightning_h($r['name']); ?>" placeholder="名称（可空）">
              <input type="text" name="np_flogo_url[]" value="<?php echo lightning_h($r['url']); ?>" placeholder="链接，如 https://example.com">
              <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              <input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="logo_new">
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddLogo">+ 添加 LOGO</button>
          </div>
        <?php } elseif ($t === 'image') { ?>
          <div class="np-imgrow">
            <span class="np-thumb" data-np-thumb="<?php echo $k; ?>" style="<?php echo $val !== '' ? 'background-image:url(' . lightning_h(strpos($val, 'http') === 0 ? $val : $theme_url . ltrim($val, '/')) . ')' : ''; ?>"></span>
            <input class="np-in" type="text" name="np_<?php echo $k; ?>" value="<?php echo lightning_h($val); ?>" data-np-val="<?php echo $k; ?>" placeholder="上传后自动填入，也可手填 URL">
            <button type="button" class="np-btn" data-np-up="<?php echo $k; ?>">上传图片</button>
            <button type="button" class="np-btn danger" data-np-del="<?php echo $k; ?>">删除</button>
            <input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="<?php echo $k; ?>">
          </div>
        <?php } else { ?>
          <input class="np-in" type="<?php echo $t === 'number' ? 'number' : 'text'; ?>" <?php echo $t === 'number' ? 'min="0"' : ''; ?> name="np_<?php echo $k; ?>" value="<?php echo lightning_h($val); ?>">
        <?php } ?>
        <?php if (!empty($f['help'])) { ?><div class="np-help"><?php echo lightning_h($f['help']); ?></div><?php } ?>
        </div>
      </div>
    <?php if ($tk === 'hero' && $k === 'slider_count') { ?>
      <div class="np-r">
        <div class="np-l">幻灯图片（可上传 / 增删）</div>
        <div class="np-f">
          <div id="npSliderRows">
            <?php foreach ($sl_rows as $idx => $r) {
                $np_sl_img = '';
                if ($r['path'] !== '') {
                    $np_sl_img = strpos($r['path'], 'http') === 0 ? $r['path'] : $theme_url . ltrim(lightning_webp_swap($r['path']), '/');
                }
            ?>
            <div class="np-rep np-slider-row">
              <div class="rowline">
                <span class="np-thumb" data-np-thumb="slider<?php echo $idx; ?>" style="<?php echo $np_sl_img !== '' ? 'background-image:url(' . lightning_h($np_sl_img) . ')' : ''; ?>"></span>
                <input type="text" name="np_slider_path[]" value="<?php echo lightning_h($r['path']); ?>" placeholder="图片地址（上传后自动填）" data-np-slider-path>
                <button type="button" class="np-btn" data-np-up="slider_new">上传</button>
                <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
              </div>
              <div class="rowline np-il-d43169">
                <input type="text" name="np_slider_title[]" value="<?php echo lightning_h($r['title']); ?>" placeholder="标题（留空不显示）">
                <input type="text" name="np_slider_link[]" value="<?php echo lightning_h($r['link']); ?>" placeholder="链接（留空回首页）">
              </div>
              <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="slider_new">
            </div>
            <?php } ?>
            <button type="button" class="np-btn ghost" id="npAddSlide">+ 添加一张幻灯</button>
          </div>
          <div class="np-help">每行：图片 + 标题 + 点击链接；留空全部删除则自动抓取最新带封面文章。上传后自动写入该行图片地址。<br>图片建议 1600×840（约 1.9:1），主体居中、四周留 5–10% 余量；手机端左右会被裁，重点别放边上。</div>
        </div>
      </div>
    <?php } ?>
    <?php }
    if ($np_subs && $np_sub_cur !== '') {
        echo $np_t_div_end;
    }
    if ($np_adv_open && !$np_adv_closed) {
        echo $np_t_details_end;
    } ?>
<?php if ($tk === 'tags') { ?>
      <div class="np-r">
        <div class="np-l">标签库清理</div>
        <div class="np-f">
          <div class="np-danger-box">
            <b>⚠ 清理不可撤销，删掉的标签无法恢复，执行前请先备份数据库。</b>
            <ul>
              <li>删除标签<b>不会删掉文章</b>：标题、正文、评论都保留。</li>
              <li>但被删标签会从<b>标签云、标签页</b>消失，<b>文章页底部的标签胶囊</b>也会跟着消失，标签链接会变成空页。</li>
              <li>「仅 1 篇」标签每条都挂着 1 篇文章，成批清掉会让一大批文章的标签胶囊成片消失，<b>务必谨慎</b>。</li>
            </ul>
          </div>
          <div class="np-help">采集或长期运营后，标签库常会堆着 0 篇、只有 1 篇、以及编码错位的乱码标签。先点「重新统计」看数量，勾选要清的项目再执行。</div>
          <div class="np-il-e7bad4" id="npTagAudit">正在统计…</div>
          <div class="np-tag-modes">
            <label><input type="checkbox" data-tagmode="zero" checked> 0 篇标签 <b id="npTagNZero">—</b></label>
            <label><input type="checkbox" data-tagmode="solo"> 仅 1 篇标签 <b id="npTagNSolo">—</b></label>
            <label><input type="checkbox" data-tagmode="garbled"> 疑似乱码 <b id="npTagNGarbled">—</b></label>
          </div>
          <div class="np-confirm-row">
            <label for="npTagConfirm">无论清哪一类，都请先输入 <b>删除后无法恢复</b> 才能执行：</label>
            <input type="text" id="npTagConfirm" autocomplete="off" spellcheck="false" placeholder="删除后无法恢复">
          </div>
          <div class="rowline">
            <button type="button" class="np-btn" id="npTagScan">重新统计</button>
            <button type="button" class="np-btn danger" id="npTagRun" disabled>执行清理</button>
          </div>
          <div id="npTagLog" class="np-help np-il-d43169"></div>
        </div>
      </div>
<?php } ?>
<?php if ($tk === 'seo') {
    $np_seo_sep_v = lightning_v($cfg, $def, 'seo_sep');
    if (trim($np_seo_sep_v) === '') { $np_seo_sep_v = '-'; }
    $np_seo_sep_v = ' ' . trim($np_seo_sep_v) . ' ';
    ?>
      <div class="np-r">
        <div class="np-l">页面级预览</div>
        <div class="np-f">
          <div class="np-help np-il-0998cf">下面按前台实际逻辑实时拼标题、描述、关键词，改上面的模板就能看到结果。用示例数据模拟，不会读真实文章。</div>
          <div class="np-serp-wrap">
            <div class="np-serp" data-np-serp="category">
              <h4>栏目页 · 搜索结果外观</h4>
              <input class="np-serp-in" id="npPrevCatName" value="栏目名称示例" placeholder="示例栏目名">
              <div class="np-serp-prev">
                <div class="np-serp-t" id="npPrevCatT">—</div>
                <div class="np-serp-u" id="npPrevCatU">—</div>
                <div class="np-serp-d" id="npPrevCatD">—</div>
              </div>
              <div class="np-serp-meta" id="npPrevCatM">—</div>
            </div>
            <div class="np-serp" data-np-serp="article">
              <h4>内容页 · 搜索结果外观</h4>
              <input class="np-serp-in" id="npPrevArtTitle" value="文章标题示例" placeholder="示例文章标题">
              <input class="np-serp-in" id="npPrevArtIntro" value="这里放一段文章摘要，用来演示描述取法；留空则模拟正文截断的效果。" placeholder="示例文章摘要（留空则模拟正文截断）">
              <div class="np-serp-prev">
                <div class="np-serp-t" id="npPrevArtT">—</div>
                <div class="np-serp-u" id="npPrevArtU">—</div>
                <div class="np-serp-d" id="npPrevArtD">—</div>
              </div>
              <div class="np-serp-meta" id="npPrevArtM">—</div>
            </div>
            <div class="np-serp" data-np-serp="tag">
              <h4>标签页 · 搜索结果外观</h4>
              <input class="np-serp-in" id="npPrevTagName" value="标签名称示例" placeholder="示例标签名">
              <div class="np-serp-prev">
                <div class="np-serp-t" id="npPrevTagT">—</div>
                <div class="np-serp-u" id="npPrevTagU">—</div>
                <div class="np-serp-d" id="npPrevTagD">—</div>
              </div>
              <div class="np-serp-meta" id="npPrevTagM">—</div>
            </div>
            <div class="np-serp" data-np-serp="search">
              <h4>搜索页 · 搜索结果外观</h4>
              <input class="np-serp-in" id="npPrevSearchQ" value="关键词示例" placeholder="示例搜索词">
              <div class="np-serp-prev">
                <div class="np-serp-t" id="npPrevSearchT">—</div>
                <div class="np-serp-u" id="npPrevSearchU">—</div>
                <div class="np-serp-d" id="npPrevSearchD">—</div>
              </div>
              <div class="np-serp-meta" id="npPrevSearchM">—</div>
            </div>
          </div>
        </div>
      </div>
<?php } ?>
    </div>
  </div>
</div>
<?php } ?>

<div class="np-pane" data-pane="friends">
  <div class="np-g">
    <h3>友情链接</h3>
    <div class="np-desc">直接填名称和链接，点「添加一行」增加，删除行即删除该友链。保存后在页脚上方生成独立友链区块（橙色标题 + 浅灰标签块），与页脚链接行各自独立，互不影响。显示范围可选「全站」或「仅首页」，交换友链一般要求全站可见。</div>
    <div class="np-c">
      <div class="np-r"><div class="np-l">区块标题</div><div class="np-f">
        <input class="np-in" type="text" name="np_friend_title" value="<?php echo lightning_h(lightning_v($cfg, $def, 'friend_title')); ?>">
        <div class="np-help">留空且没有友链时，前台不显示友链区块</div>
      </div></div>
      <div class="np-r"><div class="np-l">显示范围</div><div class="np-f">
        <select class="np-in" name="np_friend_scope">
          <?php $fs = lightning_v($cfg, $def, 'friend_scope'); foreach (array('all' => '全站（每页都有）', 'index' => '仅首页') as $sv => $sl) { echo lightning_mold($np_t_option, array('v' => $sv, 'sel' => $fs === $sv ? ' selected' : '', 'label' => $sl)); } ?>
        </select>
        <div class="np-help">选「全站」时，文章页、栏目页、单页底部都会输出同一块友链</div>
      </div></div>
      <div class="np-r"><div class="np-l">网站图标</div><div class="np-f">
        <input type="hidden" name="np_friend_icon" value="0">
        <label class="np-sw"><input type="checkbox" name="np_friend_icon" value="1" data-np-cb="friend_icon"<?php echo lightning_v($cfg, $def, 'friend_icon') === '1' ? ' checked' : ''; ?>> 显示</label>
        <div class="np-help">在友链文字前显示对方网站图标；开启后会向对方域名（或下面指定的接口）请求一张图片，介意加载速度可保持关闭</div>
      </div></div>
      <div class="np-r"><div class="np-l">图标来源</div><div class="np-f">
        <input class="np-in" type="text" name="np_friend_icon_api" value="<?php echo lightning_h(lightning_v($cfg, $def, 'friend_icon_api')); ?>" placeholder="留空 = 直连对方网站的 /favicon.ico">
        <div class="np-help">{host} 会替换成对方域名；留空则直连对方网站的 /favicon.ico，也可以填自己搭的图标服务地址</div>
      </div></div>
      <div class="np-r"><div class="np-l">取不到时</div><div class="np-f">
        <select class="np-in" name="np_friend_icon_fb">
          <?php $np_fb = lightning_v($cfg, $def, 'friend_icon_fb'); foreach (array('letter' => '显示域名首字母（推荐）', 'none' => '什么都不显示，只留文字') as $fv => $fl) { echo lightning_mold($np_t_option, array('v' => $fv, 'sel' => $np_fb === $fv ? ' selected' : '', 'label' => $fl)); } ?>
        </select>
        <div class="np-help">首字母方块按域名生成固定颜色，同一网站在任何页面颜色一致</div>
      </div></div>
      <div class="np-r"><div class="np-l">友链列表</div><div class="np-f" id="npFriendRows">
        <?php foreach ($fl_rows as $r) { ?>
        <div class="np-rep np-fl-row rowline">
          <input type="text" name="np_fl_name[]" value="<?php echo lightning_h($r['name']); ?>" placeholder="网站名称">
          <input type="text" name="np_fl_link[]" value="<?php echo lightning_h($r['link']); ?>" placeholder="https://…">
          <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
        </div>
        <?php } ?>
        <button type="button" class="np-btn ghost" id="npAddFriend">+ 添加一行</button>
        <div class="np-help">名称和链接都填才会保存；每行生成一个友链按钮</div>
      </div></div>
    </div>
  </div>
</div>

<div class="np-pane" data-pane="sitemap">
  <div class="np-g">
    <h3>站点地图生成</h3>
    <div class="np-desc">选择范围后点生成，站点根目录只保留这一套：全站不分片，一份 sitemap.xml 装下全部文章（超过 sitemap 协议上限 50000 条才分片）；最近 1/7/30 天每份最多 2000 条，超出才分片并生成 sitemap.xml 总索引。上一次生成的其它范围文件会被清掉。</div>
    <div class="np-c">
      <div class="np-r"><div class="np-l">生成范围</div><div class="np-f">
        <select class="np-in" id="npSmSpan" name="np_sm_span">
          <?php $sp = lightning_v($cfg, $def, 'sm_span'); foreach (array('day' => '最近 1 天', 'week' => '最近 7 天', 'month' => '最近 30 天', 'all' => '全站全部生成') as $ov => $ol) { echo lightning_mold($np_t_option, array('v' => $ov, 'sel' => $sp === $ov ? ' selected' : '', 'label' => $ol)); } ?>
        </select>
        <div class="np-help">建议日常生成「最近 1 天」，每周一次「最近 7 天」，内容多时定期跑「全站全部生成」</div>
      </div></div>
      <div class="np-r"><div class="np-l">站点地址</div><div class="np-f">
        <input class="np-in" type="text" name="np_site_host" value="<?php $sh = trim((string) lightning_v($cfg, $def, 'site_host')); echo lightning_h($sh === '0' ? '' : $sh); ?>" placeholder="https://your-domain.com/">
        <div class="np-help">生成 sitemap 与后台预览用的完整地址，第一次保存会自动填好；换域名后记得改这里</div>
      </div></div>
      <div class="np-r"><div class="np-l">生成</div><div class="np-f">
        <button type="button" class="np-btn solid" id="npBuildSitemap">生成站点地图</button>
        <span class="np-help" id="npSmStatus">一份就是 sitemap.xml，超出上限才分片；生成结果见下方。</span>
      </div></div>
      <div class="np-il-d43169" id="npSmResult"></div>
      <div class="np-r np-il-5371db"><div class="np-l">当前地址</div><div class="np-f">
        <div class="np-help np-il-53896a" id="npSmLinks">
          <?php
          /* 站点根目录同一时间只会有一套：要么单个 sitemap.xml，要么分片 + sitemap.xml 索引 */
          $sm_shards = array();
          foreach (glob(ZBP_PATH . 'sitemap-*.xml') as $f) {
              if (basename($f) !== 'sitemap.xml') {
                  $sm_shards[] = $f;
              }
          }
          natsort($sm_shards);
          $sm_entry = '';
          if ($sm_shards) {
              $sm_entry = 'sitemap.xml';
          } elseif (is_file(ZBP_PATH . 'sitemap.xml')) {
              $c = (string) @file_get_contents(ZBP_PATH . 'sitemap.xml');
              if (strpos($c, '<urlset') !== false) {
                  $sm_shards = array(ZBP_PATH . 'sitemap.xml');
              }
          }
          if ($sm_shards) {
              if ($sm_entry !== '') {
                  $u = lightning_site_host() . $sm_entry;
                  echo lightning_mold($np_t_sm_entry, array('u' => lightning_h($u)));
              }
              foreach ($sm_shards as $sf) {
                  $u = lightning_site_host() . basename($sf);
                  echo lightning_mold($np_t_sm_shard, array('u' => lightning_h($u)));
              }
          } else {
              echo $np_t_sm_note;
          }
          ?>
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
      <?php foreach (array(
          'verify_baidu' => array('百度验证码', '① 打开 ziyuan.baidu.com 用百度账号登录 → ② 用户中心 → 站点管理 → 添加网站，填完整网址（要带 http:// 或 https://）→ ③ 验证方式选「HTML 标签验证」→ ④ 弹窗里会给出 content 值（形如 codeva-xxxxxx），复制引号中间那一串 → ⑤ 粘到上面，保存设置，回百度点「完成验证」。'),
          'verify_google' => array('Google 验证码', '① 打开 search.google.com/search-console 登录 Google 账号 → ② 添加资源时选「网址前缀」，不要选「网域」（网域验证要改 DNS 记录，主题帮不上）→ ③ 输入完整网址 → ④ 验证方式展开「HTML 标记」，复制 content 值（一长串字母数字）→ ⑤ 粘到上面，保存设置，回 Search Console 点「验证」。'),
          'verify_bing' => array('Bing 验证码', '① 打开 bing.com/webmasters 登录（微软账号或 Google 账号都行）→ ② 添加站点，填完整网址 → ③ 验证方式选「HTML Meta 标记」，复制 content 值（形如 msvalidate.01 后面那串 32 位字符）→ ④ 粘到上面，保存设置，回 Bing 点「验证」。如果站点已经在 Google Search Console 验证过，Bing 支持一键导入，可以连验证带站点一起搬过来，省掉这步。'),
          'verify_sogou' => array('搜狗验证码', '① 打开 zhanzhang.sogou.com 登录（QQ / 微信 / 邮箱都行）→ ② 网站管理 → 添加网站，填完整网址 → ③ 验证方式选「HTML 标签」，复制 content 值 → ④ 粘到上面，保存设置，回搜狗点「验证」。搜狗对原创内容权重给得比较足，值得花两分钟验一下。'),
          'verify_360' => array('360 验证码', '① 打开 zhanzhang.so.com 登录 → ② 站点管理 → 添加站点，填完整网址 → ③ 验证方式选「HTML 标签验证」，复制 content 值 → ④ 粘到上面，保存设置，回 360 点「验证」。360 搜索份额不高，优先级可以排在百度和必应之后。'),
      ) as $k => $f) { ?>
      <div class="np-r"><div class="np-l"><?php echo lightning_h($f[0]); ?></div><div class="np-f">
        <input class="np-in" type="text" name="np_<?php echo $k; ?>" value="<?php echo lightning_h(lightning_v($cfg, $def, $k)); ?>">
        <div class="np-help"><?php echo lightning_h($f[1]); ?></div>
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
        <?php foreach ($submit_sites as $s) { ?>
        <tr><td><?php echo lightning_h($s[0]); ?></td><td><a href="<?php echo lightning_h($s[1]); ?>" target="_blank" rel="noopener"><?php echo lightning_h($s[1]); ?></a></td><td><?php echo lightning_h($s[2]); ?></td></tr>
        <?php } ?>
      </table>
      <div class="np-r"><div class="np-l">百度推送 token</div><div class="np-f">
        <input class="np-in" type="text" name="np_baidu_token" value="<?php echo lightning_h(lightning_v($cfg, $def, 'baidu_token')); ?>" placeholder="百度搜索资源平台 → 普通收录 → API 提交里的 token">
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
</div>

<div class="np-savebar">
  <button type="submit" class="np-btn solid np-il-f086a2">保存设置</button>
  <span class="np-verline">图片上传 / 删除、站点地图生成即时生效；其余改动保存后前台刷新可见。</span>
</div>
</form>
  </div>
</div>
