<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa Raw SQL</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI', sans-serif;
        }

        body{
            background:#f4f6f9;
            padding:40px;
        }

        .container{
            max-width:1000px;
            margin:auto;
        }

        .card{
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        .header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:25px;
        }

        .header h1{
            color:#2c3e50;
        }

        .menu{
            text-decoration:none;
            background:#6c757d;
            color:white;
            padding:10px 18px;
            border-radius:8px;
            transition:.3s;
        }

        .menu:hover{
            background:#5a6268;
        }

        .form-section{
            margin-bottom:35px;
        }

        .form-group{
            margin-bottom:18px;
        }

        label{
            display:block;
            font-weight:600;
            margin-bottom:6px;
            color:#444;
        }

        input{
            width:100%;
            padding:12px;
            border:1px solid #ced4da;
            border-radius:8px;
            font-size:15px;
        }

        input:focus{
            outline:none;
            border-color:#0d6efd;
        }

        .btn{
            background:#0d6efd;
            color:white;
            border:none;
            padding:12px 25px;
            border-radius:8px;
            cursor:pointer;
            font-size:15px;
        }

        .btn:hover{
            background:#0b5ed7;
        }

        .table-title{
            margin-bottom:15px;
            color:#2c3e50;
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:10px;
        }

        thead{
            background:#0d6efd;
            color:white;
        }

        th{
            padding:14px;
        }

        td{
            padding:12px;
            text-align:center;
            border-bottom:1px solid #e9ecef;
        }

        tbody tr:hover{
            background:#f8f9fa;
        }

        .aksi{
            display:flex;
            justify-content:center;
            gap:8px;
        }

        .edit{
            text-decoration:none;
            background:#ffc107;
            color:black;
            padding:8px 14px;
            border-radius:6px;
            font-weight:500;
        }

        .hapus{
            background:#dc3545;
            color:white;
            border:none;
            padding:8px 14px;
            border-radius:6px;
            cursor:pointer;
        }

        .kosong{
            color:#dc3545;
            font-weight:bold;
            padding:20px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="card">

        <div class="header">
            <h1>CRUD Data Mahasiswa (Raw SQL)</h1>
            <a href="/" class="menu">Kembali ke Menu</a>
        </div>

        <div class="form-section">

            <form action="/raw" method="POST">
                @csrf

                <div class="form-group">
                    <label>NIM</label>
                    <input type="text" name="nim" placeholder="Masukkan NIM" required>
                </div>

                <div class="form-group">
                    <label>Nama Mahasiswa</label>
                    <input type="text" name="nama" placeholder="Masukkan Nama Mahasiswa" required>
                </div>

                <div class="form-group">
                    <label>Program Studi</label>
                    <input type="text" name="jurusan" placeholder="Masukkan Program Studi" required>
                </div>

                <button type="submit" class="btn">
                    Simpan Data
                </button>
            </form>

        </div>

        <h3 class="table-title">Daftar Mahasiswa</h3>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($mahasiswa as $m)

                <tr>
                    <td>{{ $m->id }}</td>
                    <td>{{ $m->nim }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->jurusan }}</td>

                    <td>
                        <div class="aksi">

                            <form action="/raw/{{ $m->id }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="hapus"
                                        onclick="return confirm('Yakin ingin menghapus data?')">
                                    Hapus
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="kosong">
                        Belum ada data mahasiswa
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>