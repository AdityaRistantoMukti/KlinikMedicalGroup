<div>
    @if($services->count() > 0)
        <div class="grid md:grid-cols-3 gap-8">
            @foreach($services as $service)
                <div class="group bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1 animate-fade-in-up border border-gray-100 text-center" style="animation-delay: {{ $loop->index * 0.1 }}s;">
                    <div class="w-14 h-14 @if($service->name == 'BPJS') bg-gradient-to-br from-blue-100 to-blue-200 @elseif($service->name == 'Inhealth') bg-gradient-to-br from-green-100 to-green-200 @elseif($service->name == 'Dokter Umum') bg-gradient-to-br from-primary/10 to-secondary/10 @elseif($service->name == 'Dokter Gigi') bg-gradient-to-br from-purple-100 to-purple-200 @else bg-gradient-to-br from-red-100 to-red-200 @endif rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300 mx-auto">
                        @if($service->name == 'BPJS')
                            <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                        @elseif($service->name == 'Inhealth')
                            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        @elseif($service->name == 'Dokter Umum')
                            <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                        @elseif($service->name == 'Dokter Gigi')
                            <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l1.09 3.26L16 6.74l-2.91.42L12 13l-1.09-5.84L8 6.74l2.91-.48L12 2z"></path>
                            </svg>
                        @else
                            <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                        @endif
                    </div>
                    <h3 class="text-lg font-semibold mb-3 text-gray-900 @if($service->name == 'BPJS') group-hover:text-blue-600 @elseif($service->name == 'Inhealth') group-hover:text-green-600 @elseif($service->name == 'Dokter Umum') group-hover:text-primary @elseif($service->name == 'Dokter Gigi') group-hover:text-purple-600 @else group-hover:text-red-600 @endif transition-colors duration-300">{{ $service->name }}</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $service->description }}</p>
                    @if($service->price)
                        <p class="text-primary font-semibold text-lg">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="group bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1 animate-fade-in-up border border-gray-100" style="animation-delay: 0s;">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-100 to-blue-200 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-gray-900 group-hover:text-blue-600 transition-colors duration-300">BPJS</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Layanan kesehatan dengan BPJS untuk masyarakat Indonesia dengan akses mudah dan terjangkau.</p>
            </div>
            <div class="group bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1 animate-fade-in-up border border-gray-100" style="animation-delay: 0.1s;">
                <div class="w-14 h-14 bg-gradient-to-br from-green-100 to-green-200 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-gray-900 group-hover:text-green-600 transition-colors duration-300">Inhealth</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Asuransi kesehatan Inhealth untuk perlindungan kesehatan komprehensif dan tenang.</p>
            </div>
            <div class="group bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1 animate-fade-in-up border border-gray-100" style="animation-delay: 0.2s;">
                <div class="w-14 h-14 bg-gradient-to-br from-primary/10 to-secondary/10 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-gray-900 group-hover:text-primary transition-colors duration-300">Dokter Umum</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Konsultasi dengan dokter umum untuk kesehatan primer dan pencegahan penyakit.</p>
            </div>
            <div class="group bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1 animate-fade-in-up border border-gray-100" style="animation-delay: 0.3s;">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-purple-200 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-gray-900 group-hover:text-purple-600 transition-colors duration-300">Dokter Gigi</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Perawatan gigi dan mulut oleh dokter spesialis gigi untuk senyum sehat.</p>
            </div>
            <div class="group bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1 animate-fade-in-up border border-gray-100" style="animation-delay: 0.4s;">
                <div class="w-14 h-14 bg-gradient-to-br from-red-100 to-red-200 rounded-xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold mb-3 text-gray-900 group-hover:text-red-600 transition-colors duration-300">Laboratorium</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Pemeriksaan laboratorium untuk diagnosis akurat dan pemantauan kesehatan.</p>
            </div>
        </div>
    @endif
</div>
