@props(['teks' => null, 'catatan' => null])

@php($hama = \App\Models\Plant::hamaPenyakit($teks))

@if ($hama['tabel'] !== [] || $hama['paragraf'] !== [] || filled($catatan))
    <div {{ $attributes->merge(['class' => 'space-y-3']) }}>
        @if ($hama['tabel'] !== [])
            {{-- Layar >= md: tabel tiga kolom --}}
            <div class="hidden overflow-hidden rounded-xl border border-[#DCE5DC] bg-white md:block">
                <table class="w-full border-collapse text-left text-sm">
                    <thead class="bg-[#F7F8F4] text-[#163020]">
                        <tr>
                            <th class="w-[26%] px-3 py-2 font-semibold">Hama atau penyakit</th>
                            <th class="w-[34%] px-3 py-2 font-semibold">Gejala</th>
                            <th class="w-[40%] px-3 py-2 font-semibold">Pengendalian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($hama['tabel'] as $baris)
                            <tr class="border-t border-[#DCE5DC] align-top">
                                <td class="px-3 py-2 font-medium text-[#163020]">{{ $baris['nama'] }}</td>
                                <td class="px-3 py-2 text-[#526358]">{{ $baris['gejala'] }}</td>
                                <td class="px-3 py-2 text-[#526358]">{{ $baris['pengendalian'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Layar < md: kartu bertumpuk, tanpa scroll horizontal --}}
            <ul class="space-y-2 md:hidden">
                @foreach ($hama['tabel'] as $baris)
                    <li class="rounded-xl border border-[#DCE5DC] bg-[#F7F8F4] p-3">
                        <p class="text-sm font-semibold text-[#14532D]">{{ $baris['nama'] }}</p>
                        <p class="mt-1.5 text-xs font-semibold uppercase tracking-wide text-[#526358]">Gejala</p>
                        <p class="text-sm text-[#163020]">{{ $baris['gejala'] }}</p>
                        <p class="mt-2 text-xs font-semibold uppercase tracking-wide text-[#526358]">Pengendalian</p>
                        <p class="text-sm text-[#163020]">{{ $baris['pengendalian'] }}</p>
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
