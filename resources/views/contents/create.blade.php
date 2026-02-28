<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Generate New AI Content') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">{{
                session('error') }}</div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form action="{{ route('contents.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="title" :value="__('Topic / Title')" />
                            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
                                :value="old('title')" required autofocus
                                placeholder="e.g. 5 Reasons to Upgrade Your Subscription" />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="keywords" :value="__('Keywords (comma separated)')" />
                            <x-text-input id="keywords" name="keywords" type="text" class="mt-1 block w-full"
                                :value="old('keywords')" placeholder="e.g. sale, upgrade, 20% off" />
                            <x-input-error :messages="$errors->get('keywords')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="tone" :value="__('Tone')" />
                                <select id="tone" name="tone"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="Professional" {{ old('tone')=='Professional' ? 'selected' : '' }}>
                                        Professional</option>
                                    <option value="Friendly" {{ old('tone')=='Friendly' ? 'selected' : '' }}>Friendly
                                    </option>
                                    <option value="Urgent" {{ old('tone')=='Urgent' ? 'selected' : '' }}>Urgent /
                                        Promotional</option>
                                    <option value="Humorous" {{ old('tone')=='Humorous' ? 'selected' : '' }}>Humorous
                                    </option>
                                </select>
                                <x-input-error :messages="$errors->get('tone')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="length" :value="__('Length')" />
                                <select id="length" name="length"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="Short (~100 words)" {{ old('length')=='Short (~100 words)'
                                        ? 'selected' : '' }}>Short (~100 words)</option>
                                    <option value="Medium (~250 words)" {{ old('length')=='Medium (~250 words)'
                                        ? 'selected' : '' }}>Medium (~250 words)</option>
                                    <option value="Long (~500 words)" {{ old('length')=='Long (~500 words)' ? 'selected'
                                        : '' }}>Long (~500 words)</option>
                                </select>
                                <x-input-error :messages="$errors->get('length')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Generate with AI') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>