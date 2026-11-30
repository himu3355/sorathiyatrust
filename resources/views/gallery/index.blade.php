@extends('layouts.app')

@section('title', 'તસવીર અને વીડિયો ગેલેરી - શ્રી દશા સોરઠિયા વણિક જ્ઞાતિ સમાજ (મહાજન), રાજકોટ')
@section('meta_description', 'શ્રી દશા સોરઠિયા વણિક જ્ઞાતિ સમાજ મહાજન રાજકોટ તસવીર અને વીડિયો ગેલેરી. સમાજના મહોત્સવો,
    સ્નેહમિલન અને પ્રસંગોની યાદો.')

@section('content')
    <x-page-header icon="fa-solid fa-images" title="તસવીર અને વીડિયો ગેલેરી (Media Gallery)"
        subtitle="સમાજના મહોત્સવો, સ્નેહમિલન અને સાંસ્કૃતિક આયોજનોની યાદો" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{
        modalOpen: false,
        modalType: 'image',
        modalTitle: '',
        modalSrc: '',
        modalImages: [],
        currentIndex: 0,
        touchStartX: 0,
        scrollActiveThumb() {
            this.$nextTick(() => {
                if (this.$refs.imageScroller) {
                    this.$refs.imageScroller.scrollTop = 0;
                }
                const el = document.getElementById('gallery-thumb-' + this.currentIndex);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                }
            });
        },
        openImages(images, title, startIndex = 0) {
            if (!images || images.length === 0) return;
            this.modalType = 'image';
            this.modalImages = images;
            this.currentIndex = startIndex;
            this.modalSrc = images[startIndex] || '';
            this.modalTitle = title;
            this.modalOpen = true;
            this.scrollActiveThumb();
        },
        prevImage() {
            if (this.modalImages.length <= 1) return;
            this.currentIndex = (this.currentIndex - 1 + this.modalImages.length) % this.modalImages.length;
            this.modalSrc = this.modalImages[this.currentIndex];
            this.scrollActiveThumb();
        },
        nextImage() {
            if (this.modalImages.length <= 1) return;
            this.currentIndex = (this.currentIndex + 1) % this.modalImages.length;
            this.modalSrc = this.modalImages[this.currentIndex];
            this.scrollActiveThumb();
        },
        selectImage(index) {
            if (index < 0 || index >= this.modalImages.length) return;
            this.currentIndex = index;
            this.modalSrc = this.modalImages[index];
            this.scrollActiveThumb();
        },
        handleSwipe(endX) {
            const diff = this.touchStartX - endX;
            if (Math.abs(diff) < 40) return;
            if (diff > 0) {
                this.nextImage();
            } else {
                this.prevImage();
            }
        },
        openVideo(embedUrl, title) {
            this.modalType = 'video';
            this.modalImages = [];
            this.currentIndex = 0;
            this.modalSrc = embedUrl;
            this.modalTitle = title;
            this.modalOpen = true;
        },
        closeModal() {
            this.modalOpen = false;
            this.modalSrc = '';
            this.modalImages = [];
            this.currentIndex = 0;
        }
    }">

        <!-- Filter Tabs & Category Bar -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-8">
            <!-- Media Type Tabs -->
            <div
                class="flex items-center gap-1.5 sm:gap-2 bg-slate-200/80 p-1.5 rounded-2xl text-[11px] sm:text-sm font-bold w-full md:w-auto">
                <a href="{{ route('gallery.index', ['type' => 'all', 'category' => $selectedCategory]) }}"
                    class="flex-1 md:flex-initial text-center px-2.5 sm:px-5 py-2 sm:py-2.5 rounded-xl whitespace-nowrap transition-all {{ $type === 'all' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-700 hover:text-slate-900' }}">
                    🖼️ તમામ (All)
                </a>
                <a href="{{ route('gallery.index', ['type' => 'image', 'category' => $selectedCategory]) }}"
                    class="flex-1 md:flex-initial text-center px-2.5 sm:px-5 py-2 sm:py-2.5 rounded-xl whitespace-nowrap transition-all {{ $type === 'image' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-700 hover:text-slate-900' }}">
                    📷 તસવીરો (Photos)
                </a>
                <a href="{{ route('gallery.index', ['type' => 'video', 'category' => $selectedCategory]) }}"
                    class="flex-1 md:flex-initial text-center px-2.5 sm:px-5 py-2 sm:py-2.5 rounded-xl whitespace-nowrap transition-all {{ $type === 'video' ? 'bg-amber-600 text-white shadow-xs' : 'text-slate-700 hover:text-slate-900' }}">
                    🎥 વીડિયો (Videos)
                </a>
            </div>

            <!-- Categories Filter -->
            @if ($categories->count() > 0)
                <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider font-gujarati">કેટેગરી:</span>
                    <a href="{{ route('gallery.index', ['type' => $type, 'category' => 'all']) }}"
                        class="px-3 py-1 rounded-lg text-xs font-bold transition-colors border {{ empty($selectedCategory) || $selectedCategory === 'all' ? 'bg-amber-100 text-amber-900 border-amber-300' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100' }}">
                        બધી
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('gallery.index', ['type' => $type, 'category' => $cat]) }}"
                            class="px-3 py-1 rounded-lg text-xs font-bold transition-colors border {{ $selectedCategory === $cat ? 'bg-amber-600 text-white border-amber-600' : 'bg-white text-slate-700 border-slate-200 hover:bg-amber-50 hover:text-amber-800' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Gallery Grid -->
        @if ($items->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach ($items as $item)
                    <div
                        class="bg-white rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col group relative">

                        <!-- Image Media Item -->
                        @if ($item->type === 'image')
                            @php
                                $imageUrls = $item->image_urls;
                                $coverUrl = $imageUrls[0] ?? null;
                                $imageCount = count($imageUrls);
                            @endphp
                            <div class="relative overflow-hidden {{ $coverUrl ? 'cursor-pointer' : '' }} aspect-4/3 bg-slate-900"
                                @if ($coverUrl)
                                    @click="openImages(@js($imageUrls), @js($item->title))"
                                @endif>
                                @if ($coverUrl)
                                    <img src="{{ $coverUrl }}" alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                        loading="lazy">
                                @else
                                    <div
                                        class="w-full h-full gradient-header flex items-center justify-center text-amber-300 font-bold text-lg">
                                        📷 તસવીર
                                    </div>
                                @endif
                                @if ($coverUrl)
                                    <div
                                        class="absolute inset-0 bg-slate-950/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <span
                                            class="w-12 h-12 rounded-full bg-amber-500/90 text-slate-950 flex items-center justify-center text-xl shadow-lg transform group-hover:scale-110 transition-transform">
                                            <i class="fa-solid fa-expand"></i>
                                        </span>
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span
                                        class="px-2.5 py-1 rounded-lg bg-amber-950/80 backdrop-blur-md text-amber-300 text-[10px] font-extrabold border border-amber-400/30">
                                        📷 Photo
                                    </span>
                                </div>
                                @if ($imageCount > 1)
                                    <div class="absolute top-3 right-3">
                                        <span
                                            class="px-2.5 py-1 rounded-lg bg-slate-950/80 backdrop-blur-md text-white text-[10px] font-extrabold border border-white/20 flex items-center gap-1">
                                            <i class="fa-solid fa-layer-group text-amber-400"></i>
                                            {{ $imageCount }} Photos
                                        </span>
                                    </div>
                                @endif
                            </div>
                        @else
                            <!-- Video Media Item -->
                            <div class="relative overflow-hidden cursor-pointer aspect-4/3 bg-slate-900"
                                @click="openVideo('{{ $item->youtube_embed_url }}', '{{ e($item->title) }}')">
                                @if ($item->youtube_thumbnail_url)
                                    <img src="{{ $item->youtube_thumbnail_url }}" alt="{{ $item->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        loading="lazy">
                                @else
                                    <div
                                        class="w-full h-full bg-slate-950 text-red-500 flex items-center justify-center font-bold text-lg">
                                        🎥 YouTube Video
                                    </div>
                                @endif
                                <div
                                    class="absolute inset-0 bg-slate-950/30 group-hover:bg-slate-950/50 transition-colors flex items-center justify-center">
                                    <span
                                        class="w-14 h-14 rounded-full bg-red-600/90 text-white flex items-center justify-center text-2xl shadow-xl transform group-hover:scale-110 transition-transform border border-white/40">
                                        <i class="fa-solid fa-play ms-1"></i>
                                    </span>
                                </div>
                                <div class="absolute top-3 left-3">
                                    <span
                                        class="px-2.5 py-1 rounded-lg bg-red-950/80 backdrop-blur-md text-red-200 text-[10px] font-extrabold border border-red-400/30">
                                        🎥 YouTube
                                    </span>
                                </div>
                            </div>
                        @endif

                        <!-- Card Body -->
                        <div class="p-4 space-y-2 flex-grow">
                            @if ($item->category)
                                <span
                                    class="inline-block px-2.5 py-0.5 rounded-md bg-amber-50 text-amber-900 text-[10px] font-extrabold border border-amber-200/60 font-gujarati">
                                    {{ $item->category }}
                                </span>
                            @endif
                            <h3 class="text-sm font-bold text-slate-900 font-gujarati line-clamp-2 leading-snug">
                                {{ $item->title }}
                            </h3>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-10 flex justify-center">
                {{ $items->links() }}
            </div>
        @else
            <div
                class="bg-white rounded-3xl p-12 text-center text-slate-600 border border-slate-200 shadow-sm space-y-4 font-gujarati">
                <div
                    class="w-16 h-16 mx-auto rounded-full bg-amber-50 text-amber-600 flex items-center justify-center text-2xl">
                    <i class="fa-solid fa-images"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900">કોઈ તસવીર અથવા વીડિયો મળ્યા નથી</h3>
                <p class="text-sm text-slate-600 max-w-md mx-auto">હાલમાં આ શ્રિણીમાં ગેલેરી રેકોર્ડ્સ ઉપલબ્ધ નથી. એડમિન
                    પોર્ટલ પરથી નવી ગેલેરી ઉમેરો.</p>
            </div>
        @endif

        <!-- Lightbox / Video Modal -->
        <div x-show="modalOpen" x-cloak x-transition.opacity
            class="fixed inset-0 z-[100] bg-slate-950/90 backdrop-blur-md flex items-center justify-center p-2 sm:p-6"
            @keydown.escape.window="closeModal()"
            @keydown.arrow-left.window="if (modalOpen && modalType === 'image') prevImage()"
            @keydown.arrow-right.window="if (modalOpen && modalType === 'image') nextImage()">
            <div class="relative w-full max-w-5xl bg-slate-900 rounded-2xl sm:rounded-3xl overflow-hidden shadow-2xl border border-amber-500/30 flex flex-col max-h-[92dvh] sm:max-h-[90dvh]"
                @click.away="closeModal()">

                <!-- Modal Header -->
                <div class="shrink-0 px-3.5 py-2.5 sm:p-4 bg-slate-950 border-b border-slate-800 flex justify-between items-center text-white gap-3">
                    <h3 class="text-sm sm:text-lg font-bold font-gujarati truncate" x-text="modalTitle"></h3>
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <template x-if="modalType === 'image' && modalImages.length > 1">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-800 text-amber-300 text-xs font-bold"
                                x-text="(currentIndex + 1) + ' / ' + modalImages.length"></span>
                        </template>
                        <button @click="closeModal()"
                            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white flex items-center justify-center transition-colors">
                            <i class="fa-solid fa-xmark text-base sm:text-lg"></i>
                        </button>
                    </div>
                </div>

                <!-- Modal Body Wrapper -->
                <div class="relative flex-1 min-h-0 bg-black flex flex-col">
                    <!-- Pinned Left / Right Navigation Buttons -->
                    <template x-if="modalType === 'image' && modalImages.length > 1">
                        <button type="button" @click="prevImage()" aria-label="Previous image"
                            class="absolute left-2 sm:left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-900/85 hover:bg-amber-600 text-white flex items-center justify-center transition-colors border border-white/25 shadow-xl backdrop-blur-sm cursor-pointer">
                            <i class="fa-solid fa-chevron-left text-sm sm:text-base"></i>
                        </button>
                    </template>
                    <template x-if="modalType === 'image' && modalImages.length > 1">
                        <button type="button" @click="nextImage()" aria-label="Next image"
                            class="absolute right-2 sm:right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-900/85 hover:bg-amber-600 text-white flex items-center justify-center transition-colors border border-white/25 shadow-xl backdrop-blur-sm cursor-pointer">
                            <i class="fa-solid fa-chevron-right text-sm sm:text-base"></i>
                        </button>
                    </template>

                    <!-- Scrollable Current Image / Video Container -->
                    <div x-ref="imageScroller"
                        class="flex-1 min-h-0 w-full overflow-y-auto overflow-x-hidden p-2 sm:p-4 sm:px-16 flex"
                        @touchstart.passive="touchStartX = $event.changedTouches[0].screenX"
                        @touchend.passive="handleSwipe($event.changedTouches[0].screenX)">
                        <template x-if="modalType === 'image'">
                            <img :src="modalSrc" :alt="modalTitle"
                                class="m-auto max-w-full h-auto object-contain rounded-lg sm:rounded-xl shadow-lg select-none">
                        </template>
                        <template x-if="modalType === 'video'">
                            <div class="m-auto w-full aspect-16/9 rounded-xl overflow-hidden shadow-lg">
                                <iframe :src="modalSrc" class="w-full h-full border-0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen></iframe>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Thumbnail Strip for Multiple Images (Scrollbar Hidden) -->
                <template x-if="modalType === 'image' && modalImages.length > 1">
                    <div class="shrink-0 w-full bg-slate-950 border-t border-slate-800 px-2.5 py-2 sm:px-4 sm:py-2.5">
                        <div class="gallery-thumb-strip w-full overflow-x-auto overflow-y-hidden">
                            <div class="w-max min-w-full flex items-center justify-center gap-2 sm:gap-2.5 py-1 px-1">
                                <template x-for="(imgSrc, idx) in modalImages" :key="idx">
                                    <button type="button"
                                        :id="'gallery-thumb-' + idx"
                                        @click="selectImage(idx)"
                                        class="w-12 h-12 sm:w-14 sm:h-14 rounded-lg overflow-hidden shrink-0 border-2 transition-all focus:outline-none cursor-pointer"
                                        :class="currentIndex === idx ? 'border-amber-500 ring-2 ring-amber-500/40 opacity-100 scale-105' : 'border-slate-700 opacity-60 hover:opacity-100'">
                                        <img :src="imgSrc" :alt="modalTitle" class="w-full h-full object-cover" loading="lazy">
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    </div>
@endsection
