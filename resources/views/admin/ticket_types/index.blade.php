<x-layouts.admin title="Manajemen Tipe Tiket">
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold">Daftar Tipe Tiket</h2>
        <a href="{{ route('admin.ticket-types.create') }}" class="btn btn-primary text-white">
            + Tambah Tipe Baru
        </a>
    </div>

    @if(session('success'))
    <div role="alert" class="alert alert-success mb-4 text-white">
        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(session('error'))
    <div role="alert" class="alert alert-error mb-4 text-white">
        <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <span>{{ session('error') }}</span>
    </div>
    @endif

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="table w-full">
            <thead class="bg-gray-100">
                <tr>
                    <th class="w-16">No</th>
                    <th>Nama Tipe Tiket</th>
                    <th class="text-center w-40">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ticketTypes as $type)
                <tr>
                    <th>{{ $loop->iteration + $ticketTypes->firstItem() - 1 }}</th>
                    <td class="font-medium">{{ $type->name }}</td>
                    <td class="flex justify-center gap-2">
                        <a href="{{ route('admin.ticket-types.edit', $type->id) }}" class="btn btn-sm btn-warning text-white">Edit</a>
                        
                        <form action="{{ route('admin.ticket-types.destroy', $type->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tipe tiket ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-error text-white">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-gray-500 py-4">Belum ada data tipe tiket.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $ticketTypes->links() }}
    </div>
</x-layouts.admin>