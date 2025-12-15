@extends('layouts.app')

@section('content')
    <nav class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <li class="inline-flex items-center">
                <a href="{{ route('admin.projects.index') }}"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                    Projects
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m1 9 4-4-4-4"/>
                    </svg>
                    <span class="ms-1 text-sm font-medium text-gray-500 md:ms-2 dark:text-gray-400">Edit Project</span>
                </div>
            </li>
        </ol>
    </nav>

    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <div class="lg:col-span-2 space-y-6">
                <div
                    class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">General Information</h3>
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Project
                                Name <span class="text-red-500">*</span></label>
                            <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                   required>
                        </div>
                        <div>
                            <label for="summary"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Short Summary
                                <span class="text-red-500">*</span></label>
                            <textarea id="summary" name="summary" rows="3"
                                      class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                      required>{{ old('summary', $project->summary) }}</textarea>
                        </div>
                    </div>
                </div>

                <div
                    class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Detailed Content</h3>
                    <div>
                        <textarea id="content" name="content" rows="12"
                                  class="block p-4 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            {!! old('content', $project->content) !!}
                        </textarea>
                        @error('content') <p
                            class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div
                    class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Project Details</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="client_name"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Client
                                Name</label>
                            <input type="text" id="client_name" name="client_name"
                                   value="{{ old('client_name', $project->client_name) }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                                   placeholder="e.g. Mr. John Doe">
                            @error('client_name') <p
                                class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="completion_date"
                                   class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Completion
                                Date</label>
                            <input type="date" id="completion_date" name="completion_date"
                                   value="{{ old('completion_date', isset($project->completion_date) ? $project->completion_date->format('Y-m-d') : '') }}"
                                   class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            @error('completion_date') <p
                                class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
                <div
                    class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Publish & Status</h3>

                    <label class="relative inline-flex items-center cursor-pointer mb-6">
                        <input type="checkbox" name="is_active" value="1"
                               class="sr-only peer" {{ $project->is_active ? 'checked' : '' }}>
                        <div
                            class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
                        <span
                            class="ml-3 text-sm font-medium text-gray-900 dark:text-gray-300">Active (Visible on site)</span>
                    </label>

                    <button type="submit"
                            class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-3 text-center dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800 flex items-center justify-center">
                        Update Project
                    </button>
                </div>

                <div
                    class="p-6 bg-white border border-gray-200 rounded-lg shadow-sm dark:bg-gray-800 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Thumbnail Image</h3>

                    <div class="flex items-center justify-center w-full relative">
                        <label for="image"
                               class="flex flex-col items-center justify-center w-full h-56 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-bray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600 transition duration-75 overflow-hidden group relative">

                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt="Current Image"
                                     class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:opacity-30 transition-opacity">
                                <div class="flex flex-col items-center justify-center pt-5 pb-6 z-10 relative">
                                    <svg
                                        class="w-10 h-10 mb-4 text-gray-700 dark:text-gray-200 opacity-0 group-hover:opacity-100 transition-opacity"
                                        aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm font-semibold text-gray-700 dark:text-white opacity-0 group-hover:opacity-100 transition-opacity">
                                        Click to change image</p>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                    <svg class="w-10 h-10 mb-4 text-gray-400" aria-hidden="true"
                                         xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                                    </svg>
                                    <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span
                                            class="font-semibold">Click to upload</span></p>
                                </div>
                            @endif

                            <input id="image" name="image" type="file" class="hidden" accept="image/*"/>
                        </label>
                    </div>
                </div>

            </div>
        </div>
    </form>
@endsection
@push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/40.2.0/classic/ckeditor.js"></script>

    <script>
        // 1. Định nghĩa Adapter Upload (Cầu nối gửi ảnh về Laravel)
        class MyUploadAdapter {
            constructor (loader) {
                this.loader = loader
            }

            upload () {
                return this.loader.file.then(file => new Promise((resolve, reject) => {
                    this._initRequest()
                    this._initListeners(resolve, reject, file)
                    this._sendRequest(file)
                }))
            }

            abort () {
                if (this.xhr) {
                    this.xhr.abort()
                }
            }

            _initRequest () {
                const xhr = this.xhr = new XMLHttpRequest()
                // Gửi đến Route chúng ta vừa tạo ở Bước 1
                xhr.open('POST', '{{ route('admin.upload.image') }}', true)

                // Gửi kèm CSRF Token của Laravel (Bắt buộc)
                xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}')
                xhr.responseType = 'json'
            }

            _initListeners (resolve, reject, file) {
                const xhr = this.xhr
                const loader = this.loader
                const genericErrorText = `Couldn't upload file: ${file.name}.`

                xhr.addEventListener('error', () => reject(genericErrorText))
                xhr.addEventListener('abort', () => reject())
                xhr.addEventListener('load', () => {
                    const response = xhr.response

                    // Xử lý nếu server trả về lỗi
                    if (!response || response.error) {
                        return reject(response && response.error ? response.error.message : genericErrorText)
                    }

                    // Nếu thành công, trả về URL ảnh cho CKEditor hiển thị
                    resolve({
                        default: response.url,
                    })
                })

                // Hiển thị thanh tiến trình upload
                if (xhr.upload) {
                    xhr.upload.addEventListener('progress', evt => {
                        if (evt.lengthComputable) {
                            loader.uploadTotal = evt.total
                            loader.uploaded = evt.loaded
                        }
                    })
                }
            }

            _sendRequest (file) {
                const data = new FormData()
                // Tên 'upload' là bắt buộc theo chuẩn CKEditor
                data.append('upload', file)
                this.xhr.send(data)
            }
        }

        // 2. Plugin kích hoạt Adapter
        function MyCustomUploadAdapterPlugin (editor) {
            editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
                return new MyUploadAdapter(loader)
            }
        }

        // 3. Khởi tạo CKEditor
        document.addEventListener('DOMContentLoaded', function () {
            ClassicEditor.create(document.querySelector('#content'), {
                // Thêm plugin upload và media
                extraPlugins: [MyCustomUploadAdapterPlugin],

                // Cấu hình Toolbar (Thêm nút Image và Media)
                toolbar: {
                    items: [
                        'heading',
                        '|',
                        'bold',
                        'italic',
                        'link',
                        'bulletedList',
                        'numberedList',
                        '|',
                        'outdent',
                        'indent',
                        '|',
                        'imageUpload',
                        'blockQuote',
                        'insertTable',
                        'mediaEmbed',
                        '|', // <--- Có thêm mediaEmbed và imageUpload
                        'undo',
                        'redo',
                    ],
                },
                image: {
                    toolbar: [
                        'imageTextAlternative',
                        'toggleImageCaption',
                        'imageStyle:inline',
                        'imageStyle:block',
                        'imageStyle:side',
                    ],
                },
                table: {
                    contentToolbar: [
                        'tableColumn',
                        'tableRow',
                        'mergeTableCells',
                    ],
                },
            }).then(editor => {
                // Chỉnh chiều cao khung soạn thảo
                editor.ui.view.editable.element.style.minHeight = '400px'

                // (Dành cho trang Edit) Đổ dữ liệu cũ vào nếu có
                @if(isset($project) && $project->content)
                const initialData = `{!! addslashes($project->content) !!}`
                if (initialData && !editor.getData()) {
                    editor.setData(initialData)
                }
                @endif
            }).catch(error => {
                console.error(error)
            })
        })
    </script>
@endpush
