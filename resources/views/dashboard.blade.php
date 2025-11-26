<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="max-w-5xl mx-auto sm:px-6">
        
        <div class="bg-white p-6 rounded-lg shadow md:mt-6">
            <h3 class="text-lg font-semibold mb-4">Upload Berkas</h3>
            <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="file" class="block font-medium text-sm text-gray-700">Pilih Berkas</label>
                <input type="file" name="file" class="block mt-1 w-full" />
                
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Upload
                </button>
            </form>
        </div>
    </div>

   
<div class="bg-white p-6 rounded-md md:mt-6">
    <h3 class="text-lg font-semibold mb-4">Daftar File</h3>
    <table class="border border-collapse border-gray-300 w-full">
        <thead>
            <tr>
                <th class="border border-gray-300 py-2 px-4 text-left">Nama</th>
                <th class="border border-gray-300 py-2 px-4 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach(App\Models\Upload::all() as $file)
                <tr class="border border-gray-300">
                    <td class="border border-gray-300 py-2 px-4">{{ $file->filename }}</td>
                    <td class="border border-gray-300 py-2 px-4">
                        <form action="{{ route('upload.destroy', $file->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus file ini?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="py-1 px-4 bg-red-600 text-white rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="bg-white p-6 rounded-md md:mt-6">
    <h3 class="text-lg font-semibold mb-4">Daftar User</h3>
    <table class="border border-collapse border-gray-300 w-full">
        <thead>
            <tr>
                <th class="border border-gray-300 py-2 px-4 text-left">Nama</th>
                <th class="border border-gray-300 py-2 px-4 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach(App\Models\User::all() as $user)
                <tr class="border border-gray-300">
                    <td class="border border-gray-300 py-2 px-4">{{ $user->name }}</td>
                    <td class="border border-gray-300 py-2 px-4">
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="py-1 px-4 bg-red-600 text-white rounded hover:bg-red-700">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>