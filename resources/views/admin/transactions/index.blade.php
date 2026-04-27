@extends('layouts.app')

@section('content')

<h2>Riwayat Transaksi</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>Tanggal</th>
        <th>Barang</th>
        <th>Jenis</th>
        <th>Jumlah</th>
        <th>User</th>
    </tr>

    @foreach($transactions as $trx)
    <tr>
        <td>{{ $trx->tanggal }}</td>
        <td>{{ $trx->item->nama_barang ?? '-' }}</td>

        <td>
            @if($trx->jenis == 'masuk')
                <span style="color:green">Masuk</span>
            @else
                <span style="color:red">Keluar</span>
            @endif
        </td>

        <td>{{ $trx->jumlah }}</td>
        <td>{{ $trx->user->name ?? '-' }}</td>
    </tr>
    @endforeach

</table>

@endsection