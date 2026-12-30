@props(['teks' => null])

@php($blok = \App\Models\Plant::blokTeks($teks))

@if ($blok !== [])
    <div {{ $attributes->merge(['class' => 'space-y-2']) }}>
        @foreach ($blok as $b)
            @if ($b['jenis'] === 'butir')
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($b['isi'] as $butir)
                        <li>{{ $butir }}</li>
                    @endforeach
                </ul>
            @else
                <p>{{ $b['isi'] }}</p>
            @endif
        @endforeach
    </div>
@endif
