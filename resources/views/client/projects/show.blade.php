@extends('layouts.client')

@section('content')

    <div class="page-header bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">{{ $project->title }}</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('client.projects.index') }}">Dự án</a>
                                </li>
                                <li class="breadcrumb-item active"
                                    aria-current="page">{{ Str::limit($project->title, 20) }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-project-single">
        <div class="container">
            <div class="row">
                <div class="col-lg-4">
                    <div class="page-single-sidebar">
                        <div class="project-category wow fadeInUp">
                            <div class="project-category-list">
                                <ul>
                                    <li><span>Khách hàng: </span>{{ $project->client_name ?? 'Khách lẻ' }}</li>

                                    {{-- Nếu bạn có cột Category trong DB thì mở dòng này ra --}}
                                    {{-- <li><span>Hạng mục: </span>{{ $project->category ?? 'Điện dân dụng' }}</li> --}}

                                    <li>
                                        <span>Ngày hoàn thành: </span>{{ \Carbon\Carbon::parse($project->completion_date)->format('d/m/Y') }}
                                    </li>

                                    {{-- Dòng này tạm ẩn vì DB chưa có --}}
                                    {{-- <li><span>Thời gian: </span>03 tháng</li> --}}
                                </ul>
                            </div>
                            <div class="category-social-link">
                                <span>Chia sẻ:</span>
                                <ul>
                                    <li><a href="#"><i class="fa-brands fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fa-brands fa-pinterest-p"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="sidebar-cta-box wow fadeInUp" data-wow-delay="0.25s">
                            <div class="sidebar-cta-content">
                                <h3>Cần hỗ trợ kỹ thuật ngay lập tức?</h3>
                                <p>Đội ngũ chuyên gia của chúng tôi luôn sẵn sàng 24/7.</p>
                            </div>
                            <div class="sidebar-cta-contact">
                                <div class="icon-box">
                                    <img src="{{ asset('client/images/icon-phone-primary.svg') }}" alt="">
                                </div>
                                <div class="sidebar-contact-content">
                                    <h3>Gọi ngay</h3>
                                    <p><a href="tel:0982443810">0982.443.810</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="project-single-content">
                        <div class="page-single-slider">
                            <div class="swiper">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <figure class="image-anime" data-cursor-text="Kéo">
                                            @if($project->image)
                                                <img src="{{ asset('storage/' . $project->image) }}"
                                                     alt="{{ $project->title }}"
                                                     style="width: 100%; height: auto; border-radius: 10px;">
                                            @else
                                                <img src="{{ asset('client/images/project-default.jpg') }}"
                                                     alt="Default">
                                            @endif
                                        </figure>
                                    </div>
                                    {{-- Nếu sau này bạn làm chức năng Album ảnh nhiều tấm,
                                         bạn sẽ foreach vòng lặp ảnh ở đây --}}
                                </div>
                                <div class="page-single-pagination"></div>
                            </div>
                        </div>
                        <div class="project-entry">
                            <h2 class="text-anime-style-2" style="margin-bottom: 20px;">Chi tiết <span>dự án</span></h2>

                            <div class="content-body wow fadeInUp">
                                {!! $project->content !!}
                            </div>

                        </div>
                        <div class="page-single-faqs mt-5">
                            <div class="section-title">
                                <h2 class="wow fadeInUp" data-cursor="-opaque">Câu hỏi <span>thường gặp</span></h2>
                            </div>
                            <div class="faq-accordion" id="faqaccordion">
                                <div class="accordion-item wow fadeInUp">
                                    <h2 class="accordion-header" id="heading1">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#collapse1">
                                            Q1. Dự án này bảo hành bao lâu?
                                        </button>
                                    </h2>
                                    <div id="collapse1" class="accordion-collapse collapse"
                                         data-bs-parent="#faqaccordion">
                                        <div class="accordion-body">
                                            <p>Tất cả các dự án thi công của chúng tôi đều được bảo hành kỹ thuật tối
                                                thiểu 12 tháng.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
