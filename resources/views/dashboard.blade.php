@php
    $rail = ['#0F4C4F', '#B45309', '#166534'];
    $admin = auth()->user()->role === 'admin';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2>Halo, {{ Str::before(auth()->user()->name, ' ') }}</h2>
                <p class="mt-1 text-sm muted">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            </div>
            @if ($admin)
                <a href="{{ route('persetujuan.index') }}" class="btn btn-primary">Tinjau pengajuan</a>
            @else
                <a href="{{ route('katalog') }}" class="btn btn-primary">Ajukan peminjaman</a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid sm:grid-cols-3 gap-5">
                @foreach ($kartu as $label => $nilai)
                    <div class="stat" style="--rail: {{ $rail[$loop->index] }}">
                        <p class="text-sm muted">{{ $label }}</p>
                        <p class="stat-num">{{ $nilai }}</p>
                    </div>
                @endforeach
            </div>

            <div class="card mt-8">
                <div class="flex items-center justify-between px-6 pt-5 pb-3">
                    <h3 class="font-display text-xl font-semibold" style="color: var(--pine-deep)">Pengajuan terbaru</h3>
                    <a href="{{ $admin ? route('persetujuan.index') : route('peminjaman.index') }}" class="text-sm font-semibold" style="color: var(--pine)">Lihat semua</a>
                </div>

                @if ($terbaru->isEmpty())
                    <div class="px-6 pb-8 pt-2">
                        <p class="muted text-sm">Belum ada pengajuan.</p>
                        @unless ($admin)
                            <a href="{{ route('katalog') }}" class="btn btn-ghost mt-4">Pilih ruangan di katalog</a>
                        @endunless
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="table-clean">
                            <thead>
                                <tr>
                                    <th>Ruangan</th>
                                    @if ($admin)<th>Pemohon</th>@endif
                                    <th>Jadwal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($terbaru as $p)
                                    <tr>
                                        <td class="font-medium">{{ $p->ruangan->nama }}</td>
                                        @if ($admin)<td>{{ $p->user->name }}</td>@endif
                                        <td>
                                            {{ \Carbon\Carbon::parse($p->tanggal)->locale('id')->translatedFormat('j M Y') }}
                                            <span class="block text-xs muted">{{ substr($p->jam_mulai, 0, 5) }} - {{ substr($p->jam_selesai, 0, 5) }}</span>
                                        </td>
                                        <td><span class="badge badge-{{ $p->status }}">{{ ucfirst($p->status) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>