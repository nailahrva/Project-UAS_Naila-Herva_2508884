<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="{{ asset('front_end/images/favicon.png') }}" type="image/x-icon">

  <!-- slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="{{ asset('front_end/css/bootstrap.css') }}" />

  <!-- Custom styles for this template -->
  <link href="{{ asset('front_end/css/style.css') }}" rel="stylesheet" />
  <!-- responsive style -->
  <link href="{{ asset('front_end/css/responsive.css') }}" rel="stylesheet" />
  
</head>

<body>
  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <nav class="navbar navbar-expand-lg custom_nav-container ">
        
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class=""></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav  ">
            <li class="nav-item active">
              <a class="nav-link" href="{{ route('index') }}">Home <span class="sr-only">(current)</span></a>
            </li>
           
            <li class="nav-item">
              <a class="nav-link" href="https://www.instagram.com/nylhrva?evlk=MWJiYnZsYmh4MmsxZQ==" target="_blank" rel="noopener noreferrer">Contact Us</a>
            </li>
          </ul>
          <div class="user_option">
            @if(Auth::check())
            <a href="{{route('dashboard')}}">
              <i class="fa fa-user" aria-hidden="true"></i>
              <span>
                Dashboard
              </span>
            </a>

            <a href="{{ route('profile.edit') }}">
              <i class="fa fa-cog" aria-hidden="true"></i>
              <span>Profil</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline">
              @csrf
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                  <i class="fa fa-sign-out" aria-hidden="true"></i>
                  <span>Logout</span></a>
              </form>
              @else
              <a href="{{route('login')}}">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span>Login</span>
              </a>
              <a href="{{route('register')}}">
                <i class="fa fa-user" aria-hidden="true"></i>
                <span>Sign Up</span>
              </a>
              @endif
              <a href="{{ url('/keranjang') }}">
                <i class="fa fa-shopping-bag" aria-hidden="true"></i>
              </a>
          </div>
        </div>
      </nav>
    </header>
    <!-- end header section -->
    <!-- slider section -->

    <section class="slider_section">
      <div class="slider_container">
        <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <div class="container-fluid">
                <div class="row">
                  <div class="col-md-7">
                    <div class="detail-box"> 
                      <h1>
                        Welcome To<br>
                        Maisone
                      </h1>
                      <p>
                        Menghadirkan berbagai pilihan hadiah dengan sentuhan elegan dan penuh makna. Setiap hadiah dirancang untuk menjadikan momen spesial lebih berkesan.
                      </p>
                      
                    </div>
                  </div>
                  <div class="col-md-5 ">
                    <div class="img-box">
                      <img style="width:400px" src="{{ asset('front_end/images/image3.png') }}" alt="" />
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
          </div>
          
        </div>
      </div>
    </section>

    <!-- end slider section -->
  </div>
  <!-- end hero area -->

  <!-- shop section -->

  <section class="shop_section layout_padding">
    <div class="container">
      <div class="heading_container heading_center">
        <h2>
          Latest Products
        </h2>
        @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif
      </div>
      <div class="row">
        @forelse ($products as $item)
        <div class="col-sm-6 col-md-4 col-lg-3">
          <div class="box">
            <div class="img-box">
              <img src="{{ asset('products/' . $item->gambar) }}" alt="{{ $item->nama_produk }}">
            </div>
            <div class="detail-box">
              <h6>{{ $item->nama_produk }}</h6>
              <h6><span>Rp {{ number_format($item->harga, 0, ',', '.') }}</span></h6>
            </div>
            <div class="new">
                <span>{{ $item->stok > 0 ? 'New' : 'Habis' }}</span>
            </div>
            
            <div class="mt-2 text-center">
                <small class="d-block mb-2 text-muted">Stok: {{ $item->stok }}</small>

                @if ($item->stok > 0)
                    <form action="{{ route('cart.add', $item->id) }}" method="POST">
                      @csrf
                      <div class="d-flex justify-content-center align-items-center gap-1">
                        <input type="number" name="jumlah" value="1" min="1" max="{{ $item->stok }}" class="form-control form-control-sm" style="width: 60px;">
                        <button type="submit" class="btn btn-primary btn-sm" title="Tambah ke Keranjang">
                          <i class="fa fa-shopping-cart"></i>
                        </button>
                      </div>
                    </form>
                @else
                    <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center">
        <p>Belum ada produk tersedia.</p>
    </div>
    @endforelse
</div>
    </div>
  </section>

  <!-- end shop section -->

  <!-- contact section -->


  <!-- end contact section -->

   

  <!-- info section -->

  <section class="info_section  layout_padding2-top">
    <div class="social_container">
      <div class="social_box">
        <a href="">
          <i class="fa fa-facebook" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-twitter" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-instagram" aria-hidden="true"></i>
        </a>
        <a href="">
          <i class="fa fa-youtube" aria-hidden="true"></i>
        </a>
      </div>
    </div>
    <div class="info_container ">
      <div class="container">
        <div class="row">
          <div class="col-md-6 col-lg-3">
            <h6>
              ABOUT US
            </h6>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet,
            </p>
          </div>
          <div class="col-md-6 col-lg-3">
            <div class="info_form ">
              <h5>
                Newsletter
              </h5>
              <form action="#">
                <input type="email" placeholder="Enter your email">
                <button>
                  Subscribe
                </button>
              </form>
            </div>
          </div>
          <div class="col-md-6 col-lg-3">
            <h6>
              NEED HELP
            </h6>
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet, consectetur adipiscing elit, sed doLorem ipsum dolor sit amet,
            </p>
          </div>
          <div class="col-md-6 col-lg-3">
            <h6>
              CONTACT US
            </h6>
            <div class="info_link-box">
              <a href="https://www.google.com/maps/@34.0693176,-118.4031605,79a,90y,251.73h,74.97t/data=!3m7!1e1!3m5!1s11rsv1j6r_NGePE0t-GAnA!2e0!6shttps:%2F%2Fstreetviewpixels-pa.clients6.google.com%2Fv1%2Fthumbnail%3Fcb_client%3Dmaps_sv.tactile%26w%3D900%26h%3D600%26pitch%3D15.033784632484242%26panoid%3D11rsv1j6r_NGePE0t-GAnA%26yaw%3D251.73290858071124!7i16384!8i8192?entry=ttu&g_ep=EgoyMDI2MTIwMi4wIKXMDSoASAFQAw%3D%3D">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>400 North Rodeo Drive, Beverly Hills, CA 90210, Amerika Serikat. </span>
              </a>
              <a href="https://mail.google.com/mail/?view=cm&amp;fs=1&amp;to=nailahrva@student.upi.edu">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span> nailahrva@student.upi.edu</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- footer section -->
    <footer class=" footer_section">
      <div class="container">
        <p>
          &copy; <span id="displayYear"></span> All Rights By
          <br>Naila Herva</a>
        </p>
      </div>
    </footer>
    <!-- footer section -->

  </section>

  <!-- end info section -->


  <script src="{{ asset('front_end/js/jquery-3.4.1.min.js') }}"></script>
  <script src="{{ asset('front_end/js/bootstrap.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <script src="{{ asset('front_end/js/custom.js') }}"></script>

</body>

</html>