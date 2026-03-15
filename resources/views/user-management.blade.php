<!-- <!-- <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User Management</title>

    <style>
        body {
            margin: 0;
            padding: 40px;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(to right, #6366f1, #8b5cf6);
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #1f2933;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 10px;
            overflow: hidden;
        }

        thead {
            background-color: #4f46e5;
            color: #ffffff;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
        }

        th {
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
        }

        tbody tr {
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.3s;
        }

        tbody tr:hover {
            background-color: #f1f5f9;
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        .badge {
            display: inline-block;
            background-color: #e0e7ff;
            color: #3730a3;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Data Mahasiswa</h1>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>NPM</th>
                <th>Jurusan</th>
                <th>Program Studi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user['nama'] }}</td>
                    <td>{{ $user['npm'] }}</td>
                    <td>{{ $user['jurusan'] }}</td>
                    <td>
                        <span class="badge">{{ $user['prodi'] }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html> -->

@extends('layouts.app')


@section('content')
    <h1 >User Management</h1>
    <p>ini adalah halaman user management</p>


    <table border="1" cellpadding="10" style="margin: 0 auto;">
        <tr style="background-color: #0000ff;">
            <th>ID</th>
            <th>Nama</th>
            <th>NPM</th>
            <th>Kelas</th>
        </tr>
        @foreach ($users as $user)
            <tr>
            <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->npm }}</td>
                <td>{{ $user->nama_kelas }}</td>
            </tr>
        @endforeach
    </table>
@endsection 
