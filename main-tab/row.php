<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-r">
  <div class="np-l"><?php echo lightning_h($r['label']); ?></div>
  <div class="np-f">
<?php if ($r['type'] == "switch") { ?>
    <input type="hidden" name="<?php echo $r['name']; ?>" value="0">
    <label class="np-sw"><input type="checkbox" name="<?php echo $r['name']; ?>" value="1" data-np-cb="<?php echo $r['key']; ?>"<?php if ($r['checked']) { ?> checked<?php } ?>> 开启</label>
<?php } elseif ($r['type'] == "select") { ?>
    <select class="np-in" name="<?php echo $r['name']; ?>">
<?php foreach ($r['options'] as $o) { ?>
      <option value="<?php echo $o['v']; ?>"<?php if ($o['sel']) { ?> selected<?php } ?>><?php echo lightning_h($o['label']); ?></option>
<?php } ?>
    </select>
<?php } elseif ($r['type'] == "urls") { ?>
    <div class="np-il-6d5673" id="npSubRows">
      <input type="hidden" name="np_sub_has" value="1">
<?php foreach ($r['rows'] as $s) { ?>
      <div class="np-rep">
        <div class="rowline">
          <span class="np-il-30888a">第 <?php echo $s['no']; ?> 条</span>
          <span class="np-thumb" data-np-sub-thumb="<?php echo $s['i']; ?>" data-bg="<?php echo $s['prev']; ?>"></span>
          <input class="np-il-890011" type="text" name="np_sub_url[]" value="<?php echo lightning_h($s['url']); ?>" placeholder="网址，如 /post/5356.html 或 /about.html">
          <input class="np-il-07f6e7" type="text" name="np_sub_img[]" value="<?php echo lightning_h($s['img']); ?>" data-np-sub-img="<?php echo $s['i']; ?>" placeholder="封面图（可选，留空自动取首图）">
          <button type="button" class="np-btn" data-np-up="sub_new">上传</button>
          <button type="button" class="np-btn ghost" data-np-clearsub>清空封面</button>
        </div>
        <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="sub_new">
      </div>
<?php } ?>
    </div>
<?php } elseif ($r['type'] == "catrows") { ?>
    <div class="np-il-6d5673" id="npCatRows">
      <input type="hidden" name="np_cat_has" value="1">
<?php foreach ($r['rows'] as $c) { ?>
      <div class="np-rep">
        <div class="rowline">
          <span class="np-ord np-il-ced524">≡</span>
          <select class="np-il-ad96b6" name="np_cat_id[]">
            <option value="0">选择分类…</option>
<?php foreach ($r['cate_options'] as $o) { ?>
            <option value="<?php echo $o['v']; ?>"<?php if ($o['v'] == $c['id']) { ?> selected<?php } ?>><?php echo lightning_h($o['label']); ?></option>
<?php } ?>
          </select>
          <input class="np-il-168e84" type="text" name="np_cat_title[]" value="<?php echo lightning_h($c['title']); ?>" placeholder="自定义标题（留空用分类名）">
          <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
          <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
          <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
        </div>
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddCat">+ 添加栏目</button>
    </div>
<?php } elseif ($r['type'] == "links") { ?>
    <div class="np-il-6d5673" id="npFootRows">
      <input type="hidden" name="np_foot_has" value="1">
<?php foreach ($r['rows'] as $x) { ?>
      <div class="np-rep rowline np-foot-row">
        <input type="text" name="np_foot_name[]" value="<?php echo lightning_h($x['name']); ?>" placeholder="名称，如「关于我们」">
        <input type="text" name="np_foot_url[]" value="<?php echo lightning_h($x['url']); ?>" placeholder="网址，如 /about.html（可留空）">
        <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddFoot">+ 添加一行</button>
    </div>
<?php } elseif ($r['type'] == "hoturls") { ?>
    <div class="np-il-6d5673" id="npHotRows">
      <input type="hidden" name="np_hot_has" value="1">
<?php foreach ($r['rows'] as $u) { ?>
      <div class="np-rep rowline">
        <span class="np-ord np-il-ced524">≡</span>
        <input class="np-il-7b62ef" type="text" name="np_hot_url[]" value="<?php echo lightning_h($u); ?>" placeholder="文章网址，如 /post/5356.html">
        <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
        <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
        <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddHot">+ 添加一条</button>
      <div class="np-help np-il-9e3c4c">当前 <?php echo $r['count']; ?> 条；全部删除后恢复为按阅读量自动取。</div>
    </div>
<?php } elseif ($r['type'] == "todayrows") { ?>
    <div class="np-il-6d5673" id="npTodayRows">
      <input type="hidden" name="np_today_has" value="1">
<?php foreach ($r['rows'] as $u) { ?>
      <div class="np-rep rowline">
        <span class="np-ord np-il-ced524">≡</span>
        <input class="np-il-7b62ef" type="text" name="np_today_url[]" value="<?php echo lightning_h($u); ?>" placeholder="文章或页面网址，如 /post/5356.html">
        <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
        <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
        <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddToday">+ 添加一条</button>
      <div class="np-help np-il-9e3c4c">当前 <?php echo $r['count']; ?> 条，最多 9 条；全部删除后自动取今天最新发布。</div>
    </div>
<?php } elseif ($r['type'] == "pickrows") { ?>
    <div class="np-il-6d5673" id="npPickRows">
      <input type="hidden" name="np_pick_has" value="1">
<?php foreach ($r['rows'] as $u) { ?>
      <div class="np-rep rowline">
        <span class="np-ord np-il-ced524">≡</span>
        <input class="np-il-57f686" type="text" name="np_pick_url[]" value="<?php echo lightning_h($u); ?>" placeholder="文章或页面网址，如 /post/5356.html">
        <button type="button" class="np-btn ghost" data-np-up-row>上移</button>
        <button type="button" class="np-btn ghost" data-np-down-row>下移</button>
        <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddPick">+ 添加一条</button>
      <div class="np-help np-il-9e3c4c">当前 <?php echo $r['count']; ?> 条，最多 8 条；全部删除后首页不显示精选区。</div>
    </div>
<?php } elseif ($r['type'] == "leadrows") { ?>
    <div class="np-il-6d5673" id="npLeadRows">
      <input type="hidden" name="np_lead_has" value="1">
<?php foreach ($r['rows'] as $x) { ?>
      <div class="np-rep np-lead-row">
        <div class="rowline">
          <span class="np-thumb" data-bg="<?php echo $x['cover_url']; ?>"></span>
          <select class="np-il-d757dd" name="np_lead_zone[]">
            <option value="">选择区块…</option>
<?php foreach ($r['zone_options'] as $o) { ?>
            <option value="<?php echo $o['v']; ?>"<?php if ($o['v'] == $x['zone']) { ?> selected<?php } ?>><?php echo lightning_h($o['label']); ?></option>
<?php } ?>
          </select>
          <input class="np-il-3658d0" type="text" name="np_lead_aid[]" value="<?php echo $x['aid']; ?>" placeholder="文章 ID">
          <input class="np-il-83713f" type="text" name="np_lead_cover[]" value="<?php echo lightning_h($x['cover']); ?>" placeholder="封面地址（可空）" data-np-lead-cover>
          <button type="button" class="np-btn" data-np-up="lead_new">上传封面</button>
          <input class="np-il-cb4589" type="file" accept="image/*" data-np-file="lead_new">
        </div>
        <div class="rowline np-il-d43169">
          <input type="text" name="np_lead_title[]" value="<?php echo lightning_h($x['title']); ?>" placeholder="自定义标题（可空，空着用文章标题）">
          <input type="text" name="np_lead_url[]" value="<?php echo lightning_h($x['url']); ?>" placeholder="自定义链接（可空，如 /post/5356.html）">
          <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
        </div>
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddLead">+ 添加一个区块的大卡</button>
      <div class="np-help np-il-9e3c4c">同一区块只保留一行，后填的覆盖前面的；全部删除则所有大卡都按默认取第一篇。</div>
    </div>
<?php } elseif ($r['type'] == "logorows") { ?>
    <div class="np-il-6d5673" id="npLogoRows">
      <input type="hidden" name="np_flogo_has" value="1">
<?php foreach ($r['rows'] as $x) { ?>
      <div class="np-rep rowline np-logo-row">
        <span class="np-logo-pick"><span class="np-logo-box<?php if ($x['img_url'] == "") { ?> is-empty<?php } ?>" data-np-logo-thumb title="点击换图"><?php if ($x['img_url'] != "") { ?><img src="<?php echo $x['img_url']; ?>" alt=""><?php } ?></span></span>
        <input type="hidden" name="np_flogo_img[]" value="<?php echo lightning_h($x['img']); ?>" data-np-logo-path>
        <input type="text" name="np_flogo_name[]" value="<?php echo lightning_h($x['name']); ?>" placeholder="名称（可空）">
        <input type="text" name="np_flogo_url[]" value="<?php echo lightning_h($x['url']); ?>" placeholder="链接，如 https://example.com">
        <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
        <input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="logo_new">
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddLogo">+ 添加 LOGO</button>
    </div>
<?php } elseif ($r['type'] == "pages") { ?>
    <ul class="np-pages-list">
<?php foreach ($r['rows'] as $p) { ?>
      <li>
        <span class="np-pg-name"><?php echo lightning_h($p['name']); ?></span>
<?php if ($p['exists']) { ?>
        <span class="np-pg-ok">已生成</span>
        <a class="np-pg-link" href="<?php echo $p['url']; ?>" target="_blank" rel="noopener"><?php echo lightning_h($p['url']); ?></a>
        <button type="button" class="np-copy" data-copy="<?php echo $p['url']; ?>">复制</button>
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
<?php } elseif ($r['type'] == "seed") { ?>
    <div class="rowline np-il-72fafc">
      <button type="button" class="np-btn solid" data-np-seed>给空摘要的文章补一次</button>
      <span class="np-help np-il-1386d5" id="npSeedLog"></span>
    </div>
    <div class="np-help"><?php echo lightning_h($r['help']); ?></div>
<?php } elseif ($r['type'] == "image") { ?>
    <div class="np-imgrow">
      <span class="np-thumb" data-np-thumb="<?php echo $r['key']; ?>" data-bg="<?php echo $r['prev']; ?>"></span>
      <input class="np-in" type="text" name="<?php echo $r['name']; ?>" value="<?php echo lightning_h($r['value']); ?>" data-np-val="<?php echo $r['key']; ?>" placeholder="上传后自动填入，也可手填 URL">
      <button type="button" class="np-btn" data-np-up="<?php echo $r['key']; ?>">上传图片</button>
      <button type="button" class="np-btn danger" data-np-del="<?php echo $r['key']; ?>">删除</button>
      <input class="np-il-cb4589" type="file" accept="image/*,.ico,.svg" data-np-file="<?php echo $r['key']; ?>">
    </div>
<?php } elseif ($r['type'] == "code") { ?>
    <textarea name="<?php echo $r['name']; ?>" rows="4" spellcheck="false"><?php echo lightning_h($r['value']); ?></textarea>
<?php if ($r['ad_demo']) { ?>
    <div class="np-adfill">
      <span class="np-adsw" data-bg-color="<?php echo $r['ad_demo']['c']; ?>" title="该广告位的示例色"></span>
      <button type="button" class="np-btn" data-np-fillad="<?php echo $r['key']; ?>">一键填充示例色块</button>
      <span class="np-admeta"><?php echo lightning_h($r['ad_demo']['name']); ?> · <?php echo lightning_h($r['ad_demo']['size']); ?></span>
    </div>
<?php } ?>
<?php } elseif ($r['type'] == "textarea") { ?>
    <textarea name="<?php echo $r['name']; ?>" rows="4"><?php echo lightning_h($r['value']); ?></textarea>
<?php } else { ?>
    <input class="np-in" type="<?php echo $r['input_type']; ?>"<?php if ($r['is_num']) { ?> min="0"<?php } ?> name="<?php echo $r['name']; ?>" value="<?php echo lightning_h($r['value']); ?>">
<?php } ?>
<?php if ($r['help_show']) { ?><div class="np-help"><?php echo lightning_h($r['help']); ?></div><?php } ?>
  </div>
</div>
