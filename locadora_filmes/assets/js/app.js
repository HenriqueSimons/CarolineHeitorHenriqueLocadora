(function(){
  const root = document.documentElement;
  const current = localStorage.getItem('theme') || 'light';
  if(current === 'dark') document.documentElement.setAttribute('data-theme','dark');
  const btn = document.getElementById('themeToggle');
  if(btn){
    btn.addEventListener('click', function(){
      const t = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      if(t === 'dark') document.documentElement.setAttribute('data-theme','dark');
      else document.documentElement.removeAttribute('data-theme');
      localStorage.setItem('theme', t);
    });
  }
})();