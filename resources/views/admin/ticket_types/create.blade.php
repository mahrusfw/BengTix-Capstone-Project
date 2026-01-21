<x-layouts.admin title="Tambah Tipe Tiket">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Tambah Tipe Tiket Baru</h2>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-md">
        <form action="{{ route('admin.ticket-types.store') }}" method="POST">
            @csrf
            <div class="form-control w-full mb-4">
                <label class="label">
                    <span class="label-text font-semibold">Nama Tipe Tiket <span class="text-error">*</span></span>
                </label>
                <input type="text" name="name" placeholder="Contoh: VIP, Reguler, Early Bird" class="input input-bordered w-full @error('name') input-error @enderror" value="{{ old('name') }}" required />
                @error('name')
                    <label class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </label>
                @enderror
                <label class="label">
                    <span class="label-text-alt text-gray-500">Gunakan nama yang singkat dan jelas.</span>
                </label>
            </div>

            <div class="flex gap-2 justify-end mt-6">
                <a href="{{ route('admin.ticket-types.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-primary text-white">Simpan Tipe Tiket</button>
            </div>
        </form>
    </div>
</x-layouts.admin>