<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Pendaftaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border-l-4 border-green-500 text-green-700">
                    <p class="font-bold">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700">
                    <p class="font-bold">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Status Card -->
            @if (Auth::user()->pendaftaran)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pendaftaran Anda</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                            <p class="text-gray-600 text-sm">Nama Lengkap</p>
                            <p class="text-gray-900 font-bold">{{ Auth::user()->pendaftaran->nama_lengkap }}</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                            <p class="text-gray-600 text-sm">Email</p>
                            <p class="text-gray-900 font-bold">{{ Auth::user()->email }}</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                            <p class="text-gray-600 text-sm">Jenis Kelamin</p>
                            <p class="text-gray-900 font-bold">{{ Auth::user()->pendaftaran->jenis_kelamin }}</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg border-l-4 border-blue-500">
                            <p class="text-gray-600 text-sm">Tanggal Lahir</p>
                            <p class="text-gray-900 font-bold">{{ \Carbon\Carbon::parse(Auth::user()->pendaftaran->tanggal_lahir)->format('d-m-Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Detail Pendaftaran Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Pendaftaran</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Tempat Lahir</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->tempat_lahir_kota }}, {{ Auth::user()->pendaftaran->tempat_lahir_provinsi }}
                            </p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Agama</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->agama->nama_agama }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Kewarganegaraan</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->kewarganegaraan }}
                                @if (Auth::user()->pendaftaran->nama_negara)
                                    ({{ Auth::user()->pendaftaran->nama_negara }})
                                @endif
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Status Pernikahan</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->status_menikah }}
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Alamat KTP</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->alamat_ktp }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Provinsi</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->provinsi->nama_provinsi }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Kabupaten/Kota</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->kabupaten->nama_kabupaten }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Kecamatan</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->kecamatan }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Nomor Telepon</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->nomor_telepon ?? 'Tidak ada' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Nomor Handphone</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ Auth::user()->pendaftaran->nomor_hp }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 uppercase tracking-wide">Tanggal Pendaftaran</p>
                            <p class="mt-1 text-lg font-medium text-gray-900">
                                {{ \Carbon\Carbon::parse(Auth::user()->pendaftaran->created_at)->format('d-m-Y H:i') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Foto Card -->
                @if (Auth::user()->pendaftaran->foto)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Foto Profil</h3>
                        <img src="{{ Storage::url(Auth::user()->pendaftaran->foto) }}" alt="Foto Pendaftar" 
                             class="w-32 h-40 object-cover rounded-lg border border-gray-300">
                    </div>
                @endif

                <!-- Aksi -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi</h3>
                    <div class="flex gap-3">
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Edit Profil
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                    <div class="flex flex-col items-center justify-center min-h-96">
                        <svg class="w-24 h-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m0 0h6M6 12a6 6 0 11-12 0 6 6 0 0112 0z"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum Ada Pendaftaran</h3>
                        <p class="text-gray-600 mb-6 text-center">Anda belum mengisi formulir pendaftaran. Silakan klik tombol di bawah untuk mulai.</p>
                        <a href="{{ route('pendaftaran.form') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            Mulai Pendaftaran
                        </a>
                    </div>
                </div>
            @endif
