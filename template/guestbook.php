{* Template Name:留言本 * Template Type: page *}
<!DOCTYPE html>
<html lang="{$lang['lang_bcp47']}">
<head>
{template:header}
</head>
<body class="np-body np-gb-page">
<a class="np-skip" href="#main">跳到正文</a>
{template:topbar}

{php}
$np_gb = lightning_gb_wall($article);
$np_gb_html = $np_gb['html'];
$np_gb_page = $np_gb['page'];
$np_gb_pages = $np_gb['pages'];
$np_gb_max = $np_gb['max'];
$np_gb_nick_mode = $np_gb['nick_mode'];
$np_gb_nick_default = htmlspecialchars($np_gb['nick_default'], ENT_QUOTES, 'UTF-8');
$np_gb_mail_mode = $np_gb['mail_mode'];
$np_gb_verify_off = !empty($np_gb['verify_off']);
$np_gb_title = trim((string) lightning_get('gb_title'));
if ($np_gb_title === '') { $np_gb_title = $article->Title; }
$np_gb_title = htmlspecialchars($np_gb_title, ENT_QUOTES, 'UTF-8');
$np_gb_desc = trim((string) lightning_get('gb_desc'));
if ($np_gb_desc === '') { $np_gb_desc = '想说什么都可以写在这里，看到都会回。'; }
$np_gb_desc = htmlspecialchars($np_gb_desc, ENT_QUOTES, 'UTF-8');
$np_gb_stat = '共 ' . $np_gb['total'] . ' 条留言';
{/php}

<main id="main" class="np-wrap np-gb-wrap">
  {if $np_gb_on}
  <section class="np-tags-hero np-gb-hero">
    <div class="np-tags-hero-in">
      <h1 class="np-tags-h1">{$np_gb_title}</h1>
      <p class="np-tags-desc">{$np_gb_desc}</p>
      <div class="np-tags-meta">
        <span>{$np_gb_stat}</span>
        {if $np_gb_pages > 1}<span class="np-tags-dot">·</span><span>第 {$np_gb_page} / {$np_gb_pages} 页</span>{/if}
      </div>
      <div class="np-gb-hero-actions">
        <a class="np-gb-hero-btn" href="#gbform">我要留言</a>
      </div>
    </div>
  </section>

  <div class="np-gb-main">
    <section class="np-gb-wall" id="wall">
      {$np_gb_html}
    </section>

    <aside class="np-gb-side" id="gbform">
      <div class="np-gb-note">
        <h2 class="np-gb-note-t">留言须知</h2>
        <div class="np-gb-note-body">{php}echo lightning_gb_notice_html();{/php}</div>
      </div>

      {if $article.IsLock}
      <div class="np-gb-form np-gb-closed">留言已关闭。</div>
      {else}
      <div class="np-gb-form">
        <h2 class="np-gb-form-t">写下你的留言
          <a rel="nofollow" class="np-gb-cancel" id="cancel-reply" href="#gbform" style="display:none;">取消回复</a>
        </h2>
        <div class="np-gb-replying" id="npGbReplyTo" style="display:none;"></div>
        <form id="frmSumbit" target="_self" method="post" action="{$article.CommentPostUrl}">
          <input type="hidden" name="inpId" id="inpId" value="{$article.ID}" />
          <input type="hidden" name="inpRevID" id="inpRevID" value="0" />

          {if $user.ID>0}
          <input type="hidden" name="inpName" id="inpName" value="{$user.StaticName}" />
          <input type="hidden" name="inpEmail" id="inpEmail" value="{$user.Email}" />
          <input type="hidden" name="inpHomePage" id="inpHomePage" value="{$user.HomePage}" />
          {else}
          {if $np_gb_nick_mode=='hidden'}
          <input type="hidden" name="inpName" id="inpName" value="{$np_gb_nick_default}" />
          {else}
          <div class="np-gb-field">
            <label for="inpName">昵称{if $np_gb_nick_mode=='required'}（必填）{else}（选填）{/if}</label>
            <input type="text" name="inpName" id="inpName" class="np-input" value=""
              placeholder="{$np_gb_nick_default}"
              data-default="{$np_gb_nick_default}"
              {if $np_gb_nick_mode=='required'}required{/if} maxlength="24" />
          </div>
          {/if}

          {if $np_gb_mail_mode=='hidden'}
          <input type="hidden" name="inpEmail" id="inpEmail" value="" />
          {else}
          <div class="np-gb-field">
            <label for="inpEmail">邮箱{if $np_gb_mail_mode=='required'}（必填）{else}（选填）{/if}</label>
            <input type="text" name="inpEmail" id="inpEmail" class="np-input" value=""
              placeholder="不会公开，只用于回信"
              data-mail-mode="{$np_gb_mail_mode}"
              {if $np_gb_mail_mode=='required'}required{/if} maxlength="60" />
          </div>
          {/if}
          <input type="hidden" name="inpHomePage" id="inpHomePage" value="" />
          {/if}

          {if $np_gb_verify_off}
          <input type="hidden" name="npGbNoVerify" value="{php}echo lightning_gb_verify_token($article->ID);{/php}" />
          {else}
          {template:commentpost-verify}
          {/if}

          <div class="np-gb-field">
            <label for="txaArticle">留言内容</label>
            <textarea name="txaArticle" id="txaArticle" class="np-textarea" rows="5"
              maxlength="{$np_gb_max}" placeholder="说点什么…" required></textarea>
            <div class="np-gb-count"><span id="npGbCount">0</span> / {$np_gb_max}</div>
          </div>

          <p class="np-gb-actions">
            <input name="sumbit" type="submit" value="提交留言" class="np-btn-primary np-gb-submit"
              onclick="return npGbSubmit(this)" />
            <span class="np-gb-hint">提交后需审核，通过后显示。</span>
          </p>
        </form>
      </div>
      {/if}
    </aside>
  </div>
  {else}
  <article class="np-article np-article-page">
    <header class="np-article-head">
      <h1 class="np-article-title">{$article.Title}</h1>
    </header>
    <div class="np-article-body">{$article.Content}</div>
    {template:comments}
  </article>
  {/if}
</main>

{template:footer}

<script>
(function () {
  let ta = document.getElementById('txaArticle');
  let cnt = document.getElementById('npGbCount');

  function count() { if (ta && cnt) { cnt.textContent = ta.value.length; } }
  if (ta) { ta.addEventListener('input', count); count(); }

  window.npGbSubmit = function () {
    let name = document.getElementById('inpName');
    let mail = document.getElementById('inpEmail');
    if (name && !name.value.trim()) {
      name.value = name.getAttribute('data-default') || '路过的朋友';
    }
    if (mail) {
      let mm = mail.getAttribute('data-mail-mode');
      let v = (mail.value || '').trim();
      if (mm === 'required' && !v) {
        alert('请填写邮箱');
        mail.focus();
        return false;
      }
      if (v && !/^[\w-]+(\.[\w-]+)*@[\w-]+(\.[\w-]+)+$/.test(v)) {
        alert('邮箱格式不对');
        mail.focus();
        return false;
      }
    }
    if (window.zbp && zbp.comment && zbp.comment.post) {
      return zbp.comment.post();
    }
    return true;
  };

  /* 1.5.6：留言墙由服务端渲染，AJAX 成功后没有插入锚点。
     提交成功即刷新本页，并定位到刚发的那条（待审核则给提示）。 */
  function lightningGbMark(id) {
    try {
      sessionStorage.setItem('np_gb_just', id ? String(id) : '1');
    } catch (e) {}
  }

  if (window.zbp && zbp.plugin && zbp.plugin.on) {
    zbp.plugin.on('comment.post.success', 'npGbReload', function (t, resp) {
      let d = (resp && resp.data) ? resp.data : resp;
      lightningGbMark(d && d.ID ? d.ID : 0);
      window.location.reload();
    });
  }

  (function () {
    let just = null;
    try {
      just = sessionStorage.getItem('np_gb_just');
      sessionStorage.removeItem('np_gb_just');
    } catch (e) {}
    if (!just) { return; }

    let el = just !== '1' ? document.getElementById('gb' + just) : null;
    if (el) {
      el.scrollIntoView({ behavior: 'smooth', block: 'center' });
      el.style.transition = 'box-shadow .5s';
      el.style.boxShadow = '0 0 0 2px #f0a03c';
      setTimeout(function () { el.style.boxShadow = ''; }, 2400);
      return;
    }

    let form = document.querySelector('.np-gb-form');
    if (!form) { return; }
    let tip = document.createElement('div');
    tip.style.cssText = 'margin:0 0 14px;padding:10px 14px;border-radius:10px;background:#fff7ec;border:1px solid #f3dcc0;color:#8a5a20;font-size:13px;line-height:1.6;';
    tip.textContent = {if $user.ID>0}'留言已提交。'{else}'留言已提交，审核通过后会显示在留言墙。'{/if};
    form.insertBefore(tip, form.firstChild);
  })();

  document.querySelectorAll('.np-gb-body').forEach(function (el) {
    if ((el.textContent || '').length < 160) { return; }
    let lh = parseFloat(window.getComputedStyle(el).lineHeight) || 24;
    if (el.scrollHeight <= lh * 6 + 8) { return; }
    el.classList.add('is-clamp');
    let b = document.createElement('button');
    b.type = 'button';
    b.className = 'np-gb-more';
    b.textContent = '展开全文';
    b.addEventListener('click', function () {
      el.classList.toggle('is-clamp');
      b.textContent = el.classList.contains('is-clamp') ? '展开全文' : '收起';
    });
    el.parentNode.insertBefore(b, el.nextSibling);
  });

  let replyTo = document.getElementById('npGbReplyTo');
  let cancelReply = document.getElementById('cancel-reply');
  document.querySelectorAll('.np-gb-reply-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      let id = btn.getAttribute('data-id');
      let name = btn.getAttribute('data-name') || '';
      if (window.zbp && zbp.comment && zbp.comment.reply) {
        zbp.comment.reply(id);
      } else {
        let rev = document.getElementById('inpRevID');
        if (rev) { rev.value = id; }
      }
      if (replyTo) {
        replyTo.style.display = 'block';
        replyTo.textContent = '正在回复 @' + name + '（#' + id + '）';
      }
      if (cancelReply) { cancelReply.style.display = 'inline'; }
      if (ta) { ta.focus(); }
    });
  });
  if (cancelReply) {
    cancelReply.addEventListener('click', function () {
      if (replyTo) {
        replyTo.style.display = 'none';
        replyTo.textContent = '';
      }
    });
  }

  document.querySelectorAll('.np-gb-like').forEach(function (btn) {
    let id = btn.getAttribute('data-id');
    let num = btn.querySelector('.np-gb-like-num');
    let key = 'np_gb_like_' + id;
    let liked = false;
    try { liked = localStorage.getItem(key) === '1'; } catch (e) {}
    if (liked) { btn.classList.add('is-on'); num.textContent = '1'; }
    btn.addEventListener('click', function () {
      liked = !liked;
      try { liked ? localStorage.setItem(key, '1') : localStorage.removeItem(key); } catch (e) {}
      btn.classList.toggle('is-on', liked);
      num.textContent = liked ? '1' : '0';
    });
  });
})();
</script>
</body>
</html>
