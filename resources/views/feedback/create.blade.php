<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Submit Feedback
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-primary min-h-screen">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-8" style="background-color: rgba(255, 255, 255, 0.95);">
                
                <h2 class="text-center text-2xl mb-6 font-bold text-gray-800">Submit Your Feedback</h2>

                <!-- Flash Message -->
                @if(session('success'))
                    <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 font-bold">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('feedback.store') }}" method="POST">
                    @csrf

                    {{-- Subject --}}
                    <div class="mb-6">
                        <label for="subject" class="block text-gray-700 font-semibold mb-2">Subject</label>
                        <input type="text" 
                               class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm @error('subject') border-red-500 @enderror" 
                               id="subject" 
                               name="subject" 
                               value="{{ old('subject') }}" 
                               placeholder="Enter subject"
                               required>
                        @error('subject')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Message --}}
                    <div class="mb-6">
                        <label for="message" class="block text-gray-700 font-semibold mb-2">Message</label>
                        <textarea class="w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm @error('message') border-red-500 @enderror" 
                                  id="message" 
                                  name="message" 
                                  rows="5" 
                                  placeholder="Enter your feedback"
                                  required>{{ old('message') }}</textarea>
                        @error('message')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col">
                        <button type="submit" class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-full transition duration-200 btn-gradient">
                            Submit Feedback
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #74ABE2, #5563DE);
        }
        .btn-gradient {
            background: linear-gradient(135deg, #5563DE, #74ABE2);
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
    </style>
</x-app-layout>