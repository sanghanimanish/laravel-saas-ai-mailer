<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Metadata: ' . $content->title) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form action="{{ route('contents.update', $content) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="title" :value="__('Topic / Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                :value="old('title', $content->title)" required autofocus />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="keywords" :value="__('Keywords (comma separated)')" />
                            <x-text-input id="keywords" name="keywords" type="text" class="mt-1 block w-full"
                                :value="old('keywords', $content->keywords)" />
                            <x-input-error :messages="$errors->get('keywords')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="tone" :value="__('Tone')" />
                                <select id="tone" name="tone"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="Professional" {{ old('tone', $content->tone) == 'Professional' ?
                                        'selected' : '' }}>Professional</option>
                                    <option value="Friendly" {{ old('tone', $content->tone) == 'Friendly' ? 'selected' :
                                        '' }}>Friendly</option>
                                    <option value="Urgent" {{ old('tone', $content->tone) == 'Urgent' ? 'selected' : ''
                                        }}>Urgent / Promotional</option>
                                    <option value="Humorous" {{ old('tone', $content->tone) == 'Humorous' ? 'selected' :
                                        '' }}>Humorous</option>
                                </select>
                                <x-input-error :messages="$errors->get('tone')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="length" :value="__('Length')" />
                                <select id="length" name="length"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="Short (~100 words)" {{ old('length', $content->length) == 'Short
                                        (~100 words)' ? 'selected' : '' }}>Short (~100 words)</option>
                                    <option value="Medium (~250 words)" {{ old('length', $content->length) == 'Medium
                                        (~250 words)' ? 'selected' : '' }}>Medium (~250 words)</option>
                                    <option value="Long (~500 words)" {{ old('length', $content->length) == 'Long (~500
                                        words)' ? 'selected' : '' }}>Long (~500 words)</option>
                                </select>
                                <x-input-error :messages="$errors->get('length')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Manual Output Overload -->
                        <div>
                            <x-input-label for="generated_content"
                                :value="__('Manual Generated Content Override (Optional)')" />
                            <textarea id="generated_content" name="generated_content" rows="6"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('generated_content', $content->generated_content) }}</textarea>
                            <x-input-error :messages="$errors->get('generated_content')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Note: Saving here will save these settings. It will NOT
                                regenerate the AI text automatically unless you use the "Regenerate" button on the
                                viewing page.</span>

                            <x-primary-button>
                                {{ __('Update Details') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>