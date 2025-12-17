<!-- Sertifikat -->
<section id="sertifikat" class="py-20 bg-gradient-to-br from-slate-50 to-gray-100 relative overflow-hidden">
    <!-- Decorative Background Elements -->
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-10 right-10 w-72 h-72 bg-[#fe7f2d] rounded-full mix-blend-multiply filter blur-3xl animate-float"></div>
        <div class="absolute bottom-20 left-20 w-96 h-96 bg-[#233d4d] rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 2s;"></div>
        <div class="absolute top-1/3 left-10 w-80 h-80 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl animate-float" style="animation-delay: 4s;"></div>
    </div>

    <div class="container mx-auto px-6 relative z-10">
        <div class="max-w-7xl mx-auto">
            <!-- Header with Animation -->
            <div class="text-center mb-16 animate-slide-in-up">
                {{-- badge --}}
                <span class="inline-block px-6 py-2 bg-[#233d4d]/10 text-[#233d4d] rounded-full text-sm font-semibold mb-4 border border-[#233d4d]/20">
                    {{ $landingSettings->certificates_header['badge'] ?? '🏆 Sertifikat & Akreditasi' }}
                </span>
                {{-- Title --}}
                <h2 class="text-4xl md:text-6xl font-bold mb-6">
                    <span class="bg-gradient-to-r from-[#233d4d] to-[#fe7f2d] bg-clip-text text-transparent">
                        {{ $landingSettings->certificates_header['title'] ?? 'Penghargaan & Sertifikasi' }}
                    </span>
                </h2>
                {{-- Deskripsi --}}
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    {{ $landingSettings->certificates_header['description'] ?? 'Berbagai sertifikat dan penghargaan yang membuktikan komitmen kami terhadap kualitas layanan kesehatan terbaik' }}
                </p>
            </div>

            <!-- Centered Grid -->
            <div class="flex flex-wrap justify-center gap-6">
                @php
                    $certificates = App\Models\Certificate::orderBy('order')->take(3)->get();
                @endphp
                @foreach($certificates as $index => $certificate)
                <div class="w-80 group animate-scale-in" style="animation-delay: {{ ($index % 6) * 0.1 }}s;">
                    <div class="card-3d">
                        <div class="card-3d-content certificate-card relative bg-white rounded-2xl shadow-lg overflow-hidden border-4 border-transparent hover:border-[#fe7f2d]/30 transition-all duration-500">
                            <div class="relative img-zoom-container">
                                <img src="{{ asset('storage/assets/sertifikat/' . $certificate->image_path) }}"
                                     alt="{{ $certificate->title }}"
                                     class="img-zoom w-full">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            </div>
                            <div class="p-6 flex flex-col h-full">
                                <div class="mb-3">
                                    <h3 class="font-bold text-gray-900 text-lg">{{ $certificate->title }}</h3>
                                </div>
                                <div class="flex-grow overflow-hidden">
                                    <p class="text-gray-600 text-sm">{{ $certificate->description ? Str::limit($certificate->description, 150) : 'Certificate' }}</p>
                                </div>
                                <div class="flex items-center justify-between mt-4">
                                    <span class="text-xs text-gray-500 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        Valid
                                    </span>
                                    <a href="{{ asset('storage/assets/sertifikat/' . $certificate->image_path) }}" class="glightbox text-[#fe7f2d] hover:text-[#233d4d] font-semibold text-sm flex items-center gap-1 group cursor-pointer" data-title="{{ htmlspecialchars($certificate->title, ENT_QUOTES) }}" data-description="{{ htmlspecialchars($certificate->description, ENT_QUOTES) }}">
                                        Lihat Detail
                                        <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- View All Button -->
            @if(App\Models\Certificate::count() > 3)
            <div class="text-center mt-16 animate-slide-in-up">
                <button onclick="openAllCertificatesModal()" class="group px-10 py-4 bg-gradient-to-r from-[#fe7f2d] to-[#233d4d] text-white rounded-2xl font-semibold text-lg hover:shadow-2xl transform hover:-translate-y-1 transition-all duration-300 flex items-center gap-3 mx-auto">
                    Lihat Semua Sertifikat
                    <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </button>
            </div>
            @endif
        </div>

    </div>

<!-- All Certificates Modal -->

<div id="all-certificates-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl p-6 max-w-6xl w-full max-h-[90vh] overflow-y-auto relative">

        <button onclick="closeAllCertificatesModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>

        <h3 class="text-2xl font-bold mb-6 text-center">Semua Sertifikat</h3>

        <div class="flex flex-wrap justify-center gap-6">

            @php

                $allCertificates = App\Models\Certificate::orderBy('order')->get();

            @endphp

            @foreach($allCertificates as $index => $certificate)

            <div class="w-80 group animate-scale-in" style="animation-delay: {{ ($index % 6) * 0.1 }}s;">

                <div class="card-3d">

                    <div class="card-3d-content certificate-card relative bg-white rounded-2xl shadow-lg overflow-hidden border-4 border-transparent hover:border-[#fe7f2d]/30 transition-all duration-500">

                        <div class="relative img-zoom-container">

                            <img src="{{ asset('storage/assets/sertifikat/' . $certificate->image_path) }}"

                                 alt="{{ $certificate->title }}"

                                 class="img-zoom w-full">

                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        </div>

                        <div class="p-6 flex flex-col h-full">

                            <div class="mb-3">

                                <h3 class="font-bold text-gray-900 text-lg">{{ $certificate->title }}</h3>

                            </div>

                            <div class="flex-grow overflow-hidden">

                                <p class="text-gray-600 text-sm">{{ $certificate->description ? Str::limit($certificate->description, 150) : 'Certificate' }}</p>

                            </div>

                            <div class="flex items-center justify-between mt-4">

                                <span class="text-xs text-gray-500 flex items-center gap-1">

                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>

                                    </svg>

                                    Valid

                                </span>

                                <a href="{{ asset('storage/assets/sertifikat/' . $certificate->image_path) }}" class="glightbox text-[#fe7f2d] hover:text-[#233d4d] font-semibold text-sm flex items-center gap-1 group cursor-pointer" data-title="{{ htmlspecialchars($certificate->title, ENT_QUOTES) }}" data-description="{{ htmlspecialchars($certificate->description, ENT_QUOTES) }}">

                                    Lihat Detail

                                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>

                                    </svg>

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</div>

</section>
