<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Daftar Anggota</title>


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







.register-card{

    width:100%;

    max-width:500px;

    background:white;

    border-radius:25px;

    overflow:hidden;

    border:1px solid #fed7aa;

    box-shadow:
    0 20px 50px rgba(249,115,22,.15);

}







.header-register{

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







.header-register h2{

    margin:0;

    font-size:30px;

    font-weight:800;

}







.header-register p{

    margin-top:10px;

    margin-bottom:0;

    color:#ffedd5;

}








.card-body{

    padding:35px;

}







.form-label{

    font-weight:700;

    color:#44403c;

    margin-bottom:8px;

}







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








.btn-register{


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







.btn-register:hover{


    background:#c2410c;

    color:white;

    transform:translateY(-2px);

}








.btn-login{


    border-radius:12px;

    padding:13px;

    font-weight:700;

    border:2px solid #f97316;

    color:#ea580c;

}







.btn-login:hover{


    background:#f97316;

    color:white;

}








.alert{

    border-radius:12px;

}








.alert-success{

    background:#fff7ed;

    color:#9a3412;

    border:1px solid #fdba74;

}








.alert-danger{

    background:#fff1f2;

    color:#991b1b;

    border:1px solid #fecaca;

}








.divider{


    text-align:center;

    color:#78716c;

    margin:25px 0;

}








.footer{

    color:#78716c;

    font-size:14px;

}



</style>


</head>





<body>





<div class="card register-card">







<div class="header-register">


<h2>

📝 Daftar Anggota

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








@if($errors->any())


<div class="alert alert-danger">


<ul class="mb-0">


@foreach($errors->all() as $error)


<li>

{{ $error }}

</li>


@endforeach


</ul>


</div>


@endif







<form action="{{ route('register') }}" method="POST">


@csrf







<div class="mb-3">


<label class="form-label">

Nama Lengkap

</label>




<input

type="text"

name="name"

value="{{ old('name') }}"

class="form-control @error('name') is-invalid @enderror"

placeholder="Masukkan nama lengkap">






@error('name')


<div class="invalid-feedback">

{{ $message }}

</div>


@enderror



</div>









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









<div class="mb-3">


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









<div class="mb-4">


<label class="form-label">

Konfirmasi Password

</label>




<input

type="password"

name="password_confirmation"

class="form-control"

placeholder="Ulangi password">


</div>









<button

type="submit"

class="btn btn-register w-100">


Daftar Sebagai Anggota


</button>





</form>









<div class="divider">

Sudah memiliki akun?

</div>









<a

href="{{ route('login') }}"

class="btn btn-login w-100">


Login Sekarang


</a>








<hr class="my-4">







<div class="text-center footer">


UNIVERSITAS METHODIST INDONESIA

<br>

Sistem Informasi Perpustakaan


</div>







</div>






</div>







</body>


</html>