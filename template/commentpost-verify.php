{* Template Name:评论验证码 *}
{php}
$np_cv_mode = (string) lightning_get('cmt_verify');
{/php}
{if $option["ZC_COMMENT_VERIFY_ENABLE"] && !$zbp.CheckRights("NoValidCode")}
{if $np_cv_mode == "off"}
{elseif $np_cv_mode == "click"}
<div class="np-form-row np-form-verify np-verify-click">
  <input type="hidden" name="inpVerify" id="inpVerify" value="{php}echo lightning_cmt_token();{/php}" />
  <input type="text" name="np_mail" class="np-hp" value="" tabindex="-1" autocomplete="off" aria-hidden="true" />
  <button type="button" class="np-robot" data-np-robot>
    <span class="np-robot-box"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.6l4.3 4.3L19 7"/></svg></span>
    <span class="np-robot-t">我不是机器人</span>
    <span class="np-robot-s">轻松一点，不用辨认字符</span>
  </button>
</div>
{else}
<div class="np-form-row np-form-verify">
  <input type="text" name="inpVerify" id="inpVerify" class="np-input np-input-verify" value="" placeholder="验证码" autocomplete="off" required />
  <img class="np-verify-img" src="{$article.ValidCodeUrl}" alt="验证码" title="看不清？点一下换一张" onclick="javascript:this.src='{$article.ValidCodeUrl}&amp;tm='+Math.random();" />
  <span class="np-form-hint">填写右侧图片中的字符</span>
</div>
{/if}
{/if}
