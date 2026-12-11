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
          Keranjang Belanja
        </h2>
        @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif
      </div>

<table id="cart" class="table table-hover table-condensed">
    <thead>
        <tr>
            <th style="width:50%">Produk</th>
            <th style="width:10%">Harga</th>
            <th style="width:8%">Jumlah</th>
            <th style="width:22%" class="text-center">Subtotal</th>
            <th style="width:10%"></th>
        </tr>
    </thead>
    <tbody>
        @php $total = 0 @endphp
        @if(session('cart'))
            @foreach ($cart as $id => $item)
                @php $total += $item['harga_produk'] * $item['jumlah'] @endphp
                <tr data-id="{{ $id }}">
                    <td data-th="Produk">
                        <div class="row">
                            <div class="col-sm-3 hidden-xs">
                                <img src="{{ asset('products/' . $item['gambar_produk']) }}" width="100" height="100" class="img-responsive"/>
                            </div>
                        </div>
                    </td>
                    <td data-th="Harga">Rp{{number_format($item['harga_produk'] ,0, ',', '.')}}</td>
                    <td data-th="Jumlah">{{ $item['jumlah'] }}</td>
                    <td data-th="Subtotal" class="text-center">Rp {{number_format($item['jumlah'] * $item['harga_produk'], 0, ',', '.')}}</td>
                    <td>
                      <form action="{{ route('cart.remove', $id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                      </form>
                    </td>

                </tr>
            
          @endforeach
        @endif
      </div>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" class="text-right">
                <a href="{{ route('index') }}" class="btn btn-warning"><i class="fa fa-angle-left"></i> Kembali Berbelanja</a>
                @if(count($cart) > 0)
                    <form action="{{ route('checkout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">Checkout</button>
                    </form>
                @endif
            </td>
        </tr>
    </tfoot>
</table>


</div>
</session>

<script src="{{ asset('front_end/js/jquery-3.4.1.min.js') }}"></script>
<script src="{{ asset('front_end/js/bootstrap.js') }}"></script>
</body>

</html>

    