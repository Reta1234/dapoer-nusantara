document.addEventListener('DOMContentLoaded', () => {

  /* ================= FADE UP ================= */
  const elements = document.querySelectorAll('.fade-up');

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('show');
      }
    });
  }, { threshold: 0.2 });

  elements.forEach(el => observer.observe(el));


  /* ================= HERO CAROUSEL ================= */
  const slides = document.querySelectorAll('.hero-slide');
  let index = 0;

  if (slides.length > 1) {
    setInterval(() => {
      slides[index].classList.remove('active');
      index = (index + 1) % slides.length;
      slides[index].classList.add('active');
    }, 5000);
  }


  /* ================= ADD TO CART ================= */
  document.querySelectorAll('.btn-add-cart').forEach(btn => {
    btn.addEventListener('click', e => {
      e.preventDefault();

      const id = btn.dataset.id;

      fetch('cart_add.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: `id=${id}`
      })
      .then(res => res.json())
      .then(data => {
        const badge = document.getElementById('cartCount');
        if (badge) badge.textContent = data.total;
      });
    });
  });

});

  /* ================= NAVBAR MOBILE TOGGLE ================= */
  (function setupNavToggle(){
    const nav = document.querySelector('.navbar');
    if(!nav) return;
    // create toggle button
    const btn = document.createElement('button');
    btn.className = 'nav-toggle';
    btn.setAttribute('aria-label', 'Toggle menu');
    btn.innerHTML = '\u2630';
    nav.appendChild(btn);
    btn.addEventListener('click', () => {
      nav.classList.toggle('open');
    });
  })();


/* ================= CART SIDEBAR TOGGLE (GLOBAL) ================= */
function toggleCart() {
  const popup = document.getElementById('cartPopup');
  const overlay = document.getElementById('cartOverlay');
  if (!popup) return;

  const isOpen = popup.classList.contains('active');
  if (!isOpen) {
    // Fetch latest cart HTML and then open
    fetch('cart_view.php')
      .then(res => res.text())
      .then(html => {
        const content = document.getElementById('cartContent');
        if (content) content.innerHTML = html;
        popup.classList.add('active');
        if (overlay) overlay.classList.add('active');
      })
      .catch(err => {
        popup.classList.add('active');
        if (overlay) overlay.classList.add('active');
      });
  } else {
    popup.classList.remove('active');
    if (overlay) overlay.classList.remove('active');
  }
}

// Close sidebar when clicking overlay
document.addEventListener('DOMContentLoaded', () => {
  const overlay = document.getElementById('cartOverlay');
  if (overlay) {
    overlay.addEventListener('click', toggleCart);
  }
});
