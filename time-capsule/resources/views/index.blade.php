@extends('layouts')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white border border-slate-200 rounded-[2rem] shadow-xl shadow-slate-200/50 overflow-hidden">
        <div class="divide-y divide-slate-100">
            @forelse ($items as $index => $item)
                <a href="/time/{{ $item['id'] }}" class="group flex items-center p-6 hover:bg-slate-50 transition-all">
                    <span class="w-12 text-xl font-mono text-slate-300 group-hover:text-indigo-500 font-bold transition-colors">
                        {{ str_pad($items->firstItem() + $index, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <div class="flex-grow">
                        <h3 class="text-xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors tracking-tight">
                            {{ $item['name'] }}
                        </h3>
                    </div>
                    <div class="text-right">
                        <span class="text-sm font-black text-slate-400 group-hover:text-indigo-500 transition-colors">
                            {{ $item['year'] }}
                        </span>
                    </div>
                </a>
            @empty
                <div class="p-12 text-center text-slate-400 italic">No capsules found matching your search.</div>
            @endforelse
        </div>
    </div>

    <div class="mt-10 flex flex-col items-center">
        <!-- Append search term to pagination links to preserve the search query during pagination -->
        {{ $items->appends(['search' => request('search')])->links() }}
    </div>
</div>
@endsection