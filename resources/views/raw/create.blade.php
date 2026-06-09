<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>

    <style>
        body{
            font-family:Arial;
            background:#f4f6f9;
            padding:30px;
        }

        .container{
            width:500px;
            margin:auto;
            background:white;
            padding:25px;
            border-radius:10px;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        input{
            width:100%;
            padding:10px;
            margin-top:5px;
            margin-bottom:15px;
        }

        button{
            background:#3498db;
            color:white;
            border:none;
            padding:10px 15px;
            border-radius:5px;
        }
    </style>
</head>
<body>

<div class="container">

<h2>Tambah Mahasiswa</h2>

<form action="/raw" method="POST">
    @csrf

    <label>NIM</label>
    <input type="text" name="nim">

    <label>Nama</label>
    <input type="text" name="nama">

    <label>Jurusan</label>
    <input type="text" name="jurusan">

    <button type="submit">Simpan</button>

</form>

</div>

</body>
</html>