@extends('layouts.client')

@section('content')
    <div class="page-header bg-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-header-box">
                        <h1 class="text-anime-style-2" data-cursor="-opaque">Dự án của chúng tôi</h1>
                        <nav class="wow fadeInUp">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dự án</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-projects">
        <div class="container">
            <div class="row">
                {{-- BẮT ĐẦU VÒNG LẶP DỰ ÁN --}}
                @forelse($projects as $index => $project)
                    <div class="col-lg-4 col-md-6">
                        {{-- Tính toán delay: 0s, 0.2s, 0.4s rồi lặp lại cho hàng tiếp theo --}}
                        <div class="project-item wow fadeInUp" data-wow-delay="{{ 0.2 * ($index % 3) }}s">
                            <div class="project-image">
                                <a href="{{ route('client.projects.show', $project->id) }}" data-cursor-text="Xem">
                                    <figure class="image-anime">
                                        @if($project->image)
                                            <img src="{{ asset('storage/' . $project->image) }}"
                                                 alt="{{ $project->title }}"
                                                 loading="lazy"
                                            >
                                        @else
                                            <img src="{{ asset('client/images/project-default.jpg') }}"
                                                 alt="Default Project"
                                                 loading="lazy"
                                            >
                                        @endif
                                    </figure>
                                </a>
                            </div>

                            <div class="project-content">
                                {{-- Hiển thị tên dự án (có cắt dòng nếu quá dài) --}}
                                <h3 class="project-title-clamp">
                                    <a href="{{ route('client.projects.show', $project->id) }}">
                                        {{ $project->title }}
                                    </a>
                                </h3>

                                {{-- (Tùy chọn) Hiển thị tên khách hàng nhỏ bên dưới nếu muốn --}}
                                {{-- <p class="mb-0 text-muted" style="font-size: 14px;">{{ $project->client_name }}</p> --}}
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p>Hiện chưa có dự án nào được đăng tải.</p>
                    </div>
                @endforelse
                {{-- KẾT THÚC VÒNG LẶP --}}

            </div>

            <div class="row mt-5">
                <div class="col-12 d-flex justify-content-center">
                    {{ $projects->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
