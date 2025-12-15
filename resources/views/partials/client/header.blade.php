<!-- Header Start -->
<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <!-- Logo Start -->
                <a class="navbar-brand" href="{{route('home')}}">
                    <img style="width: 35%" src="{{asset('client/images/logo-AEC.svg')}}" alt="Logo">
                </a>
                <!-- Logo End -->

                <!-- Main Menu Start -->
                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link" href="{{route('home')}}">Trang chủ</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{route('about')}}">Về chúng tôi</a>
                            <li class="nav-item"><a class="nav-link"
                                                    href="{{route('client.services.index')}}">Dịch vụ</a></li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('client.projects.index') }}">Dự án</a>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{route('contact')}}">Liên hệ</a></li>
                        </ul>
                    </div>

                    <!-- Header Contact Btn Start -->
                    <div class="header-contact-btn">
                        <a href="tel:0982443810" class="header-contact-now"><img
                                src="{{asset('client/images/icon-phone.svg')}}" alt="">0982.443.810</a>
                        <a href="{{route('contact')}}" class="btn-default">đặt ngay </a>
                    </div>
                    <!-- Header Contact Btn End -->
                </div>
                <!-- Main Menu End -->
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
<!-- Header End -->
