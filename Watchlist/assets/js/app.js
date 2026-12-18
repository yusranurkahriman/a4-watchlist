document.addEventListener('DOMContentLoaded', () => {
  const register = document.getElementById('registerForm');
  if (register) register.addEventListener('submit', (event) => {
    const p = register.querySelector('[name="password"]')?.value || '';
    const c = register.querySelector('[name="confirm_password"]')?.value || '';
    if (p !== c) { event.preventDefault(); alert('Şifreler eşleşmiyor.'); }
  });
  document.querySelectorAll('input[type="file"]').forEach(input => {
    input.addEventListener('change', () => {
      const f=input.files?.[0];
      if (f && f.size > 1024*1024) { alert('Dosya 1 MB sınırını aşamaz.'); input.value=''; }
    });
  });

  // Katalogda posteri boş olan içerikler için PHP üzerinden TMDB yedeği.
  document.querySelectorAll('.poster-link[data-tmdb-title]').forEach(async link => {
    const img=link.querySelector('img');
    if (img && img.getAttribute('src')) return;
    const title=link.dataset.tmdbTitle;
    const kind=link.dataset.contentType === 'dizi' ? 'tv' : 'movie';
    try {
      const response=await fetch('api/tmdb_search.php?query='+encodeURIComponent(title)+'&type='+kind);
      if (!response.ok) return;
      const data=await response.json();
      const result=(data.results||[]).find(x=>x.poster_path);
      if (!result) return;
      const image=document.createElement('img');
      image.src='https://image.tmdb.org/t/p/w500'+result.poster_path;
      image.alt=title+' posteri'; image.loading='lazy';
      image.onerror=()=>image.remove();
      const placeholder=link.querySelector('.poster-placeholder');
      if (placeholder) placeholder.replaceWith(image); else link.appendChild(image);
    } catch (_) { /* TMDB erişilemezse yer tutucu korunur. */ }
  });
});
