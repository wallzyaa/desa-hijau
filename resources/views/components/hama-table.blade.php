@props(['teks' => null, 'catatan' => null])

@php($hama = \App\Models\Plant::hamaPenyakit($teks))

@if ($hama['tabel'] !== [] || $hama['paragraf'] !== [] || filled($catatan))
    <div {{ $attributes->merge(['class' => 'space-y-4']) }}>
        @if ($hama['tabel'] !== [])
            {{-- Layar >= md: tabel tiga kolom --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full border-collapse text-left text-sm">
                    <thead class="border-b border-line bg-accent-soft text-brand">
                        <tr>
                            <th class="w-[26%] px-3 py-2.5 font-medium">Hama atau penyakit</th>
                            <th class="w-[34%] px-3 py-2.5 font-medium">Gejala</th>
                            <th class="w-[40%] px-3 py-2.5 font-medium">Pengendalian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($hama['tabel'] as $baris)
                            <tr class="align-top">
                                <td class="px-3 py-3 font-medium text-ink">{{ $baris['nama'] }}</td>
                                <td class="px-3 py-3 font-light text-muted">{{ $baris['gejala'] }}</td>
                                <td class="px-3 py-3 font-light text-muted">{{ $baris['pengendalian'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Layar < md: daftar bertumpuk ke bawah tanpa kartu pembungkus --}}
            <ul class="divide-y divide-line md:hidden">
                @foreach ($hama['tabel'] as $baris)
                    <li class="py-3.5 first:pt-0 last:pb-0">
                        <p class="text-base font-medium text-brand">{{ $baris['nama'] }}</p>
                        <p class="mt-1.5 text-xs font-medium uppercase tracking-wide text-muted">Gejala</p>
                        <p class="mt-0.5 text-[15px] font-light leading-relaxed text-ink">{{ $baris['gejala'] }}</p>
                        <p class="mt-2 text-xs font-medium uppercase tracking-wide text-muted">Pengendalian</p>
                        <p class="mt-0.5 text-[15px] font-light leading-relaxed text-ink">{{ $baris['pengendalian'] }}</p>
                    </li>
                @endforeach
            </ul>
        @endif

        @foreach ($hama['paragraf'] as $paragraf)
            <p class="text-[17px] font-light leading-relaxed text-ink">{{ $paragraf }}</p>
        @endforeach

        @if (filled($catatan))
            <p class="border-t border-gray-200 pt-2.5 text-xs italic leading-relaxed text-gray-500">{{ $catatan }}</p>
        @endif
    </div>
@endif
