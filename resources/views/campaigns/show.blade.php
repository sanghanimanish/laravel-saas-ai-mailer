<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Campaign: ' . $campaign->campaign_name) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">{{
                session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">{{ session('error') }}
            </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Campaign Details</h3>
                        <ul class="space-y-2">
                            <li><strong>Status:</strong>
                                <span class="uppercase tracking-wider font-semibold 
                                    @if($campaign->status === 'sent') text-green-600 
                                    @elseif($campaign->status === 'scheduled') text-blue-600
                                    @elseif($campaign->status === 'failed') text-red-600
                                    @else text-gray-600 @endif
                                ">{{ $campaign->status }}</span>
                            </li>
                            <li><strong>Subject:</strong> {{ $campaign->subject }}</li>
                            <li><strong>Recipients:</strong> {{ $campaign->recipient_email }}</li>
                            <li><strong>Schedule Time:</strong> {{ $campaign->schedule_time ?
                                $campaign->schedule_time->format('M d, Y h:i A') : 'Not Scheduled' }}</li>
                            <li><strong>Created At:</strong> {{ $campaign->created_at->format('M d, Y') }}</li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold mb-4 border-b pb-2">Testing & Tools</h3>

                        <div
                            class="bg-gray-50 dark:bg-gray-900 p-4 rounded-md border border-gray-200 dark:border-gray-700 mb-4">
                            <form action="{{ route('campaigns.test', $campaign) }}" method="POST">
                                @csrf
                                <x-input-label for="test_email" :value="__('Send Test Email To:')" />
                                <div class="flex mt-1">
                                    <x-text-input id="test_email" name="test_email" type="email"
                                        class="block w-full rounded-r-none" required placeholder="admin@example.com" />
                                    <button type="submit"
                                        class="px-4 py-2 bg-indigo-600 border border-transparent rounded-r-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500">
                                        Test Send
                                    </button>
                                </div>
                                <x-input-error :messages="$errors->get('test_email')" class="mt-2" />
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Email Body Render -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Email Body Content</h3>
                    @if($campaign->content)
                    <p class="text-sm text-gray-500 mb-4 border-l-4 border-indigo-500 pl-3">This campaign is powered by
                        AI Content Block: <strong>{{ $campaign->content->title }}</strong></p>
                    @endif
                    <div
                        class="bg-gray-50 dark:bg-gray-900 p-6 rounded-md border border-gray-200 dark:border-gray-700 whitespace-pre-wrap font-sans text-md leading-relaxed">
                        {{ $campaign->email_body }}
                    </div>
                </div>
            </div>

            <!-- Email Logs -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-bold mb-4">Email Logs</h3>

                    @if($campaign->emailLogs->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400">No emails have been sent for this campaign yet.</p>
                    @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-sm">
                            <thead>
                                <tr>
                                    <th class="px-4 py-3 text-left">Recipient</th>
                                    <th class="px-4 py-3 text-left">Status</th>
                                    <th class="px-4 py-3 text-left">Sent At</th>
                                    <th class="px-4 py-3 text-left">Error Message</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($campaign->emailLogs as $log)
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="px-4 py-3">{{ $log->recipient_email }}</td>
                                    <td class="px-4 py-3">
                                        @if($log->status === 'sent')
                                        <span class="text-green-600 font-bold">SENT</span>
                                        @else
                                        <span class="text-red-600 font-bold">FAILED</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">{{ $log->sent_at ? $log->sent_at->format('M d, Y h:i:s A') :
                                        '-' }}</td>
                                    <td class="px-4 py-3 text-xs text-red-500">{{ Str::limit($log->error_message, 50) }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>