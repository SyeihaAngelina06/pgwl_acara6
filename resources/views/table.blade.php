@extends('layouts.template')

@section('styles')
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            font-family: Arial, sans-serif;
            background-image: url("{{ asset('Jogja.png') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .card {
            background: rgba(255, 255, 255, 0.9);
        }
    </style>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Tabel Data</h3>
        </div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                </tr>

                <tr>
                    <td>1</td>
                    <td>Malioboro</td>
                    <td>Jl. Malioboro, Kota Yogyakarta</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Keraton Yogyakarta</td>
                    <td>Jl. Rotowijayan No.1, Kraton, Yogyakarta</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Taman Sari</td>
                    <td>Jl. Tamanan, Patehan, Kraton</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Candi Prambanan</td>
                    <td>Jl. Raya Solo - Yogyakarta, Prambanan</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>Alun-Alun Kidul</td>
                    <td>Patehan, Kraton, Kota Yogyakarta</td>
                </tr>
            </table>

        </div>
    </div>
@endsection

@section('scripts')
@endsection
