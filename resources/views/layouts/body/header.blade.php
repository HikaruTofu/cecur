<header id="header" class="fixed-top">
  <div class="container d-flex align-items-center">
    <a href="{{ url('/') }}" class="logo-link">
        <img class="logo mr-auto" style="max-width: 90px; height: auto; max-height: 28px; object-fit: contain;" src="{{ asset('frontend/assets/img/logo2-removebg-preview.png') }}" alt="CECUR Logo" />
    </a>
    <nav class="nav-menu d-none d-lg-block">
      <ul>
        <li class="active"><a href="/">Home</a></li>
        {{-- <li class="drop-down">
          <a href="#">About Us</a>
          <ul>
            <li>
              <div class="dropdown-content">
                <div class="dropdown-text">
                  <span> &nbsp;&emsp;About Us</span>
                  <hr/>
                  <a href="{{ route('show.about') }}">Vision</a>
                  <a href="{{ route('show.about') }}">Mission</a>
                  <a href="{{ route('show.about') }}">Where We Work</a>
                  <a href="{{ route('show.about') }}">Careers</a>
                </div>
                <div class="dropdown-image">
                  <img style="margin-right: 10px" height="100" width="100" src="{{ asset('frontend/assets/img/about.jpg') }}" alt="Team Image" />
                </div>
              </div>
            </li>
          </ul>
        </li> --}}
        <li class="drop-down">
          <a href="#">About Us</a>
          <ul>
            <li>
              <div class="dropdown-content">
                <div class="dropdown-text">
                  <span> &nbsp;&emsp;About Us</span>
                  <hr/>
                  <a href="{{ route('show.about', ['section' => 'ska']) }}" class="menu-link-about" data-image="{{ asset('frontend/assets/img/Visi.jpg') }}" >Vision</a>
                  <a href="{{ route('show.about', ['section' => 'skk']) }}" class="menu-link-about" data-image="{{ asset('frontend/assets/img/Misi.JPG') }}">Mission</a>
                  <a href="{{ route('show.about', ['section' => 'WhereWeWork']) }}" class="menu-link-about" data-image="{{ asset('frontend/assets/img/Where We Work.jpg') }}">Where We Work</a>
                  <a href="{{ route('show.about', ['section' => 'careers']) }}" class="menu-link-about" data-image="{{ asset('frontend/assets/img/Career.jpg') }}">Careers</a>
                </div>
                <div class="dropdown-image">
                  <img src="{{ asset('images/empty.png') }}" id="about-image" alt="About Image" />
                </div>
            </li>
          </ul>
        </li>
        <li class="drop-down">
          <a href="#">Our Team</a>
          <ul>
            <li>
              <div class="dropdown-content">
                <div class="dropdown-text">
                  <span> &nbsp;&emsp;Team</span>
                  <hr />
                  <a href="{{ route('show.team') }}">See Our Team</a><br><br><br><br><br><br>
                </div>
                <div class="dropdown-image">
                  <img src="{{ asset('frontend/assets/img/ourt.png') }}" alt="Team Image" />
                </div>
              </div>
            </li>
          </ul>
        </li>
        <li class="drop-down">
          <a href="#">Our Project</a>
          <ul>
              <li>
                  <div class="dropdown-content">
                      <div class="dropdown-text">
                          <span> &nbsp;&emsp;Project</span>
                          <hr />
                          {{-- <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/kemitraan.png') }}">Kemitraan</a>
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/kiat.png') }}">KIAT</a>
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/canadian.png') }}">Canadian Embassy</a>
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/US.png') }}">US Embassy</a> --}}
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/Embaring The Sun.JPG') }}">EMBRACING THE SUN</a>
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/TOD POD-01.jpg') }}">TOD-POD Implementation</a>
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/Consultancy Services-01.jpg') }}">Consultancy Services</a>
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/Canada-01.jpg') }}">The Canada Fund for Local Initiatives 2022</a>
                          <a href="{{ route('show.project') }}" class="menu-link" data-image="{{ asset('frontend/assets/img/ourp/Pusaka-01.jpg') }}">Pusaka Rasa Nusantara</a>


                        </div>
                      <div class="dropdown-image">
                          <img id="project-image" src="{{ asset('frontend/assets/img/ourp/default.png') }}" alt="Project Image" />
                      </div>
                  </div>
              </li>
          </ul>
      </li>
        <li class="drop-down">
          <a href="#">News & Event</a>
          <ul>
            <li>
              <div class="dropdown-content">
                <div class="dropdown-text">
                  <span> &nbsp;&emsp;News & Event</span>
                  <hr />
                  <a href="{{ route('show.news', ['section' => 'News']) }}" class="menu-link">News</a>
                  <a href="{{ route('show.news', ['section' => 'Blog']) }}" class="menu-link">Blog</a>
                  <a href="{{ route('show.news', ['section' => 'Event']) }}" class="menu-link">Event</a>
                  <a href="{{ route('show.news', ['section' => 'Media']) }}" class="menu-link">Media Coverage</a>
                </div>
                <div class="dropdown-image">
                  <img src="{{ asset('frontend/assets/img/news.png') }}" alt="Team Image" />
                </div>
              </div>
            </li>
          </ul>
        </li>
        <li class="drop-down">
          <a href="#">Partners</a>
          <ul>
              <li>
                  <div class="dropdown-content">
                      <div class="dropdown-text">
                          <span> &nbsp;&emsp;Our Partners</span>
                          <hr />
                          <a href="{{ route('show.partner', ['section' => 'funding']) }}" class="menu-link" data-category="funding">Funding Partners</a>
                          <a href="{{ route('show.partner', ['section' => 'city']) }}" class="menu-link" data-category="city">Government</a>
                          <a href="{{ route('show.partner', ['section' => 'implementing']) }}" class="menu-link" data-category="implementing">Implementation Partners</a>
                          <a href="{{ route('show.partner', ['section' => 'university']) }}" class="menu-link" data-category="university">University</a>
                      </div>
                      <div class="dropdown-image">
                          <img src="{{ asset('frontend/assets/img/Our partner.JPG') }}" alt="Team Image" />
                      </div>
                  </div>
              </li>
          </ul>
      </li>
        <li><a href="{{ route('contact') }}">Contact Us</a></li>
      </ul>
    </nav><!-- .nav-menu -->

    <div class="header-social-links">

      <a href="https://x.com/CeCUR_ID" class="twitter"><i class="bi bi-twitter"></i></a>
      {{-- <a href="#" class="facebook"><i class="bi bi-facebook"></i></a> --}}
      <a href="https://www.instagram.com/cecur_id" class="instagram"><i class="bi bi-instagram"></i></a>
      <a href="https://id.linkedin.com/company/cecur-indonesia" class="linkedin"><i class="bi bi-linkedin"></i></a>
    </div>

  </div>
</header><!-- End Header -->

<script>
document.querySelectorAll('.menu-link').forEach(item => {
    item.addEventListener('mouseover', function() {
        const newImage = this.getAttribute('data-image');
        document.getElementById('project-image').setAttribute('src', newImage);
    });

    item.addEventListener('mouseout', function() {
        document.getElementById('project-image').setAttribute('src', '{{ asset('frontend/assets/img/ourp/default.png') }}');
    });
});

document.querySelectorAll('.menu-link-about').forEach(item => {
    item.addEventListener('mouseover', function() {
        const newImage = this.getAttribute('data-image');
        document.getElementById('about-image').setAttribute('src', newImage);
    });

    item.addEventListener('mouseout', function() {
        document.getElementById('about-image').setAttribute('src', '{{ asset('images/empty.png') }}');
    });
});

</script>
