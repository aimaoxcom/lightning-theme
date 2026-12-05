{* Template Name:评论发布框 *}
<div class="np-gb-form np-comment-form" id="divCommentPost">
  <h2 class="np-gb-form-t"><a name="comment"></a>发表评论
    <a rel="nofollow" class="np-cancel-reply" id="cancel-reply" href="#divCommentPost" style="display:none;">取消回复</a>
  </h2>
  <div class="np-gb-replying" id="npCmtReplyTo" style="display:none;"></div>
  <form id="frmSumbit" target="_self" method="post" action="{$article.CommentPostUrl}">
    <input type="hidden" name="inpId" id="inpId" value="{$article.ID}" />
    <input type="hidden" name="inpRevID" id="inpRevID" value="0" />
    {if $user.ID>0}
    <input type="hidden" name="inpName" id="inpName" value="{$user.StaticName}" />
    <input type="hidden" name="inpEmail" id="inpEmail" value="{$user.Email}" />
    <input type="hidden" name="inpHomePage" id="inpHomePage" value="{$user.HomePage}" />
    {else}
    <div class="np-gb-field">
      <label for="inpName">昵称（必填）</label>
      <input type="text" name="inpName" id="inpName" class="np-input" value="" placeholder="怎么称呼你" maxlength="24" required />
    </div>
    <div class="np-gb-field">
      <label for="inpEmail">邮箱（选填，不会公开）</label>
      <input type="text" name="inpEmail" id="inpEmail" class="np-input" value="" placeholder="只用于回信" maxlength="60" />
    </div>
    <div class="np-gb-field">
      <label for="inpHomePage">网址（选填）</label>
      <input type="text" name="inpHomePage" id="inpHomePage" class="np-input" value="" placeholder="https://" maxlength="100" />
    </div>
    {template:commentpost-verify}
    {/if}
    <div class="np-gb-field">
      <label for="txaArticle">评论内容</label>
      <textarea name="txaArticle" id="txaArticle" class="np-textarea" rows="5" placeholder="说点什么…" required></textarea>
      <div class="np-gb-count">已输入 <span id="npCmtCount">0</span> 字</div>
    </div>
    <p class="np-gb-actions">
      <input name="sumbit" type="submit" value="提交评论" class="np-btn-primary np-gb-submit" onclick="return zbp.comment.post()" />
      <span class="np-gb-hint">请文明发言，邮箱不会被公开。</span>
    </p>
  </form>
</div>
<script>
(function () {
  let ta = document.getElementById('txaArticle');
  let cnt = document.getElementById('npCmtCount');
  function count() { if (ta && cnt) { cnt.textContent = ta.value.length; } }
  if (ta) { ta.addEventListener('input', count); count(); }

  let replyTo = document.getElementById('npCmtReplyTo');
  let cancel = document.getElementById('cancel-reply');
  let rev = document.getElementById('inpRevID');

  document.querySelectorAll('.np-comment-reply').forEach(function (link) {
    link.addEventListener('click', function () {
      let id = link.getAttribute('data-cmt-id') || '';
      let name = link.getAttribute('data-cmt-name') || '';
      if (replyTo) {
        replyTo.style.display = 'block';
        replyTo.textContent = '正在回复 @' + name + (id ? '（#' + id + '）' : '');
      }
      if (cancel) { cancel.style.display = 'inline'; }
      if (ta) { ta.focus(); }
    });
  });

  if (cancel) {
    cancel.addEventListener('click', function () {
      if (replyTo) { replyTo.style.display = 'none'; replyTo.textContent = ''; }
      if (rev) { rev.value = '0'; }
    });
  }
})();
</script>
