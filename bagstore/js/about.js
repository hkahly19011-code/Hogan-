// أكورديون الأسئلة الشائعة
document.querySelectorAll('.faq-q').forEach(b =>
  b.addEventListener('click', () => b.parentElement.classList.toggle('open')));
// تحديد صف في جدول الدليل عند الضغط عليه
document.querySelectorAll('#guideTable tbody tr').forEach(tr =>
  tr.addEventListener('click', () => {
    document.querySelectorAll('#guideTable tr.picked').forEach(r => r.classList.remove('picked'));
    tr.classList.add('picked');
  }));
