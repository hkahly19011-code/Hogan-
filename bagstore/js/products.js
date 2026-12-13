const cards = [...document.querySelectorAll('.card')];
const grid = document.getElementById('grid');
const search = document.getElementById('search');
const sort = document.getElementById('sort');
const filters = document.getElementById('filters');
let current = filters.dataset.initial || 'all';

function render() {
  const q = search.value.trim();
  let shown = 0;
  cards.forEach(c => {
    const ok = (current === 'all' || c.dataset.cat === current) && c.dataset.name.includes(q);
    c.style.display = ok ? '' : 'none';
    if (ok) shown++;
  });
  document.getElementById('empty').style.display = shown ? 'none' : 'block';
  filters.querySelectorAll('button').forEach(b => b.classList.toggle('active', b.dataset.cat === current));
}
filters.addEventListener('click', e => { if (e.target.dataset.cat) { current = e.target.dataset.cat; render(); } });
search.addEventListener('input', render);
sort.addEventListener('change', () => {
  const arr = [...cards];
  if (sort.value === 'low') arr.sort((a, b) => a.dataset.price - b.dataset.price);
  else if (sort.value === 'high') arr.sort((a, b) => b.dataset.price - a.dataset.price);
  arr.forEach(c => grid.appendChild(c));
});
render();
