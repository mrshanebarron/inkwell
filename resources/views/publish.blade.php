<x-layout title="Publish">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Publish</h1>
        <p class="text-sm text-gray-500 mt-1">Manage publishing endpoints and scheduling</p>
    </div>

    {{-- Endpoints --}}
    <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        @foreach($endpoints as $ep)
        <div class="bg-dark-card rounded-xl border border-dark-border p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm text-white font-medium">{{ $ep['name'] }}</h3>
                <span class="flex items-center gap-1.5 text-[10px] font-medium {{ $ep['status'] === 'connected' ? 'text-emerald-400' : 'text-gray-500' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $ep['status'] === 'connected' ? 'bg-emerald-400' : 'bg-gray-600' }}"></span>
                    {{ ucfirst($ep['status']) }}
                </span>
            </div>
            <p class="text-[10px] text-gray-600 font-mono truncate">{{ $ep['url'] }}</p>
        </div>
        @endforeach
    </div>

    {{-- Published & Scheduled Articles --}}
    <div class="bg-dark-card rounded-xl border border-dark-border overflow-hidden">
        <div class="px-5 py-3.5 border-b border-dark-border">
            <h3 class="text-sm font-semibold text-white">Published & Scheduled</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead><tr class="border-b border-dark-border">
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Article</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Author</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-medium text-gray-500">Endpoint</th>
                    <th class="px-5 py-3 text-right text-xs font-medium text-gray-500">Date</th>
                </tr></thead>
                <tbody>
                    @foreach($articles as $article)
                    <tr class="border-b border-dark-border hover:bg-dark-hover transition-colors">
                        <td class="px-5 py-3">
                            <a href="{{ route('articles.show', $article) }}" class="text-gray-300 font-medium hover:text-white transition-colors">{{ Str::limit($article->title, 50) }}</a>
                            <p class="text-[10px] text-gray-600 mt-0.5">{{ $article->category }}</p>
                        </td>
                        <td class="px-5 py-3 text-gray-500 text-xs">{{ $article->user->name }}</td>
                        <td class="px-5 py-3">
                            @if($article->status === 'published')
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded bg-emerald-900/30 text-emerald-400">Published</span>
                            @else
                            <span class="text-[10px] font-medium px-2 py-0.5 rounded bg-blue-900/30 text-blue-400">Scheduled</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $article->publish_endpoint ?? 'Main Blog' }}</td>
                        <td class="px-5 py-3 text-right text-xs text-gray-500">
                            @if($article->status === 'scheduled')
                            {{ $article->scheduled_at->format('M j, Y g:i A') }}
                            @elseif($article->published_at)
                            {{ $article->published_at->format('M j, Y') }}
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-layout>
