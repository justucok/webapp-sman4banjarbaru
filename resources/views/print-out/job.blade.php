@extends('layout.print')

@section('contrent')
<!-- print title -->
<div>
    <h4 class=" m-3 text-center">Laporan Data Universitas</h4>
</div>
<!-- end print title -->
<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Pekerjaan</th>
            <th>Alamat Pekerjaan</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>1</td>
            <td>Baris 1, Kolom 1</td>
            <td>Baris 1, Kolom 2</td>
            <td>Baris 1, Kolom 3</td>
        </tr>
        <tr>
            <td>2</td>
            <td>Baris 2, Kolom 1</td>
            <td>Baris 2, Kolom 2</td>
            <td>Baris 2, Kolom 3</td>
        </tr>
        <tr>
            <td>3</td>
            <td>Baris 3, Kolom 1</td>
            <td>Baris 3, Kolom 2</td>
            <td>Baris 3, Kolom 3</td>
        </tr>
    </tbody>
</table>
<!-- table end -->
@endsection