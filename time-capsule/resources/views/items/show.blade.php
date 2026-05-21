@extends('layouts')

@section('title', $item['name'])

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Update the Back to Archive link to use the named route -->
    <a href="{{ route('items.index') }}" class="inline-flex items-center text-sm font-bold text-slate-400 hover:text-indigo-600 mb-8 transition">
        ← BACK TO ARCHIVE
    </a>

    <div class="bg-white rounded-[2.5rem] border border-slate-200 overflow-hidden shadow-2xl shadow-slate-200">
        <div class="h-4 bg-gradient-to-r from-indigo-500 to-purple-600"></div>
        <div class="p-10 md:p-16">
            <div class="mb-10 text-center">
                <span class="inline-block px-4 py-1 bg-slate-900 text-white text-[10px] font-black uppercase tracking-tighter rounded-full mb-4">
                    Authenticated Record
                </span>
                <h2 class="text-5xl font-black text-slate-900 tracking-tighter mb-2">{{ $item['name'] }}</h2>
                <p class="text-indigo-600 font-mono font-bold">TEMPORAL ORIGIN: {{ $item['year'] }}</p>
            </div>

            <div class="space-y-8">
                <div class="bg-slate-50 p-8 rounded-3xl border border-slate-100 relative">
                    <span class="absolute -top-3 left-6 bg-white px-3 text-[10px] font-bold text-slate-400 uppercase tracking-widest border border-slate-100 rounded-full">Manifest Description</span>
                    <p class="text-xl text-slate-700 leading-relaxed italic text-center">
                        "{{ $item['description'] }}"
                    </p>
                </div>

                <div class="flex justify-between items-center text-center gap-4">
                    <div class="flex-1 p-4 bg-white border border-slate-100 rounded-2xl">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">ID No.</p>
                        <p class="text-lg font-bold text-slate-800 tracking-widest">{{ str_pad($item['id'], 5, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    <div class="flex-1 p-4 bg-white border border-slate-100 rounded-2xl">
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Security</p>
                        <p class="text-lg font-bold text-green-500 uppercase tracking-tighter">Decrypted</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection