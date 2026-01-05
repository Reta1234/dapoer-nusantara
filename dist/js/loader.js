// loader hide logic
(function(){
  var loader = document.getElementById('site-loader');
  if(!loader) return;

  function hideLoader(){
    // ensure visible at least 600ms to show animation
    setTimeout(function(){
      loader.classList.add('fade-out');
      setTimeout(function(){
        if(loader && loader.parentNode) loader.parentNode.removeChild(loader);
      }, 700);
    }, 600);
  }

  // Fallback: hide loader after max 5 seconds if page still loading
  var timeoutId = setTimeout(function(){
    console.warn('[Loader] Timeout: hiding loader after 5s');
    if(loader && !loader.classList.contains('fade-out')) {
      hideLoader();
    }
  }, 5000);

  if(document.readyState === 'complete'){
    clearTimeout(timeoutId);
    hideLoader();
  } else {
    window.addEventListener('load', function(){
      clearTimeout(timeoutId);
      hideLoader();
    });
  }
})();
