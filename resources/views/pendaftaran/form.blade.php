<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Formulir Pendaftaran Mahasiswa Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">

                <div class="mb-10">
                    <div class="flex justify-between mb-2">
                        <span
                            class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-indigo-600 bg-indigo-200">Progress</span>
                        <span id="step-indicator"
                            class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full text-indigo-600 bg-indigo-200">Langkah
                            1 dari 4</span>
                    </div>
                    <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-gray-200">
                        <div id="progress-bar" style="width: 25%"
                            class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-indigo-500 transition-all duration-500">
                        </div>
                    </div>
                </div>

                <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data"
                    id="multiStepForm">
                    @csrf

                    <div class="form-step" id="step-1">
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-4">1. Data Identitas Pribadi</h3>
                        <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-4">
                                <x-input-label for="nama_lengkap" :value="__('Nama Lengkap (Sesuai Ijazah)')" />
                                <x-text-input id="nama_lengkap" name="nama_lengkap" type="text"
                                    class="mt-1 block w-full" :value="old('nama_lengkap')" required />
                            </div>

                            <div class="sm:col-span-2">
                                <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                                <select name="jenis_kelamin"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="Pria">Pria</option>
                                    <option value="Wanita">Wanita</option>
                                </select>
                            </div>

                            <div class="sm:col-span-3">
                                <x-input-label for="kewarganegaraan" :value="__('Kewarganegaraan')" />
                                <select name="kewarganegaraan" id="kewarganegaraan"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    onchange="toggleWNA(this.value)">
                                    <option value="WNI">WNI (Warga Negara Indonesia)</option>
                                    <option value="WNA">WNA (Warga Negara Asing)</option>
                                </select>
                            </div>

                            <div class="sm:col-span-3 hidden" id="field_negara">
                                <x-input-label for="nama_negara" :value="__('Sebutkan Nama Negara')" />
                                <x-text-input id="nama_negara" name="nama_negara" type="text" class="mt-1 block w-full"
                                    :value="old('nama_negara')" />
                            </div>
                        </div>
                    </div>

                    <div class="form-step hidden" id="step-2">
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-4">2. Tempat & Tanggal Lahir</h3>
                        <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <x-input-label for="tempat_lahir_provinsi" :value="__('Provinsi Lahir')" />
                                <x-text-input name="tempat_lahir_provinsi" type="text" class="mt-1 block w-full"
                                    required />
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label for="tempat_lahir_kota" :value="__('Kota Lahir')" />
                                <x-text-input name="tempat_lahir_kota" type="text" class="mt-1 block w-full" required />
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label for="tanggal_lahir" :value="__('Tanggal Lahir')" />
                                <x-text-input name="tanggal_lahir" type="date" class="mt-1 block w-full" required />
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label for="agama_id" :value="__('Agama')" />
                                <select name="agama_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach($agamas as $agama)
                                        <option value="{{ $agama->id }}">{{ $agama->nama_agama }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-step hidden" id="step-3">
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-4">3. Alamat Domisili</h3>
                        <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="col-span-full">
                                <x-input-label for="alamat_ktp" :value="__('Alamat Lengkap (KTP)')" />
                                <textarea name="alamat_ktp" rows="2"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required></textarea>
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label for="provinsi_id" :value="__('Provinsi Saat Ini')" />
                                <select name="provinsi_id" id="provinsi_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Provinsi --</option>
                                    @foreach($provinsis as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_provinsi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label for="kabupaten_id" :value="__('Kabupaten/Kota')" />
                                <select name="kabupaten_id" id="kabupaten_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                    <option value="">-- Pilih Kabupaten --</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-step hidden" id="step-4">
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-4">4. Kontak & Unggah Foto</h3>
                        <div class="mt-6 grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                            <div class="sm:col-span-3">
                                <x-input-label for="nomor_hp" :value="__('Nomor Handphone')" />
                                <x-text-input name="nomor_hp" type="text" class="mt-1 block w-full"
                                    onkeypress="return isNumber(event)" required />
                            </div>
                            <div class="sm:col-span-3">
                                <x-input-label for="foto" :value="__('Pas Foto (Max 2MB)')" />
                                <input type="file" name="foto" class="mt-1 block w-full" required>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex justify-between border-t pt-6">
                        <button type="button" id="prevBtn" onclick="changeStep(-1)"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-md transition duration-200">
                            Kembali
                        </button>
                        <button type="button" id="nextBtn" onclick="changeStep(1)"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-md transition duration-200">
                            Berikutnya
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 0; // Langkah saat ini (indeks 0)
        const steps = document.getElementsByClassName("form-step");
        const prevBtn = document.getElementById("prevBtn");
        const nextBtn = document.getElementById("nextBtn");

        // Inisialisasi tampilan awal
        showStep(currentStep);

        function showStep(n) {
            // Tampilkan step yang aktif, sembunyikan yang lain
            for (let i = 0; i < steps.length; i++) {
                steps[i].classList.add("hidden");
            }
            steps[n].classList.remove("hidden");

            // Logika tombol Kembali
            if (n === 0) {
                prevBtn.style.visibility = "hidden"; // Sembunyikan jika di awal
            } else {
                prevBtn.style.visibility = "visible";
            }

            // Logika tombol Berikutnya/Kirim
            if (n === (steps.length - 1)) {
                nextBtn.innerHTML = "Kirim Pendaftaran";
                nextBtn.classList.replace("bg-indigo-600", "bg-green-600");
            } else {
                nextBtn.innerHTML = "Berikutnya";
                nextBtn.classList.replace("bg-green-600", "bg-indigo-600");
            }

            updateProgressBar(n);
        }

        function changeStep(n) {
            // Jika menekan 'Berikutnya', validasi dulu
            if (n === 1 && !validateStep()) return false;

            // Jika langkah terakhir dan menekan 'Kirim'
            if (currentStep + n >= steps.length) {
                document.getElementById("multiStepForm").submit();
                return false;
            }

            currentStep = currentStep + n;
            showStep(currentStep);
        }

        function validateStep() {
            let valid = true;
            let inputs = steps[currentStep].querySelectorAll("input[required], select[required], textarea[required]");

            inputs.forEach(input => {
                if (input.value === "") {
                    input.classList.add("border-red-500");
                    valid = false;
                } else {
                    input.classList.remove("border-red-500");
                }
            });

            if (!valid) alert("Harap lengkapi semua bidang yang wajib diisi!");
            return valid;
        }

        function updateProgressBar(n) {
            let pct = ((n + 1) / steps.length) * 100;
            document.getElementById("progress-bar").style.width = pct + "%";
            document.getElementById("step-indicator").innerHTML = `Langkah ${n + 1} dari ${steps.length}`;
        }

        function toggleWNA(val) {
            document.getElementById('field_negara').classList.toggle('hidden', val !== 'WNA');
        }

        function isNumber(evt) {
            let charCode = (evt.which) ? evt.which : evt.keyCode;
            return !(charCode > 31 && (charCode < 48 || charCode > 57));
        }

        // AJAX Dropdown Kabupaten
        document.getElementById('provinsi_id').addEventListener('change', function () {
            let pId = this.value;
            let kabSelect = document.getElementById('kabupaten_id');
            if (pId) {
                fetch(`/api/kabupaten/${pId}`)
                    .then(res => res.json())
                    .then(data => {
                        kabSelect.innerHTML = '<option value="">-- Pilih Kabupaten --</option>';
                        data.forEach(k => {
                            kabSelect.innerHTML += `<option value="${k.id}">${k.nama_kabupaten}</option>`;
                        });
                    });
            }
        });
    </script>
</x-app-layout>