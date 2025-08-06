@extends('layouts.app')

@section('head')
@endsection

@section('content')
    <!-- Navigation -->



    <!-- Hero Section -->
    <div class="hero-gradient text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
            <div class="md:flex md:items-center md:justify-between">
                <div class="md:w-1/2 mb-10 md:mb-0">
                    <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl lg:text-6xl mb-6">Servis Motor Tanpa Ribet, Cukup Online</h1>
                    <p class="text-xl text-blue-100 mb-8">Pesan servis jadi lebih simpel, tanpa antre dan tanpa repot.</p>
                    <button class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-3 rounded-md text-lg font-semibold">Booking
                        Sekarang</button>
                </div>
                <div class="md:w-1/2">
                    <img src="https://th.bing.com/th/id/OIP.NHcZRW_dI2pE6lurav7-cgHaEn?w=250&h=180&c=7&r=0&o=7&dpr=1.3&pid=1.7&rm=3"
                        alt="Mechanic working on car in modern auto repair shop with tools and equipment"
                        class="rounded-lg shadow-xl" />
                </div>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Layanan Kami</h2>
            <p class="mt-4 text-xl text-gray-500">Layanan terbaik untuk kebutuhan kendaraan Andas</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service Card 1 -->
            <div class="service-card bg-white rounded-lg shadow-md overflow-hidden transition duration-300 ease-in-out">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">Servis keseluruhan</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Pemeriksaan menyeluruh untuk memastikan semua komponen kendaraan berfungsi dengan baik.</p>
                    
                </div>
            </div>

            <!-- Service Card 2 -->
            <div class="service-card bg-white rounded-lg shadow-md overflow-hidden transition duration-300 ease-in-out">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">Ganti oli</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Layanan ganti oli profesional menggunakan pelumas berkualitas tinggi.</p>
                </div>
            </div>

            <!-- Service Card 3 -->
            <div class="service-card bg-white rounded-lg shadow-md overflow-hidden transition duration-300 ease-in-out">
                <div class="p-6">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">Cat Body Motor</h3>
                    </div>
                    <p class="text-gray-500 mb-4">Layanan pengecatan ulang body motor untuk tampilan yang lebih bersih, mengkilap, dan baru.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Form Section -->
    <div class="bg-gray-50 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:grid lg:grid-cols-2 lg:gap-8">
                <div class="mb-8 lg:mb-0">
                    <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mb-4">Pesan Servis Sekarang</h2>
                    <p class="text-lg text-gray-500 mb-6">Kami siap membantu Anda dengan waktu servis terbaik.</p>
                    <!-- Reference image from public folder -->
                    <img src=" {{asset('image/halaman2.jpg')}}"
                        alt="Happy customer receiving car keys from mechanic after service completion"
                        class="rounded-lg shadow-md" />
                </div>
                <div class="mb-8 lg:mb-0">
                    <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl mb-4">Servis Mesin Berkualitas</h2>
                    <p class="text-lg text-gray-500 mb-6">Kami hadir untuk menangani kendaraan Anda dengan akurat.</p>
                    <!-- Reference image from public folder -->
                    <img src="{{asset('image/halaman1.jpg')}}"
                        alt="Happy customer receiving car keys from mechanic after service completion"
                        class="rounded-lg shadow-md" />
                </div>
            </div>
        </div>
    </div>



   
@endsection
