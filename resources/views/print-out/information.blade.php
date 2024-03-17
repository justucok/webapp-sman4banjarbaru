@extends('layout.print')

@section('content')
     <!-- print title -->
     <div>
        <h4 class=" m-3 text-center">Laporan Data Informasi Tambahan</h4>
    </div>
    <!-- end print title -->
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Instagram</th>
                    <th>Facebook</th>
                    <th>Sosial Media Lainnya</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Baris 1, Kolom 1</td>
                    <td>Baris 1, Kolom 2</td>
                    <td>Baris 1, Kolom 3</td>
                    <td>Baris 1, Kolom 4</td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Baris 2, Kolom 1</td>
                    <td>Baris 2, Kolom 2</td>
                    <td>Baris 2, Kolom 3</td>
                    <td>Baris 1, Kolom 4</td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Baris 3, Kolom 1</td>
                    <td>Baris 3, Kolom 2</td>
                    <td>Baris 3, Kolom 3</td>
                    <td>Baris 1, Kolom 4</td>
                </tr>
            </tbody>
        </table>
    <!-- table end -->
@endsection