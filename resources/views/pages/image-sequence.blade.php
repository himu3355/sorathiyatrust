@extends('layouts.app')

@section('title', $title . ' - શ્રી દશા સોરઠિયા વણિક જ્ઞાતિ સમાજ (મહાજન), રાજકોટ')

@section('content')
    <x-page-header :icon="$icon" :title="$title" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if ($images->isNotEmpty())
            <div class="space-y-6">
                @foreach ($images as $image)
                    @if ($image->image_url)
                        <div class="overflow-hidden rounded-2xl shadow-sm border border-slate-200 bg-white">
                            <img src="{{ $image->image_url }}"
                                alt="{{ $title }}"
                                class="w-full h-auto block"
                                loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                        </div>
                    @endif
                @endforeach
            </div>
        @else
            <div class="text-center py-16 bg-white rounded-3xl border border-slate-200 shadow-xs">
                <i class="fa-solid fa-images text-4xl text-slate-300 mb-3"></i>
                <p class="text-slate-600 font-medium font-gujarati">હાલમાં કોઈ તસવીર ઉપલબ્ધ નથી.</p>
            </div>
        @endif
    </div>
@endsection
