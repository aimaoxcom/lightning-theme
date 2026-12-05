{* Template Name:单条评论 *}
<article class="np-gb-card np-cmt" id="cmt{$comment.ID}">
  <header class="np-gb-head">
    <img class="np-comment-avatar" src="{$comment.Author.Avatar}" alt="{$comment.Author.StaticName}" width="40" height="40" loading="lazy" />
    <div class="np-gb-who">
      <b>{$comment.Author.StaticName}</b>
      <span>{$comment.Time("Y-m-d H:i")}</span>
    </div>
  </header>
  <div class="np-gb-body">{$comment.Content}</div>
  {if $comment.Comments}
  <div class="np-cmt-kids">
    {foreach $comment.Comments as $comment}
    {template:comment}
    {/foreach}
  </div>
  {/if}
  <footer class="np-gb-foot">
    <a class="np-gb-act np-comment-reply" href="#divCommentPost" data-cmt-id="{$comment.ID}" data-cmt-name="{$comment.Author.StaticName}" onclick="zbp.comment.reply('{$comment.ID}');return false;"><span class="np-gb-act-ico">↩</span>回复</a>
  </footer>
</article>
