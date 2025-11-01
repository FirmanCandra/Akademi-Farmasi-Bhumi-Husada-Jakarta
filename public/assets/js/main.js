(function ($) {
    "use strict";


    // Initiate the wowjs
    new WOW().init();


    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.sticky-top').addClass('shadow-sm').css('top', '0px');
        } else {
            $('.sticky-top').removeClass('shadow-sm').css('top', '-100px');
        }
    });

    // toogle
    document.querySelector('.navbar-toggler').addEventListener('click', function() {
    const target = document.querySelector('#navbarCollapse');
    target.classList.toggle('show');
    this.setAttribute('aria-expanded', target.classList.contains('show'));
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });


    // Experience
    $('.experience').waypoint(function () {
        $('.progress .progress-bar').each(function () {
            $(this).css("width", $(this).attr("aria-valuenow") + '%');
        });
    }, {offset: '80%'});
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Modal Video
    var $videoSrc;
    $('.btn-play').click(function () {
        $videoSrc = $(this).data("src");
    });
    console.log($videoSrc);
    $('#videoModal').on('shown.bs.modal', function (e) {
        $("#video").attr('src', $videoSrc + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0");
    })
    $('#videoModal').on('hide.bs.modal', function (e) {
        $("#video").attr('src', $videoSrc);
    })


  // Carousel drag/swipe support
  document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('headerCarousel');
    if (!el || !window.bootstrap || !bootstrap.Carousel) return;

    // Auto jalan + bisa swipe/drag + loop
    const opts = {
      interval: 3000,   // ganti jeda di sini (ms). Contoh: 4000 = 4 detik
      ride: 'carousel', // <-- ini yang bikin auto jalan
      wrap: true,
      touch: true,
      pause: false      // jangan berhenti saat hover (opsional)
    };

    const carousel = (bootstrap.Carousel.getOrCreateInstance)
      ? bootstrap.Carousel.getOrCreateInstance(el, opts)
      : new bootstrap.Carousel(el, opts);

    // Pastikan start kalau instance sebelumnya sempat 'pause'
    if (carousel && typeof carousel.cycle === 'function') carousel.cycle();

    // Desktop drag (mouse). Tidak menyentuh transform DOM sama sekali.
    let downX = 0, downY = 0, dragging = false;
    const THRESHOLD = 60; // px

    el.addEventListener('mousedown', (e) => {
      dragging = true;
      downX = e.clientX;
      downY = e.clientY;
    });

    el.addEventListener('mouseup', (e) => {
      if (!dragging) return;
      dragging = false;
      const dx = e.clientX - downX;
      const dy = Math.abs(e.clientY - downY);
      if (Math.abs(dx) > THRESHOLD && Math.abs(dx) > dy) {
        dx < 0 ? carousel.next() : carousel.prev();
      }
    });

    el.addEventListener('mouseleave', () => { dragging = false; });
  });


// ALTERNATIVE: Reset Bootstrap Handler
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('#navbarCollapse');
    
    // Destroy existing Bootstrap instance
    const existingInstance = bootstrap.Collapse.getInstance(collapse);
    if (existingInstance) {
        existingInstance.dispose();
        console.log('Destroyed existing Bootstrap instance');
    }
    
    // Recreate Bootstrap instance
    const newInstance = new bootstrap.Collapse(collapse, {
        toggle: false
    });
    
    toggleBtn.addEventListener('click', function() {
        newInstance.toggle();
        console.log('Bootstrap toggle called');
    });
});

document.addEventListener('DOMContentLoaded', function() {
    console.log('=== NAVBAR DEBUG START ===');
    
    const toggleBtn = document.querySelector('.navbar-toggler');
    const collapse = document.querySelector('#navbarCollapse');
    
    if (!toggleBtn || !collapse) {
        console.error('Element tidak ditemukan!');
        return;
    }
    
    // Debug initial state
    console.log('Initial collapse classes:', collapse.className);
    console.log('Initial button aria-expanded:', toggleBtn.getAttribute('aria-expanded'));
    
    // HAPUS semua event listener Bootstrap yang mungkin conflict
    toggleBtn.removeAttribute('data-bs-toggle');
    toggleBtn.removeAttribute('data-bs-target');
    
    // MANUAL TOGGLE HANDLER
    let isOpen = false;
    
    toggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        console.log('=== CLICK DETECTED ===');
        console.log('Current state isOpen:', isOpen);
        
        if (isOpen) {
            // TUTUP
            console.log('CLOSING...');
            collapse.classList.remove('show');
            this.setAttribute('aria-expanded', 'false');
            this.classList.add('collapsed');
            isOpen = false;
            console.log('CLOSED! New classes:', collapse.className);
        } else {
            // BUKA  
            console.log('OPENING...');
            collapse.classList.add('show');
            this.setAttribute('aria-expanded', 'true');
            this.classList.remove('collapsed');
            isOpen = true;
            console.log('OPENED! New classes:', collapse.className);
        }
    });
    
    // Auto-close ketika menu item diklik (opsional)
    const navLinks = collapse.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            console.log('Nav link clicked, closing menu...');
            collapse.classList.remove('show');
            toggleBtn.setAttribute('aria-expanded', 'false');
            toggleBtn.classList.add('collapsed');
            isOpen = false;
        });
    });
    
    console.log('=== MANUAL HANDLER INSTALLED ===');
});
    
})(jQuery);

// HITUNG
 const counters = document.querySelectorAll('.counter');
    const speed = 200; // semakin kecil semakin cepat

    const runCounter = () => {
      counters.forEach(counter => {
        const updateCount = () => {
          const target = +counter.getAttribute('data-target');
          const count = +counter.innerText;
          const inc = Math.ceil(target / speed);

          if (count < target) {
            counter.innerText = count + inc;
            setTimeout(updateCount, 20);
          } else {
            counter.innerText = target.toLocaleString();
          }
        };
        updateCount();
      });
    };

    // Observer biar animasi jalan pas bagian terlihat
    const section = document.getElementById('data-section');
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          runCounter();
          observer.unobserve(section); // stop supaya tidak ngulang
        }
      });
    }, { threshold: 0.3 });

    if (section) {
      observer.observe(section);
    }

