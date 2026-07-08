<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Laravel 12</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            background:
            linear-gradient(
                135deg,
                #fff7ed,
                #ffffff,
                #ffedd5
            );

            min-height:100vh;

            display:flex;

            justify-content:center;

            align-items:center;

            font-family:'Segoe UI',sans-serif;

        }

        /* CARD */

        .main-card{

            width:100%;

            max-width:750px;

            background:white;

            border-radius:25px;

            padding:45px;

            border:1px solid #fed7aa;

            box-shadow:
            0 20px 50px rgba(249,115,22,.15);

        }

        /* TITLE */

        .title{

            text-align:center;

            font-size:34px;

            font-weight:800;

            color:#ea580c;

            margin-bottom:12px;

        }

        .subtitle{

            text-align:center;

            color:#78716c;

            margin-bottom:35px;

        }

        /* BIODATA */

        .student-box{

            background:#fff7ed;

            border-left:5px solid #f97316;

            border-radius:15px;

            padding:22px;

            margin-bottom:35px;

        }

        .student-box p{

            color:#44403c;

            margin-bottom:10px;

        }

        .student-box strong{

            color:#ea580c;

        }

        /* BUTTON */

        .btn-menu{

            width:100%;

            padding:16px;

            border-radius:14px;

            font-size:16px;

            font-weight:700;

            transition:.3s;

            text-decoration:none;

            display:block;

            text-align:center;

        }

        .btn-buku{

            background:
            linear-gradient(
                135deg,
                #f97316,
                #ea580c
            );

            color:white;

            border:none;

        }

        .btn-buku:hover{

            background:
            linear-gradient(
                135deg,
                #ea580c,
                #c2410c
            );

            color:white;

            transform:translateY(-3px);

        }

        /* FOOTER */

        .footer{

            margin-top:40px;

            text-align:center;

            color:#78716c;

            font-size:14px;

        }

        /* RESPONSIVE */

        @media(max-width:768px){

            .main-card{

                margin:20px;

                padding:30px;

            }

            .title{

                font-size:26px;

            }

        }

    </style>

</head>

<body>

    <div class="main-card">

        <h1 class="title">

            📚 Laravel 12 Dashboard

        </h1>

        <p class="subtitle">

            Pilih sistem yang ingin digunakan

        </p>

        <div class="student-box">

            <p>
                <strong>Nama :</strong>
                Robby Cristen Tarigan
            </p>

            <p>
                <strong>NPM :</strong>
                224520003
            </p>

            <p>
                <strong>Universitas :</strong>
                Universitas Methodist Indonesia
            </p>

        </div>

        <div class="row">

            <div class="col-12">

                <a href="{{ route('login.buku') }}"
                   class="btn btn-menu btn-buku">

                    📚 Login Katalog Buku

                </a>

            </div>

        </div>

        <div class="footer">

            © {{ date('Y') }} - Pemrograman Web Laravel 12

        </div>

    </div>

</body>

</html>