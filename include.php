<?php

/**
 * 闪电 Lightning 主题入口
 * 只留路径守卫、插件注册与卸载回调，其余函数见 function.php
 */
if (!defined('ZBP_PATH')) {
    die('Access denied');
}

require_once dirname(__FILE__) . '/function.php';

RegisterPlugin('Lightning', 'ActivePlugin_Lightning', 'UninstallPlugin_Lightning');

function InstallPlugin_Lightning()
{
    return;
}

function ActivePlugin_Lightning()
{
    lightning_css_guard();
    Add_Filter_Plugin('Filter_Plugin_ViewList_Core', 'lightning_viewlist_core');
    Add_Filter_Plugin('Filter_Plugin_Template_Display', 'lightning_template_display');
    Add_Filter_Plugin('Filter_Plugin_Admin_ThemeMng_SubMenu', 'lightning_theme_submenu');
    Add_Filter_Plugin('Filter_Plugin_Admin_TopMenu', 'lightning_admin_topmenu');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_tags_route');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_template_guard');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_stat_guard');
    Add_Filter_Plugin('Filter_Plugin_ViewPost_Template', 'lightning_page_template_guard');
    Add_Filter_Plugin('Filter_Plugin_PostComment_Core', 'lightning_gb_comment_guard');
    Add_Filter_Plugin('Filter_Plugin_Cmd_Begin', 'lightning_gb_verify_bypass');
    Add_Filter_Plugin('Filter_Plugin_Post_Prev', 'lightning_post_prev');
    Add_Filter_Plugin('Filter_Plugin_Post_Next', 'lightning_post_next');
    Add_Filter_Plugin('Filter_Plugin_PostArticle_Core', 'lightning_auto_intro');
    Add_Filter_Plugin('Filter_Plugin_Index_Begin', 'lightning_config_heal');
    Add_Filter_Plugin('Filter_Plugin_Admin_Begin', 'lightning_config_heal');
    /* 固定内容在建模板时注入一次，前台不再每次重算（配置改动由保存处触发重建） */
    Add_Filter_Plugin('Filter_Plugin_Zbp_BuildTemplate', 'lightning_build_fixed_templates');
    /* 评论验证接管：只在提交评论的请求里注册，登录验证码不受影响 */
    $np_cmt_act = isset($_GET['act']) ? (string) $_GET['act'] : '';
    if ($np_cmt_act === '' && isset($zbp->action)) {
        $np_cmt_act = (string) $zbp->action;
    }
    if ($np_cmt_act === 'cmt' && (string) lightning_get('cmt_verify') !== 'core') {
        Add_Filter_Plugin('Filter_Plugin_Zbp_CheckValidCode', 'lightning_check_captcha');
    }
}

function UninstallPlugin_Lightning()
{
    return;
}
