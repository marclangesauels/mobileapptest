<div class="min-h-screen bg-slate-50 p-6">
    {{-- Header managed by NativePHP top-bar --}}      
    <main>
        @if($workplaces->isEmpty())
            <div class="text-center py-12 bg-white rounded-2xl shadow-sm border border-slate-100">
                <div class="text-slate-400 mb-3">
                    <svg class="h-12 w-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-slate-900">No Workplaces Found</h3>
                <p class="text-slate-500 mt-1">Workplaces will appear here once synchronized.</p>
            </div>
        @else
            <div class="grid gap-4">
                @foreach($workplaces as $workplace)
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100 active:scale-95 transition-transform">
                        <h2 class="font-semibold text-lg text-slate-900">{{ $workplace->name }}</h2>
                        <div class="text-slate-500 text-sm mt-1">
                            ID: {{ $workplace->remote_id ?? 'Local' }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </main>
</div>
