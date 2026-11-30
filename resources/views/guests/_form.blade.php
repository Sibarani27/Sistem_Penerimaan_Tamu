@if ($errors->any())
    <div class="mb-6 rounded-xl bg-rose-50 text-rose-600 text-sm px-4 py-3">Mohon periksa kembali isian yang ditandai.</div>
@endif

<div class="space-y-6">
    <div>
        <label class="label">Nama Tamu <span class="text-rose-500">*</span></label>
        <input type="text" name="nama" value="{{ old('nama', $guest->nama) }}" required autofocus
               class="input !text-lg !py-3.5 font-semibold" placeholder="Ketik nama tamu...">
        @error('nama') <p class="text-rose-600 text-xs mt-1.5">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="label">Kategori</label>
        <div class="grid grid-cols-3 sm:grid-cols-5 gap-2">
            @foreach (\App\Models\Guest::KATEGORI as $kat)
                <label class="cursor-pointer">
                    <input type="radio" name="kategori" value="{{ $kat }}" class="peer sr-only"
                           @checked(old('kategori', $guest->kategori ?? 'Teman') === $kat)>
                    <div class="flex flex-col items-center gap-1 py-3 rounded-xl bg-slate-50 text-xs font-medium text-slate-500 ring-1 ring-transparent
                                hover:bg-slate-100 peer-checked:bg-blue-50 peer-checked:text-blue-600 peer-checked:ring-blue-500 transition">
                        <span class="text-xl">{{ \App\Models\Guest::IKON_KATEGORI[$kat] }}</span>{{ $kat }}
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Jumlah Orang</label>
            <div class="flex items-center bg-slate-50 rounded-xl p-1.5">
                <button type="button" onclick="ubahJumlah(-1)" class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-slate-500 hover:text-blue-600">
                    <x-icon name="minus" class="w-4 h-4"/>
                </button>
                <input type="number" name="jumlah_orang" id="jumlah_orang" min="1" max="50"
                       value="{{ old('jumlah_orang', $guest->jumlah_orang ?? 1) }}"
                       class="flex-1 min-w-0 bg-transparent text-center font-bold text-lg text-slate-800 outline-none [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                <button type="button" onclick="ubahJumlah(1)" class="w-10 h-10 rounded-lg bg-white shadow-sm flex items-center justify-center text-slate-500 hover:text-blue-600">
                    <x-icon name="plus" class="w-4 h-4"/>
                </button>
            </div>
            @error('jumlah_orang') <p class="text-rose-600 text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label">Hadiah</label>
            <div class="grid grid-cols-3 gap-2">
                @foreach (\App\Models\Guest::HADIAH as $h)
                    <label class="cursor-pointer">
                        <input type="radio" name="hadiah" value="{{ $h }}" class="peer sr-only"
                               @checked(old('hadiah', $guest->hadiah ?? 'Tidak Ada') === $h)>
                        <div class="h-[52px] flex items-center justify-center gap-1.5 rounded-xl bg-slate-50 text-sm font-medium text-slate-500 ring-1 ring-transparent
                                    hover:bg-slate-100 peer-checked:bg-blue-50 peer-checked:text-blue-600 peer-checked:ring-blue-500 transition">
                            {{ $h !== 'Tidak Ada' ? \App\Models\Guest::IKON_HADIAH[$h] : '' }} {{ $h }}
                        </div>
                    </label>
                @endforeach
            </div>
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-5">
        <div>
            <label class="label">Alamat / Asal</label>
            <input type="text" name="alamat" value="{{ old('alamat', $guest->alamat) }}" class="input" placeholder="Contoh: Bandung">
        </div>
        <div>
            <label class="label">No. HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp', $guest->no_hp) }}" class="input" placeholder="08xx">
        </div>
    </div>

    <div>
        <label class="label">Ucapan & Doa untuk Mempelai</label>
        <textarea name="ucapan" rows="3" class="input" placeholder="Tulis ucapan (opsional)">{{ old('ucapan', $guest->ucapan) }}</textarea>
    </div>
</div>

<script>
    function ubahJumlah(d) {
        const i = document.getElementById('jumlah_orang');
        i.value = Math.min(50, Math.max(1, (parseInt(i.value) || 1) + d));
    }
</script>