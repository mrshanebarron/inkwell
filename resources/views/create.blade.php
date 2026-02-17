<x-layout title="Generate Article">

    <div class="flex items-center gap-2 text-xs text-gray-500 mb-5">
        <a href="{{ route('articles') }}" class="hover:text-gray-300">Articles</a>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-400">Generate New</span>
    </div>

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-white">Generate Article</h1>
        <p class="text-sm text-gray-500 mt-1">Describe what you want and let AI write it</p>
    </div>

    <div class="max-w-2xl">
        <form class="space-y-5">

            <div class="bg-dark-card rounded-xl border border-dark-border p-5 space-y-4">
                <h3 class="text-sm font-semibold text-white">Topic & Direction</h3>

                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Title or Topic</label>
                    <input type="text" placeholder="e.g., How remote teams can improve async communication" class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-ink outline-none">
                </div>

                <div>
                    <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Key Points to Cover</label>
                    <textarea rows="3" placeholder="Bullet points or themes the article should address..." class="w-full px-4 py-3 bg-dark border border-dark-border rounded-lg text-sm text-white placeholder-gray-600 focus:border-ink outline-none"></textarea>
                </div>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Category</label>
                        <select class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-gray-300 focus:border-ink outline-none">
                            <option>Technology</option>
                            <option>Business</option>
                            <option>Science</option>
                            <option>Marketing</option>
                            <option>Health</option>
                            <option>Finance</option>
                            <option>Lifestyle</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Tone</label>
                        <select class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-gray-300 focus:border-ink outline-none">
                            <option value="professional">Professional</option>
                            <option value="casual">Casual / Conversational</option>
                            <option value="academic">Academic / Research</option>
                            <option value="creative">Creative / Narrative</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-dark-card rounded-xl border border-dark-border p-5 space-y-4">
                <h3 class="text-sm font-semibold text-white">Generation Settings</h3>

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Target Word Count</label>
                        <select class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-gray-300 focus:border-ink outline-none">
                            <option value="800">Short (~800 words)</option>
                            <option value="1500" selected>Standard (~1,500 words)</option>
                            <option value="2500">Long-form (~2,500 words)</option>
                            <option value="4000">Deep-dive (~4,000 words)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Assign To</label>
                        <select class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-gray-300 focus:border-ink outline-none">
                            <option>Priya Sharma</option>
                            <option>Marcus Chen</option>
                            <option>Elena Volkov</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" checked class="w-4 h-4 rounded border-dark-border bg-dark text-ink focus:ring-ink">
                        <div>
                            <p class="text-sm text-gray-300">Auto-fetch images</p>
                            <p class="text-[10px] text-gray-600">Source relevant images from Unsplash and Pexels</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" checked class="w-4 h-4 rounded border-dark-border bg-dark text-ink focus:ring-ink">
                        <div>
                            <p class="text-sm text-gray-300">Generate SEO metadata</p>
                            <p class="text-[10px] text-gray-600">Auto-create meta title, description, and keywords</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" class="w-4 h-4 rounded border-dark-border bg-dark text-ink focus:ring-ink">
                        <div>
                            <p class="text-sm text-gray-300">Include data citations</p>
                            <p class="text-[10px] text-gray-600">Verify and cite statistical claims with source links</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="bg-dark-card rounded-xl border border-dark-border p-5 space-y-4">
                <h3 class="text-sm font-semibold text-white">Publishing</h3>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Publish Endpoint</label>
                        <select class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-gray-300 focus:border-ink outline-none">
                            <option>Main Blog</option>
                            <option>Medium</option>
                            <option>WordPress</option>
                            <option>Manual / None</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 uppercase tracking-wider mb-1.5">Schedule</label>
                        <select class="w-full px-4 py-2.5 bg-dark border border-dark-border rounded-lg text-sm text-gray-300 focus:border-ink outline-none">
                            <option>Save as draft</option>
                            <option>Publish immediately after review</option>
                            <option>Schedule for later</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex gap-3">
                <button type="button" class="bg-ink text-white text-sm font-medium px-6 py-3 rounded-lg hover:bg-ink-light transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Generate Article
                </button>
                <button type="button" class="bg-dark-card border border-dark-border text-gray-400 text-sm font-medium px-6 py-3 rounded-lg hover:text-white hover:border-gray-600 transition-colors">Save as Draft</button>
            </div>
        </form>
    </div>

</x-layout>
