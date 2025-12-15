@extends('layouts.client')
@section('content')

    <div class="page-header bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Các Dịch Vụ Của Chúng Tôi</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item "><a href="{{route('home')}}">Trang Chủ</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dịch Vụ</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-services">
        <div class="container">
            <div class="row">

                {{-- BẮT ĐẦU VÒNG LẶP DỊCH VỤ --}}
                @forelse($services as $index => $service)
                    <div class="col-lg-4 col-md-6">
                        {{-- Tính toán delay dựa trên index để giữ hiệu ứng WOW JS --}}
                        <div class="service-item wow fadeInUp" data-wow-delay="{{ 0.2 * ($index % 3) }}s">
                            <div class="service-image">
                                <a href="{{ route('client.services.show', $service->id) }}"
                                   data-cursor-text="Xem chi tiết">
                                    <figure class="image-anime">
                                        @if($service->image)
                                            <img src="{{ asset('storage/' . $service->image) }}"
                                                 alt="{{ $service->title }}">
                                        @else
                                            <img src="{{ asset('client/images/service-image-default.jpg') }}"
                                                 alt="Ảnh mặc định">
                                        @endif
                                    </figure>
                                </a>
                            </div>
                            <div class="service-no">
                                <h2>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</h2>
                            </div>
                            <div class="service-content">
                                <h3>
                                    <a href="{{ route('client.services.show', $service->id) }}">{{ $service->title }}</a>
                                </h3>
                                <p class="service-desc-clamp">{{ $service->description }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p>Hiện chưa có dịch vụ nào được đăng tải.</p>
                    </div>
                @endforelse
                {{-- KẾT THÚC VÒNG LẶP DỊCH VỤ --}}

            </div>
            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    {{ $services->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    <div class="cta-box bg-section dark-section parallaxie">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-7">
                    <div class="cta-box-content">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Yêu cầu báo giá</h3>
                            <h2 class="text-anime-style-2" data-cursor="-opaque">Chúng tôi sẵn sàng trả lời <span>mọi thắc mắc</span>
                            </h2>
                            <p class="wow fadeInUp" data-wow-delay="0.2s">Dù bạn đang lên kế hoạch cho dự án mới hay cần
                                hỗ trợ khẩn cấp, chúng tôi luôn sẵn sàng cung cấp trợ giúp nhanh chóng và đáng tin
                                cậy.</p>
                        </div>
                        <div class="cta-box-body wow fadeInUp" data-wow-delay="0.4s">
                            <div class="cta-box-btn">
                                <a href="{{route('contact')}}" class="btn-default">liên hệ ngay</a>
                            </div>
                            <span>hoặc</span>
                            <div class="contact-now-box">
                                <div class="icon-box">
                                    <img src="{{asset('client/images/icon-phone.svg')}}" alt="">
                                </div>
                                <div class="contact-now-box-content">
                                    <span>Gọi cho chúng tôi</span>
                                    <p><a href="tel:0982443810">0982.443.810</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-md-5">
                    <div class="cta-box-image">
                        <img src="{{asset('client/images/cta-box-img.png')}}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="our-faqs page-service-faqs">
        <div class="container">
            <div class="row section-row align-items-center">
                <div class="col-lg-6">
                    <div class="section-title">
                        <h3 class="wow fadeInUp">câu hỏi thường gặp</h3>
                        <h2 class="text-anime-style-2" data-cursor="-opaque">Các câu hỏi phổ biến về <span>dịch vụ của chúng tôi</span>
                        </h2>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="section-title-content">
                        <p>Phản hồi từ khách hàng nói lên chất lượng dịch vụ của chúng tôi. Đọc cách chúng tôi đã giúp
                            họ bằng các giải pháp đáng tin cậy.</p>
                    </div>
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="faqs-image">
                        <figure class="image-anime reveal">
                            <img src="{{asset('client/images/faqs-image.jpg')}}" alt="">
                        </figure>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="faq-accordion" id="accordion">
                        <div class="accordion-item wow fadeInUp">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse1" aria-expanded="true" aria-controls="collapse1">
                                    Q1. Thợ điện của bạn có giấy phép và bảo hiểm không?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                                 data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Chúng tôi đảm bảo đội ngũ thợ điện của chúng tôi đều có giấy phép hành nghề đầy
                                        đủ và được bảo hiểm trách nhiệm chuyên nghiệp.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.2s">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    Q2. Bạn có cung cấp dịch vụ điện khẩn cấp không?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                                 data-bs-parent="#accordion">
                                <div class="accordion-body">
                                    <p>Có, chúng tôi cung cấp dịch vụ điện khẩn cấp 24/7. Vui lòng gọi số hotline của
                                        chúng tôi để được hỗ trợ nhanh nhất.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
