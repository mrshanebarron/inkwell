<x-layout title="Articles">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-white">Articles</h1>
            <p class="text-sm text-gray-500 mt-1">All generated content</p>
        </div>
        <a href="{{ route('articles.create') }}" class="bg-ink text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-ink-light transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            Generate New
        </a>
    </div>

    <div x-data="{ statusFilter: 'all', categoryFilter: 'all' }" class="space-y-4">
        <div class="flex gap-3">
            <select x-model="statusFilter" class="bg-dark-card border border-dark-border rounded-lg px-3 py-2 text-sm text-gray-300 focus:border-ink outline-none">
                <option value="all">All Statuses</option>
                <option value="draft">Draft</option>
                <option value="generating">Generating</option>
                <option value="review">Review</option>
                <option value="scheduled">Scheduled</option>
                <option value="published">Published</option>
            </select>
            <select x-model="categoryFilter" class="bg-dark-card border border-dark-border rounded-lg px-3 py-2 text-sm text-gray-300 focus:border-ink outline-none">
                <option value="all">All Categories</option>
                <option value="Technology">Technology</option>
                <option value="Business">Business</option>
                <option value="Science">Science</option>
                <option value="Marketing">Marketing</option>
                <option value="Health">Health</option>
            </select>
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

        <div class="space-y-3">
            @foreach($articles as $article)
            <a
                href="{{ route('articles.show', $article) }}"
                x-show="(statusFilter === 'all' || statusFilter === '{{ $article->status }}') && (categoryFilter === 'all' || categoryFilter === '{{ $article->category }}')"
                class="block bg-dark-card rounded-xl border border-dark-border p-5 hover:bg-dark-hover transition-colors"
            >
                <div class="flex items-start gap-4">
                    @if($article->featured_image)
                    <div class="hidden sm:block w-20 h-14 rounded-lg overflow-hidden flex-shrink-0 bg-dark-border">
                        <img src="{{ $article->featured_image }}" alt="" class="w-full h-full object-cover">
                    </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2 mb-1.5">
                            <h3 class="text-white font-medium text-sm truncate">{{ $article->title }}</h3>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $statusStyles[$article->status] ?? '' }}">{{ ucfirst($article->status) }}</span>
                            @if($article->category)
                            <span class="text-[10px] text-gray-500 bg-dark px-2 py-0.5 rounded">{{ $article->category }}</span>
                            @endif
                            @if($article->ai_confidence)
                            <span class="text-[10px] text-gray-600">{{ number_format($article->ai_confidence * 100) }}% confidence</span>
                            @endif
                        </div>
                        @if($article->excerpt)
                        <p class="text-xs text-gray-500 line-clamp-1">{{ $article->excerpt }}</p>
                        @endif
                    </div>
                    <div class="flex-shrink-0 text-right hidden sm:block">
                        <p class="text-xs text-gray-500">{{ $article->user->name }}</p>
                        <p class="text-[10px] text-gray-600 mt-0.5">{{ $article->actual_word_count ? number_format($article->actual_word_count) . ' words' : '—' }}</p>
                        <p class="text-[10px] text-gray-700 mt-0.5">{{ $article->updated_at->format('M j') }}</p>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>

</x-layout>
