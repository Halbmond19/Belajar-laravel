<!DOCTYPE html>
<html>
    <head>
        <title>Tambah Mahasiswa</title>
        <style>
            body { font-family: sans-serif; padding: 50px;}
            form { width: 400px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;}
            input, select {width: 100%; padding: 10px; background-color: #4CAf50; color: white; border: none; cursor: pointer;}
            button:hover {background-color: #45a049;}
            h2 {text-align: center;}
        </style>
    </head>
    <body>
        <h2>Form Tambah Data</h2>

        <form action="/belajar/simpan" method="POST">
            @csrf

            <label>Nama Mahasiswa:</label>
            <input type="text" name="Nama" placeholder="Masukkan Nama" required>

            <label>NIM:</label>
            <input type="text" name="NIM" placeholder="Masukkan NIM" required>

            <label>Jurusan</label>
            <input type="text" name="Jurusan" placeholder="Masukkan Jurusan" required>

            <button type="submit">Simpan Data</button>
        </form>
    </body>
</html>