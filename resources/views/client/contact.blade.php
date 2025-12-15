@extends('layouts.client')

@section('content')
    <div class="page-header bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Liên hệ</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item "><a href="{{route('home')}}">Trang Chủ</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Liên hệ với chúng tôi</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-contact-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="contact-us-content">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">liên hệ với chúng tôi</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Liên hệ với chúng tôi &
                                <span>Hãy cùng hợp tác!</span></h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">
                                Từ những sửa chữa nhỏ đến các công trình lắp đặt quy mô lớn,

                                các thợ điện giàu kinh nghiệm của chúng tôi cung cấp các giải pháp phù hợp để cung cấp
                                điện cho ngôi nhà của bạn.</p>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success wow fadeInUp" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <div class="contact-form">
                            <form id="laravelContactForm" action="{{ route('client.contact.store') }}" method="POST"
                                  class="wow fadeInUp" data-wow-delay="0.4s">
                                @csrf

                                <div class="row">
                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="first_name" class="form-control" id="first_name"
                                               placeholder="Tên" value="{{ old('first_name') }}" required>
                                        @error('first_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="last_name" class="form-control" id="last_name"
                                               placeholder="Họ" value="{{ old('last_name') }}" required>
                                        @error('last_name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="text" name="phone" class="form-control" id="phone"
                                               placeholder="Số điện thoại" value="{{ old('phone') }}" required>
                                        @error('phone')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-6 mb-4">
                                        <input type="email" name="email" class="form-control" id="email"
                                               placeholder="E-mail" value="{{ old('email') }}" required>
                                        @error('email')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-12 mb-5">
                                        <textarea name="message" class="form-control" id="message" rows="4"
                                                  placeholder="Viết tin nhắn...">{{ old('message') }}</textarea>
                                        @error('message')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-12">
                                        <button type="submit" class="btn-default"><span>gửi tin nhắn</span></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="google-map-iframe">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.0968141837763!2d105.78009381476326!3d21.028811885998335!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ab86cece9ac1%3A0xa9bc04e04602dd31!2sHanoi%2C%20Vietnam!5e0!3m2!1sen!2s!4v1623223232323!5m2!1sen!2s"
                            style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>

                    <div class="contact-info-box">
                        <div class="contact-info-item location-item wow fadeInUp">
                            <div class="contact-info-header">
                                <div class="icon-box">
                                    <img src="{{ asset('client/images/icon-location.svg') }}" alt="location">
                                </div>
                                <div class="contact-info-title">
                                    <h3>vị trí
                                    </h3>
                                </div>
                            </div>
                            <div class="contact-info-content">
                                <p>Đội 5, Xã Kiều Phú, Thành phố Hà Nội, Việt Nam</p>
                            </div>
                        </div>

                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.2s">
                            <div class="contact-info-header">
                                <div class="icon-box">
                                    <img src="{{ asset('client/images/icon-mail-primary.svg') }}" alt="email">
                                </div>
                                <div class="contact-info-title">
                                    <h3>email</h3>
                                </div>
                            </div>
                            <div class="contact-info-content">
                                <p><a href="mailto:hoadon.aecjsc@gmail.com">hoadon.aecjsc@gmail.com</a></p>
                            </div>
                        </div>

                        <div class="contact-info-item wow fadeInUp" data-wow-delay="0.4s">
                            <div class="contact-info-header">
                                <div class="icon-box">
                                    <img src="{{ asset('client/images/icon-phone-primary.svg') }}" alt="phone">
                                </div>
                                <div class="contact-info-title">
                                    <h3>điện thoại
                                    </h3>
                                </div>
                            </div>
                            <div class="contact-info-content">
                                <p><a href="tel:+01456785889">+84 987 654 321</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
