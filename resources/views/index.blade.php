<!DOCTYPE html>
<html lang="en">

<head>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Volta Game Center</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="/css/styles.css?v={{ time() }}">
  <link rel="icon" href="https://drive.google.com/thumbnail?id=1tWo0KgPuE7RKwjMpWaxdUZJcen2hjWQr">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>

<body>

  <!-- Auth Buttons (Far Left) -->
  <div class="auth-buttons-container">
    @auth
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="auth-btn auth-btn-logout">
          <i class="bi bi-box-arrow-right"></i> Logout
        </button>
      </form>
    @else
      <a href="{{ route('login') }}" class="auth-btn auth-btn-login">
        <i class="bi bi-box-arrow-in-right"></i> Login
      </a>
      <a href="{{ route('signup') }}" class="auth-btn auth-btn-signup">
        <i class="bi bi-person-plus"></i> Sign Up
      </a>
    @endauth
  </div>

  <!-- Navbar Start -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow">
    <div class="container-fluid">
      <!-- Logo -->
      <a class="navbar-brand d-flex align-items-center" href="#home">
        <img src="https://drive.google.com/thumbnail?id=1tWo0KgPuE7RKwjMpWaxdUZJcen2hjWQr" alt="Logo" class="me-2 rounded-circle logo">
        <div class="logo-text"><span>Volta </span>Game Center</div>
      </a>

      <!-- Navbar Toggler -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Navbar Links -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link active" href="#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#hardware">Hardware</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#pcs">PCs</a>
          </li>
          @auth
            @if(auth()->user()->isAdmin())
              <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
              </li>
            @endif
          @endauth
        </ul>
      </div>
    </div>
  </nav>
  <!-- Navbar End -->

  <main class="snap-container">

    <section class="main" id="home">

      <div class="upper">
        <div class="hero">
          <div class="glow-circle"></div>

          <div class="content">
            <h2>Enter the Arena of <span>Champions</span></h2>
            <p>Where gaming meets passion — powered by high-end PCs, lightning-fast internet, and an electrifying community.</p>
          </div>
        </div>

        <div class="image-glow-container">
          <img src="https://drive.google.com/thumbnail?id=1tWo0KgPuE7RKwjMpWaxdUZJcen2hjWQr" alt="Glowing Image" class="glowing-image">
          <div class="image-glow"></div>
        </div>
      </div>

      <div class="lower">
        <button type="button" class="btn btn-outline-primary btn-reserve-section">Reserve Your PC</button>
        
        <!-- Social Media Icons -->
        <div class="social-icons">
          <a href="https://instagram.com/voltagamecenter" target="_blank" class="social-icon">
            <i class="bi bi-instagram"></i>
          </a>
          <a href="https://facebook.com/voltagamecenter" target="_blank" class="social-icon">
            <i class="bi bi-facebook"></i>
          </a>
        </div>
      </div>


    </section>

    <section class="about" id="about">
      <div class="about-container">
        <h2>Why Choose <span>Volta Game Center?</span></h2>
        <div class="row row-cols-1 row-cols-md-4 g-4 card-container">
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
              <div class="card-body">
                <h5 class="card-title">High End PCs</h5>
                <p class="card-text">Latest RTX 4090 GPUs, Intel i9 processors, and 144Hz monitors for the ultimate gaming experience.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-wifi"></i></div>

              <div class="card-body">
                <h5 class="card-title">Fast Internet</h5>
                <p class="card-text">Lightning-fast fiber connection with ultra-low latency for competitive online gaming.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
              <div class="card-body">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">This is a longer card with supporting text below as a natural lead-in to additional content.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
              <div class="card-body">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
              </div>
            </div>
          </div>
        </div>

         <div class="row row-cols-1 row-cols-md-4 g-4 card-container">
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
              <div class="card-body">
                <h5 class="card-title">High End PCs</h5>
                <p class="card-text">Latest RTX 4090 GPUs, Intel i9 processors, and 144Hz monitors for the ultimate gaming experience.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-wifi"></i></div>

              <div class="card-body">
                <h5 class="card-title">Fast Internet</h5>
                <p class="card-text">Lightning-fast fiber connection with ultra-low latency for competitive online gaming.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
              <div class="card-body">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">This is a longer card with supporting text below as a natural lead-in to additional content.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card">
              <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
              <div class="card-body">
                <h5 class="card-title">Card title</h5>
                <p class="card-text">This is a longer card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section>

    <section class="hardware" id="hardware">
  <div class="about-container">
    <h2>Our High-Performance <span>Gaming Hardware</span></h2>
    <div class="row row-cols-1 row-cols-md-3 g-4 card-container hardware-first-row">
      
      <div class="col">
        <div class="card">
          <div class="upper-card">
            <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
            <div class="right-card">
              <h5 class="card-title">High End PCs</h5>
              <p>RTX 4090 | i9-13900K | 64GB RAM</p>
            </div>
          </div>
          <hr>
          <div class="card-body">
            
            <div class="lower-card">
              <p>Total Number</p>
              <div class="right">
                <h3>50</h4>
                <p>Units</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <div class="upper-card">
            <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
            <div class="right-card">
              <h5 class="card-title">High End PCs</h5>
              <p>RTX 4090 | i9-13900K | 64GB RAM</p>
            </div>
          </div>
          <hr>
          <div class="card-body">
            
            <div class="lower-card">
              <p>Total Number</p>
              <div class="right">
                <h3>50</h4>
                <p>Units</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
         <div class="card">
          <div class="upper-card">
            <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
            <div class="right-card">
              <h5 class="card-title">High End PCs</h5>
              <p>RTX 4090 | i9-13900K | 64GB RAM</p>
            </div>
          </div>
          <hr>
          <div class="card-body">
            
            <div class="lower-card">
              <p>Total Number</p>
              <div class="right">
                <h3>50</h4>
                <p>Units</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <div class="row row-cols-1 row-cols-md-3 g-4 card-container">
      
      <div class="col">
        <div class="card">
          <div class="upper-card">
            <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
            <div class="right-card">
              <h5 class="card-title">High End PCs</h5>
              <p>RTX 4090 | i9-13900K | 64GB RAM</p>
            </div>
          </div>
          <hr>
          <div class="card-body">
            
            <div class="lower-card">
              <p>Total Number</p>
              <div class="right">
                <h3>50</h4>
                <p>Units</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <div class="upper-card">
            <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
            <div class="right-card">
              <h5 class="card-title">High End PCs</h5>
              <p>RTX 4090 | i9-13900K | 64GB RAM</p>
            </div>
          </div>
          <hr>
          <div class="card-body">
            
            <div class="lower-card">
              <p>Total Number</p>
              <div class="right">
                <h3>50</h4>
                <p>Units</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
         <div class="card">
          <div class="upper-card">
            <div class="icon-container"><i class="bi bi-lightning-charge"></i></div>
            <div class="right-card">
              <h5 class="card-title">High End PCs</h5>
              <p>RTX 4090 | i9-13900K | 64GB RAM</p>
            </div>
          </div>
          <hr>
          <div class="card-body">
            
            <div class="lower-card">
              <p>Total Number</p>
              <div class="right">
                <h3>50</h4>
                <p>Units</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
    
  </div>
</section>

    <section class="gallery" id="gallery">
      <div class="gallery-container">
        <h2>Our <span>Game Center</span> Gallery</h2>
  
        
        <div class="row g-4 gallery-grid">
          <!-- Gallery Item 1 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=1ciyWkLb579_jQ9ixWbBe4IwgYXxGxMRG&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=1ciyWkLb579_jQ9ixWbBe4IwgYXxGxMRG&sz=w1000" alt="Gaming Setup" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gallery Item 2 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=1Ivj-oiBuk5qtAzBuNeRGvRQcIgxmN_av&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=1Ivj-oiBuk5qtAzBuNeRGvRQcIgxmN_av&sz=w1000" alt="Gaming Room" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          
          <!-- Gallery Item 3 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=1OAsdwKzGSi1_KAjGpz7nvcyfrGmu1YVk&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=1OAsdwKzGSi1_KAjGpz7nvcyfrGmu1YVk&sz=w1000" alt="PC Setup" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gallery Item 4 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=18t33JVaYdL20960dxoHj5SdPOWvcwU6_&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=18t33JVaYdL20960dxoHj5SdPOWvcwU6_&sz=w1000" alt="Gaming Station" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gallery Item 5 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=1Y4urLUlTFKv2Zi7_oIiw_PMGje8Xzz-s&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=1Y4urLUlTFKv2Zi7_oIiw_PMGje8Xzz-s&sz=w1000" alt="RGB Lighting" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gallery Item 6 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=12YQG-dClF2wor33HFU3hEySFmmHYUcGX&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=12YQG-dClF2wor33HFU3hEySFmmHYUcGX&sz=w1000" alt="Gaming Arena" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gallery Item 7 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=1agsJW9noTOj2164AtWZnY-hVG0zhVWkY&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=1agsJW9noTOj2164AtWZnY-hVG0zhVWkY&sz=w1000" alt="High-End PC" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gallery Item 8 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=1BMt0hxDV0lISfJ4sO7PHJ6vz3WJVjnPb&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=1BMt0hxDV0lISfJ4sO7PHJ6vz3WJVjnPb&sz=w1000" alt="Gaming Environment" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Gallery Item 9 -->
          <div class="col-12 col-md-6 col-lg-4">
            <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#galleryModal" data-image="https://drive.google.com/thumbnail?id=1xuDAM447lLUBCASTWw2Q7xqEmJZZ47zs&sz=w1000">
              <div class="gallery-image-wrapper">
                <img src="https://drive.google.com/thumbnail?id=1xuDAM447lLUBCASTWw2Q7xqEmJZZ47zs&sz=w1000" alt="Gaming Setup" class="gallery-image">
                <div class="gallery-overlay">
                  <div class="gallery-content">
                    <i class="bi bi-zoom-in"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          
        </div>
      </div>
    </section>

    <!-- PCs Section -->
    <section class="pcs-section" id="pcs">
      <div class="pcs-container">
        <h2>Our <span>Gaming PCs</span></h2>
        <p class="pcs-subtitle">Real-time status of all available gaming stations</p>
        
        <div class="pcs-grid" id="pcsGrid">
          <!-- PCs will be loaded dynamically via JavaScript -->
          <div class="pc-loading">Loading PCs...</div>
        </div>

        <div class="pcs-reserve-button-container">
          <button class="btn-reserve-section" id="reserveSectionButton">
            <i class="bi bi-calendar-check"></i>
            <span>Reserve PC</span>
          </button>
        </div>
      </div>
    </section>

  </main>

  <!-- Gallery Modal -->
  <div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content gallery-modal-content">
        <div class="modal-header gallery-modal-header">
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body gallery-modal-body p-0">
          <img id="galleryModalImage" src="" alt="Gallery Image" class="img-fluid">
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/app.js') }}"></script>
  
  <!-- Gallery Modal Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const galleryModal = document.getElementById('galleryModal');
      const galleryModalImage = document.getElementById('galleryModalImage');
      
      if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', function(event) {
          const button = event.relatedTarget;
          const imageSrc = button.getAttribute('data-image');
          galleryModalImage.src = imageSrc;
        });
      }
    });
  </script>

  <!-- PCs Real-time Update Script -->
  <script>
    console.log('PCs script loaded');
    let lastUpdateTime = 0;
    let checkInterval = null;
    let isPageVisible = true;

    function createPCCard(pc) {
      const pcCard = document.createElement('div');
      pcCard.className = 'pc-card';
      pcCard.dataset.pcId = pc.id;
      
      const statusClass = `pc-status-${pc.status}`;
      const statusText = pc.status.charAt(0).toUpperCase() + pc.status.slice(1);
      const statusIcon = pc.status === 'free' ? 'check-circle' : 
                       pc.status === 'pending' ? 'clock' : 'x-circle';
      
      // Escape HTML to prevent XSS
      const pcName = (pc.name || 'Unknown PC').replace(/</g, '&lt;').replace(/>/g, '&gt;');
      // Process specs - assume format "GPU | CPU | RAM" (Monitor removed)
      let specHtml = '';
      if (pc.specifications) {
        const specs = pc.specifications.split('|').map(s => s.trim());
        const icons = ['gpu-card', 'cpu', 'memory']; // Bootstrap icons mapping - roughly
        
        specHtml = '<div class="pc-specs-container">';
        specs.forEach((spec, index) => {
          // Limit to first 3 specs only
          if (index < 3) {
            const icon = icons[index] || 'hdd'; 
            specHtml += `
              <div class="pc-spec-item">
                <i class="bi bi-${icon}"></i>
                <span>${spec.replace(/</g, '&lt;').replace(/>/g, '&gt;')}</span>
              </div>
            `;
          }
        });
        specHtml += '</div>';
      } else {
        specHtml = '<div class="pc-specs-container"><div class="pc-spec-item">No specs available</div></div>';
      }
      
      pcCard.innerHTML = `
        <div class="pc-card-header">
          <h3 class="pc-name">${pcName}</h3>
          <span class="pc-status ${statusClass}">
            <i class="bi bi-${statusIcon}"></i>
            ${statusText}
          </span>
        </div>
        <div class="pc-card-divider"></div>
        <div class="pc-card-body">
          ${specHtml}
          <div class="pc-status-indicator ${statusClass}"></div>
        </div>
        <div class="pc-icon"><i class="bi bi-pc-display"></i></div>
      `;
      
      return pcCard;
    }

    function loadPCs() {
      const grid = document.getElementById('pcsGrid');
      if (!grid) {
        console.error('PCs grid element not found');
        return;
      }
      
      console.log('Fetching PCs from:', '{{ route("api.pcs") }}');
      fetch('{{ route("api.pcs") }}')
        .then(response => {
          if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
          }
          return response.json();
        })
        .then(data => {
          console.log('Received data:', data);
          if (!Array.isArray(data)) {
            throw new Error('Invalid response format: expected array');
          }
          
          if (data.length === 0) {
            grid.innerHTML = '<div class="pc-loading">No PCs available yet. Please contact an administrator.</div>';
            return;
          }
          
          console.log(`Processing ${data.length} PCs...`);
          
          // Clear loading message or previous content
          grid.innerHTML = '';
          
          data.forEach(pc => {
            try {
              const pcCard = createPCCard(pc);
              if (pcCard) {
                grid.appendChild(pcCard);
              }
            } catch (error) {
              console.error('Error creating PC card:', error, pc);
            }
          });
          
          console.log('PCs loaded successfully');
        })
        .catch(error => {
          console.error('Error loading PCs:', error);
          const grid = document.getElementById('pcsGrid');
          if (grid) {
            grid.innerHTML = '<div class="pc-error">Error loading PCs: ' + error.message + '. Please check the console for details.</div>';
          }
        });
    }

    function checkForUpdates() {
      // Only check if page is visible
      if (!isPageVisible) return;

      fetch('{{ route("api.pcs.update-time") }}')
        .then(response => response.json())
        .then(data => {
          // Only reload if timestamp has changed
          if (data.last_update && data.last_update !== lastUpdateTime) {
            lastUpdateTime = data.last_update;
            loadPCs();
          }
        })
        .catch(error => {
          console.error('Error checking for updates:', error);
        });
    }

    // Load PCs on page load
    document.addEventListener('DOMContentLoaded', function() {
      console.log('DOM loaded, starting to load PCs...');
      loadPCs();
      
      // Get initial timestamp
      fetch('{{ route("api.pcs.update-time") }}')
        .then(response => response.json())
        .then(data => {
          lastUpdateTime = data.last_update || 0;
        })
        .catch(error => {
          console.error('Error getting initial timestamp:', error);
        });

      // Check for updates every 15 seconds (only when page is visible)
      // This ensures quick updates when admins make changes
      checkInterval = setInterval(checkForUpdates, 15000);

      // Page Visibility API - pause checks when page is hidden
      document.addEventListener('visibilitychange', function() {
        isPageVisible = !document.hidden;
        if (isPageVisible) {
          // Page became visible, check for updates immediately
          checkForUpdates();
        }
      });
    });
  </script>

  <!-- Reservation Modal -->
  <div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content reservation-modal-content">
        <div class="modal-header reservation-modal-header">
          <h5 class="modal-title" id="reservationModalLabel">Reserve <span id="reservationPCName"></span></h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body reservation-modal-body px-5 py-4">
          <form id="reservationForm">
            <input type="hidden" id="reservationPCId" name="pc_id">
            
            <div class="row mb-3">
              <div class="col-6">
                <label for="reservationFirstName" class="form-label">First Name</label>
                <input type="text" class="form-control" id="reservationFirstName" name="first_name" 
                       value="{{ auth()->check() ? explode(' ', auth()->user()->name)[0] : '' }}" required placeholder="First Name">
                <div id="error-first_name" class="text-danger small mt-1 d-none"></div>
              </div>
              <div class="col-6">
                <label for="reservationLastName" class="form-label">Last Name</label>
                <input type="text" class="form-control" id="reservationLastName" name="last_name" 
                       value="{{ auth()->check() ? (explode(' ', auth()->user()->name, 2)[1] ?? '') : '' }}" required placeholder="Last Name">
                <div id="error-last_name" class="text-danger small mt-1 d-none"></div>
              </div>
            </div>

            <div class="mb-3" id="quantityContainer">
              <label for="reservationQuantity" class="form-label">Number of PCs</label>
              <input type="number" class="form-control" id="reservationQuantity" name="quantity" 
                     min="1" max="50" value="1" required>
            </div>

            <div class="mb-3">
              <label for="reservationPhone" class="form-label">Phone Number</label>
              <input type="tel" class="form-control" id="reservationPhone" name="reservation_phone" 
                     value="{{ auth()->check() ? auth()->user()->phone : '' }}" 
                     @auth readonly @endauth
                     @guest
                     pattern="7[0-9]{9}"
                     placeholder="7XX XXX XXXX (e.g., 750 123 4567)" 
                     @endguest
                     title="Phone number from your account"
                     required>
              <div id="error-reservation_phone" class="text-danger small mt-1 d-none"></div>
              <div id="error-phone" class="text-danger small mt-1 d-none"></div>
            </div>

            <div class="mb-3">
              <div class="row g-2">
                <div class="col-7">
                  <label class="form-label fw-bold" style="color: var(--secondary);">Date</label>
                  <input type="date" class="form-control" id="reservationDate" name="reservation_date" required 
                         style="background-color: rgba(0, 17, 35, 0.8) !important; color: white !important; border: 1px solid rgba(0, 195, 222, 0.3) !important; color-scheme: dark;">
                </div>
                <div class="col-5">
                  <label class="form-label fw-bold" style="color: var(--secondary);">Start Time</label>
                  <input type="time" class="form-control" id="reservationTime" name="reservation_time" required
                         style="background-color: rgba(0, 17, 35, 0.8) !important; color: white !important; border: 1px solid rgba(0, 195, 222, 0.3) !important; color-scheme: dark;">
                </div>
              </div>
              <input type="hidden" id="reservationStartTime" name="start_time">
            </div>

            <div class="mb-3">
              <label class="form-label fw-bold" style="color: var(--secondary);">Duration</label>
              <div class="row g-2">
                <div class="col-6">
                  <div class="input-group">
                    <span class="input-group-text" style="background: rgba(0, 195, 222, 0.2); border-color: rgba(0, 195, 222, 0.3); color: var(--secondary);">Hr</span>
                    <input type="number" class="form-control" id="reservationHours" name="hours" 
                           min="0" max="12" value="1" required placeholder="0"
                           style="background-color: rgba(0, 17, 35, 0.8) !important; color: white !important; border: 1px solid rgba(0, 195, 222, 0.3) !important; color-scheme: dark;">
                  </div>
                </div>
                <div class="col-6">
                   <div class="input-group">
                    <span class="input-group-text" style="background: rgba(0, 195, 222, 0.2); border-color: rgba(0, 195, 222, 0.3); color: var(--secondary);">Min</span>
                    <input type="number" class="form-control" id="reservationMinutes" name="minutes" 
                           min="0" max="59" value="0" required placeholder="0"
                           style="background-color: rgba(0, 17, 35, 0.8) !important; color: white !important; border: 1px solid rgba(0, 195, 222, 0.3) !important; color-scheme: dark;">
                  </div>
                </div>
              </div>
            </div>

            <div id="reservationError" class="alert alert-danger d-none"></div>
            <div id="reservationSuccess" class="alert alert-success d-none"></div>

            <div class="modal-footer reservation-modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-primary">Submit Reservation</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Reservation Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const reservationModal = new bootstrap.Modal(document.getElementById('reservationModal'));
      const reservationForm = document.getElementById('reservationForm');
      
      // Set minimum datetime to now
      const now = new Date();
      now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
      document.getElementById('reservationStartTime').min = now.toISOString().slice(0, 16);

      // Handle reserve button clicks (from PC cards)
      // Handle reserve button clicks (from PC cards)
      document.addEventListener('click', function(e) {
        // Safe check for elements
        const qtyInput = document.getElementById('reservationQuantity');
        const qtyContainer = document.getElementById('quantityContainer');
        const pcIdInput = document.getElementById('reservationPCId');
        const pcNameSpan = document.getElementById('reservationPCName');

        if (!qtyInput || !qtyContainer || !pcIdInput || !pcNameSpan) {
           console.error('Reservation modal elements missing!');
           return; 
        }

        if (e.target.closest('.btn-reserve-pc')) {
          const button = e.target.closest('.btn-reserve-pc');
          const pcId = button.dataset.pcId;
          const pcName = button.dataset.pcName;
          
          @auth
            // User is logged in, show modal for SPECIFIC PC
            pcIdInput.value = pcId;
            pcNameSpan.textContent = pcName;
            
            // Lock quantity to 1 for specific PC
            qtyInput.value = 1;
            qtyInput.readOnly = true;
            qtyContainer.style.display = 'none';
            
            reservationModal.show();
          @else
            // User is not logged in, redirect to login
            window.location.href = '{{ route("login") }}';
          @endauth
        }
        
        // Handle reserve section button click (GENERAL / GROUP)
        if (e.target.closest('#reserveSectionButton') || e.target.closest('.btn-reserve-section')) {
          console.log('Reserve section button clicked');
          @auth
            // User is logged in, show modal for ANY PC
            pcIdInput.value = ''; // Clear PC ID
            pcNameSpan.textContent = 'PCs';
            
            // Allow quantity selection
            qtyInput.value = 1;
            qtyInput.readOnly = false;
            qtyContainer.style.display = 'block';
            
            // Calculate available PCs
            // We can count the number of elements with text "Free" in their status
            // But relying on DOM text is flaky. Better to rely on classes.
            // Count only the status span, not the indicator div (both have the status class)
            const freePcs = document.querySelectorAll('#pcsGrid span.pc-status-free').length;
             // If we are looking for the 'Free' text explicitly just to be safe:
             // But the class is set in createPCCard: `const statusClass = 'pc-status-' + pc.status;`
             // So if status is 'free', class is 'pc-status-free'.
            
            if (freePcs > 0) {
               qtyInput.max = freePcs;
               document.querySelector('label[for="reservationQuantity"]').textContent = `Number of PCs (Max: ${freePcs})`;
               if (parseInt(qtyInput.value) > freePcs) qtyInput.value = freePcs;
            } else {
               qtyInput.max = 1; // Fallback
               document.querySelector('label[for="reservationQuantity"]').textContent = `Number of PCs (None Available)`;
            }

            reservationModal.show();
          @else
            // User is not logged in, redirect to login
            window.location.href = '{{ route("login") }}';
          @endauth
        }
      });

      // Handle form submission
      const reservationDate = document.getElementById('reservationDate');
      const reservationTime = document.getElementById('reservationTime');
      const startInput = document.getElementById('reservationStartTime');
      
      // Set min date to today and default date to today
      const today = new Date();
      reservationDate.min = today.toISOString().split('T')[0];
      reservationDate.value = today.toISOString().split('T')[0];
      
      // Set default time to 2 PM (14:00)
      reservationTime.value = '14:00';
      
      // Enforce max quantity input - prevent text and out-of-range numbers
      const qtyInputEl = document.getElementById('reservationQuantity');
      if(qtyInputEl) {
        // Prevent non-numeric input
        qtyInputEl.addEventListener('keypress', function(e) {
            // Allow only digits (0-9)
            if (!/[0-9]/.test(e.key)) {
                e.preventDefault();
            }
        });
        
        // Prevent pasting non-numeric content
        qtyInputEl.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedData = (e.clipboardData || window.clipboardData).getData('text');
            const numericValue = pastedData.replace(/\D/g, '');
            if (numericValue) {
                let value = parseInt(numericValue);
                const max = parseInt(this.max) || 50;
                if (value > max) value = max;
                if (value < 1) value = 1;
                this.value = value;
            }
        });
        
        qtyInputEl.addEventListener('input', function() {
            // Remove any non-numeric characters that might slip through
            this.value = this.value.replace(/\D/g, '');
            
            const max = parseInt(this.max) || 50;
            const value = parseInt(this.value);
            
            if (value > max) {
                this.value = max;
            }
            if (this.value === '' || value < 1) {
                this.value = 1;
            }
        });
        
        // Validate on blur to ensure a valid number
        qtyInputEl.addEventListener('blur', function() {
            if (this.value === '' || parseInt(this.value) < 1) {
                this.value = 1;
            }
        });
      }
      
      reservationForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // combine date and time
        if(reservationDate.value && reservationTime.value) {
           startInput.value = reservationDate.value + 'T' + reservationTime.value;
        }

        // Reset errors
        const errorDiv = document.getElementById('reservationError');
        const successDiv = document.getElementById('reservationSuccess');
        errorDiv.classList.add('d-none');
        successDiv.classList.add('d-none');
        document.querySelectorAll('.text-danger.small').forEach(el => el.classList.add('d-none'));
        
        const hours = parseInt(document.getElementById('reservationHours').value) || 0;
        const minutes = parseInt(document.getElementById('reservationMinutes').value) || 0;
        
        if (hours === 0 && minutes === 0) {
          errorDiv.textContent = 'Duration must be greater than 0';
          errorDiv.classList.remove('d-none');
          return;
        }
        
        if (hours > 12 || (hours === 12 && minutes > 0)) {
          errorDiv.textContent = 'Maximum duration is 12 hours';
          errorDiv.classList.remove('d-none');
          return;
        }
        
        const qtyEl = document.getElementById('reservationQuantity');
        if (qtyEl.max && parseInt(qtyEl.value) > parseInt(qtyEl.max)) {
           errorDiv.textContent = `You can only reserve up to ${qtyEl.max} PCs`;
           errorDiv.classList.remove('d-none');
           return;
        }

        const formData = {
          pc_id: document.getElementById('reservationPCId').value || null, 
          first_name: document.getElementById('reservationFirstName').value,
          last_name: document.getElementById('reservationLastName').value,
          reservation_phone: document.getElementById('reservationPhone').value,
          quantity: parseInt(document.getElementById('reservationQuantity').value) || 1,
          start_time: document.getElementById('reservationStartTime').value,
          hours: hours,
          minutes: minutes,
        };

        fetch('{{ route("reservations.store") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
          },
          body: JSON.stringify(formData)
        })
        .then(async response => {
             const data = await response.json();
             if (!response.ok) {
                 if (response.status === 422) {
                     // Validation errors
                     Object.keys(data.errors).forEach(key => {
                         const errorEl = document.getElementById('error-' + key);
                         if (errorEl) {
                             errorEl.textContent = data.errors[key][0];
                             errorEl.classList.remove('d-none');
                         } else {
                            // Fallback for generic errors or unmapped fields
                            errorDiv.textContent = data.message;
                            errorDiv.classList.remove('d-none');
                         }
                     });
                 } else {
                     throw new Error(data.error || data.message || 'Something went wrong');
                 }
                 return null; // Stop chain
             }
             return data;
        })
        .then(data => {
          if (!data) return; // Handled error above

          successDiv.textContent = data.message || 'Reservation submitted successfully!';
          successDiv.classList.remove('d-none');
          reservationForm.reset();
            
          // Reload PCs to update status
          setTimeout(() => {
            loadPCs();
            setTimeout(() => {
              reservationModal.hide();
              successDiv.classList.add('d-none');
            }, 5000); // 5 seconds to read the message
          }, 1000);
        })
        .catch(error => {
          console.error('Error:', error);
          errorDiv.textContent = error.message || 'An error occurred. Please try again.';
          errorDiv.classList.remove('d-none');
        });
      });
    });
  </script>
</body>

</html>