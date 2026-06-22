<div>
    <!-- Header Stats -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('Sinyal') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('Uptime monitor — versi self-hosted') }}</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('Total Monitor') }}</p>
                    <p class="text-2xl font-bold text-gray-900 mt-1">{{ $monitors->count() }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('Online') }}</p>
                    <p class="text-2xl font-bold text-green-600 mt-1">{{ $monitors->where('status', 'up')->count() }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-green-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('Offline') }}</p>
                    <p class="text-2xl font-bold text-red-600 mt-1">{{ $monitors->where('status', 'down')->count() }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-red-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500 font-medium">{{ __('Prev. Not Checked') }}</p>
                    <p class="text-2xl font-bold text-gray-400 mt-1">{{ $monitors->where('status', 'unknown')->count() }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-gray-50 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Monitor Button + Search Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <button 
            type="button" 
            x-data 
            @click="$dispatch('openAddModal')"
            class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            {{ __('Add Monitor') }}
        </button>
        <div class="relative w-full sm:w-72">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <input wire:model.live="search" type="text" placeholder="{{ __('Search monitors...') }}" class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white outline-none">
        </div>
    </div>

    <!-- Monitor Cards -->
    @if($monitors->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4" wire:poll.60s="loadMonitors">
            @foreach($monitors as $monitor)
                <div class="group bg-white rounded-xl border border-gray-200 p-5 hover:shadow-lg hover:border-gray-300 transition-all duration-200">
                    <div class="flex items-start justify-between">
                        <div class="min-w-0 flex-1">
                            <h3 class="font-semibold text-gray-900 truncate" title="{{ $monitor->name }}">{{ $monitor->name }}</h3>
                            <p class="text-xs text-gray-500 mt-1 truncate">{{ $monitor->url }}</p>
                        </div>
                        <!-- Status Badge -->
                        <span class="flex-shrink-0 ml-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium
                            {{ $monitor->status === 'up' ? 'bg-green-50 text-green-700' : '' }}
                            {{ $monitor->status === 'down' ? 'bg-red-50 text-red-700' : '' }}
                            {{ $monitor->status === 'unknown' ? 'bg-gray-50 text-gray-500' : '' }}
                        ">
                            <span class="w-2 h-2 rounded-full
                                {{ $monitor->status === 'up' ? 'bg-green-500' : '' }}
                                {{ $monitor->status === 'down' ? 'bg-red-500' : '' }}
                                {{ $monitor->status === 'unknown' ? 'bg-gray-400' : '' }}
                            "></span>
                            {{ ucfirst($monitor->status) }}
                        </span>
                    </div>

                    <!-- Response Time & Last Checked -->
                    <div class="mt-4 flex items-center justify-between text-xs text-gray-500">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            @if($monitor->response_time_ms)
                                <span>{{ number_format($monitor->response_time_ms) }}ms</span>
                            @else
                                <span class="italic">N/A</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            @if($monitor->last_checked_at)
                                <span>{{ $monitor->last_checked_at->diffForHumans() }}</span>
                            @else
                                <span class="italic">Never</span>
                            @endif
                        </div>
                    </div>

                    <!-- Delete Button -->
                    <div class="mt-3 pt-3 border-t border-gray-100 flex justify-end">
                        <button 
                            wire:click="deleteMonitor({{ $monitor->id }})" 
                            wire:confirm="{{ __('Delete monitor?') }}"
                            class="inline-flex items-center gap-1.5 text-xs text-gray-400 hover:text-red-600 transition-colors"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Delete
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
            </svg>
            <h3 class="text-lg font-medium text-gray-900">{{ __('No monitors yet') }}</h3>
            <p class="text-sm text-gray-500 mt-1">{{ __('Add your first URL to start monitoring.') }}</p>
            <button 
                type="button"
                x-data 
                @click="$dispatch('openAddModal')"
                class="mt-4 inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                {{ __('Add Monitor') }}
            </button>
        </div>
    @endif
</div>
