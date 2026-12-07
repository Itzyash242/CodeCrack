(function () {
  'use strict';

  var SITE_NAME = 'CodeCrack';

  function initMenu() {
    var btn = document.querySelector('.menu-btn');
    var nav = document.getElementById('nav');
    if (btn && nav) {
      btn.addEventListener('click', function () {
        var open = nav.classList.toggle('open');
        btn.setAttribute('aria-expanded', open);
      });
    }
  }

  function initUI(root) {
    root.querySelectorAll('form[data-confirm]').forEach(function (f) {
      f.addEventListener('submit', function (ev) {
        if (!window.confirm(f.getAttribute('data-confirm'))) ev.preventDefault();
      });
    });

    root.querySelectorAll('[data-toggle-pw]').forEach(function (b) {
      b.addEventListener('click', function () {
        var input = document.getElementById(b.getAttribute('data-toggle-pw'));
        if (!input) return;
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        b.textContent = show ? 'Hide' : 'Show';
      });
    });

    root.querySelectorAll('form').forEach(function (f) {
      f.addEventListener('submit', function (ev) {
        if (ev.defaultPrevented) return;
        setTimeout(function () {
          f.querySelectorAll('button[type=submit]').forEach(function (s) { s.disabled = true; });
        }, 0);
      });
    });

    root.querySelectorAll('.quiz').forEach(function (box) {
      var answer = parseInt(box.getAttribute('data-answer'), 10);
      var result = box.querySelector('.quiz-result');
      box.querySelectorAll('[data-opt]').forEach(function (b) {
        b.addEventListener('click', function () {
          var ok = parseInt(b.getAttribute('data-opt'), 10) === answer;
          box.querySelectorAll('[data-opt]').forEach(function (x) { x.classList.remove('right', 'wrong'); });
          b.classList.add(ok ? 'right' : 'wrong');
          result.textContent = ok ? 'Correct! Well done.' : 'Not quite. Re-read the steps above and try again.';
          result.className = 'quiz-result ' + (ok ? 'ok' : 'bad');
        });
      });
    });

    root.querySelectorAll('[data-download-cert]').forEach(function (b) {
      b.addEventListener('click', function () { downloadCertificate(); });
    });

    root.querySelectorAll('[data-print]').forEach(function (b) {
      b.addEventListener('click', function () { window.print(); });
    });
  }

  function downloadCertificate() {
    var box = document.getElementById('certificate');
    if (!box) return;
    var txt = function (sel) { var n = box.querySelector(sel); return n ? n.textContent.trim() : ''; };
    var W = 1650, H = 1275, c = document.createElement('canvas');
    c.width = W; c.height = H;
    var x = c.getContext('2d'), brand = '#3B4CCA', ink = '#222', muted = '#555';
    var sans = "'Inter', 'Segoe UI', Arial, sans-serif", head = "'Sora', 'Inter', 'Segoe UI', Arial, sans-serif", serif = "Georgia, 'Times New Roman', serif";
    var script = "'Segoe Script', 'Brush Script MT', 'Lucida Handwriting', 'Snell Roundhand', cursive";
    x.fillStyle = '#FCFCFB'; x.fillRect(0, 0, W, H);
    x.strokeStyle = '#D8D8D8'; x.lineWidth = 2; x.strokeRect(14, 14, W - 28, H - 28);
    x.textBaseline = 'middle'; x.textAlign = 'left';
    var put = function (t, px, py, font, color, align) { x.font = font; x.fillStyle = color; x.textAlign = align || 'left'; x.fillText(t, px, py); };
    var fit = function (t, font, size, min, maxw) { do { x.font = font.replace('{s}', size); size -= 2; } while (x.measureText(t).width > maxw && size > min); return x.font; };

    var bx = 1090, bw = 390;
    var g = x.createLinearGradient(bx, 0, bx + bw, 0); g.addColorStop(0, '#D5D8DC'); g.addColorStop(1, '#DEE0E4');
    x.fillStyle = g; x.beginPath(); x.moveTo(bx, 14); x.lineTo(bx + bw, 14); x.lineTo(bx + bw, 960); x.lineTo(bx + bw / 2, 1050); x.lineTo(bx, 960); x.closePath(); x.fill();
    var cx = bx + bw / 2;
    put('COURSE', cx, 215, '600 36px ' + serif, ink, 'center'); put('CERTIFICATE', cx, 268, '600 36px ' + serif, ink, 'center');
    var cy = 600;
    x.fillStyle = '#ECEDEF'; x.strokeStyle = '#333'; x.lineWidth = 4; x.beginPath(); x.arc(cx, cy, 160, 0, Math.PI * 2); x.fill(); x.stroke();
    x.lineWidth = 2.5; x.beginPath(); x.arc(cx, cy, 112, 0, Math.PI * 2); x.stroke();
    var ring = 'CODECRACK  \u00B7  COURSE CERTIFICATE  \u00B7  ', n = ring.length;
    x.font = '600 24px ' + serif; x.fillStyle = '#333'; x.textAlign = 'center';
    for (var i = 0; i < n; i++) {
      var ang = -Math.PI / 2 + i * 2 * Math.PI / n;
      x.save(); x.translate(cx, cy); x.rotate(ang + Math.PI / 2); x.fillText(ring.charAt(i), 0, -134); x.restore();
    }
    put('</>', cx, cy - 22, '700 54px ui-monospace, Consolas, monospace', brand, 'center');
    put(SITE_NAME, cx, cy + 34, '700 32px ' + head, '#101828', 'center');

    x.fillStyle = brand; x.beginPath(); x.roundRect ? x.roundRect(130, 130, 104, 104, 22) : x.rect(130, 130, 104, 104); x.fill();
    put('</>', 182, 183, '700 40px ui-monospace, Consolas, monospace', '#fff', 'center');
    put(SITE_NAME, 256, 184, '700 92px ' + head, '#101828');

    put(txt('.cert-date'), 130, 330, '28px ' + sans, muted);
    var name = txt('.cert-name');
    x.font = fit(name, '400 {s}px ' + sans, 72, 36, 900); x.fillStyle = ink; x.textAlign = 'left'; x.fillText(name, 130, 445);
    put('has successfully completed', 130, 520, '27px ' + sans, muted);
    var course = txt('.cert-course');
    x.font = fit(course, '{s}px ' + serif, 52, 28, 900); x.fillStyle = ink; x.textAlign = 'left'; x.fillText(course, 130, 612);
    put(txt('.cert-desc'), 130, 672, '25px ' + sans, muted);
    put(txt('.cert-meta'), 130, 716, '25px ' + sans, muted);

    put(txt('.cert-author'), 130, 985, '70px ' + script, '#1B1F3B');
    x.strokeStyle = '#222'; x.lineWidth = 2; x.beginPath(); x.moveTo(130, 1030); x.lineTo(640, 1030); x.stroke();
    put(txt('.cert-author'), 130, 1062, '600 24px ' + sans, ink);
    put(txt('.cert-role'), 130, 1096, '22px ' + sans, muted);

    put(txt('.cert-serial'), W - 130, 1150, '20px ui-monospace, Consolas, monospace', muted, 'right');
    put(SITE_NAME + ' has confirmed the completion of this course', W - 130, 1184, '18px ' + sans, muted, 'right');
    put('by the individual named above.', W - 130, 1210, '18px ' + sans, muted, 'right');

    var a = document.createElement('a');
    a.download = 'CodeCrack-certificate-' + txt('.cert-serial').replace('Certificate ID: ', '') + '.png';
    a.href = c.toDataURL('image/png');
    document.body.appendChild(a); a.click(); a.remove();
  }

  document.addEventListener('DOMContentLoaded', function () {
    initMenu();
    initUI(document);
  });
  window.addEventListener('pageshow', function (ev) { if (ev.persisted) location.reload(); });
})();
