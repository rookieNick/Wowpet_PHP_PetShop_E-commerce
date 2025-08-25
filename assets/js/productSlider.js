var TrandingSlider = new Swiper('.tranding-slider', {
  effect: 'coverflow',
  grabCursor: true,
  centeredSlides: true,
  loop: true,
  slidesPerView: 'auto',
  coverflowEffect: {
    rotate: 0,
    stretch: 0,
    depth: 100,
    modifier: 2.5,
  },
  pagination: {
    el: '.swiper-pagination',
    clickable: true,
  },
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
});

// Variables to track drag state
let isDragging = false;
let startX = 0;

// Attach touch/mouse event listeners to slides
document.querySelectorAll('.swiper-slide').forEach(slide => {
  // Detect start of interaction
  slide.addEventListener('mousedown', e => {
    isDragging = false;
    startX = e.pageX;
  });

  slide.addEventListener('touchstart', e => {
    isDragging = false;
    startX = e.touches[0].pageX;
  });

  // Detect dragging
  slide.addEventListener('mousemove', e => {
    if (Math.abs(e.pageX - startX) > 10) {
      isDragging = true; // Consider this as dragging
    }
  });

  slide.addEventListener('touchmove', e => {
    if (Math.abs(e.touches[0].pageX - startX) > 10) {
      isDragging = true; // Consider this as dragging
    }
  });

  // Detect end of interaction
  slide.addEventListener('mouseup', e => {
    if (!isDragging) {
      handleClick(slide);
    }
  });

  slide.addEventListener('touchend', e => {
    if (!isDragging) {
      handleClick(slide);
    }
  });
});

// Function to handle click event
function handleClick(slide) {
  const link = slide.querySelector('a'); // Find the <a> tag within the slide
  if (link && link.href) {
    window.location.href = link.href; // Redirect to the link
  }
}