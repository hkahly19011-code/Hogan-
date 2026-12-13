const form = document.getElementById('contactForm');
function check(id, errId, test, text) {
  const el = document.getElementById(id), err = document.getElementById(errId);
  const bad = !test(el.value.trim());
  el.classList.toggle('invalid', bad);
  err.textContent = bad ? text : '';
  return !bad;
}
form.addEventListener('submit', e => {
  const a = check('name', 'nameErr', v => v.length >= 3, 'الاسم لازم 3 حروف على الأقل');
  const b = check('phone', 'phoneErr', v => /^[0-9+]{8,15}$/.test(v), 'رقم الموبايل غير صحيح');
  const c = check('message', 'msgErr', v => v.length >= 5, 'اكتب رسالة لا تقل عن 5 حروف');
  if (!(a && b && c)) e.preventDefault();
});
['name', 'phone', 'message'].forEach(id =>
  document.getElementById(id).addEventListener('input', () => form.querySelector('.alert')?.remove()));
