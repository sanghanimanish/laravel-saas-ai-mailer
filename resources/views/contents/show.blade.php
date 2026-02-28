<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('View Content: ' . $content->title) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">{{
                session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">{{
                session('error') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Generated Setup</h3>
                    <ul class="list-disc list-inside text-sm text-gray-600 dark:text-gray-400 mb-6 space-y-1">
                        <li><strong>Tone:</strong> {{ $content->tone ?? 'Professional' }}</li>
                        <li><strong>Length:</strong> {{ $content->length ?? 'Medium' }}</li>
                        <li><strong>Keywords:</strong> {{ $content->keywords ?? 'None selected' }}</li>
                        <li><strong>Generated At:</strong> {{ $content->created_at->format('M d, Y h:i A') }}</li>
                    </ul>

                    <div class="flex space-x-4">
                        <a href="{{ route('contents.edit', $content) }}"
                            class="px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-500">
                            {{ __('Edit Details') }}
                        </a>

                        <form action="{{ route('contents.regenerate', $content) }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="px-4 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-500"
                                onclick="return confirm('This will completely overwrite the existing generated content. Are you sure?')">
                                {{ __('Regenerate Content') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">AI Output</h3>

                    <div
                        class="bg-gray-50 dark:bg-gray-900 p-6 rounded-md border border-gray-200 dark:border-gray-700 whitespace-pre-wrap font-sans text-md leading-relaxed">
                        {{ $content->generated_content }}
                    </div>

                    <div class="mt-6">
                        <button
                            class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500"
                            onclick="navigator.clipboard.writeText(`{{ addslashes($content->generated_content) }}`); alert('Copied to clipboard!')">
                            Copy Content
                        </button>
                        <a href="{{ route('contents.index') }}"
                            class="ml-4 text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">Back
                            to List</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>