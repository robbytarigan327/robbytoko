@extends('layout.app')

@section('title','Dashboard')

@section('content')

<style>

body{
    background:#fff7ed;
}


/* HEADER */

.dashboard-header{

    background:linear-gradient(
        135deg,
        #f97316,
        #ea580c
    );

    color:white;

    border-radius:18px;

    padding:35px;

    margin-bottom:30px;

    box-shadow:
    0 10px 30px rgba(249,115,22,.25);

}


.dashboard-header h2{

    margin:0;

    font-weight:800;

    font-size:30px;

}


.dashboard-header p{

    margin-top:10px;

    color:#ffedd5;

}







/* STAT CARD */


.stat-card{

    background:white;

    border:1px solid #fed7aa;

    border-radius:18px;

    color:#1c1917;

    text-align:center;

    padding:28px;

    transition:.3s;

    box-shadow:

    0 8px 25px rgba(249,115,22,.12);

}




.stat-card:hover{

    transform:translateY(-6px);

    box-shadow:

    0 15px 35px rgba(249,115,22,.2);

}






.stat-title{

    color:#78716c;

    font-size:15px;

    margin-bottom:12px;

    font-weight:600;

}




.stat-value{

    font-size:32px;

    font-weight:800;

    color:#ea580c;

}









/* TABLE */


.table-card{

    background:white;

    border:1px solid #fed7aa;

    border-radius:18px;

    overflow:hidden;

    box-shadow:

    0 10px 30px rgba(249,115,22,.12);

}






.table-card .card-header{


    background:

    linear-gradient(
        135deg,
        #f97316,
        #ea580c
    );


    color:white;

    font-weight:700;

    padding:18px;

    border:none;

}







.table{

    margin-bottom:0;

    color:#44403c;

}





.table thead{

    background:#fff7ed;

}



.table thead th{

    color:#9a3412;

    border-color:#fed7aa;

    font-weight:700;

}




.table td{

    border-color:#fed7aa;

    vertical-align:middle;

}





.table tbody tr:hover{


    background:#fff7ed;


}








/* BADGE */


.badge{

    padding:8px 12px;

    border-radius:8px;

}





.bg-warning{

    background:#f97316 !important;

    color:white;

}


.bg-primary{

    background:#ea580c !important;

}



.bg-success{

    background:#16a34a !important;

}




</style>





<div class="dashboard-header">


<h2>

📚 Dashboard Perpustakaan

</h2>



<p>

Selamat datang,

<strong>{{ Auth::user()->name }}</strong>

</p>



</div>









<div class="row g-4">





<div class="col-md-3">


<div class="stat-card">


<div class="stat-title">

Total Buku

</div>


<div class="stat-value">

{{ $totalBuku }}

</div>



</div>


</div>









<div class="col-md-3">


<div class="stat-card">


<div class="stat-title">

Total Pengguna

</div>


<div class="stat-value">

{{ $totalUser }}

</div>



</div>


</div>









<div class="col-md-3">


<div class="stat-card">


<div class="stat-title">

Sedang Dipinjam

</div>


<div class="stat-value">

{{ $dipinjam }}

</div>



</div>


</div>









<div class="col-md-3">


<div class="stat-card">


<div class="stat-title">

Dikembalikan

</div>


<div class="stat-value">

{{ $dikembalikan }}

</div>



</div>


</div>






</div>









<div class="row mt-4">


<div class="col-12">


<div class="stat-card">



<div class="stat-title">

Total Denda

</div>




<div class="stat-value">

Rp {{ number_format($totalDenda,0,',','.') }}

</div>



</div>


</div>


</div>









<div class="card table-card mt-5">





<div class="card-header">

📖 Data Peminjaman Terbaru

</div>








<div class="card-body p-0">



<table class="table table-hover align-middle">


<thead>


<tr>

<th width="70">

No

</th>


<th>

Peminjam

</th>


<th>

Buku

</th>


<th>

Durasi

</th>


<th>

Biaya

</th>


<th>

Status

</th>


</tr>


</thead>








<tbody>



@forelse($terbaru as $item)



<tr>


<td>

{{ $loop->iteration }}

</td>



<td>

{{ $item->user->name }}

</td>



<td>

{{ $item->buku->judul }}

</td>




<td>

{{ $item->durasi }} Hari

</td>




<td>

Rp {{ number_format($item->biaya,0,',','.') }}

</td>




<td>


@if($item->status=="Menunggu Konfirmasi")


<span class="badge bg-warning">

{{ $item->status }}

</span>



@elseif($item->status=="Sedang Dipinjam")



<span class="badge bg-primary">

{{ $item->status }}

</span>



@else



<span class="badge bg-success">

{{ $item->status }}

</span>



@endif



</td>



</tr>




@empty



<tr>


<td colspan="6" class="text-center py-4">


Belum ada data peminjaman.


</td>


</tr>



@endforelse





</tbody>


</table>



</div>


</div>



@endsection