@extends('layouts.site')

@section('title', 'The Courier - Bago City College')

@section('content')
    <!-- Page Banner -->
    <section class="relative bg-gradient-to-r from-[#002a52] via-[#0056B3] to-[#002a52] text-white overflow-hidden">
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 20% 50%, #F5B800 0%, transparent 40%), radial-gradient(circle at 80% 20%, #F5B800 0%, transparent 35%);"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10 relative">
            <nav class="text-[13px] text-blue-200 mb-2 flex items-center gap-2">
                <a href="{{ route('home') }}" class="hover:text-[#F5B800] transition-colors">Home</a>
                <i class="fas fa-chevron-right text-[9px]"></i>
                <span class="text-[#F5B800] font-semibold">The Courier</span>
            </nav>
            <span class="inline-block text-[#F5B800] text-[11px] font-bold tracking-[0.25em] uppercase mb-2">Campus Publication</span>
            <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">The Courier</h1>
            <p class="text-blue-100 mt-2 max-w-2xl">{{ $module['banner_subtitle'] }}</p>
        </div>
        <div class="h-1.5 bg-gradient-to-r from-[#F5B800] via-[#F5B800] to-[#F5B800]"></div>
    </section>

    <!-- Chronicle Stories -->
    <section class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Courier Posts (Facebook-style) -->
            @if(isset($posts) && $posts->isNotEmpty())
                <div>
                    <div class="max-w-3xl mx-auto space-y-8">
                        @foreach($posts as $post)
                            <article class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden" data-photos='@json($post->photos->pluck("image_url")->values())'>
                                <div class="px-5 pt-5 pb-3 flex items-center gap-3">
                                    <span class="w-10 h-10 rounded-full bg-[#0056B3] text-[#F5B800] flex items-center justify-center font-extrabold text-sm">C</span>
                                    <div>
                                        <h3 class="text-[15px] font-extrabold text-[#002a52] leading-tight">{{ $post->title }}</h3>
                                        <p class="text-[11px] text-gray-400"><i class="fas fa-newspaper mr-1"></i>The Courier @if($post->created_at) · {{ $post->created_at->format('M d, Y') }} @endif</p>
                                    </div>
                                </div>
                                @if($post->description)
                                    <p class="px-5 pb-3 text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $post->description }}</p>
                                @endif
                                @php $count = $post->photos->count(); @endphp
                                @if($count === 1)
                                    <img src="{{ $post->photos->first()->image_url }}" alt="{{ $post->title }}" class="w-full max-h-[480px] object-cover cursor-zoom-in" onclick="openLightbox(this, 0)">
                                @elseif($count > 1)
                                    <div class="grid grid-cols-2 gap-0.5">
                                        @foreach($post->photos->take(4) as $i => $photo)
                                            <div class="relative {{ $count > 4 && $i === 3 ? '' : '' }}">
                                                <img src="{{ $photo->image_url }}" alt="{{ $post->title }}" class="w-full h-44 object-cover cursor-zoom-in" onclick="openLightbox(this, {{ $loop->index }})">
                                                @if($count > 4 && $i === 3)
                                                    <div class="absolute inset-0 bg-black/50 flex items-center justify-center text-white font-extrabold text-lg cursor-pointer" onclick="openLightbox(this, 3)">+{{ $count - 4 }} more</div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                    @if($count > 4)
                                        <div class="grid grid-cols-3 gap-0.5">
                                            @foreach($post->photos->slice(4) as $photo)
                                                <img src="{{ $photo->image_url }}" alt="{{ $post->title }}" class="w-full h-32 object-cover cursor-zoom-in" onclick="openLightbox(this, {{ $loop->index + 4 }})">
                                            @endforeach
                                        </div>
                                    @endif
                                @endif
                                <div class="px-5 py-3 flex items-center gap-4 text-xs text-gray-400 border-t border-gray-50">
                                    <span><i class="fas fa-images mr-1"></i>{{ $count }} photo{{ $count === 1 ? '' : 's' }}</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="bg-white rounded-2xl shadow p-10 text-center max-w-xl mx-auto">
                    <span class="w-16 h-16 mx-auto rounded-2xl bg-[#0056B3] text-[#F5B800] flex items-center justify-center mb-4"><i class="fas fa-newspaper text-2xl"></i></span>
                    <h3 class="text-lg font-extrabold text-gray-800">{{ $module['empty_title'] ?? 'No posts yet' }}</h3>
                    <p class="text-gray-500 mt-2 text-sm">{{ $module['empty_text'] ?? 'The Courier will feature the latest campus stories and announcements soon.' }}</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="courier-lightbox" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/90 p-4" onclick="if(event.target===this)closeLightbox()">
        <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white text-3xl font-bold hover:text-[#F5B800] transition z-10" aria-label="Close">&times;</button>
        <button onclick="lightboxNav(-1)" class="absolute left-3 top-1/2 -translate-y-1/2 text-white text-4xl font-bold hover:text-[#F5B800] transition z-10 px-3" aria-label="Previous">&#8249;</button>
        <button onclick="lightboxNav(1)" class="absolute right-3 top-1/2 -translate-y-1/2 text-white text-4xl font-bold hover:text-[#F5B800] transition z-10 px-3" aria-label="Next">&#8250;</button>
        <div class="max-w-5xl w-full text-center">
            <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[80vh] mx-auto rounded-lg shadow-2xl object-contain">
            <p id="lightbox-count" class="text-white/70 text-sm mt-3"></p>
        </div>
    </div>

    <script>
        var lightboxPhotos = [], lightboxIndex = 0;
        function openLightbox(el, index) {
            var article = el.closest('article');
            lightboxPhotos = JSON.parse(article.dataset.photos || '[]');
            lightboxIndex = Math.min(Math.max(index || 0, 0), lightboxPhotos.length - 1);
            showLightbox();
        }
        function showLightbox() {
            document.getElementById('lightbox-img').src = lightboxPhotos[lightboxIndex];
            document.getElementById('lightbox-count').textContent = (lightboxIndex + 1) + ' / ' + lightboxPhotos.length;
            var lb = document.getElementById('courier-lightbox');
            lb.classList.remove('hidden'); lb.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
        function lightboxNav(dir) {
            lightboxIndex = (lightboxIndex + dir + lightboxPhotos.length) % lightboxPhotos.length;
            showLightbox();
        }
        function closeLightbox() {
            var lb = document.getElementById('courier-lightbox');
            lb.classList.add('hidden'); lb.classList.remove('flex');
            document.getElementById('lightbox-img').src = '';
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function (e) {
            if (document.getElementById('courier-lightbox').classList.contains('flex')) {
                if (e.key === 'Escape') closeLightbox();
                if (e.key === 'ArrowLeft') lightboxNav(-1);
                if (e.key === 'ArrowRight') lightboxNav(1);
            }
        });
    </script>
@endsection
