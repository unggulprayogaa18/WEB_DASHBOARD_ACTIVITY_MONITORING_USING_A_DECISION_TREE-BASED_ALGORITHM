<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Warga Belajar</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap'); body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-gray-100">

<div class="container mx-auto p-8">
    <div class="flex items-center mb-6">
        <a href="{{ route('admin.wargabelajar.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        </a>
        <h1 class="text-3xl font-bold text-gray-800">Edit Data Warga Belajar</h1>
    </div>

    <div class="bg-white p-8 rounded-xl shadow-lg">
        <form action="{{ route('admin.wargabelajar.update', $wargaBelajar->id) }}" method="POST">
            @csrf
            @method('PUT') <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Biodata Warga Belajar</h2>
            <div class="mb-4">
                <label for="nama_lengkap" class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap:</label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" value="{{ old('nama_lengkap', $wargaBelajar->nama_lengkap) }}" class="shadow-sm border rounded-md w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-teal-500 @error('nama_lengkap') border-red-500 @enderror" required>
                @error('nama_lengkap')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat:</label>
                <textarea name="alamat" id="alamat" rows="3" class="shadow-sm border rounded-md w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-teal-500 @error('alamat') border-red-500 @enderror">{{ old('alamat', $wargaBelajar->alamat) }}</textarea>
                @error('alamat')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
            </div>

            <hr class="my-8">

            <h2 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">Informasi Akun Login</h2>
            <div class="mb-4">
                <label for="username" class="block text-gray-700 text-sm font-bold mb-2">Username:</label>
                <input type="text" name="username" id="username" value="{{ old('username', $wargaBelajar->user->username) }}" class="shadow-sm border rounded-md w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-teal-500 @error('username') border-red-500 @enderror" required>
                @error('username')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
            </div>

            <div class="mb-4">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password Baru:</label>
                <input type="password" name="password" id="password" class="shadow-sm border rounded-md w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-teal-500 @error('password') border-red-500 @enderror" placeholder="Kosongkan jika tidak ingin diubah">
                @error('password')<p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>@enderror
            </div>

            <div class="mb-6">
                <label for="password_confirmation" class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password Baru:</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="shadow-sm border rounded-md w-full py-2 px-3 focus:outline-none focus:ring-2 focus:ring-teal-500">
            </div>

            <div class="flex items-center justify-end mt-8">
                <a href="{{ route('admin.wargabelajar.index') }}" class="font-bold text-sm text-gray-600 hover:text-gray-800 mr-6">Batal</a>
                <button type="submit" class="px-6 py-2 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>