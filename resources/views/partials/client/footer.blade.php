<!-- Footer Main Start -->
<footer class="main-footer bg-section dark-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-12">
                <!-- About Footer start -->
                <div class="about-footer">
                    <!-- Footer Logo Start -->
                    <div class="footer-logo">
                        <img style="width: 35%" src="{{asset('client/images/favicon.png')}}" alt="">
                    </div>
                    <!-- Footer Logo End -->

                    <!-- Footer Contact Box Start -->
                    <div class="about-footer-content">
                        <p>
                            Thợ điện có giấy phép hành nghề, cung cấp dịch vụ xuất sắc và sự an tâm tuyệt đối. Liên hệ
                            với chúng tôi
                            bất cứ lúc nào!</p>
                    </div>
                    <!-- Footer Contact Box End -->
                </div>
                <!-- About Footer End -->
            </div>

            <div class="col-lg-3 col-md-5">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>
                        liên kết nhanh</h3>
                    <ul>
                        <li><a href="{{route('home')}}">Trang chủ
                            </a></li>
                        <li><a href="{{route('about')}}">
                                Về chúng tôi</a></li>
                        <li><a href="{{route('client.services.index')}}">dịch vụ</a></li>
                        <li><a href="{{route('client.projects.index')}}">Dự án mới nhất</a></li>
                        <li><a href="{{route('contact')}}">Liên hệ</a></li>
                    </ul>
                </div>
                <!-- Footer Links End -->
            </div>

            <div class="col-lg-3 col-md-7">
                <!-- Footer Links Start -->
                <div class="footer-links">
                    <h3>Liên hệ</h3>
                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <img src="{{asset('client/images/icon-location-accent.svg')}}" alt="">
                        </div>
                        <div class="footer-contact-content">
                            <p>3891 Ranchview Dr. richardson, california 17</p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->

                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <img src="{{asset('client/images/icon-mail-accent.svg')}}" alt="">
                        </div>
                        <div class="footer-contact-content">
                            <p><a href="mailto:hoadon.aecjsc@gmail.com">hoadon.aecjsc@gmail.com</a></p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->

                    <!-- Footer Contact Item Start -->
                    <div class="footer-contact-item">
                        <div class="icon-box">
                            <img src="{{asset('client/images/icon-phone-accent.svg')}}" alt="">
                        </div>
                        <div class="footer-contact-content">
                            <p><a href="tel:0982443810">0982.443.810</a></p>
                        </div>
                    </div>
                    <!-- Footer Contact Item End -->
                </div>
                <!-- Footer Links End -->
            </div>

            <div class="col-lg-3 col-md-12">
                <!-- Footer Newsletter Form Start -->
                <div class="footer-links footer-newsletter-form">
                    <h3>
                        Hãy liên lạc</h3>
                    <p>Đăng ký để nhận thông báo, các bài blog mới nhất, những suy nghĩ và hiểu biết của chúng tôi.</p>
                    @if(session('success'))
                        <div class="alert alert-success" style="padding: 10px; font-size: 14px; margin-bottom: 10px;">
                            <i class="fa-solid fa-check-circle"></i> {{ session('success') }}
                        </div>
                    @endif

                    @error('email')
                    <div class="alert alert-danger"
                         style="padding: 10px; font-size: 14px; margin-bottom: 10px; color: red;">
                        {{ $message }}
                    </div>
                    @enderror
                    <form action="{{ route('client.subscribe') }}" method="POST" id="newslettersForm">
                        @csrf {{-- QUAN TRỌNG: Bảo mật form --}}

                        <div class="form-group">
                            <input type="email" name="email" class="form-control" placeholder="Nhập email của bạn..."
                                   required>

                            <button type="submit" class="btn-default">Gửi</button>
                        </div>
                    </form>
                </div>
                <!-- Footer Newsletter Form End -->
            </div>

            <div class="col-lg-12">
                <!-- Footer Copyright Section Start -->
                <div class="footer-copyright">
                    <!-- Footer Copyright Text Start -->
                    <div class="footer-copyright-text">
                        <p>Bản quyền © 2025. Mọi quyền được bảo lưu</p>
                    </div>
                    <!-- Footer Copyright Text End -->

                    <!-- Footer Social Link Start -->
                    <div class="footer-social-links">
                        <ul>
                            <li><a href="#"><i class="fa-brands fa-dribbble"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                        </ul>
                    </div>
                    <!-- Footer Social Link End -->
                </div>
                <!-- Footer Copyright Section End -->
            </div>
        </div>
    </div>
</footer>
<!-- Footer Main End -->
