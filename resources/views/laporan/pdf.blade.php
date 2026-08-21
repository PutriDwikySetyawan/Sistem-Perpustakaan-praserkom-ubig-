<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        /* dompdf cuma support CSS dasar, jadi styling manual di sini */
        body { font-family: sans-serif; font-size: 12px; }
        h2 { margin-bottom: 4px; }
        .tanggal-cetak { color: #666; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #0295A9; color: #fff; }
        .badge-dipinjam { color: #b8860b; font-weight: bold; }
        .badge-selesai { color: #0295A9; font-weight: bold; }
    </style>
</head>
<body>

    <h2>Laporan Peminjaman - Perpustakaan Digital</h2>
    <p class="tanggal-cetak">Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporans as $i => $laporan)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $laporan->anggota->nama }}</td>
                    <td>{{ $laporan->buku->judul_buku_X }}</td>
                    <td>{{ \Carbon\Carbon::parse($laporan->tanggal_pinjam)->translatedFormat('d F Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($laporan->tanggal_kembali)->translatedFormat('d F Y') }}</td>
                    <td class="{{ $laporan->status === 'Dipinjam' ? 'badge-dipinjam' : 'badge-selesai' }}">
                        {{ $laporan->status === 'Dipinjam' ? 'Dipinjam' : 'Selesai' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>