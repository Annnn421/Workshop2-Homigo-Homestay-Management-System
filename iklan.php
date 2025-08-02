<div class="modern-card">
  <div class="modern-container">
    <!-- Homestay Section -->
    <section id="homestay" class="modern-section">
      <h2>Homestay</h2>
      <hr class="section-divider">
      <div class="carousel-container">
        <button class="carousel-btn prev" onclick="scrollCarousel('homestay-carousel', -1)">&#10094;</button>
        <div id="homestay-carousel" class="carousel">
          <div class="carousel-item">
            <img src="images/single.jpg" alt="Single Room">
            <p><span class="badge">1</span> Single</p>
          </div>
          <div class="carousel-item">
            <img src="images/double.jpg" alt="Couple Room">
            <p><span class="badge">2</span> Couple</p>
          </div>
          <div class="carousel-item">
            <img src="images/family.jpg" alt="Family Room">
            <p><span class="badge">3</span> Family</p>
          </div>
        </div>
        <button class="carousel-btn next" onclick="scrollCarousel('homestay-carousel', 1)">&#10095;</button>
      </div>
    </section>

    <!-- Amenities Section -->
    <section id="amenities" class="modern-section">
      <h2>Amenities</h2>
      <hr class="section-divider">
      <div class="carousel-container">
        <button class="carousel-btn prev" onclick="scrollCarousel('amenities-carousel', -1)">&#10094;</button>
        <div id="amenities-carousel" class="carousel">
          <div class="carousel-item">
            <img src="images/mc.jpg" alt="Melaka Sentral">
            <p><span class="badge">1</span> Melaka Sentral</p>
          </div>
          <div class="carousel-item">
            <img src="images/mla.jpg" alt="Melaka International Airport">
            <p><span class="badge">2</span> Melaka International Airport</p>
          </div>
          <div class="carousel-item">
            <img src="melaka-monorail.jpg" alt="Melaka Monorail">
            <p><span class="badge">3</span> Melaka Monorail</p>
          </div>
        </div>
        <button class="carousel-btn next" onclick="scrollCarousel('amenities-carousel', 1)">&#10095;</button>
      </div>
    </section>

    <!-- Attractions Section -->
    <section id="attractions" class="modern-section">
      <h2>Attractions</h2>
      <hr class="section-divider">
      <div class="carousel-container">
        <button class="carousel-btn prev" onclick="scrollCarousel('attractions-carousel', -1)">&#10094;</button>
        <div id="attractions-carousel" class="carousel">
          <div class="carousel-item">
            <img src="images/SubmarineMuseum.jpg" alt="Submarine Museum">
            <p><span class="badge">1</span> Submarine Museum</p>
          </div>
          <div class="carousel-item">
            <img src="images/klebang.jpg" alt="Klebang Beach">
            <p><span class="badge">2</span> Klebang Beach</p>
          </div>
          <div class="carousel-item">
            <img src="images/rivercruise.jpg" alt="Melaka River Cruise">
            <p><span class="badge">3</span> Melaka River Park and Cruise</p>
          </div>
        </div>
        <button class="carousel-btn next" onclick="scrollCarousel('attractions-carousel', 1)">&#10095;</button>
      </div>
    </section>
  </div>
</div>

<style>
/* Carousel Container */
.carousel-container {
  position: relative;
  display: flex;
  align-items: center;
}

.carousel {
  display: flex;
  gap: 15px;
  overflow-x: hidden;
  scroll-snap-type: x mandatory;
  padding: 10px 0;
  flex: 1;
}

.carousel-item {
  flex: 0 0 auto;
  scroll-snap-align: center;
  text-align: center;
  background-color: #f0f0f0;
  padding: 10px;
  border-radius: 8px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.carousel-item img {
  width: 100%;
  max-width: 300px;
  height: auto;
  border-radius: 8px;
}

.carousel-btn {
  background-color: #008080;
  color: #ffffff;
  border: none;
  padding: 10px;
  cursor: pointer;
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  z-index: 1;
  font-size: 18px;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.carousel-btn.prev {
  left: -20px;
}

.carousel-btn.next {
  right: -20px;
}

.carousel-btn:hover {
  background-color: #005a5a;
}

/* Responsive Adjustments */
@media (min-width: 768px) {
  .carousel-item {
    max-width: 30%;
  }
}

@media (min-width: 1024px) {
  .carousel-item {
    max-width: 22%;
  }
}
</style>

<script>
function scrollCarousel(id, direction) {
  const carousel = document.getElementById(id);
  const scrollAmount = carousel.offsetWidth * 0.8; // Scroll by 80% of the carousel's width
  carousel.scrollBy({
    left: direction * scrollAmount,
    behavior: 'smooth'
  });
}
</script>
