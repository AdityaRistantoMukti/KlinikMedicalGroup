<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Klinik Medical Group - Pusat Kesehatan Terpercaya</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            @keyframes float {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-10px); }
            }
            @keyframes pulse-slow {
                0%, 100% { opacity: 1; }
                50% { opacity: 0.7; }
            }
            @keyframes fadeInUp {
                0% { opacity: 0; transform: translateY(30px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            @keyframes slideInUp {
                0% { opacity: 0; transform: translateY(60px); }
                100% { opacity: 1; transform: translateY(0); }
            }
            @keyframes scaleIn {
                0% { opacity: 0; transform: scale(0.8); }
                100% { opacity: 1; transform: scale(1); }
            }
            @keyframes rotateIn {
                0% { opacity: 0; transform: rotate(-10deg) scale(0.8); }
                100% { opacity: 1; transform: rotate(0) scale(1); }
            }
            @keyframes shimmer {
                0% { background-position: -1000px 0; }
                100% { background-position: 1000px 0; }
            }
            .animate-float {
                animation: float 6s ease-in-out infinite;
            }
            .animate-pulse-slow {
                animation: pulse-slow 4s ease-in-out infinite;
            }
            .animate-fade-in-up {
                opacity: 0;
                transform: translateY(30px);
                transition: all 1s ease-out;
            }
            .animate-fade-in-up.animate {
                opacity: 1;
                transform: translateY(0);
            }
            .animate-slide-in-up {
                animation: slideInUp 0.8s ease-out forwards;
            }
            .animate-scale-in {
                animation: scaleIn 0.6s ease-out forwards;
            }
            .animate-rotate-in {
                animation: rotateIn 0.8s ease-out forwards;
            }
            .shimmer {
                background: linear-gradient(90deg, transparent, rgba(254, 127, 45, 0.2), transparent);
                background-size: 1000px 100%;
                animation: shimmer 3s infinite;
            }
            /* 3D Card Effect */
            .card-3d {
                perspective: 1000px;
            }
            .card-3d-content {
                transition: transform 0.6s;
                transform-style: preserve-3d;
            }
            .card-3d:hover .card-3d-content {
                transform: rotateY(10deg) rotateX(5deg);
            }
            /* Masonry Grid */
            .masonry {
                column-count: 3;
                column-gap: 1.5rem;
            }
            .masonry-item {
                break-inside: avoid;
                margin-bottom: 1.5rem;
            }
            @media (max-width: 1024px) {
                .masonry {
                    column-count: 2;
                }
            }
            @media (max-width: 640px) {
                .masonry {
                    column-count: 1;
                }
            }
            /* Image Zoom on Hover */
            .img-zoom-container {
                overflow: hidden;
            }
            .img-zoom {
                transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            }
            .img-zoom-container:hover .img-zoom {
                transform: scale(1.1);
            }
            /* Stagger Animation Delay */
            .stagger-1 { animation-delay: 0.1s; }
            .stagger-2 { animation-delay: 0.2s; }
            .stagger-3 { animation-delay: 0.3s; }
            .stagger-4 { animation-delay: 0.4s; }
            .stagger-5 { animation-delay: 0.5s; }
            .stagger-6 { animation-delay: 0.6s; }
        </style>
    @endif
    @livewireStyles
</head>
<body class="bg-white text-gray-900 font-['Inter']">
    @php
        $landingSettings = App\Models\LandingPageSettings::first();
    @endphp
    <!-- Header -->
    <header id="navbar" class="bg-primary/95 backdrop-blur-md shadow-lg fixed top-0 left-0 right-0 z-50 transform -translate-y-full transition-transform duration-300">
        <nav class="container mx-auto px-6 py-2 flex justify-between items-center">
            <div class="flex items-center space-x-4 md:ml-[150px] lg:ml-[100px] ">
                <div class="w-10 h-10 md:w-14 md:h-14 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center hover:bg-white/30 transition-all duration-300 overflow-hidden">
                    <img src="{{ asset($landingSettings->navbar['logo_path'] ?? 'storage/assets/fasilitas/LOGO.jpg') }}" alt="{{ $landingSettings->navbar['brand_text'] ?? 'Klinik Medical Group' }} Logo" class="w-full h-full object-cover">
                </div>
                <div class="text-lg md:text-xl font-bold text-white font-['Poppins'] tracking-wide hidden sm:block">{{ $landingSettings->navbar['brand_text'] ?? 'Klinik Medical Group' }}</div>
            </div>
            <ul class="hidden md:flex space-x-10">
                @foreach($landingSettings->navbar['menu_items'] ?? [] as $item)
                    <li><a href="javascript:void(0)" onclick="scrollToSection('{{ $item['href'] }}')" class="text-white/90 hover:text-white hover:bg-white/20 hover:border-b-2 hover:border-white px-3 py-2 rounded-lg transition-all duration-300 font-medium text-sm uppercase tracking-wider">{{ $item['text'] }}</a></li>
                @endforeach
            </ul>
            <button class="md:hidden text-white p-2 hover:bg-white/10 rounded-lg transition-colors duration-300" onclick="toggleMenu()">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </nav>
        <div id="mobile-menu" class="hidden md:hidden bg-primary border-t border-secondary">
            <ul class="px-6 py-6 space-y-4">
                @foreach($landingSettings->navbar['menu_items'] ?? [] as $item)
                    <li><a href="javascript:void(0)" onclick="scrollToSection('{{ $item['href'] }}'); toggleMenu()" class="block text-white/90 hover:text-white transition-colors duration-300 font-medium text-sm uppercase tracking-wider py-3">{{ $item['text'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-br from-primary/5 via-white to-secondary/10 py-20 overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-20 left-10 w-20 h-20 bg-primary/10 rounded-full animate-float"></div>
            <div class="absolute top-40 right-20 w-16 h-16 bg-secondary/20 rounded-full animate-pulse-slow"></div>
            <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-primary/15 rounded-full animate-float" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/3 right-10 w-8 h-8 bg-secondary/25 rounded-full animate-pulse-slow" style="animation-delay: 2s;"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
                <div class="space-y-6">
                    <!-- Badge -->
                    <div class="inline-flex items-center px-4 py-2 bg-primary/10 text-primary rounded-full text-sm font-medium border border-primary/20">
                        {{-- <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg> --}}
                        {{ $landingSettings->hero['badge'] ?? 'Pusat Kesehatan Modern' }}
                    </div>

                    <!-- Title -->
                    <h1 class="text-4xl md:text-6xl font-bold text-gray-900 font-['Poppins'] leading-tight">
                        <span class="bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">
                            {{ $landingSettings->hero['title'] ?? 'Klinik Medical Group' }}
                        </span>
                        <br>
                        {{-- Sub Title --}}
                        <span class="text-2xl md:text-3xl font-light text-gray-600">{{ $landingSettings->hero['subtitle'] ?? 'Kesehatan Anda Prioritas Kami' }}</span>
                    </h1>

                    <!-- Description -->
                    <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-lg">
                        {{ $landingSettings->hero['description'] ?? 'Pusat kesehatan modern dengan layanan medis berkualitas tinggi, tim dokter profesional, dan pendekatan holistik untuk kesejahteraan Anda.' }}
                    </p>

                    <!-- Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4">
                        @foreach($landingSettings->hero['buttons'] ?? [] as $button)
                            @if(($button['type'] ?? 'active') === 'active')
                                <a href="javascript:void(0)" onclick="scrollToSection('{{ $button['href'] }}')" class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-primary to-primary/90 text-white font-semibold rounded-xl hover:from-primary/90 hover:to-primary shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                                    <svg class="w-5 h-5 mr-3 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                    {{ $button['text'] }}
                                    <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            @else
                                <a href="javascript:void(0)" onclick="scrollToSection('{{ $button['href'] }}')" class="group inline-flex items-center px-8 py-4 border-2 border-primary/30 text-primary font-semibold rounded-xl hover:bg-primary hover:text-white hover:border-primary transition-all duration-300 shadow-md hover:shadow-lg">
                                    <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    {{ $button['text'] }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <!-- Hero Image -->
                <div class="relative">
                    <div class="relative z-10">
                        <img src="{{ $landingSettings->hero['image_path'] ?? 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80' }}" alt="Dokter Profesional" class="w-full h-auto rounded-2xl shadow-2xl transform hover:scale-105 transition-transform duration-500">
                        @foreach($landingSettings->hero['floating_elements'] ?? [] as $index => $element)
                            @if($index == 0)
                                <!-- Floating Card -->
                                <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl p-4 animate-float" style="animation-delay: 0.5s;">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="text-sm font-semibold text-gray-900">{{ $element['text'] }}</div>
                                            <div class="text-xs text-gray-600">{{ $element['subtext'] }}</div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($index == 1)
                                <!-- Another Floating Element -->
                                <div class="absolute -top-6 -right-6 bg-primary text-white rounded-xl shadow-xl p-4 animate-pulse-slow">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold">{{ $element['text'] }}</div>
                                        <div class="text-xs">{{ $element['subtext'] }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    <!-- Background Pattern -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/10 to-secondary/10 rounded-2xl transform rotate-3 scale-105 -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto">
                <div class="grid md:grid-cols-3 gap-8">
                    @foreach($landingSettings->stats ?? [] as $index => $stat)
                        @php
                            $colors = ['primary', 'secondary', 'green'];
                            $color = $colors[$index % count($colors)] ?? 'primary';
                        @endphp
                        <div class="group relative bg-gradient-to-br from-{{ $color }}/5 to-{{ $color }}/10 rounded-2xl p-8 border border-{{ $color }}/20 hover:border-{{ $color }}/40 transition-all duration-300 hover:shadow-xl hover:-translate-y-2">
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 bg-{{ $color }}/20 rounded-xl flex items-center justify-center group-hover:bg-{{ $color }}/30 transition-colors duration-300">
                                    @if($stat['icon'] === 'users')
                                        <svg class="w-6 h-6 text-{{ $color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                    @elseif($stat['icon'] === 'user')
                                        <svg class="w-6 h-6 text-{{ $color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    @elseif($stat['icon'] === 'clock')
                                        <svg class="w-6 h-6 text-{{ $color }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    @endif
                                </div>
                                <div class="text-right">
                                    <div class="text-3xl font-bold text-{{ $color }} group-hover:scale-110 transition-transform duration-300">{{ $stat['number'] }}</div>
                                </div>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $stat['text'] }}</h3>
                            <p class="text-gray-600">Deskripsi stat {{ $index + 1 }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Klinik -->
    <section id="profile" class="py-20 relative">
        <div class="absolute inset-0 opacity-20" style="background-image: url('{{ asset('storage/assets/fasilitas/TAMPAK LUAR.jpg') }}'); background-attachment: fixed; background-size: cover; background-position: center; background-repeat: no-repeat;"></div>
        <div class="absolute inset-0 bg-primary/80"></div>
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-6xl mx-auto backdrop-blur-md bg-white/80 rounded-3xl shadow-2xl p-10 md:p-14">                
                <h2 class="text-3xl md:text-5xl font-light mb-12 text-center font-['Poppins'] tracking-wide bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent" style="height:60px;">Tentang Klinik Kami</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto mb-12 rounded-full"></div>
                {{-- Isi --}}
                <div class=" grid md:grid-cols-2 gap-16 items-center">
                    <div class="space-y-6">
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                            </div>
                            <p class="text-lg text-gray-700 leading-relaxed">{{ $landingSettings->profile['text'] ?? 'Klinik Sehat adalah pusat kesehatan modern yang berkomitmen untuk memberikan layanan medis berkualitas tinggi dengan pendekatan holistik. Kami memiliki tim dokter profesional dan fasilitas terkini untuk memastikan kesejahteraan pasien kami.' }}</p>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <p class="text-lg text-gray-700 leading-relaxed">{{ $landingSettings->profile['description'] ?? 'Dengan pengalaman bertahun-tahun, Klinik Sehat telah menjadi pilihan utama masyarakat dalam menjaga kesehatan dan mengatasi berbagai masalah kesehatan dengan solusi yang efektif dan efisien.' }}</p>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <p class="text-lg text-gray-700 leading-relaxed">Kami berkomitmen untuk memberikan pelayanan yang cepat, akurat, dan penuh perhatian kepada setiap pasien, dengan menggunakan teknologi terkini dan metode pengobatan terdepan.</p>
                        </div>
                    </div>
                    {{-- Gambar klinik --}}
                    <div class="flex justify-center">
                        <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-2xl p-6 hover:shadow-3xl transform hover:scale-105 transition-all duration-500 max-w-xl">
                            <img src="{{ asset($landingSettings->profile['image_path'] ?? 'storage/assets/fasilitas/TAMPAK LUAR.jpg') }}" alt="Klinik Sehat" class="w-full h-auto rounded-xl">
                            {{-- Deskripsi --}}
                            <div class="mt-4 text-center">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">Fasilitas Modern</h3>
                                <p class="text-gray-600">Bangunan klinik dengan desain yang nyaman dan fasilitas lengkap</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas -->
    @include('sections.facilities')

    <!-- Sertifikat -->
    @include('sections.certificates')

    <!-- Pelayanan -->
    <section id="services" class="py-20 bg-gradient-to-br from-blue-50 via-white to-purple-50 relative overflow-hidden">
        <!-- Decorative Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-32 h-32 bg-primary/5 rounded-full animate-float"></div>
            <div class="absolute top-20 right-20 w-24 h-24 bg-secondary/10 rounded-full animate-pulse-slow"></div>
            <div class="absolute bottom-20 left-1/4 w-20 h-20 bg-primary/10 rounded-full animate-float" style="animation-delay: 1s;"></div>
            <div class="absolute top-1/3 right-10 w-16 h-16 bg-secondary/15 rounded-full animate-pulse-slow" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-10 right-1/3 w-28 h-28 bg-gradient-to-br from-primary/5 to-secondary/5 rounded-full animate-float" style="animation-delay: 3s;"></div>
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="text-3xl md:text-5xl font-light mb-12 text-gray-900 font-['Poppins'] tracking-wide animate-fade-in-up bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">{{ $landingSettings->services ? 'Layanan Kesehatan' : 'Layanan Kesehatan' }}</h2>
                <div class="w-24 h-1 bg-gradient-to-r from-primary to-secondary mx-auto mb-12 rounded-full animate-fade-in-up" style="animation-delay: 0.2s;"></div>
                <div class="animate-fade-in-up" style="animation-delay: 0.4s;">
                    <livewire:services />
                </div>
            </div>
        </div>
    </section>

    <!-- Jadwal Dokter -->
    <section id="doctors" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="max-w-6xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl font-light mb-12 text-gray-900 font-['Poppins'] tracking-wide">Tim Dokter Profesional</h2>
                <div class="w-20 h-1 bg-primary mx-auto mb-12 rounded-full"></div>
                <livewire:doctors />
            </div>
        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-20">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-16 mb-16">
                {{-- Profile --}}
                <div class="md:col-span-2">
                    {{-- Title --}}
                    <h3 class="text-3xl font-light font-['Poppins'] mb-6 text-white">{{ $landingSettings->footer['profile_title'] ?? 'Klinik Medical Group' }}</h3>
                    {{-- Description --}}
                    <p class="text-slate-300 text-lg leading-relaxed mb-8 max-w-md">{{ $landingSettings->footer['profile_desc'] ?? 'Pusat kesehatan modern dengan layanan medis berkualitas dan pendekatan holistik untuk kesejahteraan Anda.' }}</p>
                    {{-- Sosmed --}}
                    <div class="flex space-x-6">
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-primary transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-primary transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/>
                            </svg>
                        </a>
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-primary transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                    </div>
                </div>
                {{-- Service --}}
                <div>
                    {{-- Title --}}
                    <h4 class="text-xl font-light font-['Poppins'] mb-8 text-white">Layanan</h4>
                    {{-- List --}}
                    <ul class="space-y-4 text-slate-300">
                        @foreach($landingSettings->footer['services_list'] ?? [] as $service)
                            <li><a href="#services" class="hover:text-secondary transition-colors duration-300 text-base">{{ $service }}</a></li>
                        @endforeach
                    </ul>
                </div>
                {{-- Contact --}}
                <div>
                    {{-- Title --}}
                    <h4 class="text-xl font-light font-['Poppins'] mb-8 text-white">Kontak</h4>
                    <ul class="space-y-4 text-slate-300">
                        {{-- List --}}
                        @foreach($landingSettings->footer['contacts'] ?? [] as $contact)
                            <li class="flex items-start">
                                @if($contact['type'] === 'address')
                                    <svg class="w-5 h-5 mr-3 mt-0.5 text-secondary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <div>
                                        <p class="text-base">{{ $contact['value'] }}</p>
                                        <p class="text-sm text-slate-400">Jakarta Selatan</p>
                                    </div>
                                @elseif($contact['type'] === 'phone')
                                    <svg class="w-5 h-5 mr-3 text-green-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    <span class="text-base">{{ $contact['value'] }}</span>
                                @elseif($contact['type'] === 'email')
                                    <svg class="w-5 h-5 mr-3 text-secondary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="text-base">{{ $contact['value'] }}</span>
                                @elseif($contact['type'] === 'time')
                                    <svg class="w-5 h-5 mr-3 text-yellow-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-base">{{ $contact['value'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="border-t border-slate-700 pt-12">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <p class="text-slate-400 text-base">&copy; 2024 Klinik Sehat. Dibuat dengan dedikasi untuk kesehatan Anda.</p>
                    <div class="flex space-x-8 mt-6 md:mt-0">
                        {{-- <a href="{{ route('admin.doctors') }}" class="text-slate-400 hover:text-secondary transition-colors duration-300 text-sm font-medium">Admin Panel</a> --}}
                        <a href="#" class="text-slate-400 hover:text-secondary transition-colors duration-300 text-sm font-medium">Privacy Policy</a>
                        <a href="#" class="text-slate-400 hover:text-secondary transition-colors duration-300 text-sm font-medium">Terms of Service</a>
                        <a href="#" class="text-slate-400 hover:text-secondary transition-colors duration-300 text-sm font-medium">Support</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <script>
        function toggleMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        function scrollToSection(sectionId) {
            const element = document.getElementById(sectionId);
            if (element) {
                element.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        // Navbar scroll behavior
        let lastScrollTop = 0;
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;

            if (scrollTop > 50) {
                navbar.classList.remove('-translate-y-full');
                navbar.classList.add('translate-y-0');
            } else {
                navbar.classList.add('-translate-y-full');
                navbar.classList.remove('translate-y-0');
            }

            lastScrollTop = scrollTop;
        });

        // Animation on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.animate-fade-in-up').forEach(el => observer.observe(el));


        // All Facilities Modal functions
        function openAllFacilitiesModal() {
            document.getElementById('all-facilities-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeAllFacilitiesModal() {
            document.getElementById('all-facilities-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close all facilities modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAllFacilitiesModal();
            }
        });

        // Close all facilities modal on click outside
        document.getElementById('all-facilities-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAllFacilitiesModal();
            }
        });


        // All Certificates Modal functions
        function openAllCertificatesModal() {
            console.log('Opening certificates modal');
            document.getElementById('all-certificates-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeAllCertificatesModal() {
            console.log('Closing certificates modal');
            document.getElementById('all-certificates-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // Close all certificates modal on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeAllCertificatesModal();
            }
        });

        // Close all certificates modal on click outside
        document.getElementById('all-certificates-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeAllCertificatesModal();
            }
        });


        // Intersection Observer for certificates scroll animations
        const certificateObserverOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const certificateObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    console.log('Animating certificate element:', entry.target.className);
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0) scale(1)';
                }
            });
        }, certificateObserverOptions);

        // Observe certificate animated elements when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            console.log('Certificates section DOM loaded');
            const certificateAnimatedElements = document.querySelectorAll('.animate-scale-in, .animate-slide-in-up');
            console.log('Found', certificateAnimatedElements.length, 'certificate animated elements');
            certificateAnimatedElements.forEach(el => {
                el.style.opacity = '0';
                certificateObserver.observe(el);
            });
        });
    </script>
    @livewireScripts
</body>
</html>
