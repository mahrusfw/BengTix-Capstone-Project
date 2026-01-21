<x-layouts.admin title="Edit Tipe Tiket">
    <div class="mb-6">
        <h2 class="text-2xl font-bold">Edit Tipe Tiket</h2>
    </div>

    <div class="bg-white rounded-lg shadow p-6 max-w-md">
        <form action="{{ route('admin.ticket-types.update', $ticketType->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-control w-full mb-4">
                <label class="label">
                    <span class="label-text font-semibold">Nama Tipe Tiket <span class="text-error">*</span></span>
                </label>
                {{-- Value diisi dengan data yang lama --}}
                <input type="text" name="name" class="input input-bordered w-full @error('name') input-error @enderror" value="{{ old('name', $ticketType->name) }}" required />
                @error('name')
                    <label class="label">
                        <span class="label-text-alt text-error">{{ $message }}</span>
                    </label>
                @enderror
            </div>

            <div class="flex gap-2 justify-end mt-6">
                <a href="{{ route('admin.ticket-types.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-warning text-white">Update Tipe Tiket</button>
            </div>
        </form>
    </div>
</x-layouts.admin>