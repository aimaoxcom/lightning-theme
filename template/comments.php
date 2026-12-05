{* Template Name:评论区 *}
<section class="np-comments" id="comments">
{if $socialcomment}
{$socialcomment}
{else}
  <h2 class="np-comments-title">评论{if $article.CommNums}<span>{$article.CommNums}</span>{/if}</h2>
  <label id="AjaxCommentBegin"></label>
  <div class="np-cmt-list">
    {foreach $comments as $key => $comment}
    {template:comment}
    {/foreach}
  </div>
  <label id="AjaxCommentEnd"></label>
  <div class="np-comments-pagebar">{template:pagebar}</div>
  {if !$article.IsLock}
  {template:commentpost}
  {else}
  <p class="np-comments-closed">该文章的评论已关闭。</p>
  {/if}
{/if}
</section>
