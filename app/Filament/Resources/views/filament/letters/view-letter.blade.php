<x-filament-panels::page>
    <div class="space-y-6">

        {{-- INFORMASI PEMOHON --}}
        <x-filament::section heading="Informasi Pemohon">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div><strong>Nama:</strong> {{ $record->name }}</div>
                <div><strong>NIK:</strong> {{ $record->nik_decrypted }}</div>
                <div><strong>No HP:</strong> {{ $record->phone_decrypted }}</div>
                <div><strong>Jenis Kelamin:</strong> {{ $record->jenis_kelamin }}</div>
                <div><strong>Agama:</strong> {{ $record->agama }}</div>
                <div><strong>Status:</strong> {{ $record->status }}</div>
                <div><strong>Pekerjaan:</strong> {{ $record->pekerjaan }}</div>
                <div><strong>Alamat:</strong> {{ $record->alamat_decrypted }}</div>
            </div>
        </x-filament::section>

        {{-- DETAIL SURAT --}}
        <x-filament::section heading="Detail Surat">
            @foreach ($record->details_decrypted as $key => $value)
                @if ($key !== 'files')
                    <div>
                        <strong>{{ ucfirst(str_replace('_', ' ', $key)) }}:</strong>
                        {{ $value }}
                    </div>
                @endif
            @endforeach
        </x-filament::section>

        {{-- BERKAS --}}
        <x-filament::section heading="Berkas Lampiran">

            @php
                $files = $record->details_decrypted['files'] ?? [];
            @endphp

            @if (empty($files))
                <p class="text-gray-500">Tidak ada lampiran.</p>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($files as $key => $file)
                    @php
                        $url = route('admin.letters.file', [$record->id, $key]);
                        $ext = strtolower(pathinfo($file['original_name'], PATHINFO_EXTENSION));
                    @endphp

                    <div class="p-4 border rounded-lg shadow bg-white">
                        <h3 class="font-semibold mb-2">{{ ucfirst(str_replace('_', ' ', $key)) }}</h3>

                        {{-- PDF Preview --}}
                        @if ($ext === 'pdf')
                            <iframe src="{{ $url }}" class="w-full h-72 rounded border"></iframe>
                            <a href="{{ $url }}" target="_blank" class="text-primary mt-2 block">Buka
                                Fullscreen</a>

                            {{-- Image Preview --}}
                        @elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                            <a href="{{ $url }}" target="_blank">
                                <img src="{{ $url }}" class="rounded-lg max-h-60 object-cover">
                            </a>

                            {{-- Other --}}
                        @else
                            <p class="text-gray-500">Tidak dapat dipreview.</p>
                            <a href="{{ $url }}" target="_blank" class="text-primary">Download</a>
                        @endif
                    </div>
                @endforeach
            </div>

        </x-filament::section>

        {{-- SIGNATURE --}}
        @if ($record->signature_data_url)
            <x-filament::section heading="Tanda Tangan Pemohon">
                <img src="{{ $record->signature_data_url }}" class="border rounded-lg p-2 max-h-60">
            </x-filament::section>
        @endif

    </div>
</x-filament-panels::page>
