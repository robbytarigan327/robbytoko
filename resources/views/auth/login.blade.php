@extends('layout.app')

@section('content')

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login Sistem Perpustakaan</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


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

.login-card{


    width:100%;

    max-width:450px;

    background:white;

    border-radius:25px;

    overflow:hidden;

    border:1px solid #fed7aa;

    box-shadow:

    0 20px 50px rgba(249,115,22,.15);


}








/* HEADER */

.header-login{


    background:

    linear-gradient(
        135deg,
        #f97316,
        #ea580c
    );


    color:white;

    padding:35px;


}





.header-login h2{

    margin:0;

    font-size:30px;

    font-weight:800;

}



.header-login p{


    margin-top:10px;

    margin-bottom:0;

    color:#ffedd5;


}








/* BODY */

.card-body{

    padding:35px;

}









/* LABEL */

.form-label{


    color:#44403c;

    font-weight:700;


}








/* INPUT */

.form-control{


    background:#fff;

    color:#1c1917;

    border:1px solid #d6d3d1;

    border-radius:12px;

    padding:13px 15px;


}




.form-control::placeholder{


    color:#a8a29e;


}







.form-control:focus{


    background:white;

    color:#1c1917;

    border-color:#f97316;

    box-shadow:

    0 0 0 .15rem rgba(249,115,22,.15);


}









/* LOGIN BUTTON */

.btn-login{


    background:

    linear-gradient(
        135deg,
        #f97316,
        #ea580c
    );


    color:white;

    border:none;

    border-radius:12px;

    padding:13px;

    font-weight:700;

    transition:.3s;


}







.btn-login:hover{


    background:#c2410c;

    color:white;

    transform:translateY(-2px);


}








/* REGISTER BUTTON */


.btn-register{


    background:white;

    color:#ea580c;

    border:2px solid #f97316;

    border-radius:12px;

    padding:13px;

    font-weight:700;

    transition:.3s;


}







.btn-register:hover{


    background:#f97316;

    color:white;


}








/* DIVIDER */


.divider{


    text-align:center;

    color:#78716c;

    margin:25px 0;


}








/* ALERT */


.alert-success{


    background:#fff7ed;

    color:#9a3412;

    border:1px solid #fdba74;

    border-radius:12px;


}







.invalid-feedback{


    color:#dc2626;


}





</style>


</head>



<body>





<div class="card login-card">






<div class="header-login">


<h2>

🔐 Login Perpustakaan

</h2>




<p>

Sistem Informasi Perpustakaan Laravel 12

</p>




</div>









<div class="card-body">







@if(session('success'))


<div class="alert alert-success">

{{ session('success') }}

</div>


@endif







<form action="{{ url('/login') }}" method="POST">


@csrf







<div class="mb-3">



<label class="form-label">

Email

</label>






<input

type="email"

name="email"

value="{{ old('email') }}"

class="form-control @error('email') is-invalid @enderror"

placeholder="Masukkan email">






@error('email')


<div class="invalid-feedback">

{{ $message }}

</div>


@enderror




</div>









<div class="mb-4">



<label class="form-label">

Password

</label>






<input

type="password"

name="password"

class="form-control @error('password') is-invalid @enderror"

placeholder="Masukkan password">






@error('password')


<div class="invalid-feedback">

{{ $message }}

</div>


@enderror




</div>








<button

type="submit"

class="btn btn-login w-100">


Login


</button>







</form>










<div class="divider">


Belum memiliki akun?


</div>








<a

href="{{ route('register') }}"

class="btn btn-register w-100">


Daftar Sebagai Anggota


</a>







</div>






</div>






</body>


</html>


@endsection