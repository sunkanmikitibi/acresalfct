  <section class="gallery-section py-large">
      <div class="container">
          <!-- Kujekwa & Buga -->
          <div class="gallery-location fade-in">
              <div class="location-header">
                  <h2>Enrichment Planting of 196 Hectares of Depleted Kujekwa and Buga Forest</h2>
                  <p>Before and After</p>
              </div>
              <div class="gallery-grid">
                  <div class="gallery-item before-card"
                      onclick="openModal('assets/gallery_images/slide_5_image6.jpeg', 'Kujekwa Forest: Before Enrichment', 'Status of 196 Hectares of Depleted Kujekwa Forest prior to ACReSAL intervention. Coordinates: Lat 8.58563, Long 7.37308.')">
                      <img src="assets/gallery_images/slide_5_image6.jpeg" alt="Kujekwa Before">
                      <div class="item-overlay">
                          <span class="badge badge-before">Before</span>
                      </div>
                  </div>
                  <div class="gallery-item after-card"
                      onclick="openModal('assets/gallery_images/slide_5_image5.jpeg', 'Kujekwa Forest: After Enrichment', 'Successful Enrichment Planting at Kujekwa Forest (196 Ha). Coordinates: Lat 8.58563, Long 7.37308.')">
                      <img src="assets/gallery_images/slide_5_image5.jpeg" alt="Kujekwa After">
                      <div class="item-overlay">
                          <span class="badge badge-after">After</span>
                      </div>
                  </div>
              </div>
          </div>

          <!-- Gwagwa Forest -->
          <div class="gallery-location fade-in mt-5">
              <div class="location-header">
                  <h2>Enrichment Planting and fencing of Gwagwa Forest Plantations</h2>
                  <p>Before and After</p>
              </div>
              <div class="gallery-grid style-masonry">
                  <div class="gallery-item before-card"
                      onclick="openModal('assets/gallery_images/slide_6_image8.jpeg')">
                      <img src="assets/gallery_images/slide_6_image8.jpeg" alt="Gwagwa Before 1">
                      <div class="item-overlay"><span class="badge badge-before">Before</span></div>
                  </div>

                  <div class="gallery-item after-card span-2"
                      onclick="openModal('assets/gallery_images/slide_7_image10.png')">
                      <img src="assets/gallery_images/slide_7_image10.png" alt="Gwagwa After 1">
                      <div class="item-overlay"><span class="badge badge-after">After</span></div>
                  </div>

              </div>
          </div>

          <!-- Ushafa Forest -->
          <div class="gallery-location fade-in mt-5">
              <div class="location-header">
                  <h2>Enrichment Planting and fencing of Ushafa Forest Plantations</h2>
                  <p>Before and After</p>
              </div>
              <div class="gallery-grid style-compare">
                  <div class="gallery-item before-card"
                      onclick="openModal('assets/gallery_images/slide_8_image12.jpeg')">
                      <img src="assets/gallery_images/slide_8_image12.jpeg" alt="Ushafa Before">
                      <div class="item-overlay"><span class="badge badge-before">Before</span></div>
                  </div>
                  <div class="gallery-item after-card"
                      onclick="openModal('assets/gallery_images/slide_8_image13.jpeg')">
                      <img src="assets/gallery_images/slide_8_image13.jpeg" alt="Ushafa After">
                      <div class="item-overlay"><span class="badge badge-after">After</span></div>
                  </div>
              </div>
          </div>

          <!-- Kuje Plantation -->
          <div class="gallery-location fade-in mt-5">
              <div class="location-header">
                  <h2>Fencing and Clearing of Kuje Plantations</h2>
                  <p>Before and After & Drone shots</p>
              </div>
              <div class="gallery-grid style-masonry">
                  <div class="gallery-item before-card"
                      onclick="openModal('assets/gallery_images/slide_9_image14.png')">
                      <img src="assets/gallery_images/slide_9_image14.png" alt="Kuje Before">
                      <div class="item-overlay"><span class="badge badge-before">Before</span></div>
                  </div>


                  <div class="gallery-item after-card"
                      onclick="openModal('assets/gallery_images/slide_10_image16.jpeg')">
                      <img src="assets/gallery_images/slide_10_image16.jpeg" alt="Kuje After">
                      <div class="item-overlay"><span class="badge badge-after">After</span></div>
                  </div>


                  <!-- Drone Shots -->
                  <div class="gallery-item drone-card span-full"
                      onclick="openModal('assets/gallery_images/slide_11_image18.jpeg')">
                      <img src="assets/gallery_images/slide_11_image18.jpeg" alt="Kuje Drone 1">
                      <div class="item-overlay"><span class="badge"><i class="fas fa-drone"></i> Drone Shot</span>
                      </div>
                  </div>


                  <div class="gallery-item drone-card"
                      onclick="openModal('assets/gallery_images/slide_12_image20.png')">
                      <img src="assets/gallery_images/slide_12_image20.png" alt="Kuje Site 1">
                      <div class="item-overlay"><span class="badge"><i class="fas fa-expand"></i> Area View</span>
                      </div>
                  </div>
                  <div class="gallery-item drone-card"
                      onclick="openModal('assets/gallery_images/slide_12_image21.jpeg')">
                      <img src="assets/gallery_images/slide_12_image21.jpeg" alt="Kuje Site 2">
                      <div class="item-overlay"><span class="badge"><i class="fas fa-expand"></i> Area View</span>
                      </div>
                  </div>

              </div>
          </div>
      </div>
  </section>
  <!-- Lightbox Modal -->
  <div id="lightbox-modal" class="lightbox-modal">
      <div class="lightbox-overlay" onclick="closeModal()"></div>
      <div class="lightbox-content">
          <button class="lightbox-close" onclick="closeModal()" aria-label="Close lightbox">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                  stroke-width="2">
                  <line x1="18" y1="6" x2="6" y2="18"></line>
                  <line x1="6" y1="6" x2="18" y2="18"></line>
              </svg>
          </button>
          <img id="lightbox-image" src="" alt="" class="lightbox-image">
      </div>
  </div>
