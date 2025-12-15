@extends('layouts.app')

@section('content')
    <nav class="flex mb-5" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-2">
            <li class="inline-flex items-center">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                    Dashboard
                </a>
            </li>
            <li>
                <div class="flex items-center">
                    <svg class="w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                         fill="none" viewBox="0 0 6 10">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m1 9 4-4-4-4"/>
                    </svg>
                    <span
                        class="ms-1 text-sm font-medium text-gray-500 md:ms-2 dark:text-gray-400">Contact Messages</span>
                </div>
            </li>
        </ol>
    </nav>

    <div class="relative bg-white shadow-md dark:bg-gray-800 sm:rounded-lg">
        <div class="p-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Inbox</h1>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">Customer Name</th>
                    <th scope="col" class="px-6 py-3">Contact Info</th>
                    <th scope="col" class="px-6 py-3">Message Preview</th>
                    <th scope="col" class="px-6 py-3">Date</th>
                    <th scope="col" class="px-6 py-3 text-right">Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($contacts as $contact)
                    {{-- Logic: Nếu chưa đọc (is_read = false) thì nền trắng sáng + chữ đậm. Đã đọc thì nền xám nhẹ --}}
                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 {{ $contact->is_read ? 'bg-gray-50 dark:bg-gray-800' : 'bg-white dark:bg-gray-900 font-semibold' }}">

                        <td class="px-6 py-4 whitespace-nowrap text-gray-900 dark:text-white">
                            {{ $contact->first_name }} {{ $contact->last_name }}
                            @if(!$contact->is_read)
                                <span class="ml-2 w-2 h-2 inline-block bg-blue-600 rounded-full"></span>
                            @endif
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="text-sm">{{ $contact->phone }}</span>
                                <span class="text-xs text-gray-500">{{ $contact->email }}</span>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <div class="max-w-xs truncate">
                                {{ Str::limit($contact->message, 50) }}
                            </div>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ $contact->created_at->format('M d, H:i') }}
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <a href="{{ route('admin.contacts.show', $contact->id) }}"
                                   class="font-medium text-blue-600 dark:text-blue-500 hover:underline">View</a>

                                <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST"
                                      onsubmit="return confirm('Delete this message?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="font-medium text-red-600 dark:text-red-500 hover:underline">Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-500 dark:text-gray-400">
                            No messages yet.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-200 dark:border-gray-700">
            {{ $contacts->links() }}
        </div>
    </div>
@endsection
