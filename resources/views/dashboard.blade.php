<x-layout title="Dashboard">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Dashboard</h1>
        <p class="text-sm text-gray-500 mt-1">Content generation overview</p>
    </div>

    {{-- KPI Cards --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        @foreach([
            ['label' => 'Total Articles', 'value' => $totalArticles, 'color' => 'text-white'],
            ['label' => 'Published', 'value' => $published, 'color' => 'text-emerald-400'],
            ['label' => 'In Progress', 'value' => $drafts + $generating + $inReview, 'color' => 'text-ink'],
            ['label' => 'Avg AI Confidence', 'value' => $avgConfidence ? number_format($avgConfidence * 100, 0) . '%' : '—', 'color' => 'text-amber-400'],
        ] as $kpi)
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2">{{ $kpi['label'] }}</p>
            <p class="text-2xl font-bold {{ $kpi['color'] }}">{{ $kpi['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2">Total Words Generated</p>
            <p class="text-xl font-bold text-white">{{ number_format($totalWords) }}</p>
        </div>
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2">Scheduled</p>
            <p class="text-xl font-bold text-blue-400">{{ $scheduled }}</p>
        </div>
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <p class="text-[10px] text-gray-500 uppercase tracking-wider mb-2">Generating Now</p>
            <p class="text-xl font-bold text-ink">{{ $generating }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-6">

        {{-- Category Breakdown --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <h3 class="text-sm font-semibold text-white mb-4">By Category</h3>
            <div class="space-y-3">
                @php
                    $catColors = ['Technology' => 'bg-ink', 'Business' => 'bg-emerald-500', 'Science' => 'bg-amber-500', 'Marketing' => 'bg-pink-500', 'Health' => 'bg-red-400'];
                    $maxCat = max(1, $categoryBreakdown->max());
                @endphp
                @foreach($categoryBreakdown as $cat => $count)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-xs text-gray-400">{{ $cat }}</span>
                        <span class="text-xs text-white font-medium">{{ $count }}</span>
                    </div>
                    <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                        <div class="{{ $catColors[$cat] ?? 'bg-gray-500' }} h-full rounded-full" style="width: {{ ($count / $maxCat) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Writers --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Writers</h3>
            <div class="space-y-3">
                @foreach($writers as $writer)
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-ink-glow rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-[10px] text-ink font-semibold">{{ collect(explode(' ', $writer->name))->map(fn($n) => $n[0])->join('') }}</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-white font-medium">{{ $writer->name }}</p>
                        <p class="text-[10px] text-gray-600">{{ $writer->articles_count }} {{ Str::plural('article', $writer->articles_count) }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Pipeline --}}
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <h3 class="text-sm font-semibold text-white mb-4">Pipeline</h3>
            <div class="space-y-3">
                @php
                    $pipeline = [
                        ['status' => 'Draft', 'count' => $drafts, 'color' => 'bg-gray-500'],
                        ['status' => 'Generating', 'count' => $generating, 'color' => 'bg-ink'],
                        ['status' => 'Review', 'count' => $inReview, 'color' => 'bg-amber-500'],
                        ['status' => 'Scheduled', 'count' => $scheduled, 'color' => 'bg-blue-500'],
                        ['status' => 'Published', 'count' => $published, 'color' => 'bg-emerald-500'],
                    ];
                @endphp
                @foreach($pipeline as $stage)
                <div class="flex items-center gap-3">
                    <div class="w-2.5 h-2.5 rounded-full {{ $stage['color'] }} flex-shrink-0"></div>
                    <span class="text-xs text-gray-400 flex-1">{{ $stage['status'] }}</span>
                    <span class="text-sm text-white font-semibold">{{ $stage['count'] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent Articles --}}
    <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
        <div class="px-5 py-3.5 border-b border-dark-border flex items-center justify-between">
            <h3 class="text-sm font-semibold text-white">Recent Activity</h3>
            <a href="{{ route('articles') }}" class="text-xs text-ink hover:text-ink-light">View all</a>
        </div>
        @php
            $statusStyles = [
                'draft' => 'bg-gray-800 text-gray-400',
                'generating' => 'bg-indigo-900/30 text-indigo-400',
                'review' => 'bg-amber-900/30 text-amber-400',
                'scheduled' => 'bg-blue-900/30 text-blue-400',
                'published' => 'bg-emerald-900/30 text-emerald-400',
            ];
        @endphp
        <div class="divide-y divide-dark-border">
            @foreach($recentArticles as $article)
            <a href="{{ route('articles.show', $article) }}" class="flex items-center gap-4 px-5 py-3.5 hover:bg-dark-hover transition-colors">
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-white font-medium truncate">{{ $article->title }}</p>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-[10px] text-gray-600">{{ $article->user->name }}</span>
                        <span class="text-[10px] text-gray-700">{{ $article->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
                <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $statusStyles[$article->status] ?? '' }}">{{ ucfirst($article->status) }}</span>
            </a>
            @endforeach
        </div>
    </div>

</x-layout>
