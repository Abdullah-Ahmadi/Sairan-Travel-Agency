'use strict';
const one = selector => document.querySelector(selector);
const all = selector => [...document.querySelectorAll(selector)];
const normalize = text => text.trim().toLowerCase().replace(/[۰-۹٠-٩]/g, digit => digit.charCodeAt(0) & 15)
  .replace(/ي/g, 'ی').replace(/ك/g, 'ک').replace(/\u200c/g, '');

function theme(dark) {
  document.body.classList.toggle('dark', dark);
  one('#theme').setAttribute('aria-pressed', String(dark));
  one('#theme .mi').textContent = dark ? 'light_mode' : 'dark_mode';
}
try { theme(localStorage.getItem('sairan-dark') === '1'); } catch {}
one('#theme').onclick = () => {
  const dark = !document.body.classList.contains('dark');
  theme(dark);
  try { localStorage.setItem('sairan-dark', dark ? '1' : '0'); } catch {}
};
const mobile = matchMedia('(max-width: 920px)');
function drawer(open) {
  document.body.classList.toggle('open', open);
  one('#shade').hidden = !open;
  one('.drawer').setAttribute('aria-expanded', String(open));
  if (open) one('#find').focus();
}
one('.drawer').onclick = () => drawer(one('#shade').hidden);
one('#shade').onclick = () => drawer(false);
mobile.onchange = () => drawer(false);
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && !one('#shade').hidden) {
    drawer(false);
    one('.drawer').focus();
  }
});
one('#find').oninput = e => {
  const term = normalize(e.target.value);
  all('nav a').forEach(a => a.hidden = !normalize(a.textContent).includes(term));
  all('nav section').forEach(section => section.hidden = !section.querySelector('a:not([hidden])'));
  one('#no-section').hidden = !!one('nav a:not([hidden])');
};
const current = one('nav [aria-current]');
if (current) one('aside').scrollTop = Math.max(0, current.offsetTop - one('aside').clientHeight / 2);
all('.badge').forEach(el => {
  const value = el.textContent;
  if (/لغو|غیرفعال|رد شده|معوق|بالا|پرداخت نشده/.test(value)) el.classList.add('negative');
  else if (/انتظار|بررسی|جزئی|پیگیری|متوسط/.test(value)) el.classList.add('pending');
  else if (/فعال|تأیید|تایید|پرداخت شده|انجام|بسته|تکمیل|صادر/.test(value)) el.classList.add('positive');
});

if (one('#records')) {
  const dialog = one('#editor');
  const inputs = all('#editor .fields input');
  const labels = all('#editor label span').map(label => label.textContent);
  const rows = all('#records tbody tr').map(el => {
    const values = JSON.parse(el.dataset.values);
    return {el, values, search: normalize(values.join(' '))};
  });
  const filters = all('.filters select');
  let matches = rows;
  let page = 0;
  const size = 10;

  function render() {
    rows.forEach(row => row.el.hidden = true);
    const first = page * size;
    const last = Math.min(first + size, matches.length);
    matches.slice(first, last).forEach(row => row.el.hidden = false);
    one('#empty').hidden = matches.length > 0;
    one('#prev').disabled = page === 0;
    one('#next').disabled = last >= matches.length;
    one('#count').textContent = matches.length
      ? faNum(first + 1) + ' تا ' + faNum(last) + ' از ' + faNum(matches.length) : '';
  }
  function filter() {
    const query = normalize(one('#search').value);
    matches = rows.filter(row => row.search.includes(query) &&
      filters.every(s => !s.value || row.values[s.dataset.col] === s.value));
    page = 0;
    render();
  }
  one('#search').oninput = filter;
  filters.forEach(s => s.onchange = filter);
  one('#prev').onclick = () => { page--; render(); };
  one('#next').onclick = () => { page++; render(); };
  filter();

  function openRecord(mode, row) {
    const deleting = mode === 'delete';
    const viewing = mode === 'view';
    const values = row ? row.values : [];
    one('#dialog-title').textContent = mode === 'new' ? one('#add').lastChild.textContent.trim()
      : ({view: 'جزئیات', edit: 'ویرایش', delete: 'حذف'})[mode];
    one('#editor [name=id]').value = row ? row.el.dataset.id : '';
    one('#editor [name=action]').value = deleting ? 'delete' : 'save';
    one('#confirm').textContent = deleting ? 'آیا «' + values[0] + '» حذف شود؟' : '';
    one('#confirm').hidden = !deleting;
    one('#editor .fields').hidden = deleting;
    inputs.forEach((input, index) => {
      input.value = row ? values[index] || '' : input.dataset.default;
      input.readOnly = viewing;
      input.disabled = deleting;
      input.parentElement.hidden = viewing && !input.value;
    });
    one('#save').hidden = viewing;
    one('#save').classList.toggle('remove', deleting);
    one('#save').textContent = deleting ? 'حذف' : 'ذخیره';
    dialog.showModal();
    if (viewing || deleting) one('[data-close]').focus();
    else (inputs.find(input => !input.value) || inputs[0]).focus();
    dialog.scrollTop = 0;
  }
  rows.forEach(row => row.el.querySelectorAll('[data-op]').forEach(button => {
    button.onclick = () => openRecord(button.dataset.op, row);
  }));
  all('[data-close]').forEach(button => button.onclick = () => dialog.close());
  if (one('#add')) one('#add').onclick = () => openRecord('new');
  const params = new URLSearchParams(location.search);
  const item = rows.find(row => row.el.dataset.id === params.get('view'));
  if (item) openRecord('view', item);
  else if (params.has('new') && one('#add')) openRecord('new');
  if (dialog.open) {
    params.delete('offer');
    params.delete('view');
    params.delete('new');
    history.replaceState(null, '', '?' + params);
  }
  one('#print').onclick = () => window.print();
  window.addEventListener('beforeprint', () => matches.forEach(row => row.el.hidden = false));
  window.addEventListener('afterprint', render);
  one('#export').onclick = () => {
    const quote = text => {
      const safe = /^[\s\u0000-\u001f]*[=+\-@]/.test(text) ? "'" + text : text;
      return '"' + safe.replace(/"/g, '""') + '"';
    };
    const csv = [labels, ...matches.map(row => row.values)]
      .map(line => labels.map((_, i) => quote(line[i] || '')).join(',')).join('\r\n');
    const link = document.createElement('a');
    link.href = URL.createObjectURL(new Blob(['\uFEFF', csv], {type: 'text/csv;charset=utf-8'}));
    link.download = 'Sairan-' + params.get('page') + '.csv';
    link.click();
    setTimeout(() => URL.revokeObjectURL(link.href), 1000);
  };
}
