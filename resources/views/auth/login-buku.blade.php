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


    max-width:430px;


    background:white;


    border:1px solid #fed7aa;


    border-radius:24px;


    overflow:hidden;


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


    text-align:center;


}







.header-login h2{


    font-size:30px;


    font-weight:800;


    margin:0;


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









label{


    font-weight:700;


    color:#44403c;


    margin-bottom:8px;


}









/* INPUT */


.form-control{


    border-radius:12px;


    padding:13px 15px;


    border:1px solid #d6d3d1;


}








.form-control:focus{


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


    padding:13px;


    border-radius:12px;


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


    border-radius:12px;


    padding:13px;


    font-weight:700;


    color:#ea580c;


    border:2px solid #f97316;


}







.btn-register:hover{


    background:#f97316;


    color:white;


}









/* ALERT */


.alert{


    border-radius:12px;


}







.alert-success{


    background:#fff7ed;


    color:#9a3412;


    border:1px solid #fdba74;


}









/* DIVIDER */


.divider{


    text-align:center;


    color:#78716c;


    margin:25px 0;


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


<label>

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


<label>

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