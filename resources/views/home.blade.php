<!DOCTYPE html>
<html>
<head>
    <title>CRUD Laravel</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .container{
            text-align:center;
            background:white;
            padding:40px;
            border-radius:15px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
            width:500px;
        }

        h1{
            color:#2c3e50;
            margin-bottom:10px;
        }

        p{
            color:#555;
            margin-bottom:30px;
        }

        .btn{
            display:block;
            text-decoration:none;
            color:white;
            padding:15px;
            margin:15px 0;
            border-radius:8px;
            font-size:18px;
            font-weight:bold;
        }

        .raw{
            background:#3498db;
        }

        .raw:hover{
            background:#2980b9;
        }

        .qb{
            background:#2ecc71;
        }

        .qb:hover{
            background:#27ae60;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>CRUD Laravel</h1>

    <p>
        Pilih metode yang ingin digunakan
    </p>

    <a href="/raw" class="btn raw">
        CRUD Raw SQL
    </a>

    <a href="/qb" class="btn qb">
        CRUD Query Builder
    </a>

</div>

</body>
</html>