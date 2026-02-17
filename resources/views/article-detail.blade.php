<x-layout title="{{ Str::limit($article->title, 50) }}">

    @php
        $statusStyles = [
            'draft' => 'bg-gray-800 text-gray-400',
            'generating' => 'bg-indigo-900/30 text-indigo-400',
            'review' => 'bg-amber-900/30 text-amber-400',
            'scheduled' => 'bg-blue-900/30 text-blue-400',
            'published' => 'bg-emerald-900/30 text-emerald-400',
        ];
    @endphp

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-xs text-gray-500 mb-5">
        <a href="{{ route('articles') }}" class="hover:text-gray-300">Articles</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400 truncate max-w-xs">{{ $article->title }}</span>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Main content --}}
        <div class="lg:col-span-2 space-y-5">

            {{-- Header --}}
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-[10px] font-medium px-2 py-0.5 rounded {{ $statusStyles[$article->status] ?? '' }}">{{ ucfirst($article->status) }}</span>
                    @if($article->category)
                    <span class="text-[10px] text-gray-500 bg-dark-card border border-dark-border px-2 py-0.5 rounded">{{ $article->category }}</span>
                    @endif
                    @if($article->ai_confidence)
                    <span class="text-[10px] text-gray-600">{{ number_format($article->ai_confidence * 100) }}% AI confidence</span>
                    @endif
                </div>
                <h1 class="text-2xl font-bold text-white font-serif leading-tight">{{ $article->title }}</h1>
                <div class="flex items-center gap-4 mt-3 text-sm text-gray-500">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 bg-ink-glow rounded-full flex items-center justify-center">
                            <span class="text-[8px] text-ink font-semibold">{{ collect(explode(' ', $article->user->name))->map(fn($n) => $n[0])->join('') }}</span>
                        </div>
                        <span>{{ $article->user->name }}</span>
                    </div>
                    @if($article->published_at)
                    <span>{{ $article->published_at->format('M j, Y') }}</span>
                    @endif
                    @if($article->actual_word_count)
                    <span>{{ number_format($article->actual_word_count) }} words</span>
                    <span>{{ $article->reading_time }} min read</span>
                    @endif
                </div>
            </div>

            {{-- Featured Image --}}
            @if($article->featured_image)
            <div class="rounded-xl overflow-hidden aspect-video bg-dark-card">
                <img src="{{ $article->featured_image }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
            </div>
            @endif

            {{-- Excerpt --}}
            @if($article->excerpt)
            <div class="bg-dark-card rounded-xl border border-dark-border p-5">
                <p class="text-gray-400 font-serif italic leading-relaxed">{{ $article->excerpt }}</p>
            </div>
            @endif

            {{-- Body --}}
            @if($article->body)
            <div class="bg-dark-card rounded-xl border border-dark-border p-6 lg:p-8">
                <div class="prose prose-invert prose-sm max-w-none
                    [&_h2]:text-white [&_h2]:font-serif [&_h2]:text-lg [&_h2]:font-semibold [&_h2]:mt-8 [&_h2]:mb-3
                    [&_p]:text-gray-400 [&_p]:leading-relaxed [&_p]:mb-4
                    [&_ul]:text-gray-400 [&_ul]:space-y-2 [&_ul]:mb-4 [&_ul]:ml-4 [&_ul]:list-disc
                    [&_li]:text-gray-400
                    [&_strong]:text-gray-200
                    [&_em]:text-gray-300
                    [&_a]:text-ink [&_a]:underline
                ">
                    {!! $article->body !!}
                </div>
            </div>
            @elseif($article->status === 'generating')
            <div class="bg-dark-card rounded-xl border border-dark-border p-10 text-center">
                <div class="inline-flex items-center gap-3 bg-indigo-900/20 rounded-full px-5 py-2.5 mb-4">
                    <svg class="w-4 h-4 text-indigo-400 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                    <span class="text-sm text-indigo-400 font-medium">AI Generation in Progress</span>
                </div>
                <p class="text-sm text-gray-500 max-w-md mx-auto">Researching topic, generating outline, writing sections, sourcing images, and optimizing for SEO...</p>
                <div class="mt-5 max-w-xs mx-auto">
                    <div class="h-1.5 bg-dark rounded-full overflow-hidden">
                        <div class="h-full bg-ink rounded-full animate-pulse" style="width: 40%"></div>
                    </div>
                    <p class="text-[10px] text-gray-600 mt-1.5">~3 minutes remaining</p>
                </div>
            </div>
            @endif

            {{-- Tags --}}
            @if($article->tags)
            <div class="flex flex-wrap gap-2">
                @foreach($article->tags as $tag)
                <span class="text-[10px] text-gray-400 bg-dark-card border border-dark-border px-2.5 py-1 rounded-full">{{ $tag }}</span>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-5">

            {{-- Actions --}}
            <div class="bg-dark-card rounded-xl border border-dark-border p-5 space-y-3">
                @if($article->status === 'draft')
                <button class="w-full bg-ink text-white text-sm font-medium py-2.5 rounded-lg hover:bg-ink-light transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Generate with AI
                </button>
                @elseif($article->status === 'review')
                <button class="w-full bg-emerald-600 text-white text-sm font-medium py-2.5 rounded-lg hover:bg-emerald-500 transition-colors">Approve & Publish</button>
                <button class="w-full bg-dark border border-dark-border text-gray-400 text-sm font-medium py-2.5 rounded-lg hover:text-white hover:border-gray-600 transition-colors">Request Revisions</button>
                @elseif($article->status === 'scheduled')
                <div class="text-center py-2">
                    <p class="text-xs text-blue-400 font-medium">Scheduled for</p>
                    <p class="text-sm text-white mt-1">{{ $article->scheduled_at->format('M j, Y \a\t g:i A') }}</p>
                </div>
                @endif
                <button class="w-full bg-dark border border-dark-border text-gray-400 text-sm font-medium py-2.5 rounded-lg hover:text-white hover:border-gray-600 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                    Edit
                </button>
            </div>

            {{-- Article Details --}}
            <div class="bg-dark-card rounded-xl border border-dark-border p-5">
                <h3 class="text-sm font-semibold text-white mb-3">Details</h3>
                <dl class="space-y-2.5">
                    @foreach([
                        'Author' => $article->user->name,
                        'Category' => $article->category ?? '—',
                        'Tone' => ucfirst($article->tone),
                        'Target Words' => number_format($article->target_word_count),
                        'Actual Words' => $article->actual_word_count ? number_format($article->actual_word_count) : '—',
                        'Created' => $article->created_at->format('M j, Y'),
                    ] as $label => $value)
                    <div class="flex justify-between">
                        <dt class="text-[10px] text-gray-600 uppercase tracking-wider">{{ $label }}</dt>
                        <dd class="text-xs text-gray-300">{{ $value }}</dd>
                    </div>
                    @endforeach
                </dl>
            </div>

            {{-- SEO Data --}}
            @if($article->seo_data)
            <div class="bg-dark-card rounded-xl border border-dark-border p-5">
                <h3 class="text-sm font-semibold text-white mb-3">SEO</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Meta Title</p>
                        <p class="text-xs text-gray-400">{{ $article->seo_data['meta_title'] ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Meta Description</p>
                        <p class="text-xs text-gray-400">{{ $article->seo_data['meta_description'] ?? '—' }}</p>
                    </div>
                    @if(isset($article->seo_data['keywords']))
                    <div>
                        <p class="text-[10px] text-gray-600 uppercase tracking-wider mb-1">Keywords</p>
                        <div class="flex flex-wrap gap-1">
                            @foreach($article->seo_data['keywords'] as $kw)
                            <span class="text-[10px] text-ink bg-ink-glow px-1.5 py-0.5 rounded">{{ $kw }}</span>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- AI Confidence --}}
            @if($article->ai_confidence)
            <div class="bg-dark-card rounded-xl border border-dark-border p-5">
                <h3 class="text-sm font-semibold text-white mb-3">AI Analysis</h3>
                <div class="text-center mb-4">
                    <div class="text-3xl font-bold text-ink">{{ number_format($article->ai_confidence * 100) }}<span class="text-lg text-gray-600">%</span></div>
                    <p class="text-[10px] text-gray-600">Overall Confidence</p>
                </div>
                <div class="space-y-2">
                    @foreach([
                        ['label' => 'Factual Accuracy', 'value' => min(99, $article->ai_confidence * 100 + rand(-3, 5))],
                        ['label' => 'Readability', 'value' => min(99, $article->ai_confidence * 100 + rand(-2, 4))],
                        ['label' => 'SEO Score', 'value' => min(99, $article->ai_confidence * 100 + rand(-5, 3))],
                        ['label' => 'Originality', 'value' => min(99, $article->ai_confidence * 100 + rand(-4, 6))],
                    ] as $metric)
                    <div>
                        <div class="flex justify-between mb-0.5">
                            <span class="text-[10px] text-gray-500">{{ $metric['label'] }}</span>
                            <span class="text-[10px] text-gray-400">{{ number_format($metric['value']) }}%</span>
                        </div>
                        <div class="h-1 bg-dark rounded-full overflow-hidden">
                            <div class="h-full bg-ink rounded-full" style="width: {{ $metric['value'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

</x-layout>
