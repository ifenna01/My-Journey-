// Client-side checks. They mirror the server rules (R15) and only save a round trip;
// the server always checks again.
(function () {
  var form = document.getElementById('translate-form');
  if (!form) return;
  var box = document.getElementById('client-error');
  var MIN = 1, MAX = 200;

  function check(raw, type) {
    var s = raw.trim();
    if (s === '') return 'Please enter a value.';
    if (type === 'money') {
      s = s.replace(/^(₦|NGN|N)\s*/i, '').trim().replace(/\.00$/, '');
    }
    if (s.indexOf('-') !== -1) return 'Negative numbers are not supported.';
    if (s.indexOf('.') !== -1) return 'Only whole numbers are supported (no decimals or kobo).';
    if (s.indexOf(',') !== -1) {
      if (/^\d{1,3}(,\d{3})+$/.test(s)) { s = s.replace(/,/g, ''); }
      else return 'Commas must group digits in threes, for example 1,000.';
    }
    if (!/^\d+$/.test(s)) return 'Enter digits only.';
    if (s.length > 1 && s.charAt(0) === '0') return 'Remove the leading zero.';
    if (s.length > 7 || parseInt(s, 10) < MIN || parseInt(s, 10) > MAX) return 'The supported range is ' + MIN + ' to ' + MAX + '.';
    return '';
  }

  form.addEventListener('submit', function (ev) {
    var type = form.querySelector('input[name=type]:checked').value;
    var msg = check(document.getElementById('value').value, type);
    if (msg) {
      ev.preventDefault();
      box.textContent = msg;
      box.hidden = false;
    }
  });
})();
