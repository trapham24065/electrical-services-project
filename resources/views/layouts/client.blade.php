<!DOCTYPE html>
<html lang="zxx">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="Awaiken">
    <!-- Page Title -->
    <title>Lineman - Electricity Services HTML Template</title>
    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('client/images/favicon.png')}}">
    <!-- Google Fonts Css-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <!-- Bootstrap Css -->
    <link href="{{asset('client/css/bootstrap.min.css')}}" rel="stylesheet" media="screen">
    <!-- SlickNav Css -->
    <link href="{{asset('client/css/slicknav.min.css')}}" rel="stylesheet">
    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{asset('client/css/swiper-bundle.min.css')}}">
    <!-- Font Awesome Icon Css-->
    <link href="{{asset('client/css/all.min.css')}}" rel="stylesheet" media="screen">
    <!-- Animated Css -->
    <link href="{{asset('client/css/animate.css')}}" rel="stylesheet">
    <!-- Magnific Popup Core Css File -->
    <link rel="stylesheet" href="{{asset('client/css/magnific-popup.css')}}">
    <!-- Mouse Cursor Css File -->
    <link rel="stylesheet" href="{{asset('client/css/mousecursor.css')}}">
    <!-- Main Custom Css -->
    <link href="{{asset('client/css/custom.css')}}" rel="stylesheet" media="screen">
    <style>
        :root {
            --font-primary: 'Be Vietnam Pro', sans-serif;
            --font-secondary: 'Be Vietnam Pro', sans-serif;
            --bs-body-font-family: 'Be Vietnam Pro', sans-serif;
        }

        body, h1, h2, h3, h4, h5, h6, p, a, span, li, input, textarea, button, .btn {
            font-family: 'Be Vietnam Pro', sans-serif !important;
        }

        body {
            line-height: 1.6;
        }
        html, body {
            overflow-y: auto !important;
            overflow-x: hidden !important;
            height: auto !important;
        }
        .service-desc-clamp {
            display: -webkit-box;
            -webkit-line-clamp: 2; /* Số dòng muốn hiện */
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.5em;
            margin-bottom: 0;
        }

    </style>
</head>
<body>
<!-- Preloader Start -->
<div class="preloader">
    <div class="loading-container">
        <div class="loading"></div>
        <div id="loading-icon"><img src="{{asset('client/images/loader.svg')}}" alt=""></div>
    </div>
</div>
<!-- Preloader End -->

<!-- Topbar Section Start -->
<div class="topbar">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-9">
                <!-- Topbar Contact Information Start -->
                <div class="topbar-contact-info">
                    <ul>
                        <li><img src="{{asset('client/images/icon-location.svg')}}" alt="">Đội 5, Xã Kiều Phú, Thành phố
                            Hà Nội, Việt Nam
                        </li>
                        <li><a href="mailto:hoadon.aecjsc@gmail.com"><img src="{{asset('client/images/icon-mail.svg')}}"
                                                                          alt="">hoadon.aecjsc@gmail.com</a>
                        </li>
                    </ul>
                </div>
                <!-- Topbar Contact Information End -->
            </div>

            <div class="col-md-3">
                <!-- Topbar Social Links Start -->
                <div class="topbar-social-links">
                    <ul>
                        <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                        <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                    </ul>
                </div>
                <!-- Topbar Social Links End -->
            </div>
        </div>
    </div>
</div>
<!-- Topbar Section End -->

@include('partials.client.header')

@yield('content')

@include('partials.client.footer')
<!-- Jquery Library File -->
<script src="{{asset('client/js/jquery-3.7.1.min.js')}}"></script>
<!-- Bootstrap js file -->
<script src="{{asset('client/js/bootstrap.min.js')}}"></script>
<!-- Validator js file -->
<script src="{{asset('client/js/validator.min.js')}}"></script>
<!-- SlickNav js file -->
<script src="{{asset('client/js/jquery.slicknav.js')}}"></script>
<!-- Swiper js file -->
<script src="{{asset('client/js/swiper-bundle.min.js')}}"></script>
<!-- Counter js file -->
<script src="{{asset('client/js/jquery.waypoints.min.js')}}"></script>
<script src="{{asset('client/js/jquery.counterup.min.js')}}"></script>
<!-- Magnific js file -->
<script src="{{asset('client/js/jquery.magnific-popup.min.js')}}"></script>
<!-- SmoothScroll -->
<script src="{{asset('client/js/SmoothScroll.js')}}"></script>
<!-- Parallax js -->
<script src="{{asset('client/js/parallaxie.js')}}"></script>
<!-- MagicCursor js file -->
<script src="{{asset('client/js/gsap.min.js')}}"></script>
<script src="{{asset('client/js/magiccursor.js')}}"></script>
<!-- Text Effect js file -->
<script src="{{asset('client/js/SplitText.js')}}"></script>
<script src="{{asset('client/js/ScrollTrigger.min.js')}}"></script>
<!-- YTPlayer js File -->
<script src="{{asset('client/js/jquery.mb.YTPlayer.min.js')}}"></script>
<!-- Wow js file -->
<script src="{{asset('client/js/wow.min.js')}}"></script>
<!-- Main Custom js file -->
<script src="{{asset('client/js/function.js')}}"></script>
</body>
</html>
