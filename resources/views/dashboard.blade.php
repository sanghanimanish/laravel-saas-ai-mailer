<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Cards Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-4">

                <!-- Card 1 -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center border-t-4 border-indigo-500 hover:shadow-md transition-shadow">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Contents</div>
                    <div class="mt-2 text-3xl font-extrabold text-indigo-600 dark:text-indigo-400">{{ $totalContents }}
                    </div>
                </div>

                <!-- Card 2 -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center border-t-4 border-blue-500 hover:shadow-md transition-shadow">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Campaigns</div>
                    <div class="mt-2 text-3xl font-extrabold text-blue-600 dark:text-blue-400">{{ $totalCampaigns }}
                    </div>
                </div>

                <!-- Card 3 -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center border-t-4 border-yellow-500 hover:shadow-md transition-shadow">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400 text-center">Scheduled Emails</div>
                    <div class="mt-2 text-3xl font-extrabold text-yellow-600 dark:text-yellow-400">{{
                        $scheduledCampaigns }}</div>
                </div>

                <!-- Card 4 -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center border-t-4 border-green-500 hover:shadow-md transition-shadow">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Sent Emails</div>
                    <div class="mt-2 text-3xl font-extrabold text-green-600 dark:text-green-400">{{ $sentCampaigns }}
                    </div>
                </div>

                <!-- Card 5 -->
                <div
                    class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col items-center justify-center border-t-4 border-red-500 hover:shadow-md transition-shadow">
                    <div class="text-sm font-medium text-gray-500 dark:text-gray-400">Failed Emails</div>
                    <div class="mt-2 text-3xl font-extrabold text-red-600 dark:text-red-400">{{ $failedCampaigns }}
                    </div>
                </div>

            </div>

            <!-- Recent Activities -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-bold leading-6">Recent Activity</h3>
                </div>
                <div class="p-6">
                    @if($activities->isEmpty())
                    <p class="text-gray-500 dark:text-gray-400 text-sm">No recent activities found.</p>
                    @else
                    <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($activities as $activity)
                        <li class="py-4">
                            <div class="flex space-x-3 items-center">
                                <div class="flex-shrink-0">
                                    @if($activity->type === 'content')
                                    <span
                                        class="h-8 w-8 rounded-full bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center ring-8 ring-white dark:ring-gray-800">
                                        <svg class="h-5 w-5 text-indigo-500 dark:text-indigo-400" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </span>
                                    @else
                                    <span
                                        class="h-8 w-8 rounded-full bg-green-100 dark:bg-green-900 flex items-center justify-center ring-8 ring-white dark:ring-gray-800">
                                        <svg class="h-5 w-5 text-green-500 dark:text-green-400" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                                        </svg>
                                    </span>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1 flex justify-between space-x-4">
                                    <div>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            <span class="font-medium text-gray-900 dark:text-gray-100">{{
                                                $activity->title }}:</span>
                                            {{ $activity->description }}
                                        </p>
                                    </div>
                                    <div class="text-right text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        <time datetime="{{ $activity->date->toIso8601String() }}">{{
                                            $activity->date->diffForHumans() }}</time>
                                    </div>
                                </div>
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>