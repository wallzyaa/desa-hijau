@props(['teks' => null, 'catatan' => null])

@php($hama = \App\Models\Plant::hamaPenyakit($teks))

@if ($hama['tabel'] !== [] || $hama['paragraf'] !== [] || filled($catatan))
    <div {{ $attributes->merge(['class' => 'space-y-3']) }}>
        @if ($hama['tabel'] !== [])
            {{-- Layar >= md: tabel tiga kolom --}}
            <div class="hidden overflow-hidden rounded-xl border border-green-200 bg-white/60 md:block">
                <table class="w-full border-collapse text-left text-sm">
                    <thead class="bg-green-100/70 text-green-900">
                        <tr>
                            <th class="w-[26%] px-3 py-2 font-semibold">Hama atau penyakit</th>
                            <th class="w-[34%] px-3 py-2 font-semibold">Gejala</th>
                            <th class="w-[40%] px-3 py-2 font-semibold">Pengendalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hama['tabel'] as $baris)
                            <tr class="border-t border-green-100 align-top">
                                <td class="px-3 py-2 font-medium text-gray-900">{{ $baris['nama'] }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $baris['gejala'] }}</td>
                                <td class="px-3 py-2 text-gray-700">{{ $baris['pengendalian'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Layar < md: kartu bertumpuk, tanpa scroll horizontal --}}
            <ul class="space-y-2 md:hidden">
                @foreach ($hama['tabel'] as $baris)
                    <li class="rounded-xl border border-green-200 bg-white/60 p-3">
                        <p class="text-sm font-semibold text-green-900">{{ $baris['nama'] }}</p>
                        <p class="mt-1.5 text-xs font-semibold uppercase tracking-wide text-gray-500">Gejala</p>
                        <p class="text-sm text-gray-700">{{ $baris['gejala'] }}</p>
                        <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-gray-500">Pengendalian</p>
                        <p class="text-sm text-gray-700">{{ $baris['pengendalian'] }}</p>
                    </li>
                @endforeach
            </ul>
        @endif

        @foreach ($hama['paragraf'] as $paragraf)
            <p class="text-base leading-relaxed text-gray-800">{{ $paragraf }}</p>
        @endforeach

        @if (filled($catatan))
            <p class="text-xs italic leading-relaxed text-gray-600">{{ $catatan }}</p>
        @endif
    </div>
@endif
