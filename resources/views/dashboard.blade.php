@php
    $stats = [
        'news_total' => \App\Models\News::count(),
        'news_published' => \App\Models\News::published()->count(),
        'news_drafts' => \App\Models\News::where('status', 'draft')->count(),
        'galleries_total' => \App\Models\Gallery::count(),
        'galleries_published' => \App\Models\Gallery::published()->count(),
        'subscribers' => \App\Models\NewsletterSubscriber::count(),
        'campaigns' => \App\Models\Newsletter::count(),
    ];

    $recentNews = \App\Models\News::latest()->take(5)->get();
    $recentSubscribers = \App\Models\NewsletterSubscriber::latest()->take(5)->get();
@endphp

<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-8 p-4 md:p-8">
        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-5">
            <div
                class="group relative overflow-hidden rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900">
                <div
                    class="absolute -right-4 -top-4 size-24 rounded-full bg-blue-500/10 transition-transform group-hover:scale-110">
                </div>
                <div class="flex flex-col gap-1">
                    <flux:text class="font-medium text-zinc-500">{{ __('Total News') }}</flux:text>
                    <flux:heading size="xl" class="text-3xl font-bold">{{ $stats['news_total'] }}</flux:heading>
                    <div class="mt-2 flex items-center gap-2 text-xs">
                        <span
                            class="rounded-full bg-green-500/10 px-2 py-0.5 text-green-600 dark:text-green-400">{{ $stats['news_published'] }}
                            {{ __('Published') }}</span>
                        <span
                            class="rounded-full bg-zinc-500/10 px-2 py-0.5 text-zinc-600 dark:text-zinc-400">{{ $stats['news_drafts'] }}
                            {{ __('Drafts') }}</span>
                    </div>
                </div>
            </div>

            <div
                class="group relative overflow-hidden rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900">
                <div
                    class="absolute -right-4 -top-4 size-24 rounded-full bg-indigo-500/10 transition-transform group-hover:scale-110">
                </div>
                <div class="flex flex-col gap-1">
                    <flux:text class="font-medium text-zinc-500">{{ __('Photo Galleries') }}</flux:text>
                    <flux:heading size="xl" class="text-3xl font-bold">{{ $stats['galleries_total'] }}
                    </flux:heading>
                    <div class="mt-2 flex items-center gap-2 text-xs">
                        <span
                            class="rounded-full bg-green-500/10 px-2 py-0.5 text-green-600 dark:text-green-400">{{ $stats['galleries_published'] }}
                            {{ __('Published') }}</span>
                    </div>
                </div>
            </div>

            <div
                class="group relative overflow-hidden rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900">
                <div
                    class="absolute -right-4 -top-4 size-24 rounded-full bg-green-500/10 transition-transform group-hover:scale-110">
                </div>
                <div class="flex flex-col gap-1">
                    <flux:text class="font-medium text-zinc-500">{{ __('Newsletter Subscribers') }}</flux:text>
                    <flux:heading size="xl" class="text-3xl font-bold">{{ $stats['subscribers'] }}</flux:heading>
                    <flux:text class="mt-2 text-xs text-zinc-400">{{ __('People opted in for updates') }}</flux:text>
                </div>
            </div>

            <div
                class="group relative overflow-hidden rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900">
                <div
                    class="absolute -right-4 -top-4 size-24 rounded-full bg-purple-500/10 transition-transform group-hover:scale-110">
                </div>
                <div class="flex flex-col gap-1">
                    <flux:text class="font-medium text-zinc-500">{{ __('Email Campaigns') }}</flux:text>
                    <flux:heading size="xl" class="text-3xl font-bold">{{ $stats['campaigns'] }}</flux:heading>
                    <flux:text class="mt-2 text-xs text-zinc-400">{{ __('Sent and draft newsletters') }}</flux:text>
                </div>
            </div>

            <div
                class="group relative overflow-hidden rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm transition-all hover:shadow-md dark:border-zinc-700 dark:bg-zinc-900">
                <div
                    class="absolute -right-4 -top-4 size-24 rounded-full bg-orange-500/10 transition-transform group-hover:scale-110">
                </div>
                <div class="flex flex-col gap-1">
                    <flux:text class="font-medium text-zinc-500">{{ __('System Status') }}</flux:text>
                    <flux:heading size="xl" class="text-3xl font-bold text-green-500">{{ __('Healthy') }}
                    </flux:heading>
                    <flux:text class="mt-2 text-xs text-zinc-400">{{ __('Everything is running smoothly') }}
                    </flux:text>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div>
            <flux:heading size="lg" class="mb-4">{{ __('Quick Actions') }}</flux:heading>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-5">
                <flux:button variant="subtle" :href="route('admin.news.create')" wire:navigate icon="newspaper"
                    class="h-24 flex-col gap-2">
                    {{ __('Create News') }}
                </flux:button>
                <flux:button variant="subtle" :href="route('admin.gallery.create')" wire:navigate icon="photo"
                    class="h-24 flex-col gap-2 text-indigo-600 dark:text-indigo-400">
                    {{ __('Add Gallery') }}
                </flux:button>
                <flux:button variant="subtle" :href="route('admin.newsletter.create')" wire:navigate icon="envelope"
                    class="h-24 flex-col gap-2 text-blue-600 dark:text-blue-400">
                    {{ __('Spread News') }}
                </flux:button>
                <flux:button variant="subtle" :href="route('admin.newsletter.subscribers')" wire:navigate icon="users"
                    class="h-24 flex-col gap-2">
                    {{ __('View Subs') }}
                </flux:button>
                <flux:button variant="subtle" href="/" target="_blank" icon="globe-alt"
                    class="h-24 flex-col gap-2 text-zinc-500">
                    {{ __('Visit Website') }}
                </flux:button>
            </div>
        </div>

        {{-- Two Column Layout for Recent Activity --}}
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            {{-- Recent News --}}
            <div
                class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="mb-6 flex items-center justify-between">
                    <flux:heading size="lg">{{ __('Recent News Articles') }}</flux:heading>
                    <flux:button variant="subtle" size="sm" :href="route('admin.news.index')" wire:navigate>
                        {{ __('View All') }}</flux:button>
                </div>
                <div class="space-y-4">
                    @forelse($recentNews as $news)
                        <div
                            class="flex items-center gap-4 rounded-xl border border-transparent p-2 transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            @if ($news->image_path)
                                <img src="{{ \Illuminate\Support\Facades\Storage::url($news->image_path) }}"
                                    class="size-12 rounded-lg object-cover shadow-sm">
                            @else
                                <div
                                    class="flex size-12 items-center justify-center rounded-lg bg-zinc-100 text-zinc-400 dark:bg-zinc-800">
                                    <flux:icon icon="photo" size="sm" />
                                </div>
                            @endif
                            <div class="flex flex-1 flex-col overflow-hidden">
                                <flux:text class="truncate font-medium" :href="route('admin.news.edit', $news)"
                                    wire:navigate>{{ $news->title }}</flux:text>
                                <flux:text class="text-xs text-zinc-400">{{ $news->created_at->diffForHumans() }} •
                                    {{ ucfirst($news->status) }}</flux:text>
                            </div>
                            <flux:button variant="ghost" size="xs" :href="route('admin.news.edit', $news)"
                                wire:navigate icon="pencil" />
                        </div>
                    @empty
                        <flux:text class="py-12 text-center text-zinc-500">{{ __('No news articles found.') }}
                        </flux:text>
                    @endforelse
                </div>
            </div>

            {{-- Recent Subscribers --}}
            <div
                class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="mb-6 flex items-center justify-between">
                    <flux:heading size="lg">{{ __('Newest Subscribers') }}</flux:heading>
                    <flux:button variant="subtle" size="sm" :href="route('admin.newsletter.subscribers')"
                        wire:navigate>{{ __('View List') }}</flux:button>
                </div>
                <div class="space-y-4">
                    @forelse($recentSubscribers as $sub)
                        <div
                            class="flex items-center gap-4 rounded-xl p-2 transition-colors hover:bg-zinc-50 dark:hover:bg-zinc-800/50">
                            <div
                                class="flex size-10 items-center justify-center rounded-full bg-blue-500/10 text-blue-600 dark:text-blue-400">
                                <flux:icon icon="user" size="sm" />
                            </div>
                            <div class="flex flex-1 flex-col">
                                <flux:text class="font-medium">{{ $sub->name }}</flux:text>
                                <flux:text class="text-xs text-zinc-400">{{ $sub->email }}</flux:text>
                            </div>
                            <flux:text class="text-xs text-zinc-500">{{ $sub->created_at->format('M d') }}</flux:text>
                        </div>
                    @empty
                        <flux:text class="py-12 text-center text-zinc-500">{{ __('Zero subscribers yet.') }}
                        </flux:text>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
