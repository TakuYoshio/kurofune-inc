/**
 * Feature（KUROFUNE PASSPORT の各機能）の画面を拡大表示するポップアップ
 * parts/feature-mock.php の [data-feature-zoom] を押すと、画面全体を #feature-lightbox に表示する。
 * スマホ画面は iPhone の枠（#feature-lightbox-phone）、PCの管理画面はシンプルな枠で表示。
 */
(function () {
  var box = document.getElementById('feature-lightbox');
  if (!box) return;
  var body = box.querySelector('.feature-lightbox__body');
  var closeBtn = box.querySelector('.feature-lightbox__close');
  var phoneTpl = document.getElementById('feature-lightbox-phone');
  var lastFocus = null;

  function open(trigger) {
    var type = trigger.getAttribute('data-type');
    var src = trigger.getAttribute('data-src');
    var alt = trigger.getAttribute('data-alt') || '';
    body.innerHTML = '';
    var img;
    if (type === 'phone' && phoneTpl) {
      body.appendChild(phoneTpl.content.cloneNode(true));
      img = body.querySelector('.iphone__screen img');
      img.removeAttribute('loading');
    } else {
      var frame = document.createElement('div');
      frame.className = 'feature-lightbox__laptop';
      img = document.createElement('img');
      frame.appendChild(img);
      body.appendChild(frame);
    }
    img.src = src;
    img.alt = alt;
    box.classList.toggle('is-laptop', type !== 'phone');
    lastFocus = trigger.classList.contains('feature-mock__zoom')
      ? trigger.parentNode.querySelector('.feature-mock__open')
      : trigger;
    box.hidden = false;
    document.documentElement.classList.add('is-feature-lightbox-open');
    requestAnimationFrame(function () { box.classList.add('is-open'); });
    closeBtn.focus();
  }

  function close() {
    if (box.hidden) return;
    box.classList.remove('is-open');
    box.hidden = true;
    body.innerHTML = '';
    document.documentElement.classList.remove('is-feature-lightbox-open');
    if (lastFocus) lastFocus.focus();
  }

  document.addEventListener('click', function (e) {
    var trigger = e.target.closest('[data-feature-zoom]');
    if (trigger) {
      e.preventDefault();
      open(trigger);
    }
  });
  closeBtn.addEventListener('click', close);
  // 背景（画像の外側）を押したら閉じる
  box.addEventListener('click', function (e) {
    if (!e.target.closest('.iphone, .feature-lightbox__laptop, .feature-lightbox__close')) close();
  });
  document.addEventListener('keydown', function (e) {
    if (box.hidden) return;
    if (e.key === 'Escape') close();
    // フォーカスをポップアップ内に留める（中で操作できるのは閉じるボタンだけ）
    if (e.key === 'Tab') {
      e.preventDefault();
      closeBtn.focus();
    }
  });
})();
