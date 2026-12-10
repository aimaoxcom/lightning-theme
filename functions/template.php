<?php

if (!defined('ZBP_PATH')) {
    exit;
}

/**
 * Lightning · template
 * 本文件由 include.php 拆分而来，仅供 function.php 引入
 */
/**
 * 模板重建钩子：固定内容注入为独立模板，编译期生成一次。
 *
 * 分流口径（按「数据是否常变」判，不按「命中前半句就返回」）：
 * - 编译期（本回调）：只放完全由后台配置决定、不含站点域名、不随页面类型变化的内容——目前是友情链接（含图标）。
 * - 运行期（lightning_template_display）：页脚链接（默认项含 lightning_site_host，换域名后需重建才正确）、
 *   页脚 LOGO（图片地址经 lightning_img_url 补域名）、favicon（按页面取值）、介绍区与固定页正文（受页面类型开关控制）。
 * 配置保存后由 main.php 的保存分支触发 $zbp->BuildTemplate() 重建，前台刷新即生效。
 *
 * @param array $templates 模板名 => 未编译源码
 */
function lightning_build_fixed_templates(&$templates)
{
    $templates['lightning_fixed_friends'] = lightning_friend_html();
}

/** 把配置与各区块注入模板变量 */
function lightning_template_display(&$template, &$entryPage)
{
    global $zbp;
    lightning_logo_migrate();
    $img_keys = array('logo_img', 'favicon', 'hero_bg', 'foot_logo_img');
    foreach (lightning_defaults() as $k => $v) {
        // 标签云的 tags_* 配置由 np_tags_* 单独注入，这里跳过，避免空值覆盖模板标签
        if (strpos($k, 'tags_') === 0) {
            continue;
        }
        $val = lightning_get($k);
        if (in_array($k, $img_keys, true)) {
            $val = lightning_img_url($val);
        }
        $template->SetTags('np_' . $k, $val);
    }
    $template->SetTags('np_foot_logos_html', lightning_foot_logos_html());
    $template->SetTags('np_slider', lightning_slider_html());
    $template->SetTags('np_sub', lightning_sub_html());
    $template->SetTags('np_picks', lightning_picks_html());
    $template->SetTags('np_today', lightning_today_html());
    $template->SetTags('np_intro', lightning_intro_html());
    $template->SetTags('np_intro_index', lightning_intro_html('intro_on_index'));
    $template->SetTags('np_intro_cat', lightning_intro_html('intro_on_cat'));
    $template->SetTags('np_intro_single', lightning_intro_html('intro_on_single'));
    // 广告位：桌面/移动分流后的完整 HTML
    $template->SetTags('np_ad_head_box', lightning_ad_box('ad_head', 'np-ad-head'));
    $template->SetTags('np_ad_hero_box', lightning_ad_box('ad_hero', 'np-ad-wide'));
    $template->SetTags('np_ad_list_box', lightning_ad_box('ad_list', 'np-ad-wide'));
    $template->SetTags('np_ad_art_top_box', lightning_ad_box('ad_art_top', ''));
    $template->SetTags('np_ad_art_bottom_box', lightning_ad_box('ad_art_bottom', ''));
    $template->SetTags('np_ad_foot_box', lightning_ad_box('ad_foot', 'np-ad-foot'));
    $template->SetTags('np_hot', lightning_hot_html());
    $template->SetTags('np_cat_sections', lightning_cat_sections_html());
    $template->SetTags('np_ranks', lightning_rank_html());
    $template->SetTags('np_friends', lightning_friend_html());
    // 友链显示范围：all=全站每页 / index=仅首页
    $template->SetTags('np_friends_all', lightning_get('friend_scope') === 'all');
    // 悬浮组「去留言本」按钮（2.0.7）
    $template->SetTags('np_dock_chat', lightning_on('dock_chat') && lightning_guestbook_url() !== '');
    $template->SetTags('np_gb_url', lightning_guestbook_url());
    $template->SetTags('np_backtop_down', lightning_on('backtop_down'));
    $template->SetTags('np_footer_links', lightning_footer_links_html());
    $template->SetTags('np_footer_notice', lightning_footer_notice_html());
    $template->SetTags('np_footer_stat', trim((string) lightning_get('footer_stat')));
    // 版权文字：留空则自动输出「© 年份 站点名 保留所有权利」（主题包已含 ©，PHP 内不做拼接以避开 Intellisense 误报）
    $np_copy = trim((string) lightning_get('copyright'));
    if ($np_copy === '') {
        $np_copy = '© ' . date('Y') . ' ' . $zbp->name . ' 保留所有权利';
    }
    $template->SetTags('np_copyright', $np_copy);
    // 联系方式：纯文本输出，统一转义，避免粘贴的代码破坏页脚
    $template->SetTags('np_foot_contact', htmlspecialchars(trim((string) lightning_get('foot_contact')), ENT_QUOTES, 'UTF-8'));
    // 标签云入口：装好即用，不需要后台建页面
    $template->SetTags('lightning_tags_url', lightning_tags_url());
    $template->SetTags('np_tags_nav', lightning_on('tags_nav') && lightning_on('tags_on'));
}
