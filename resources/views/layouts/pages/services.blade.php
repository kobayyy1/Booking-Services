@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Hero Section -->
        <div class="bg-blue-600 text-white py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-4xl font-bold text-center mb-4">Layanan Kami</h1>
                <p class="text-xl text-center">Layanan terbaik untuk kebutuhan servis kendaraan Anda</p>
            </div>
        </div>

<!-- Services Grid -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Service Card 1 -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-6">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                        </path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Servis Keseluruhan</h3>
                <p class="text-gray-600 mb-4">Pemeriksaan dan perawatan menyeluruh untuk memastikan kondisi motor tetap prima.</p>
                <ul class="text-sm text-gray-500 space-y-1">
                    <li>✓ Cek kondisi mesin</li>
                    <li>✓ Pemeriksaan rem & ban</li>
                    <li>✓ Penyesuaian tekanan angin</li>
                    <li>✓ Pengecekan kelistrikan</li>
                </ul>
                <div class="mt-6">
                    <span class="text-2xl font-bold text-blue-600">Mulai dari Rp 250.000</span>
                </div>
            </div>
        </div>

        <!-- Service Card 2 -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-6">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Ganti Oli</h3>
                <p class="text-gray-600 mb-4">Layanan ganti oli berkualitas untuk menjaga performa mesin tetap optimal.</p>
                <ul class="text-sm text-gray-500 space-y-1">
                    <li>✓ Pemeriksaan level oli & cairan</li>
                    <li>✓ Penggunaan oli berkualitas tinggi</li>
                    <li>✓ Ganti oli mesin</li>
                    <li>✓ Pemeriksaan kebocoran dan sisa oli lama</li>
                </ul>
                <div class="mt-6">
                    <span class="text-2xl font-bold text-green-600">Mulai dari Rp 70.000</span>
                </div>
            </div>
        </div>

        <!-- Service Card 3 -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
            <div class="p-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-2">Cat Body Motor</h3>
                <p class="text-gray-600 mb-4">Pengecatan ulang bodi motor agar terlihat seperti baru.</p>
                <ul class="text-sm text-gray-500 space-y-1">
                    <li>✓ Pengecatan ulang bodi motor agar terlihat baru.</li>
                    <li>✓ Pemilihan warna sesuai keinginan</li>
                    <li>✓ Finishing glossy atau doff</li>
                    <li>✓ Proses pengeringan yang cepat dan rapi</li>
                </ul>
                <div class="mt-6">
                    <span class="text-2xl font-bold text-red-600">Mulai dari Rp 400.000</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="bg-gray-900 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Siap untuk Memesan Servis?</h2>
        <p class="text-xl mb-8">Jadwalkan servis kendaraan Anda secara online dengan mudah dan cepat.</p>
        <a href="{{ route('bookings.index') }}"
            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-300">
            Booking Sekarang
        </a>
    </div>
</div>
@endsection
