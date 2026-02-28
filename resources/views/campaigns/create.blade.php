<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Email Campaign') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <form action="{{ route('campaigns.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <div>
                            <x-input-label for="campaign_name" :value="__('Campaign Name (Internal)')" />
                            <x-text-input id="campaign_name" name="campaign_name" type="text" class="mt-1 block w-full"
                                :value="old('campaign_name')" required autofocus placeholder="e.g. Summer Promo 2026" />
                            <x-input-error :messages="$errors->get('campaign_name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="subject" :value="__('Email Subject Line')" />
                            <x-text-input id="subject" name="subject" type="text" class="mt-1 block w-full"
                                :value="old('subject')" required
                                placeholder="e.g. You don't want to miss our biggest sale!" />
                            <x-input-error :messages="$errors->get('subject')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="recipient_email" :value="__('Recipient Emails (comma separated)')" />
                            <x-text-input id="recipient_email" name="recipient_email" type="text"
                                class="mt-1 block w-full" :value="old('recipient_email')" required
                                placeholder="john@example.com, jane@example.com" />
                            <x-input-error :messages="$errors->get('recipient_email')" class="mt-2" />
                        </div>

                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Email Content Source
                            </h3>

                            <div class="mb-4">
                                <x-input-label for="content_id" :value="__('Attach AI Generated Content (Optional)')" />
                                <select id="content_id" name="content_id"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">-- Write from scratch instead --</option>
                                    @foreach($contents as $content)
                                    <option value="{{ $content->id }}" {{ old('content_id')==$content->id ? 'selected' :
                                        '' }}>
                                        {{ $content->title }} ({{ Str::limit($content->generated_content, 30) }})
                                    </option>
                                    @endforeach
                                </select>
                                <span class="text-xs text-gray-500 mt-1 block">Selecting an AI content block overrides
                                    manually typed body text below.</span>
                                <x-input-error :messages="$errors->get('content_id')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="email_body"
                                    :value="__('Manual Email Body (Leave blank if using AI source above)')" />
                                <textarea id="email_body" name="email_body" rows="6"
                                    class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('email_body') }}</textarea>
                                <x-input-error :messages="$errors->get('email_body')" class="mt-2" />
                            </div>
                        </div>

                        <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Scheduling</h3>

                            <div>
                                <x-input-label for="schedule_time"
                                    :value="__('Schedule Send Date/Time (Leave blank for immediate sending/draft)')" />
                                <x-text-input id="schedule_time" name="schedule_time" type="datetime-local"
                                    class="mt-1 block w-full" :value="old('schedule_time')" />
                                <x-input-error :messages="$errors->get('schedule_time')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button>
                                {{ __('Create Campaign') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>