<header class="header-area">
      <nav class="navbar navbar-expand-lg">
         <div class="container">
            <!-- Navbar Brand -->
            <a class="navbar-brand" href="index.html">
             
               <img class="dark-logo" src="{{ asset('img/core-img/logo-light.svg') }}" alt="" width="113px" height="100">
               <img class="light-logo" src="{{ asset('img/core-img/logo.svg') }}" alt="">
            </a>

            <!-- Navbar Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#vorixNav"
               aria-controls="vorixNav" aria-expanded="false" aria-label="Toggle navigation">
               <span class="material-symbols-outlined">view_cozy</span>
            </button>

            <!-- Navbar Nav -->
            <div class="collapse navbar-collapse justify-content-end" id="vorixNav">
               <ul class="navbar-nav navbar-nav-scroll">
                  <li class="vorix-dd">
                     <a href="/">Inicio</a>
                    
                  </li>
                  <li class="vorix-dd">
                     <a href="/servicios">Servicios</a>
                     
                  </li>
                  <li class="vorix-dd">
                     <a href="/equipo">Equipo</a>
                    
                  </li>
                  <li class="vorix-dd">
                     <a href="/blog">Blog</a>
                  </li>
               </ul>

               <div class="d-flex align-items-center">
                  <!-- Search Button -->
                  <div class="header-search-btn" id="searchButton">
                     <button class="btn">
                        
                     </button>
                  </div>

                  <!-- Dark/Light Button -->
                  <button id="theme-toggle" class="theme-btn">
                     <span class="material-symbols-outlined sun">clear_day</span>
                     <span class="material-symbols-outlined moon">bedtime</span>
                  </button>

                  <!-- Login Button -->
               <a class="btn btn-primary" href="https://wa.me/573196076055" target="_blank" ><span>Cotizar</span><span>Cotizar</span></a>
               </div>
            </div>
         </div>
      </nav>
   </header>