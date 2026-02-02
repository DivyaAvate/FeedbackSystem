<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(auth()->user()->role === 'admin')
                <div class="bg-white p-6 shadow rounded">
                    <h3 class="text-lg font-bold mb-4">All User Feedbacks</h3>

                    @if(session('success'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border p-2">User</th>
                                <th class="border p-2">Subject</th>
                                <th class="border p-2">Status</th>
                                <th class="border p-2">Date</th>
                                <th class="border p-2">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($feedbacks as $fb)
                                <tr class="text-center">
                                    <td class="border p-2">{{ $fb->user->name }}</td>
                                    <td class="border p-2">{{ $fb->subject }}</td>
                                    <td class="border p-2">
                                        <span class="font-bold 
                                            {{ $fb->status == 'New' ? 'text-blue-600' : '' }}
                                            {{ $fb->status == 'Reviewed' ? 'text-yellow-600' : '' }}
                                            {{ $fb->status == 'Closed' ? 'text-green-600' : '' }}">
                                            {{ $fb->status }}
                                        </span>
                                    </td>
                                    <td class="border p-2">{{ $fb->created_at->format('d-m-Y') }}</td>
                                    <td class="border p-2">
                                        <form action="{{ route('admin.feedback.updateStatus', $fb->id) }}" method="POST" class="flex items-center justify-center gap-2">
                                            @csrf
                                            <select name="status" class="border rounded p-1 text-sm">
                                                <option value="New" {{ $fb->status == 'New' ? 'selected' : '' }}>New</option>
                                                <option value="Reviewed" {{ $fb->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                <option value="Closed" {{ $fb->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                                            </select>
                                            <button type="submit" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">
                                                Update
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- USER DASHBOARD -->
                <div class="bg-white p-12 shadow rounded text-center">
                    <h3 class="text-2xl font-bold mb-3">Welcome {{ auth()->user()->name }} 👋</h3>
                    <p class="mb-6 text-gray-600">We value your input! You can submit your feedback here.</p>

                    <a href="{{ route('feedback.create') }}"
                       class="inline-block bg-green-600 hover:bg-green-700 text-white font-bold px-6 py-3 rounded-lg transition">
                        ➕ Give Feedback
                    </a>
                </div>

                 <!-- NEW: USER FEEDBACK HISTORY TABLE -->
                <div class="bg-white p-6 shadow rounded">
                    <h3 class="text-lg font-bold mb-4">All User Feedbacks</h3>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<table class="w-full border-collapse border border-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="border p-2">User</th>
            <th class="border p-2">Subject</th>
            <th class="border p-2">Status</th>
            <th class="border p-2">Date</th>
            <th class="border p-2">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($feedbacks as $fb)
            <tr class="text-center">
                <td class="border p-2">{{ $fb->user->name }}</td>
                <td class="border p-2">{{ $fb->subject }}</td>
                <td class="border p-2">
                    <span class="font-bold
                        {{ $fb->status == 'New' ? 'text-blue-600' : '' }}
                        {{ $fb->status == 'Reviewed' ? 'text-yellow-600' : '' }}
                        {{ $fb->status == 'Closed' ? 'text-green-600' : '' }}">
                        {{ $fb->status }}
                    </span>
                </td>
                <td class="border p-2">{{ $fb->created_at->format('d-m-Y') }}</td>
                <td class="border p-2">
                    <form action="{{ route('admin.feedback.updateStatus', $fb->id) }}"
                          method="POST"
                          class="flex items-center justify-center gap-2">
                        @csrf
                        <select name="status" class="border rounded px-2 py-1 text-sm">
                            <option value="New" {{ $fb->status == 'New' ? 'selected' : '' }}>New</option>
                            <option value="Reviewed" {{ $fb->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="Closed" {{ $fb->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>

                        <button type="submit"
                            class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">
                            Update
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
            @endif

        </div>
    </div>
</x-app-layout>