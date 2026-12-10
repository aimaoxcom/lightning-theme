<?php

if (!defined('ZBP_PATH')) {
    exit;
}

?>
<div class="np-g">
  <h3>友情链接</h3>
  <div class="np-desc">直接填名称和链接，点「添加一行」增加，删除行即删除该友链。保存后在页脚上方生成独立友链区块（橙色标题 + 浅灰标签块），与页脚链接行各自独立，互不影响。显示范围可选「全站」或「仅首页」，交换友链一般要求全站可见。</div>
  <div class="np-c">
    <div class="np-r"><div class="np-l">区块标题</div><div class="np-f">
      <input class="np-in" type="text" name="np_friend_title" value="<?php echo lightning_h($np['friend']['title']); ?>">
      <div class="np-help">留空且没有友链时，前台不显示友链区块</div>
    </div></div>
    <div class="np-r"><div class="np-l">显示范围</div><div class="np-f">
      <select class="np-in" name="np_friend_scope">
        <option value="all"<?php if ($np['friend']['scope'] == "all") { ?> selected<?php } ?>>全站（每页都有）</option>
        <option value="index"<?php if ($np['friend']['scope'] == "index") { ?> selected<?php } ?>>仅首页</option>
      </select>
      <div class="np-help">选「全站」时，文章页、栏目页、单页底部都会输出同一块友链</div>
    </div></div>
    <div class="np-r"><div class="np-l">网站图标</div><div class="np-f">
      <input type="hidden" name="np_friend_icon" value="0">
      <label class="np-sw"><input type="checkbox" name="np_friend_icon" value="1" data-np-cb="friend_icon"<?php if ($np['friend']['icon']) { ?> checked<?php } ?>> 显示</label>
      <div class="np-help">在友链文字前显示对方网站图标；开启后会向对方域名（或下面指定的接口）请求一张图片，介意加载速度可保持关闭</div>
    </div></div>
    <div class="np-r"><div class="np-l">图标来源</div><div class="np-f">
      <input class="np-in" type="text" name="np_friend_icon_api" value="<?php echo lightning_h($np['friend']['icon_api']); ?>" placeholder="留空 = 直连对方网站的 /favicon.ico">
      <div class="np-help">{host} 会替换成对方域名；留空则直连对方网站的 /favicon.ico，也可以填自己搭的图标服务地址</div>
    </div></div>
    <div class="np-r"><div class="np-l">取不到时</div><div class="np-f">
      <select class="np-in" name="np_friend_icon_fb">
        <option value="letter"<?php if ($np['friend']['fb'] == "letter") { ?> selected<?php } ?>>显示域名首字母（推荐）</option>
        <option value="none"<?php if ($np['friend']['fb'] == "none") { ?> selected<?php } ?>>什么都不显示，只留文字</option>
      </select>
      <div class="np-help">首字母方块按域名生成固定颜色，同一网站在任何页面颜色一致</div>
    </div></div>
    <div class="np-r"><div class="np-l">友链列表</div><div class="np-f" id="npFriendRows">
<?php foreach ($np['friend']['rows'] as $x) { ?>
      <div class="np-rep np-fl-row rowline">
        <input type="text" name="np_fl_name[]" value="<?php echo lightning_h($x['name']); ?>" placeholder="网站名称">
        <input type="text" name="np_fl_link[]" value="<?php echo lightning_h($x['link']); ?>" placeholder="https://…">
        <button type="button" class="np-btn danger" data-np-rmrow>删除</button>
      </div>
<?php } ?>
      <button type="button" class="np-btn ghost" id="npAddFriend">+ 添加一行</button>
      <div class="np-help">名称和链接都填才会保存；每行生成一个友链按钮</div>
    </div></div>
  </div>
</div>
