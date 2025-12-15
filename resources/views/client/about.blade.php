@extends('layouts.client')
@section('content')
    <div class="page-header bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Về Chúng Tôi</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item "><a href="{{route('home')}}">Trang Chủ</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Về chúng tôi</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section Start -->
    <div class="about-us page-about-us">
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
                                <h3><span class="counter">3</span>+
                                    Số năm kinh nghiệm</h3>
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
                            <h3 class="wow fadeInUp">về chúng tôi</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Dịch vụ điện trọn gói cho <span>mọi nhu cầu</span>
                            </h2>
                            <P class="wow fadeInUp" data-wow-delay="0.2s">Từ những sửa chữa nhỏ đến các công trình lắp
                                đặt quy mô lớn,

                                các thợ điện giàu kinh nghiệm của chúng tôi cung cấp các giải pháp phù hợp để cung cấp
                                điện cho ngôi nhà của bạn.
                            </P>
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
                                    <h3>
                                        Hỗ trợ của chúng tôi 24/7</h3>
                                    <p>Hỗ trợ 24/7 cho mọi nhu cầu sửa chữa khẩn cấp của bạn.</p>
                                </div>
                            </div>
                            <!-- About Service Item End -->
                        </div>
                        <!-- About Content Body End -->

                        <!-- About Content Button Start -->
                        <div class="about-content-btn wow fadeInUp" data-wow-delay="0.6s">
                            <a href="{{route('contact')}}" class="btn-default">về chúng tôi</a>
                        </div>
                        <!-- About Content Button End -->
                    </div>
                    <!-- About Us Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- About Us Section End -->

    <!-- Our Approach Section Start -->
    <div class="our-approach bg-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="our-approach-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">cách tiếp cận của chúng tôi</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Cung cấp năng lượng cho cộng đồng với
                                <span>giải pháp an toàn và đáng tin cậy</span>
                            </h2>
                        </div>
                        <!-- Section Title End -->

                        <!-- Mission Vision Box List Start -->
                        <div class="mission-vision-box-list">
                            <!-- Mission Vision Box Start -->
                            <div class="mission-vision-box wow fadeInUp" data-wow-delay="0.2s">
                                <div class="mission-vision-header">
                                    <div class="icon-box">
                                        <img src="{{asset('client/images/icon-our-mission.svg')}}" alt="">
                                    </div>
                                    <div class="mission-vision-title">
                                        <h3>Sứ mệnh của chúng tôi</h3>
                                    </div>
                                </div>
                                <div class="mission-vision-body">
                                    <p>Sứ mệnh của chúng tôi là cung cấp dịch vụ đáng tin cậy và chất lượng cao, đảm bảo
                                        hiệu quả và sự xuất sắc trong mọi dự án mà chúng tôi thực hiện.</p>
                                </div>
                            </div>
                            <!-- Mission Vision Box End -->

                            <!-- Mission Vision Box Start -->
                            <div class="mission-vision-box wow fadeInUp" data-wow-delay="0.4s">
                                <div class="mission-vision-header">
                                    <div class="icon-box">
                                        <img src="{{asset('client/images/icon-our-vision.svg')}}" alt="">
                                    </div>
                                    <div class="mission-vision-title">
                                        <h3>
                                            Tầm nhìn của chúng tôi</h3>
                                    </div>
                                </div>
                                <div class="mission-vision-body">
                                    <p>Tầm nhìn của chúng tôi là cung cấp các dịch vụ đáng tin cậy và chất lượng cao,
                                        đảm bảo hiệu quả và sự xuất sắc trong mọi dự án mà chúng tôi thực hiện.</p>
                                </div>
                            </div>
                            <!-- Mission Vision Box End -->
                        </div>
                        <!-- Mission Vision Box List End -->
                    </div>
                </div>

                <div class="col-lg-6">
                    <!-- Our Approach Images Start  -->
                    <div class="our-approach-images">
                        <!-- Approach Image 1 Start  -->
                        <div class="approach-img-1">
                            <figure class="image-anime reveal">
                                <img src="{{asset('client/images/approach-image-1.jpg')}}" alt="">
                            </figure>
                        </div>
                        <!-- Approach Image 1 End  -->

                        <!-- Approach Image 2 Start  -->
                        <div class="approach-img-2">
                            <figure class="image-anime">
                                <img src="{{asset('client/images/approach-image-2.jpg')}}" alt="">
                            </figure>

                            <div class="contact-now-circle">
                                <a href="{{route('contact')}}"><img
                                        src="{{asset('client/images/contact-now-circle.png')}}"
                                        alt=""></a>
                            </div>
                        </div>
                        <!-- Approach Image 2 End  -->
                    </div>
                    <!-- Our Approach Images End  -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Approch Section End -->

    <!-- Trusted Expert Section Start -->
    <div class="trusted-expert">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Trusted Expert Content Images Start -->
                    <div class="trusted-expert-images">
                        <div class="trusted-expert-image">
                            <figure class="image-anime reveal">
                                <img src="{{asset('client/images/trusted-expert-image.jpg')}}" alt="">
                            </figure>
                        </div>

                        <!-- Exprience Box Start -->
                        <div class="exprience-box">
                            <h3>Từ kinh nghiệm của chúng tôi năm 2022</h3>
                            <p>Từ</p>
                        </div>
                        <!-- Exprience Box End -->

                        <!-- Project Complete List Start -->
                        <div class="project-complete-list">
                            <!-- Project Complete Item Start -->
                            <div class="project-complete-item">
                                <img src="{{asset('client/images/icon-project-complete-1.svg')}}" alt="">
                                <h2><span class="counter">500</span>+</h2>
                                <p>dự án đã hoàn thành</p>
                            </div>
                            <!-- Project Complete Item End -->

                            <!-- Project Complete Item Start -->
                            <div class="project-complete-item">
                                <img src="{{asset('client/images/icon-project-complete-2.svg')}}" alt="">
                                <h2><span class="counter">1000</span>+</h2>
                                <p>dự án đã hoàn thành</p>
                            </div>
                            <!-- Project Complete Item End -->
                        </div>
                        <!-- Project Complete List End -->
                    </div>
                    <!-- Trusted Expert Content Images End -->
                </div>

                <div class="col-lg-6">
                    <!-- Trusted Expert Content Start -->
                    <div class="trusted-expert-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Chúng tôi là ai</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Các chuyên gia đáng tin cậy trong lĩnh
                                vực điện <span>dịch vụ</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Từ những sửa chữa nhỏ đến các công trình lắp
                                đặt quy mô lớn,

                                các thợ điện giàu kinh nghiệm của chúng tôi cung cấp các giải pháp phù hợp để cung cấp
                                điện cho ngôi nhà của bạn.
                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Trusted Expert List Start -->
                        <div class="trusted-expert-list wow fadeInUp" data-wow-delay="0.4s">
                            <ul>
                                <li>Cam kết cung cấp các giải pháp điện an toàn và hiệu quả.</li>
                                <li>Được hỗ trợ bởi nhiều năm kinh nghiệm và sự xuất sắc trong nghề.</li>
                                <li>Tập trung vào đổi mới và sự hài lòng của khách hàng ở mọi bước.</li>
                            </ul>
                        </div>
                        <!-- Trusted Expert List End -->

                        <!-- Trusted Expert Body Start -->
                        <div class="trusted-expert-body wow fadeInUp" data-wow-delay="0.6s">
                            <!-- Trusted Expert Body Item Start -->
                            <div class="trusted-expert-item">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-trusted-expert-body-1.svg')}}" alt="">
                                </div>
                                <div class="trusted-expert-title">
                                    <h3>
                                        Chúng tôi hiểu rằng mỗi dự án đều như vậy.</h3>
                                </div>
                            </div>
                            <!-- Trusted Expert Body Item End -->

                            <!-- Trusted Expert Body Item Start -->
                            <div class="trusted-expert-item">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-trusted-expert-body-2.svg')}}" alt="">
                                </div>
                                <div class="trusted-expert-title">
                                    <h3>
                                        cung cấp đóng góp xuất sắc.</h3>
                                </div>
                            </div>
                            <!-- Trusted Expert Body Item End -->
                        </div>
                        <!-- Trusted Expert Body End -->

                        <!-- Trusted Expert Footer Start -->
                        <div class="trusted-expert-footer wow fadeInUp" data-wow-delay="0.8s">
                            <!-- Goals Content Button Start -->
                            <div class="trusted-expert-btn">
                                <a href="{{route('client.projects.index')}}" class="btn-default">Tìm hiểu thêm</a>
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
                        <!-- Trusted Expert Footer End -->
                    </div>
                    <!-- Trusted Expert Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Trusted Expert Section End -->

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
                                <h3 class="wow fadeInUp">nhận được ước tính</h3>
                                <h2 class="text-anime-style-2" data-cursor="-opaque">Báo giá nhanh chóng, không rắc rối
                                    <span>bấm đi</span>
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
                                    <li>
                                        Nguyên liệu theo mùa và có nguồn gốc địa phương
                                    </li>
                                    <li>Các lựa chọn phù hợp cho người ăn chay và chế độ ăn kiêng.</li>
                                    <li>
                                        Sự kết hợp tinh tế & Hương vị độc đáo
                                    </li>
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
                            <p>Projects Completed</p>
                        </div>
                        <!-- Facts Counter Item End -->

                        <!-- Facts Counter Item Start -->
                        <div class="facts-counter-item">
                            <img src="{{asset('client/images/icon-facts-counter-2.svg')}}" alt="">
                            <h2><span class="counter">1000</span>+</h2>
                            <p>Emergency Repairs</p>
                        </div>
                        <!-- Facts Counter Item End -->

                        <!-- Facts Counter Item Start -->
                        <div class="facts-counter-item">
                            <img src="{{asset('client/images/icon-facts-counter-3.svg')}}" alt="">
                            <h2><span class="counter">3500</span>+</h2>
                            <p>Happy Clients</p>
                        </div>
                        <!-- Facts Counter Item End -->

                        <!-- Facts Counter Item Start -->
                        <div class="facts-counter-item">
                            <img src="{{asset('client/images/icon-facts-counter-4.svg')}}" alt="">
                            <h2><span class="counter">100</span>+</h2>
                            <p>Skilled Professionals</p>
                        </div>
                        <!-- Facts Counter Item End -->
                    </div>
                    <!-- Facts Counter Box End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Facts Section End -->

    <!-- Why Choose Us Section Start -->
    <div class="why-choose-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <!-- Why Choose Image Start -->
                    <div class="why-choose-image">
                        <figure class="image-anime reveal">
                            <img src="{{asset('client/images/why-choose-image.jpg')}}" alt="">
                        </figure>
                    </div>
                    <!-- Why Choose Image End -->
                </div>

                <div class="col-lg-6">
                    <!-- Why Choose Content Start -->
                    <div class="why-choose-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">tại sao chọn chúng tôi</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Thúc đẩy tiến bộ thông qua <span>sự xuất sắc</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Trong những năm qua, chúng tôi đã đạt được
                                những cột mốc đáng kể trong ngành dịch vụ điện. Từ việc hoàn thành các dự án phức tạp
                                đến việc
                                kiếm được</p>
                        </div>
                        <!-- Section Title End -->

                        <!-- Why Choose Body Start -->
                        <div class="why-choose-body wow fadeInUp" data-wow-delay="0.4s">
                            <ul>
                                <li>Cam kết cung cấp các giải pháp điện an toàn và hiệu quả.</li>
                                <li>Được hỗ trợ bởi nhiều năm kinh nghiệm và sự xuất sắc trong nghề.</li>
                            </ul>
                        </div>
                        <!-- Why Choose Body End -->

                        <!-- Why Choose Button Start -->
                        <div class="why-choose-button wow fadeInUp" data-wow-delay="0.6s">
                            <a href="projects.html" class="btn-default">
                                Xem các cột mốc quan trọng của chúng tôi</a>
                        </div>
                        <!-- Why Choose Button End -->
                    </div>
                    <!-- Why Choose Content End -->
                </div>

                <div class="col-lg-12">
                    <!-- Why Choose List Start -->
                    <div class="why-choose-list wow fadeInUp" data-wow-delay="0.8s">
                        <!-- Why Choose Item Start -->
                        <div class="why-choose-item">
                            <div class="icon-box">
                                <img src="images/icon-why-choose-list-1.svg" alt="">
                            </div>
                            <div class="why-choose-item-content">
                                <h3>Cung cấp các giải pháp đáng tin cậy</h3>
                                <p>Đội ngũ chuyên gia đảm bảo độ chính xác và an toàn trong mọi dự án.
                                </p>
                            </div>
                        </div>
                        <!-- Why Choose Item End -->

                        <!-- Why Choose Item Start -->
                        <div class="why-choose-item active">
                            <div class="icon-box">
                                <img src="{{asset('client/images/icon-why-choose-list-2.svg')}}" alt="">
                            </div>
                            <div class="why-choose-item-content">
                                <h3>Cam kết xuất sắc
                                </h3>
                                <p>Đội ngũ chuyên gia đảm bảo độ chính xác và an toàn trong mọi dự án.</p>
                            </div>
                        </div>
                        <!-- Why Choose Item End -->

                        <!-- Why Choose Item Start -->
                        <div class="why-choose-item">
                            <div class="icon-box">
                                <img src="{{asset('client/images/icon-why-choose-list-3.svg')}}" alt="">
                            </div>
                            <div class="why-choose-item-content">
                                <h3>Đối tác đáng tin cậy của bạn</h3>
                                <p>Đội ngũ chuyên gia đảm bảo độ chính xác và an toàn trong mọi dự án.
                                </p>
                            </div>
                        </div>
                        <!-- Why Choose Item End -->
                    </div>
                    <!-- Why Choose List End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Why Choose Us Section End -->

    <!-- CTA Box Section Start -->
    <div class="cta-box bg-section dark-section parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-7">
                    <!-- CTA Box Content Start -->
                    <div class="cta-box-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">nhận được ước tính</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Chúng tôi ở đây để trả lời câu hỏi của
                                bạn <span>câu hỏi và trợ giúp</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Dù bạn đang lên kế hoạch cho một dự án mới hay
                                cần hỗ trợ khẩn cấp, chúng tôi luôn sẵn sàng cung cấp sự trợ giúp nhanh chóng và đáng
                                tin cậy.
                            </p>
                        </div>
                        <!-- Section Title End -->

                        <!-- CTA Box Body Start -->
                        <div class="cta-box-body wow fadeInUp" data-wow-delay="0.4s">
                            <!-- CTA Box Button Start -->
                            <div class="cta-box-btn">
                                <a href="{{route('contact')}}" class="btn-default">liên hệ với chúng tôi</a>
                            </div>
                            <!-- CTA Box Button End -->
                            <span>or</span>
                            <!-- Contact Now Box Start -->
                            <div class="contact-now-box">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-phone.svg')}}" alt="">
                                </div>
                                <div class="contact-now-box-content">
                                    <span>Gọi cho chúng tôi bất cứ lúc nào</span>
                                    <p><a href="tel:0982443810">0982.443.810</a></p>
                                </div>
                            </div>
                            <!-- Contact Now Box End -->
                        </div>
                        <!-- CTA Box Body End -->
                    </div>
                    <!-- CTA Box Content End -->
                </div>

                <div class="col-lg-6 col-md-5">
                    <!-- CTA Box Image Start -->
                    <div class="cta-box-image">
                        <img src="{{asset('client/images/cta-box-img.png')}}" alt="">
                    </div>
                    <!-- CTA Box Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- CTA Box Section End -->

    <!-- Our Team Section Start -->
    <div class="our-team">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title section-title-center">
                        <h3 class="wow fadeInUp">Tham gia nhóm của chúng tôi</h3>
                        <h2 class="wow fadeInUp" data-wow-delay="0.2s" data-cursor="-opaque">Hãy cùng chúng tôi chung
                            tay xây dựng một môi trường an toàn hơn
                            và <span>tương lai tươi sáng hơn</span></h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp">
                        <!-- Team Image Start -->
                        <div class="team-image">
                            <figure class="image-anime">
                                <img src="{{asset('client/images/team-1.jpg')}}" alt="">
                            </figure>
                            <!-- Team Social Icon Start -->
                            <div class="team-social-icon">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social Icon End -->
                        </div>
                        <!-- Team Image End -->

                        <!-- Team Content Start -->
                        <div class="team-content">
                            <h3>NGUYỄN VĂN DŨNG</h3>
                            <p>Chức vụ: Giám đốc</p>
                        </div>
                        <!-- Team Content End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.2s">
                        <!-- Team Image Start -->
                        <div class="team-image">

                            <figure class="image-anime">
                                <img src="{{asset('client/images/team-2.jpg')}}" alt="">
                            </figure>


                            <!-- Team Social Icon Start -->
                            <div class="team-social-icon">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social Icon End -->
                        </div>
                        <!-- Team Image End -->

                        <!-- Team Content Start -->
                        <div class="team-content">
                            <h3>PHẠM THỊ HUẾ</h3>
                            <p>Chức vụ: Chủ tịch</p>
                        </div>
                        <!-- Team Content End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.4s">
                        <!-- Team Image Start -->
                        <div class="team-image">
                            <figure class="image-anime">
                                <img src="{{asset('client/images/team-3.jpg')}}" alt="">
                            </figure>
                            <!-- Team Social Icon Start -->
                            <div class="team-social-icon">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social Icon End -->
                        </div>
                        <!-- Team Image End -->

                        <!-- Team Content Start -->
                        <div class="team-content">
                            <h3>isabella moore</h3>
                            <p>isabella moore</p>
                        </div>
                        <!-- Team Content End -->
                    </div>
                    <!-- Team Item End -->
                </div>

                <div class="col-lg-3 col-md-6">
                    <!-- Team Item Start -->
                    <div class="team-item wow fadeInUp" data-wow-delay="0.6s">
                        <!-- Team Image Start -->
                        <div class="team-image">
                            <figure class="image-anime">
                                <img src="{{asset('client/images/team-4.jpg')}}" alt="">
                            </figure>
                            <!-- Team Social Icon Start -->
                            <div class="team-social-icon">
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                </ul>
                            </div>
                            <!-- Team Social Icon End -->
                        </div>
                        <!-- Team Image End -->

                        <!-- Team Content Start -->
                        <div class="team-content">
                            <h3>isabella moore</h3>
                            <p>security awareness</p>
                        </div>
                        <!-- Team Content End -->
                    </div>
                    <!-- Team Item End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Team Section Start -->

@endsection
