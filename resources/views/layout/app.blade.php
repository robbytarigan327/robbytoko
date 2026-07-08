<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>@yield('title','Sistem Informasi Perpustakaan')</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">


<style>


*{

    margin:0;

    padding:0;

    box-sizing:border-box;

    font-family:'Poppins',sans-serif;

}





body{


    background:

    linear-gradient(
        135deg,
        #fff7ed,
        #ffffff,
        #ffedd5
    );


    color:#292524;


    min-height:100vh;


    display:flex;


    flex-direction:column;


}






/* NAVBAR */


.navbar{


    background:

    linear-gradient(
        135deg,
        #f97316,
        #ea580c
    );


    box-shadow:

    0 5px 20px rgba(249,115,22,.25);


}



.navbar-brand{


    color:white !important;


    font-size:22px;


    font-weight:700;


}






.nav-link{


    color:#ffedd5 !important;


    margin-left:8px;


    padding:8px 15px !important;


    border-radius:10px;


    transition:.3s;


}







.nav-link:hover{


    background:rgba(255,255,255,.2);


    color:white !important;


}







.nav-link.active{


    background:white;


    color:#ea580c !important;


}








/* CONTENT */


.page-content{


    flex:1;


    padding:35px 0;


}









/* CARD */


.card{


    background:white;


    color:#292524;


    border:1px solid #fed7aa;


    border-radius:18px;


    box-shadow:


    0 10px 30px rgba(249,115,22,.12);


}









/* TABLE */


.table{


    color:#44403c;


    margin-bottom:0;


}





.table thead{


    background:#fff7ed;


    color:#9a3412;


}





.table td,

.table th{


    vertical-align:middle;


    border-color:#fed7aa;


}







.table-hover tbody tr:hover{


    background:#fff7ed;


}








/* BUTTON */


.btn{


    border-radius:10px;


    font-weight:600;


}








.btn-primary{


    background:#f97316;


    border:none;


}



.btn-primary:hover{


    background:#ea580c;


}








.btn-success{


    background:#16a34a;


    border:none;


}








.btn-warning{


    background:#f59e0b;


    border:none;


    color:white;


}








.btn-danger{


    background:#dc2626;


    border:none;


}








.btn-light{


    background:white;


    border:2px solid white;


    color:#ea580c;


}





.btn-light:hover{


    background:#fff7ed;


    color:#ea580c;


}









/* PROFILE */


.profile-box{


    display:flex;


    align-items:center;


    gap:10px;


    margin-right:15px;


    color:white;


}







.avatar{


    width:42px;


    height:42px;


    border-radius:50%;


    background:white;


    color:#ea580c;


    display:flex;


    align-items:center;


    justify-content:center;


    font-weight:bold;


}








.role-badge{


    display:inline-block;


    margin-top:4px;


    background:#fff7ed;


    color:#ea580c;


    padding:3px 10px;


    border-radius:20px;


    font-size:12px;


}








/* ALERT */


.alert-success{


    background:#dcfce7;


    color:#166534;


    border:1px solid #86efac;


    border-radius:12px;


}









/* FOOTER */


footer{


    background:#ea580c;


    color:#ffedd5;


    text-align:center;


    padding:18px;


    font-size:14px;


}





</style>


</head>





<body>






<nav class="navbar navbar-expand-lg navbar-dark">



<div class="container">






<a class="navbar-brand" href="/dashboard">


Sistem Informasi Perpustakaan


</a>







<button class="navbar-toggler"

type="button"

data-bs-toggle="collapse"

data-bs-target="#menu">


<span class="navbar-toggler-icon"></span>


</button>







<div class="collapse navbar-collapse" id="menu">






@auth






<ul class="navbar-nav me-auto">






<li class="nav-item">


<a href="/dashboard"

class="nav-link {{ request()->is('dashboard') ? 'active':'' }}">


Dashboard


</a>


</li>







<li class="nav-item">


<a href="/buku"

class="nav-link {{ request()->is('buku*') ? 'active':'' }}">


Buku


</a>


</li>







<li class="nav-item">


<a href="/peminjaman"

class="nav-link {{ request()->is('peminjaman*') ? 'active':'' }}">


Peminjaman


</a>


</li>







</ul>







<div class="profile-box">





<div class="avatar">


{{ strtoupper(substr(Auth::user()->name,0,1)) }}


</div>






<div>


<div style="font-size:14px;font-weight:600;">


{{ Auth::user()->name }}


</div>





<span class="role-badge">


{{ ucfirst(Auth::user()->role) }}


</span>



</div>



</div>








<form action="{{ route('logout') }}" method="POST">


@csrf


<button class="btn btn-light btn-sm">


Logout


</button>



</form>







@else





<a href="/login" class="btn btn-light">


Login


</a>






@endauth







</div>



</div>


</nav>








<div class="container page-content">






@if(session('success'))


<div class="alert alert-success">


{{ session('success') }}


</div>


@endif







@yield('content')






</div>








<footer>


© {{ date('Y') }} Sistem Informasi Perpustakaan


</footer>







<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>


</html>