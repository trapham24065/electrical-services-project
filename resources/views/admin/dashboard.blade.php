@extends('layouts.app')

@section('content')
    <div class="mb-4 flex items-center justify-between rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
        <div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white">Tổng quan</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Chào mừng trở lại, <span class="font-semibold text-blue-600">{{ Auth::user()->name }}</span>!
            </p>
        </div>
        <div class="hidden sm:block">
             <span
                 class="bg-blue-100 text-blue-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                <svg class="w-2.5 h-2.5 me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                     fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 0a10 10 0 1 0 10 10A10.011 10.011 0 0 0 10 0Zm3.982 13.982a1 1 0 0 1-1.414 0l-3.274-3.274A1.012 1.012 0 0 1 9 10V6a1 1 0 0 1 2 0v3.586l2.982 2.982a1 1 0 0 1 0 1.414Z"/>
                </svg>
                Hôm nay: {{ date('d/m/Y') }}
            </span>
        </div>
    </div>

    <div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <a href="{{ route('admin.services.index') }}"
           class="flex items-center rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
            <div
                class="inline-flex flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 p-3 text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalServices }}</h3>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Dịch vụ đang có</p>
            </div>
        </a>

        <a href="{{ route('admin.projects.index') }}"
           class="flex items-center rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
            <div
                class="inline-flex flex-shrink-0 items-center justify-center rounded-lg bg-orange-100 p-3 text-orange-600 dark:bg-orange-900 dark:text-orange-300">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalProjects }}</h3>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Dự án hoàn thành</p>
            </div>
        </a>

        <a href="{{ route('admin.subscribers.index') }}"
           class="flex items-center rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
            <div
                class="inline-flex flex-shrink-0 items-center justify-center rounded-lg bg-green-100 p-3 text-green-600 dark:bg-green-900 dark:text-green-300">
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalSubscribers }}</h3>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Email đăng ký</p>
            </div>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        <div class="lg:col-span-2 rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Dự án gần đây</h3>
                <a href="{{ route('admin.projects.index') }}"
                   class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-500">
                    Xem tất cả
                </a>
            </div>

            <div class="relative overflow-x-auto">
                <table class="w-full text-left text-sm text-gray-500 dark:text-gray-400">
                    <thead class="bg-gray-50 text-xs uppercase text-gray-700 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">Tên dự án</th>
                        <th scope="col" class="px-6 py-3">Khách hàng</th>
                        <th scope="col" class="px-6 py-3">Ngày xong</th>
                        <th scope="col" class="px-6 py-3">Trạng thái</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($recentProjects as $project)
                        <tr class="border-b bg-white hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:bg-gray-600">
                            <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                {{ Str::limit($project->title, 30) }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $project->client_name ?? 'N/A' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($project->completion_date)->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4">
                                @if($project->is_active)
                                    <span
                                        class="inline-flex items-center bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-green-900 dark:text-green-300">
                                        <span class="w-2 h-2 me-1 bg-green-500 rounded-full"></span> Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                        <span class="w-2 h-2 me-1 bg-gray-500 rounded-full"></span> Hidden
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center">Chưa có dự án nào.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="lg:col-span-1 rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800 sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white">Email mới</h3>
                <a href="{{ route('admin.subscribers.index') }}"
                   class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-500">
                    Chi tiết
                </a>
            </div>

            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recentSubscribers as $sub)
                    <li class="py-3 sm:py-4">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <div class="relative w-8 h-8 overflow-hidden bg-gray-100 rounded-full dark:bg-gray-600">
                                    <svg class="absolute w-10 h-10 text-gray-400 -left-1" fill="currentColor"
                                         viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                        <path fill-rule="evenodd"
                                              d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                              clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate dark:text-white">
                                    {{ $sub->email }}
                                </p>
                                <p class="text-xs text-gray-500 truncate dark:text-gray-400">
                                    {{ $sub->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="py-3 text-center text-sm text-gray-500">Chưa có email nào.</li>
                @endforelse
            </ul>
        </div>

    </div>
@endsection
