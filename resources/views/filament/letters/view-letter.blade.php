<x-filament-panels::page>
    <div class="flex flex-col gap-8">

        {{-- ========================= --}}
        {{-- INFORMASI PEMOHON --}}
        {{-- ========================= --}}
        <x-filament::section heading="📋 Informasi Pemohon" class="mb-6 !rounded-none">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm leading-relaxed">

                <div><strong>Nama:</strong> {{ $record->name }}</div>
                <div><strong>NIK:</strong> {{ $record->nik_decrypted }}</div>

                <div><strong>No HP:</strong> {{ $record->phone_decrypted }}</div>
                <div><strong>Jenis Kelamin:</strong> {{ $record->jenis_kelamin }}</div>

                <div><strong>Agama:</strong> {{ $record->agama }}</div>
                <div><strong>Status:</strong> {{ $record->status }}</div>

                <div class="md:col-span-2"><strong>Pekerjaan:</strong> {{ $record->pekerjaan }}</div>
                <div class="md:col-span-2"><strong>Alamat:</strong> {{ $record->alamat_decrypted }}</div>

            </div>
        </x-filament::section>


        {{-- ========================= --}}
        {{-- DETAIL PENGAJUAN --}}
        {{-- ========================= --}}
        <x-filament::section heading="📝 Detail Pengajuan" class="mb-6 !rounded-none">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                @foreach ($record->details_decrypted as $key => $value)
                    @unless ($key === 'files')
                        <div>
                            <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
                            {{ $value }}
                        </div>
                    @endunless
                @endforeach

            </div>

        </x-filament::section>


        {{-- ========================= --}}
        {{-- LAMPIRAN BERKAS --}}
        {{-- ========================= --}}
        <x-filament::section heading="📎 Lampiran Berkas" class="mb-6 !rounded-none">

            @php $files = $record->details_decrypted['files'] ?? []; @endphp

            @if (!$files)
                <p class="text-gray-500 italic text-sm">Tidak ada lampiran berkas.</p>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                @foreach ($files as $key => $file)
                    @php
                        $url = route('admin.letters.file', [$record->id, $key]);
                        $ext = strtolower(pathinfo($file['original_name'], PATHINFO_EXTENSION));
                    @endphp

                    <div class="bg-white border shadow p-5 !rounded-none">

                        <h3 class="font-semibold text-gray-800 text-lg mb-1">
                            {{ ucfirst(str_replace('_', ' ', $key)) }}
                        </h3>

                        <p class="text-xs text-gray-500 mb-4">
                            {{ $file['original_name'] }} — {{ strtoupper($ext) }}
                        </p>

                        {{-- PDF --}}
                        @if ($ext === 'pdf')
                            <iframe src="{{ $url }}?preview=1"
                                class="w-full h-96 md:h-[500px] border bg-white !rounded-none"></iframe>

                            <a href="{{ $url }}" target="_blank"
                                class="text-primary-600 hover:text-primary-700 mt-2 block text-sm">
                                🔗 Buka / Download PDF
                            </a>

                            {{-- IMAGE --}}
                        @elseif(in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                            <img src="{{ $url }}"
                                class="w-full max-h-[500px] object-contain shadow bg-white !rounded-none">

                            <a href="{{ $url }}" target="_blank"
                                class="text-primary-600 hover:text-primary-700 mt-2 block text-sm">
                                🖼️ Lihat Gambar Asli
                            </a>

                            {{-- OTHER --}}
                        @else
                            <div class="p-4 bg-yellow-50 border border-yellow-200 text-sm !rounded-none">
                                Tidak bisa dipreview ({{ strtoupper($ext) }}).
                            </div>

                            <a href="{{ $url }}" target="_blank"
                                class="text-primary-600 hover:text-primary-700 mt-2 text-sm block">
                                ⬇️ Download File
                            </a>
                        @endif

                    </div>
                @endforeach

            </div>

        </x-filament::section>


        {{-- ========================= --}}
        {{-- TANDA TANGAN --}}
        {{-- ========================= --}}
        @if ($record->signature_data_url)
            <x-filament::section heading="✍️ Tanda Tangan Pemohon" class="mb-6 !rounded-none">
                <img src="{{ $record->signature_data_url }}"
                    class="border shadow bg-white max-h-[300px] p-3 !rounded-none">
            </x-filament::section>
        @endif

    </div>
</x-filament-panels::page>
