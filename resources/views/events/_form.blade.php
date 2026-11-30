<div class="space-y-5">
    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Mempelai Pria <span class="text-rose-500">*</span></label>
            <input type="text" name="mempelai_pria" value="{{ old('mempelai_pria', $event->mempelai_pria) }}" required class="input" placeholder="Nama mempelai pria">
            @error('mempelai_pria') <p class="text-rose-600 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">Mempelai Wanita <span class="text-rose-500">*</span></label>
            <input type="text" name="mempelai_wanita" value="{{ old('mempelai_wanita', $event->mempelai_wanita) }}" required class="input" placeholder="Nama mempelai wanita">
            @error('mempelai_wanita') <p class="text-rose-600 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Tanggal Acara <span class="text-rose-500">*</span></label>
            <input type="date" name="tanggal" value="{{ old('tanggal', $event->tanggal?->format('Y-m-d')) }}" required class="input">
            @error('tanggal') <p class="text-rose-600 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="label">Lokasi</label>
            <input type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}" class="input" placeholder="Contoh: Gedung Serbaguna, Bandung">
        </div>
    </div>

    <div>
        <label class="label">Keterangan</label>
        <textarea name="keterangan" rows="3" class="input" placeholder="Contoh: Akad 08.00, resepsi 11.00 – 14.00">{{ old('keterangan', $event->keterangan) }}</textarea>
    </div>
</div>