  // تغيير الصفحة النشطة
  const navLinks = document.querySelectorAll('.nav-link[data-page]');
  navLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      navLinks.forEach(l => l.classList.remove('active'));
      link.classList.add('active');
      localStorage.setItem('activePage', link.dataset.page);
    });
  });

  const savedPage = localStorage.getItem('activePage');
  if (savedPage) {
    navLinks.forEach(link => {
      link.classList.toggle('active', link.dataset.page === savedPage);
    });
  }
