@extends('layouts.client')

@section('content')

    <div class="page-header bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $service->title }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">home</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('client.services.index') }}">services</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">{{ $service->title }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-service-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="page-single-sidebar">
                        <div class="service-category-list wow fadeInUp">
                            <h3>Các dịch vụ chúng tôi</h3>
                            <ul>
                                @foreach($otherServices as $other)
                                    <li>
                                        <a href="{{ route('client.services.show', $other->id) }}"
                                           class="{{ $other->id === $service->id ? 'active' : '' }}">
                                            {{ $other->title }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
                            <div class="sidebar-cta-content">
                                <h3>Bạn cần trợ giúp về các vấn đề điện?</h3>
                                <p>Hãy liên hệ với chúng tôi để được tư vấn giải pháp chuyên nghiệp và an toàn.</p>
                            </div>
                            <div class="sidebar-cta-contact">
                                <div class="icon-box">
                                    <img src="{{ asset('client/images/icon-phone-primary.svg') }}" alt="">
                                </div>
                                <div class="sidebar-contact-content">
                                    <h3>Hãy gọi cho chúng tôi ngay bây giờ</h3>
                                    <p><a href="tel:+84987654321">+84 987 654 321</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="service-single-content">

                        <div class="page-single-slider">
                            <div class="swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <figure class="image-anime" data-cursor-text="Drag">
                                            @if($service->image)
                                                <img src="{{ asset('storage/' . $service->image) }}"
                                                     alt="{{ $service->title }}">
                                            @else
                                                <img src="{{ asset('client/images/service-image-default.jpg') }}"
                                                     alt="Default Image">
                                            @endif
                                        </figure>
                                    </div>
                                </div>
                                <div class="page-single-pagination"></div>
                            </div>
                        </div>

                        <div class="service-entry">
                            <div class="mb-4 font-weight-bold text-lg wow fadeInUp">
                                <p><strong>{{ $service->description }}</strong></p>
                            </div>

                            <div class="content-body wow fadeInUp" data-wow-delay="0.2s">
                                {!! $service->content !!}
                            </div>

                            <div class="service-working-box mt-5">
                                <h2 class="text-anime-style-2">Đang làm việc
                                    <span>chiến lược</span></h2>
                                <p class="wow fadeInUp" data-wow-delay="0.2s">
                                    Chúng tôi ưu tiên sự an toàn và hiệu quả trong mọi dự án. Phương pháp tiếp cận chiến
                                    lược của chúng tôi đảm bảo rằng
                                    tất cả các công việc lắp đặt và sửa chữa điện đều đáp ứng các tiêu chuẩn cao nhất
                                    của ngành.
                                </p>

                                <div class="working-box-list wow fadeInUp" data-wow-delay="0.4s">
                                    <div class="working-box-item">
                                        <div class="icon-box">
                                            <img src="{{ asset('client/images/icon-working-box-1.svg') }}" alt="">
                                        </div>
                                        <div class="working-box-content">
                                            <h3>
                                                Cam kết đổi mới</h3>
                                            <p>Ứng dụng công nghệ tiên tiến nhất cho các giải pháp bền vững.</p>
                                        </div>
                                    </div>
                                    <div class="working-box-item">
                                        <div class="icon-box">
                                            <img src="{{ asset('client/images/icon-working-box-2.svg') }}" alt="">
                                        </div>
                                        <div class="working-box-content">
                                            <h3>Lấy khách hàng làm trung tâm</h3>
                                            <p>Chúng tôi điều chỉnh dịch vụ của mình để đáp ứng nhu cầu cụ thể của
                                                bạn.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="section-footer-text wow fadeInUp" data-wow-delay="0.6s">
                                    <p>Hãy cùng nhau tạo nên điều tuyệt vời!<a
                                            href="{{ route('contact') }}">Nhận báo giá miễn phí</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
