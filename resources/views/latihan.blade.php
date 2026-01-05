<!DOCTYPE html>
<html>
    <head>
        <title>Daftar Mahasiswa </title>
        <style>
            table {border-collapse: collapse; width: 60%; margin: 50px auto;}
            th, td {border: 1px solid #ddd; padding: 8px; text-align: left;}
            th {background-color: #f2f2f2;}
            h1 {text-align: center; font-family: sans-serif;}
        </style>
    </head>
    <body>
        <h1>Data Mahasiswa Kampus Asgore</h1>

        <div style="text-align: center; margin-bottom: 20px;">
            <a href="/belajar/tambah" style="background-color: blue; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                + Tambah Mahasiswa Baru
            </a>
        </div>
        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Jurusan</th>
            </tr>

            @foreach($para_mahasiswa as $mhs)
            <tr>
                <td>{{ $mhs->id }}</td>
                <td>{{ $mhs->Nama }}</td>
                <td>{{ $mhs->NIM }}</td>
                <td>{{ $mhs->Jurusan }}</td>
            </tr>
            @endforeach
        </table>
    </body>
</html>