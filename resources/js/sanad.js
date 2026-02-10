// تغيير الصفحة النشطة
document.addEventListener('DOMContentLoaded', function() {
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

  // تبديل اللغة
  const langLinks = document.querySelectorAll('.lang-switch .lang');
  langLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      // لا نمنع السلوك الافتراضي لأن الروابط ستعيد التوجيه للصفحة المترجمة
      langLinks.forEach(l => l.classList.remove('active'));
      link.classList.add('active');
      localStorage.setItem('selectedLang', link.dataset.lang);
    });
  });

  const savedLang = localStorage.getItem('selectedLang');
  if (savedLang) {
    langLinks.forEach(link => {
      link.classList.toggle('active', link.dataset.lang === savedLang);
    });
  }

  // تهيئة AOS
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 1000,
      once: true
    });
  }
});
