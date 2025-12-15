@extends('layouts.client')
@section('content')

    <!-- Hero Section Start -->
    <div class="hero hero-bg-image hero-video bg-section dark-section">
        <!-- Video Start -->
        <div class="hero-bg-video">
            <!-- Selfhosted Video Start -->
            <!-- <video autoplay muted loop id="myVideo"><source src="{{asset('client/images/hero-bg-video.mp4')}}" type="video/mp4"></video> -->
            <video autoplay muted loop id="myVideo">
                <source src="https://demo.awaikenthemes.com/assets/videos/lineman-video.mp4" type="video/mp4">
            </video>

            <!-- Selfhosted Video End -->

            <!-- Youtube Video Start -->
            <!-- <div id="herovideo" class="player" data-property="{videoURL:'74DWwSxsVSs',containment:'.hero-video', showControls:false, autoPlay:true, loop:true, vol:0, mute:false, startAt:0,  stopAt:296, opacity:1, addRaster:true, quality:'large', optimizeDisplay:true}"></div> -->
            <!-- Youtube Video End -->
        </div>
        <!-- Video End -->
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <!-- Hero Content Start -->
                    <div class="hero-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h1 class="text-anime-style-2" data-cursor="-opaque">
                                Đối tác đáng tin cậy của bạn cho mọi nhu cầu về điện</h1>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Từ những sửa chữa nhỏ đến các công trình lắp
                                đặt quy mô lớn,
                                các thợ điện giàu kinh nghiệm của chúng tôi cung cấp các giải pháp phù hợp để cung cấp
                                điện cho nhà ở hoặc doanh nghiệp của bạn
                                một cách hiệu quả và an toàn.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Hero Content Body Start -->
                        <div class="hero-body wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Hero Button Start -->
                            <div class="hero-btn">
                                <a href="{{route('contact')}}" class="btn-default btn-highlighted">Yêu cầu báo giá</a>
                            </div>
                            <!-- Hero Button End -->

                            <!-- Video Play Button Start -->
                            <div class="video-play-button">
                                <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video"
                                   data-cursor-text="Play">
                                    <i class="fa-solid fa-play"></i>
                                </a>
                                <p>Xem công việc của chúng tôi</p>
                            </div>
                            <!-- Video Play Button End -->
                        </div>
                        <!-- Hero Content Body End -->

                        <!-- Satisfied Customer Box Start -->
                        <div class="satisfied-customer-box wow fadeInUp" data-wow-delay="0.6s">
                            <!-- Customer Experience Content Start -->
                            <div class="customer-image-content">
                                <p>Được đề xuất bởi:</p>
                            </div>
                            <!-- Customer Experience Content End -->

                            <!-- Customer Review Images Start -->
                            <div class="satisfied-customer-images">
                                <!-- Customer Image Start -->
                                <div class="customer-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('client/images/customer-img-1.jpg')}}" alt="">
                                    </figure>
                                </div>
                                <!-- Customer Image End -->

                                <!-- Customer Image Start -->
                                <div class="customer-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('client/images/customer-img-2.jpg')}}" alt="">
                                    </figure>
                                </div>
                                <!-- Customer Image End -->

                                <!-- Customer Image Start -->
                                <div class="customer-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('client/images/customer-img-3.jpg')}}" alt="">
                                    </figure>
                                </div>
                                <!-- Customer Image End -->

                                <!-- Customer Image Start -->
                                <div class="customer-image">
                                    <figure class="image-anime">
                                        <img src="{{asset('client/images/customer-img-4.jpg')}}" alt="">
                                    </figure>
                                </div>
                                <!-- Customer Image End -->
                            </div>
                            <!-- Customer Review Images End -->
                        </div>
                        <!-- Satisfied Customer Box End -->
                    </div>
                    <!-- Hero Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- Hero CTA Box Start -->
    <div class="hero-cta-box">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 order-lg-1 order-2">
                    <div class="hero-cta-info">
                        <!-- Hero Cta Item Start -->
                        <div class="hero-cta-item wow fadeInUp">
                            <!-- Hero Cta Item Header Start -->
                            <div class="hero-cta-item-header">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-contact-now.svg')}}" alt="">
                                </div>
                                <div class="hero-cta-item-title">
                                    <h3>Liên hệ với chúng tôi</h3>
                                </div>
                            </div>
                            <!-- Hero Cta Item Header End -->

                            <!-- Hero Cta Item Content Start -->
                            <div class="hero-cta-item-content">
                                <p><a href="mailto:hoadon.aecjsc@gmail.com"><span>E-mail:</span> hoadon.aecjsc@gmail.com</a>
                                </p>
                                <p><a href="mailto:0982443810"><span>Điện thoại:</span> 0982.443.810</a></p>
                            </div>
                            <!-- Hero Cta Item Content End -->
                        </div>
                        <!-- Hero Cta Item End -->

                        <!-- Hero Cta Item Start -->
                        <div class="hero-cta-item wow fadeInUp" data-wow-delay="0.2s">
                            <!-- Hero Cta Item Header Start -->
                            <div class="hero-cta-item-header">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-location.svg')}}" alt="">
                                </div>
                                <div class="hero-cta-item-title">
                                    <h3>Vị trí của chúng tôi</h3>
                                </div>
                            </div>
                            <!-- Hero Cta Item Header End -->

                            <!-- Hero Cta Item Content Start -->
                            <div class="hero-cta-item-content">
                                <p>Đội 5, Xã Kiều Phú, Thành phố Hà Nội, Việt Nam</p>
                            </div>
                            <!-- Hero Cta Item Content End -->
                        </div>
                        <!-- Hero Cta Item End -->
                    </div>
                </div>

                <div class="col-lg-5 order-lg-2 order-1">
                    <!-- Our Expert Box Start -->
                    <div class="our-expert-box">
                        <h2 class="wow fadeInUp" data-wow-delay="0.4s">Hãy liên hệ với thợ sửa chữa chuyên nghiệp của
                            chúng tôi ngay hôm nay!</h2>
                        <a href="{{route('contact')}}" class="btn-default btn-highlighted wow fadeInUp"
                           data-wow-delay="0.4s">đặt
                            ngay bây giờ</a>
                    </div>
                    <!-- Our Expert Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero CTA Box End -->

    <!-- About Us Section Start -->
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- About Images Start -->
                    <div class="about-images">
                        <!-- About Experience Box Start -->
                        <div class="about-experience-box wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{asset('client/images/icon-about-experience.svg')}}" alt="">
                            </div>
                            <div class="about-experience-content">
                                <h3><span class="counter">3</span>+ Số năm kinh nghiệm</h3>
                                <p>Các chuyên gia điện đáng tin cậy với hơn 3 năm kinh nghiệm.</p>
                            </div>
                        </div>
                        <!-- About Experience Box End -->

                        <!-- About Video Image Start -->
                        <div class="about-video-image wow fadeInUp" data-wow-delay="0.2s">
                            <figure class="image-anime">
                                <img src="{{asset('client/images/about-image-1.jpg')}}" alt="">
                            </figure>

                            <!-- Video Play Button Start -->
                            <div class="video-play-button btn-effect">
                                <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video"
                                   data-cursor-text="Play">
                                    <i class="fa-solid fa-play"></i>
                                </a>
                            </div>
                            <!-- Video Play Button End -->
                        </div>
                        <!-- About Video Image End -->

                        <!-- About Image Start -->
                        <div class="about-image">
                            <figure class="image-anime reveal">
                                <img src="{{asset('client/images/about-image-2.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- About Image End -->
                    </div>
                    <!-- About Images End -->
                </div>

                <div class="col-lg-6">
                    <!-- About Us Content Start -->
                    <div class="about-us-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">about us</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Dịch vụ điện trọn gói cho
                                <span>mọi nhu cầu</span>
                            </h2>
                            <P class="wow fadeInUp" data-wow-delay="0.2s">Từ những sửa chữa nhỏ đến các công trình lắp
                                đặt quy mô lớn,

                                các thợ điện giàu kinh nghiệm của chúng tôi cung cấp các giải pháp phù hợp để cung cấp
                                điện cho ngôi nhà của bạn.</P>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Content Body Start -->
                        <div class="about-content-body wow fadeInUp" data-wow-delay="0.4s">
                            <!-- About Service Item Start -->
                            <div class="about-service-item">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-about-service-1.svg')}}" alt="">
                                </div>
                                <div class="about-service-item-content">
                                    <h3>Cung cấp dịch vụ tuyệt vời</h3>
                                    <p>Đội ngũ chuyên gia lành nghề, tận tâm mang đến chất lượng tốt nhất.</p>
                                </div>
                            </div>
                            <!-- About Service Item End -->

                            <!-- About Service Item Start -->
                            <div class="about-service-item">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-about-service-2.svg')}}" alt="">
                                </div>
                                <div class="about-service-item-content">
                                    <h3>Hỗ trợ của chúng tôi 24/7</h3>
                                    <p>Hỗ trợ 24/7 cho mọi nhu cầu sửa chữa khẩn cấp của bạn.</p>
                                </div>
                            </div>
                            <!-- About Service Item End -->
                        </div>
                        <!-- About Content Body End -->

                        <!-- About Content Button Start -->
                        <div class="about-content-btn wow fadeInUp" data-wow-delay="0.6s">
                            <a href="{{route('about')}}" class="btn-default">more about us</a>
                        </div>
                        <!-- About Content Button End -->
                    </div>
                    <!-- About Us Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- Our Services Section Start -->
    <div class="our-services bg-section dark-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">
                            Dịch vụ của chúng tôi</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">
                            Dịch vụ điện chuyên dụng dành cho<span> mọi ngành công nghiệp</span>
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="services-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper">

                                {{-- BẮT ĐẦU VÒNG LẶP --}}
                                @foreach($services as $index => $service)
                                    <div class="swiper-slide">
                                        <div class="service-item">
                                            <div class="service-image">
                                                <a href="{{ route('client.services.show', $service->id) }}"
                                                   data-cursor-text="Xem">
                                                    <figure class="image-anime">
                                                        @if($service->image)
                                                            <img src="{{ asset('storage/' . $service->image) }}"
                                                                 alt="{{ $service->title }}"
                                                                 loading="lazy"
                                                                 style="width: 100%; height: 350px; object-fit: cover;">
                                                        @else
                                                            <img
                                                                src="{{ asset('client/images/service-image-default.jpg') }}"
                                                                alt="Default Image"
                                                                loading="lazy"
                                                                style="width: 100%; height: 350px; object-fit: cover;">
                                                        @endif
                                                    </figure>
                                                </a>
                                            </div>
                                            <div class="service-no">
                                                {{-- Tự động đánh số 01, 02, 03... --}}
                                                <h2>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</h2>
                                            </div>
                                            <div class="service-content">
                                                <h3>
                                                    <a href="{{ route('client.services.show', $service->id) }}">
                                                        {{ $service->title }}
                                                    </a>
                                                </h3>
                                                {{-- Mô tả ngắn gọn --}}
                                                <p class="service-desc-clamp">{{ $service->description }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                                {{-- KẾT THÚC VÒNG LẶP --}}

                            </div>
                            <div class="services-pagination"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-12">
                    <div class="section-footer-text wow fadeInUp" data-wow-delay="0.2s">
                        <p>Giải pháp điện chuyên nghiệp cho mọi nhu cầu.
                            <a href="{{ route('contact') }}">Liên hệ với chúng tôi ngay hôm nay!</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Our Services Section End -->

    <!-- Our Awards Section Start -->
    <div class="our-awards">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">
                            Giải thưởng và chứng nhận</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Các giải thưởng và chứng nhận phản ánh
                            <span>cam kết của chúng tôi</span>
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>

                <div class="col-lg-6">
                    <!-- Section Title Content Start -->
                    <div class="section-title-content wow fadeInUp" data-wow-delay="0.2s">
                        <p>
                            Trong những năm qua, chúng tôi đã giành được nhiều giải thưởng và chứng nhận, khẳng định sự
                            tập trung không ngừng của chúng tôi vào

                            chất lượng và an toàn.</p>
                    </div>
                    <!-- Section Title Content End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Our Awards List Start -->
                    <div class="our-awards-list wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Awards Item Start -->
                        <div class="awards-item">
                            <div class="icon-box">
                                <img src="{{asset('client/images/awards-1.png')}}" alt="">
                            </div>

                            <div class="awards-item-content">
                                <h3>Chứng chỉ thợ điện bậc thầy</h3>
                                <p>Được trao tặng cho các thợ điện trưởng của chúng tôi vì đã thể hiện trình độ chuyên
                                    môn kỹ thuật vượt trội
                                    và
                                    kiến thức chuyên ngành</p>
                            </div>
                        </div>
                        <!-- Awards Item End -->

                        <!-- Awards Item Start -->
                        <div class="awards-item">
                            <div class="icon-box">
                                <img src="{{asset('client/images/awards-2.png')}}" alt="">
                            </div>

                            <div class="awards-item-content">
                                <h3>
                                    Dịch vụ thợ điện dân dụng tốt nhất (2025)</h3>
                                <p>Được bình chọn là sự lựa chọn hàng đầu của các chủ nhà trong việc cung cấp các giải
                                    pháp điện an toàn và đáng tin cậy.

                                    Các giải pháp điện.</p>
                            </div>
                        </div>
                        <!-- Awards Item End -->

                        <!-- Awards Item Start -->
                        <div class="awards-item">
                            <div class="icon-box">
                                <img src="{{asset('client/images/awards-3.png')}}" alt="">
                            </div>

                            <div class="awards-item-content">
                                <h3>
                                    Chứng nhận Xuất sắc trong Ngành do IEC cấp</h3>
                                <p>
                                    Được Hiệp hội các nhà thầu điện quốc tế chứng nhận về việc

                                    tuân thủ các tiêu chuẩn toàn cầu.</p>
                            </div>
                        </div>
                        <!-- Awards Item End -->

                        <!-- Awards Item Start -->
                        <div class="awards-item">
                            <div class="icon-box">
                                <img src="{{asset('client/images/awards-4.png')}}" alt="">
                            </div>

                            <div class="awards-item-content">
                                <h3>
                                    Sự công nhận của nhà cung cấp dịch vụ khẩn cấp</h3>
                                <p>
                                    Được vinh danh vì cung cấp dịch vụ sửa chữa điện khẩn cấp 24/7 nhanh chóng và hiệu
                                    quả.

                                    (Không rõ nghĩa)</p>
                            </div>
                        </div>
                        <!-- Awards Item End -->
                    </div>
                    <!-- Our Awards List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Awards Section End -->

    <!-- Our Features Section Start -->
    <div class="our-features bg-section">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">our features</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Những đặc điểm tạo nên chất lượng của chúng
                            tôi
                            <span>và độ tin cậy</span>
                        </h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <!-- Intro Video Box Start -->
                    <div class="intro-video-box">
                        <div class="intro-bg-image">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video"
                               data-cursor-text="Play">
                                <figure class="image-anime">
                                    <img src="{{asset('client/images/intro-bg-image.jpg')}}" alt="">
                                </figure>
                            </a>
                        </div>
                        <!-- Video Play Button Start -->
                        <div class="video-play-button btn-effect">
                            <a href="https://www.youtube.com/watch?v=Y-x0efG1seA" class="popup-video"
                               data-cursor-text="Play">
                                <i class="fa-solid fa-play"></i>
                            </a>
                        </div>
                        <!-- Video Play Button End -->
                    </div>
                    <!-- Intro Video Box End -->

                    <!-- Our Features List Start -->
                    <div class="our-features-list">
                        <!-- Features Item Start -->
                        <div class="features-item wow fadeInUp">
                            <div class="icon-box">
                                <img src="{{asset('client/images/icon-features-list-1.svg')}}" alt="">
                            </div>
                            <div class="features-item-content">
                                <h3>Dịch vụ khẩn cấp 24/7
                                </h3>
                                <p>
                                    Chúng tôi luôn sẵn sàng hỗ trợ bạn bất cứ lúc nào, ngày hay đêm, để giải quyết các
                                    vấn đề khẩn cấp.</p>
                            </div>
                        </div>
                        <!-- Features Item End -->

                        <!-- Features Item Start -->
                        <div class="features-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="icon-box">
                                <img src="{{asset('client/images/icon-features-list-2.svg')}}" alt="">
                            </div>
                            <div class="features-item-content">
                                <h3>
                                    Công nghệ tiên tiến</h3>
                                <p>
                                    Chúng tôi sử dụng các công cụ và kỹ thuật hiện đại nhất để mang lại hiệu quả cao
                                    nhất.</p>
                            </div>
                        </div>
                        <!-- Features Item End -->

                        <!-- Features Item Start -->
                        <div class="features-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="icon-box">
                                <img src="{{asset('client/images/icon-features-list-3.svg')}}" alt="">
                            </div>
                            <div class="features-item-content">
                                <h3>Phương pháp tiếp cận an toàn đầu tiên</h3>
                                <p>
                                    Sự an toàn của quý khách là ưu tiên hàng đầu của chúng tôi. Chúng tôi tuân thủ các
                                    tiêu chuẩn nghiêm ngặt của ngành.</p>
                            </div>
                        </div>
                        <!-- Features Item End -->

                        <!-- Features Item Start -->
                        <div class="features-item wow fadeInUp" data-wow-delay="0.6s">
                            <div class="icon-box">
                                <img src="{{asset('client/images/icon-features-list-4.svg')}}" alt="">
                            </div>
                            <div class="features-item-content">
                                <h3>
                                    Giải pháp tùy chỉnh</h3>
                                <p>
                                    Chúng tôi cung cấp các dịch vụ điện được thiết kế riêng theo yêu cầu.</p>
                            </div>
                        </div>
                        <!-- Features Item End -->
                    </div>
                    <!-- Our Features List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Features Section End -->

    <!-- Our Facts Section Start -->
    <div class="our-facts bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <!-- Our Facts Box Start -->
                    <div class="our-facts-box">
                        <!-- Our Facts Content Start -->
                        <div class="our-facts-content">
                            <!-- Section Title Start -->
                            <div class="section-title">
                                <h3 class="wow fadeInUp">get a estimate</h3>
                                <h2 class="text-anime-style-2" data-cursor="-opaque">
                                    Báo giá nhanh chóng, không rắc rối <span>bấm đi</span>
                                </h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">Mục tiêu của chúng tôi là trở thành người
                                    dẫn đầu trong việc cung cấp
                                    các dịch vụ điện thân thiện với môi trường. Chúng tôi tập trung vào các giải pháp
                                    tiết kiệm năng lượng.</p>
                            </div>
                            <!-- Section Title End -->

                            <!-- Our Facts List Start -->
                            <div class="our-facts-list wow fadeInUp" data-wow-delay="0.4s">
                                <ul>
                                    <li>Nguyên liệu theo mùa và có nguồn gốc địa phương
                                    </li>
                                    <li>Các lựa chọn phù hợp cho người ăn chay và chế độ ăn kiêng.
                                    </li>
                                    <li>Sự kết hợp tinh tế & Hương vị độc đáo</li>
                                </ul>
                            </div>
                            <!-- Our Facts List End -->
                        </div>
                        <!-- Our Facts Content End -->

                        <!-- Our Facts Image Start -->
                        <div class="our-facts-image">
                            <figure>
                                <img src="{{asset('client/images/facts-image.png')}}" alt="">
                            </figure>

                            <!-- Contact Nwo Circle Start -->
                            <div class="contact-now-circle">
                                <a href="{{route('contact')}}"><img
                                        src="{{asset('client/images/contact-now-circle.png')}}"
                                        alt=""></a>
                            </div>
                            <!-- Contact Nwo Circle End -->
                        </div>
                        <!-- Our Facts Image End -->
                    </div>
                    <!-- Our Facts Box End -->
                </div>

                <div class="col-lg-12">
                    <!-- Facts Counter Box Start -->
                    <div class="facts-counter-box">
                        <!-- Facts Counter Item Start -->
                        <div class="facts-counter-item">
                            <img src="{{asset('client/images/icon-facts-counter-1.svg')}}" alt="">
                            <h2><span class="counter">500</span>+</h2>
                            <p>Dự án đã hoàn thành</p>
                        </div>
                        <!-- Facts Counter Item End -->

                        <!-- Facts Counter Item Start -->
                        <div class="facts-counter-item">
                            <img src="{{asset('client/images/icon-facts-counter-2.svg')}}" alt="">
                            <h2><span class="counter">1000</span>+</h2>
                            <p>
                                Sửa chữa khẩn cấp</p>
                        </div>
                        <!-- Facts Counter Item End -->

                        <!-- Facts Counter Item Start -->
                        <div class="facts-counter-item">
                            <img src="{{asset('client/images/icon-facts-counter-3.svg')}}" alt="">
                            <h2><span class="counter">3500</span>+</h2>
                            <p>Khách hàng vui vẻ</p>
                        </div>
                        <!-- Facts Counter Item End -->

                        <!-- Facts Counter Item Start -->
                        <div class="facts-counter-item">
                            <img src="{{asset('client/images/icon-facts-counter-4.svg')}}" alt="">
                            <h2><span class="counter">100</span>+</h2>
                            <p>
                                Chuyên gia lành nghề</p>
                        </div>
                        <!-- Facts Counter Item End -->
                    </div>
                    <!-- Facts Counter Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Facts Section End -->
    <!-- Our Goals Section Start -->
    <div class="our-goals">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="our-goals-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">our goals</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">
                                Mục tiêu của chúng tôi là cung cấp dịch vụ hàng đầu.
                                <span>giải pháp điện</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Mục tiêu của chúng tôi là trở thành đơn vị dẫn
                                đầu trong việc cung cấp
                                các dịch vụ điện thân thiện với môi trường. Chúng tôi tập trung vào các giải pháp tiết
                                kiệm năng lượng

                                và
                                các hoạt động bền vững để không chỉ đáp ứng mà còn vượt qua các tiêu chuẩn ngành.</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Goals Content Body Start -->
                        <div class="goals-content-body wow fadeInUp" data-wow-delay="0.4s">
                            <!-- Goals Item Start -->
                            <div class="goals-item">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-goals-item-1.svg')}}" alt="">
                                </div>
                                <div class="goals-item-content">
                                    <h3>Cam kết đổi mới</h3>
                                    <p>
                                        Chúng tôi luôn nỗ lực đổi mới và tích hợp liên tục.</p>
                                </div>
                            </div>
                            <!-- Goals Item End -->

                            <!-- Goals Item Start -->
                            <div class="goals-item">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-goals-item-2.svg')}}" alt="">
                                </div>
                                <div class="goals-item-content">
                                    <h3>Tập trung vào khách hàng</h3>
                                    <p>Chúng tôi hướng đến việc xây dựng mối quan hệ lâu dài bằng cách cung cấp.</p>
                                </div>
                            </div>
                            <!-- Goals Item End -->
                        </div>
                        <!-- Goals Content Body End -->

                        <!-- Goals Content Footer Start -->
                        <div class="goals-content-footer wow fadeInUp" data-wow-delay="0.6s">
                            <!-- Goals Content Button Start -->
                            <div class="goals-content-btn">
                                <a href="{{route('about')}}" class="btn-default">Tìm hiểu thêm</a>
                            </div>
                            <!-- Goals Content Button End -->

                            <!-- Contact Now Box Start -->
                            <div class="contact-now-box">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-phone-accent.svg')}}" alt="">
                                </div>
                                <div class="contact-now-box-content">
                                    <span>Gọi cho chúng tôi 24/7</span>
                                    <p><a href="tel:0982443810">0982.443.810</a></p>
                                </div>
                            </div>
                            <!-- Contact Now Box End -->
                        </div>
                        <!-- Goals Content Footer End -->
                    </div>
                </div>

                <div class="col-lg-6">
                    <!-- Our Goals Images Start -->
                    <div class="our-goals-images">
                        <!-- Goals Image Box Start -->
                        <div class="goals-image-box">
                            <!-- Goals Img Start -->
                            <div class="goals-img-1">
                                <figure class="image-anime reveal">
                                    <img src="{{asset('client/images/our-goals-img-1.jpg')}}" alt="">
                                </figure>
                            </div>
                            <!-- Goals Img End -->

                            <!-- Goals Img Start -->
                            <div class="goals-img-2">
                                <figure class="image-anime reveal">
                                    <img src="{{asset('client/images/our-goals-img-2.jpg')}}" alt="">
                                </figure>
                            </div>
                            <!-- Goals Img End -->
                        </div>
                        <!-- Goals Image Box End -->

                        <!-- Goals Image Box Start -->
                        <div class="goals-image-box">
                            <!-- Goals Img Start -->
                            <div class="goals-img-3">
                                <figure class="image-anime reveal">
                                    <img src="{{asset('client/images/our-goals-img-3.jpg')}}" alt="">
                                </figure>
                            </div>
                            <!-- Goals Img End -->

                            <!-- Goals Img Start -->
                            <div class="goals-img-4">
                                <figure class="image-anime reveal">
                                    <img src="{{asset('client/images/our-goals-img-4.jpg')}}" alt="">
                                </figure>
                            </div>
                            <!-- Goals Img End -->
                        </div>
                        <!-- Goals Image Box End -->

                        <!-- Contact Nwo Circle Start -->
                        <div class="contact-now-circle">
                            <a href="{{route('contact')}}"><img src="{{asset('client/images/contact-now-circle.png')}}"
                                                                alt=""></a>
                        </div>
                        <!-- Contact Nwo Circle End -->
                    </div>
                    <!-- Our Goals Images End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Goals Section End -->
    <div class="container">
    </div>

@endsection
