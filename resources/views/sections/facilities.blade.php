<!-- Fasilitas -->
<section id="fasilitas" class="py-20 bg-gradient-to-br from-orange-50 via-white to-blue-50 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute inset-0">
        <div class="absolute top-10 left-10 w-32 h-32 bg-primary/5 rounded-full animate-float"></div>
        <div class="absolute top-20 right-20 w-24 h-24 bg-secondary/10 rounded-full animate-pulse-slow"></div>
        <div class="absolute bottom-20 left-1/4 w-20 h-20 bg-primary/10 rounded-full animate-float" style="animation-delay: 1s;"></div>
        <div class="absolute top-1/3 right-10 w-16 h-16 bg-secondary/15 rounded-full animate-pulse-slow" style="animation-delay: 2s;"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-7xl mx-auto">
            @php
                $facilities = App\Models\Facility::orderBy('order')->get();
                $displayFacilities = $facilities->take(6);
            @endphp

            <!-- Header with Animation -->
            <div class="text-center mb-16 animate-slide-in-up">
                {{-- badge --}}
                <span class="inline-block px-6 py-2 bg-primary/10 text-primary rounded-full text-sm font-semibold mb-4 border border-primary/20">
                    {{ $landingSettings->facilities_header['badge'] ?? 'Fasilitas Terkini' }}
                </span>
                {{-- Title --}}
                <h2 class="text-4xl md:text-6xl font-bold mb-6">
                    <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                        {{ $landingSettings->facilities_header['title'] ?? 'Fasilitas Kami' }}
                    </span>
                </h2>
                {{-- Deskripsi --}}
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    {{ $landingSettings->facilities_header['description'] ?? 'Jelajahi fasilitas modern dan lengkap yang dirancang khusus untuk kenyamanan dan kesehatan Anda' }}
                </p>
            </div>

            <!-- Grid Layout with Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($displayFacilities as $facility)
                <div class="group relative hover-lift rounded-3xl overflow-hidden shadow-xl gradient-border cursor-pointer">
                    <a href="{{ asset('storage/assets/fasilitas/' . $facility->image_path) }}" class="glightbox" data-title="{{ $facility->title }}" data-description="{{ $facility->description }}">
                        <div class="img-zoom-container aspect-[4/3] overflow-hidden">
                            <img src="{{ asset('storage/assets/fasilitas/' . $facility->image_path) }}"
                                 alt="{{ $facility->title }}"
                                 class="img-zoom w-full h-full object-cover">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500">
                            <div class="absolute bottom-0 left-0 right-0 p-6 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <h3 class="text-white text-2xl font-bold mb-2">{{ $facility->title }}</h3>
                                <p class="text-gray-200 text-sm mb-4">{{ $facility->description }}</p>
                                {{-- <button class="px-4 py-2 bg-white text-primary rounded-lg text-sm font-semibold hover:bg-primary hover:text-white transition-colors">
                                    Lihat Detail
                                </button> --}}
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>

            @if($facilities->count() > 6)
            <div class="text-center mt-12">
                <button onclick="openAllFacilitiesModal()" class="px-8 py-4 bg-gradient-to-r from-primary to-primary/90 text-white font-semibold rounded-xl hover:from-primary/90 hover:to-primary shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    Lihat Semua Fasilitas
                </button>
            </div>
            @endif
        </div>
    </div>

    <!-- All Facilities Modal -->
    <div id="all-facilities-modal" class="fixed inset-0 bg-black/95 backdrop-blur-sm hidden z-[100] flex items-center justify-center p-4">
        <div class="relative max-w-7xl max-h-screen bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="p-8">
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-bold text-gray-900">Semua Fasilitas</h2>
                    <button onclick="closeAllFacilitiesModal()" class="bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-full p-2 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-h-96 overflow-y-auto">
                    @foreach($facilities as $facility)
                    <div class="group relative hover-lift rounded-2xl overflow-hidden shadow-lg gradient-border cursor-pointer">
                        <a href="{{ asset('storage/assets/fasilitas/' . $facility->image_path) }}" class="glightbox" data-title="{{ $facility->title }}" data-description="{{ $facility->description }}">
                            <div class="img-zoom-container aspect-[4/3] overflow-hidden">
                                <img src="{{ asset('storage/assets/fasilitas/' . $facility->image_path) }}"
                                     alt="{{ $facility->title }}"
                                     class="img-zoom w-full h-full object-cover">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500">
                                <div class="absolute bottom-0 left-0 right-0 p-4 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                    <h3 class="text-white text-lg font-bold mb-1">{{ $facility->title }}</h3>
                                    <p class="text-gray-200 text-xs mb-2">{{ Str::limit($facility->description, 60) }}</p>
                                    <button class="px-3 py-1 bg-white text-primary rounded text-xs font-semibold hover:bg-primary hover:text-white transition-colors">
                                        Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
        </div>
    </div>
</section>