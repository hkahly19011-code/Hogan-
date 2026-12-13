const qtyEl = document.getElementById('qty');
if (qtyEl) {
  const price = +document.getElementById('price').dataset.price;
  const wa = document.getElementById('waBtn');
  let q = 1;
  function update() {
    qtyEl.textContent = q;
    document.getElementById('total').textContent = (price * q).toLocaleString('en-US');
    const msg = `مرحبًا، أريد طلب: ${wa.dataset.name}\nالكمية: ${q}\nالإجمالي: ${price * q} ج.م`;
    wa.href = `https://wa.me/${wa.dataset.wa}?text=${encodeURIComponent(msg)}`;
  }
  document.getElementById('plus').onclick = () => { q++; update(); };
  document.getElementById('minus').onclick = () => { if (q > 1) q--; update(); };
  document.getElementById('mainImg').onclick = e => e.target.classList.toggle('zoomed');
  update();
}
