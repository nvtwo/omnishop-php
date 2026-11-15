// Catalog page: fetches products from the (intentionally vulnerable) filter API
// and renders them safely using textContent (this page itself is not the XSS flaw).

const grid = document.getElementById('productGrid');
const categoryFilter = document.getElementById('categoryFilter');
const searchInput = document.getElementById('searchInput');
const sortSelect = document.getElementById('sortSelect');

function loadProducts() {
  const params = new URLSearchParams({
    category: categoryFilter.value,
    search: searchInput.value,
    sort: sortSelect.value
  });

  fetch('/api/catalog_filter.php?' + params.toString())
    .then(res => res.json())
    .then(data => {
      grid.innerHTML = '';
      if (!data.success) {
        grid.innerHTML = '<p>Could not load products (' + (data.error || 'query error') + ').</p>';
        return;
      }
      if (data.products.length === 0) {
        grid.innerHTML = '<p>No products found.</p>';
        return;
      }
      data.products.forEach(p => {
        const a = document.createElement('a');
        a.className = 'product-card';
        a.href = '/product.php?id=' + encodeURIComponent(p.id);

        const thumb = document.createElement('div');
        thumb.className = 'product-thumb';

        const img = document.createElement('img');
        img.className = 'product-image';
        img.src = '/images/products/' + encodeURIComponent(p.image);
        img.alt = p.name;
        img.loading = 'lazy';

        thumb.appendChild(img);

        const name = document.createElement('p');
        name.className = 'product-name';
        name.textContent = p.name;

        const cat = document.createElement('p');
        cat.className = 'product-category';
        cat.textContent = p.category;

        const price = document.createElement('p');
        price.className = 'product-price';
        price.textContent = 'RM ' + Number(p.price).toFixed(2);

        a.append(thumb, name, cat, price);
        grid.appendChild(a);
      });
    })
    .catch(err => {
      grid.innerHTML = '<p>Error loading products.</p>';
      console.error(err);
    });
}

categoryFilter.addEventListener('change', loadProducts);
searchInput.addEventListener('input', () => {
  clearTimeout(window.__searchDebounce);
  window.__searchDebounce = setTimeout(loadProducts, 250);
});
sortSelect.addEventListener('change', loadProducts);

loadProducts();
