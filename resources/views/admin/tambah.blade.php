@extends('admin.layouts.main')           // Memanggil layout utama bernama main.blade.php
@vite(['resources/css/app.css', 
       'resources/js/app.js'])           // Memuat file yang di-compile Vite (CSS & JS)
@include('admin.layouts.navbar')         // Menampilkan navbar dari folder admin/layouts

<div class="flex min-h-screen bg-yellow-50">   // Layout fleksibel, tinggi 100vh, background kuning muda
  <aside class="w-64 bg-white 
                border-r border-green-300">     // Sidebar lebar 64, background putih, border kanan hijau
    @include('admin.layouts.link')              // Memanggil daftar menu sidebar
  </aside>

  <main class="flex-1 px-10 py-8">              // Area konten utama, mengambil seluruh sisa ruang layar
    <div class="border-b pb-3 mb-4">            // Garis bawah + margin bawah
      <h1 class="text-xl font-bold 
                 text-green-700">Tambahkan Admin</h1>   // Judul halaman (besar & tebal)
    </div>

    <div class="max-w-4xl mx-auto bg-white 
                p-6 rounded-xl shadow 
                border border-green-200">        // Card/form: ukuran max 4xl, tengah, putih, rounded, shadow
      <form action="/tambah" method="POST" 
            class="text-sm">                    // Form POST menuju route /tambah
        @csrf                                    // Token keamanan Laravel (anti CSRF)

        <table class="w-full table-auto 
                      border-collapse">         // Tabel untuk merapikan input
          <tbody class="divide-y 
                        divide-green-200">      // Tabel punya garis penghias antar baris (warna hijau muda)

            <!-- FIELD NAME -->
            <tr>
              <td class="py-2 pr-4 font-semibold 
                         text-green-700 w-40">Name</td>   // Judul field (Name)
              <td>
                <input type="text" name="name" id="name"
                  class="w-full border rounded px-3 py-2 
                         @error('name') border-red-500 @enderror"   // Input + jika error border merah
                  value="{{ old('name') }}" required>               // Mengembalikan input lama kalau validasi gagal
                @error('name')
                  <p class="text-sm text-red-600 mt-1">
                    {{ $message }}</p>            // Menampilkan pesan error validasi (jika ada)
                @enderror
              </td>
            </tr>

            <!-- USERNAME -->
            <tr>
              <td class="py-2 pr-4 font-semibold text-green-700">Username</td>
              <td>
                <input type="text" name="username" id="username"
                  class="w-full border rounded px-3 py-2 
                         @error('username') border-red-500 @enderror"
                  value="{{ old('username') }}" required>
                @error('username')
                  <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
              </td>
            </tr>

            <!-- EMAIL -->
            <tr>
              <td class="py-2 pr-4 font-semibold text-green-700">Email</td>
              <td>
                <input type="email" name="email" id="email"
                  class="w-full border rounded px-3 py-2 
                        @error('email') border-red-500 @enderror"
                  value="{{ old('email') }}" required>
                @error('email')
                  <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
              </td>
            </tr>

            <!-- PASSWORD -->
            <tr>
              <td class="py-2 pr-4 font-semibold text-green-700">Password</td>
              <td>
                <input type="password" name="password" id="password"
                  class="w-full border rounded px-3 py-2 
                         @error('password') border-red-500 @enderror"
                  required>
                @error('password')
                  <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
              </td>
            </tr>

            <!-- ROLE -->
            <tr>
              <td class="py-2 pr-4 font-semibold text-green-700">Role</td>
              <td>
                <select name="level" id="level"
                  class="w-full border rounded px-3 py-2 text-gray-700" required>
                  <option value="admin">Admin</option>     // Role hanya Admin
                </select>
              </td>
            </tr>

          </tbody>
        </table>

        <div class="mt-6 text-right">                 // Tombol berada di sisi kanan
          <button type="submit"
            class="bg-green-600 hover:bg-green-700 
                   text-white font-semibold px-5 py-2 
                   rounded transition-all duration-150 shadow">
            Tambah                                    // Tombol submit form
          </button>
        </div>

      </form>
    </div>
  </main>
</div>
