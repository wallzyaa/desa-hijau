@props(['teks' => null])

@php($langkah = \App\Models\Plant::daftarLangkah($teks))

@if ($langkah !== [])
    <ol {{ $attributes->merge(['class' => 'list-decimal space-y-1 pl-5']) }}>
        @foreach ($langkah as $item)
            <li>{{ $item }}</li>
        @endforeach
    </ol>
@endif
