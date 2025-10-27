let slides = document.querySelectorAll('.carousel img');
let index = 0;

function showSlide(n) {
  slides.forEach(slide => slide.classList.remove('active'));
  if (slides[n]) {
    slides[n].classList.add('active');
  }
}

// --- Scroll Produk ---
document.querySelectorAll('.produk-wrapper').forEach(wrapper => {
  const container = wrapper.querySelector('.produk-container');
  const nextBtn = wrapper.querySelector('.scroll-btn.next');
  const prevBtn = wrapper.querySelector('.scroll-btn.prev');

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      container.scrollBy({ left: 300, behavior: 'smooth' });
    });
  }

  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      container.scrollBy({ left: -300, behavior: 'smooth' });
    });
  }
});

// --- Carousel Gambar ---
const carouselContainer = document.querySelector('.carousel-container');
const slides2 = document.querySelectorAll('.carousel-slide');
const dots2 = document.querySelectorAll('.dot');
let currentIndex = 0;

function updateCarousel(index) {
  if (slides2.length === 0) return;

  if (index >= slides2.length) currentIndex = 0;
  else if (index < 0) currentIndex = slides2.length - 1;
  else currentIndex = index;

  carouselContainer.style.transform = `translateX(${-currentIndex * 100}%)`;
  dots2.forEach(dot => dot.classList.remove('active'));
  if (dots2[currentIndex]) dots2[currentIndex].classList.add('active');
}

const carouselNextBtn = document.querySelector('.carousel-btn.next');
const carouselPrevBtn = document.querySelector('.carousel-btn.prev');

if (carouselNextBtn) {
  carouselNextBtn.addEventListener('click', () => updateCarousel(currentIndex + 1));
}
if (carouselPrevBtn) {
  carouselPrevBtn.addEventListener('click', () => updateCarousel(currentIndex - 1));
}

dots2.forEach((dot, i) => {
  dot.addEventListener('click', () => updateCarousel(i));
});

setInterval(() => {
  updateCarousel(currentIndex + 1);
}, 5000);

// --- Scroll kiri-kanan untuk Informasi Terpopuler ---
document.querySelectorAll('.info-wrapper').forEach(wrapper => {
  const container = wrapper.querySelector('.info-container');
  const nextBtn = wrapper.querySelector('.scroll-btn.next');
  const prevBtn = wrapper.querySelector('.scroll-btn.prev');

  if (nextBtn) {
    nextBtn.addEventListener('click', () => {
      container.scrollBy({ left: 300, behavior: 'smooth' });
    });
  }
  if (prevBtn) {
    prevBtn.addEventListener('click', () => {
      container.scrollBy({ left: -300, behavior: 'smooth' });
    });
  }
});

// --- Efek klik ikon (Like, Share, Bookmark) ---
document.querySelectorAll('.info-card').forEach(card => {
  const likeBtn = card.querySelector('.like-btn');
  const likeCount = card.querySelector('.like-count');
  const shareBtn = card.querySelector('.share-btn');
  const bookmarkBtn = card.querySelector('.bookmark-btn');

  // Like
  likeBtn.addEventListener('click', () => {
    likeBtn.classList.toggle('active');
    // Ubah icon antara regular ↔ solid
    if (likeBtn.classList.contains('fa-regular')) {
      likeBtn.classList.replace('fa-regular', 'fa-solid');
    } else {
      likeBtn.classList.replace('fa-solid', 'fa-regular');
    }
    likeCount.textContent = likeBtn.classList.contains('active') ? "1.1Rb" : "1Rb";
  });

  // Share
  shareBtn.addEventListener('click', () => {
    shareBtn.classList.toggle('active');
    if (shareBtn.classList.contains('fa-regular')) {
      shareBtn.classList.replace('fa-regular', 'fa-solid');
    } else {
      shareBtn.classList.replace('fa-solid', 'fa-regular');
    }
    alert("Bagikan artikel ini ke temanmu!");
  });

  // Bookmark
  bookmarkBtn.addEventListener('click', () => {
    bookmarkBtn.classList.toggle('active');
    if (bookmarkBtn.classList.contains('fa-regular')) {
      bookmarkBtn.classList.replace('fa-regular', 'fa-solid');
    } else {
      bookmarkBtn.classList.replace('fa-solid', 'fa-regular');
    }
  });
});

  const scrollContainer = document.querySelector('.image-scroll-container');
  const prevBtn = document.querySelector('.scroll-btn.prev');
  const nextBtn = document.querySelector('.scroll-btn.next');

  nextBtn.addEventListener('click', () => {
    scrollContainer.scrollBy({ left: 400, behavior: 'smooth' });
  });

  prevBtn.addEventListener('click', () => {
    scrollContainer.scrollBy({ left: -400, behavior: 'smooth' });
  });


