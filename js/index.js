// التاريخ الحالي
const d = new Date();
document.getElementById('todayDate').textContent =
  '📅 ' + d.toLocaleDateString('ar-EG', { weekday:'long', year:'numeric', month:'long', day:'numeric' });

// عدّاد متحرك للأرقام
document.querySelectorAll('.count').forEach(el => {
  const to = +el.dataset.to; let n = 0;
  const step = Math.max(1, Math.ceil(to / 60));
  const t = setInterval(() => { n = Math.min(to, n + step); el.textContent = n; if (n >= to) clearInterval(t); }, 25);
});

// زر العودة للأعلى
const btn = document.getElementById('toTop');
window.addEventListener('scroll', () => { btn.style.display = window.scrollY > 400 ? 'block' : 'none'; });
btn.addEventListener('click', () => { location.hash = 'top'; });
