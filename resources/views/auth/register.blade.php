<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#2f4a8a]">
        <div class="w-full max-w-md bg-white rounded-3xl shadow-lg p-8">

            <h2 class="text-center text-xl font-bold text-gray-800">
                Daftar Akun
            </h2>
            <p class="text-center text-sm text-gray-500 mb-6">
                Pilih role dan isi data Anda
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- ROLE -->
                <div class="flex mb-4 rounded-xl overflow-hidden border">
                    <button type="button" onclick="setRole('admin')" id="btnAdmin"
                        class="w-1/2 py-2 text-sm font-medium bg-gray-200">
                        Admin
                    </button>
                    <button type="button" onclick="setRole('user')" id="btnUser"
                        class="w-1/2 py-2 text-sm font-medium bg-blue-700 text-white">
                        Siswa
                    </button>
                </div>

                <input type="hidden" name="role" id="role" value="user">

                <!-- NAMA -->
                <div class="mb-3">
                    <input type="text" name="name" placeholder="Nama"
                        class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <!-- EMAIL -->
                <div class="mb-3">
                    <input type="email" name="email" placeholder="Email"
                        class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <!-- NISN -->
                <div class="mb-3" id="nisnField">
                    <input type="text" name="nisn" placeholder="NISN"
                        class="w-full border rounded-lg px-3 py-2">
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <input type="password" name="password" placeholder="Password"
                        class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <!-- CONFIRM -->
                <div class="mb-4">
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                        class="w-full border rounded-lg px-3 py-2" required>
                </div>

                <button class="w-full bg-blue-700 text-white py-2 rounded-lg">
                    Daftar
                </button>

                <p class="text-center text-sm mt-4">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-blue-600">Login</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        function setRole(role) {
            document.getElementById('role').value = role;

            let adminBtn = document.getElementById('btnAdmin');
            let userBtn = document.getElementById('btnUser');
            let nisnField = document.getElementById('nisnField');

            if (role === 'admin') {
                adminBtn.classList.add('bg-blue-700', 'text-white');
                adminBtn.classList.remove('bg-gray-200');

                userBtn.classList.remove('bg-blue-700', 'text-white');
                userBtn.classList.add('bg-gray-200');

                nisnField.style.display = 'none';
            } else {
                userBtn.classList.add('bg-blue-700', 'text-white');
                userBtn.classList.remove('bg-gray-200');

                adminBtn.classList.remove('bg-blue-700', 'text-white');
                adminBtn.classList.add('bg-gray-200');

                nisnField.style.display = 'block';
            }
        }
    </script>
</x-guest-layout>
