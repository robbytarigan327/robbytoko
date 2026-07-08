@extends('layout.app')

@section('title','Edit Peminjaman Buku')

@section('content')

<style>

body{

    background:#f8f8f8;
    font-family:'Segoe UI',sans-serif;

}



/* CARD */

.main-card{

    background:white;

    border:none;

    border-radius:22px;

    overflow:hidden;

    box-shadow:0 15px 40px rgba(0,0,0,.08);

}





/* HEADER */

.top-header{

    background:linear-gradient(
        135deg,
        #ff5722,
        #ff9800
    );

    color:white;

    padding:35px;

}





.top-header h2{

    font-size:30px;

    font-weight:800;

    margin:0;

}



.top-header p{

    color:white;

    opacity:.9;

    margin-top:8px;

}





/* BADGE */

.badge-edit{

    background:white;

    color:#ff5722;

    padding:10px 18px;

    border-radius:20px;

    font-weight:700;

}





/* LABEL */

label{

    font-weight:700;

    color:#333;

    margin-bottom:8px;

}





/* INPUT */

.form-control,
.form-select{

    background:white;

    color:#333;

    border:1px solid #ddd;

    border-radius:12px;

    padding:13px;

}



.form-control:focus,
.form-select:focus{

    border-color:#ff5722;

    box-shadow:0 0 0 .15rem rgba(255,87,34,.2);

}



.form-control::placeholder{

    color:#999;

}





.form-select option{

    background:white;

    color:#333;

}





/* TEXT MUTED */

.text-muted{

    color:#777!important;

}





/* BUTTON UPDATE */

.btn-update{

    background:#ff5722;

    color:white;

    border:none;

    border-radius:12px;

    padding:12px 25px;

    font-weight:700;

}



.btn-update:hover{

    background:#e64a19;

    color:white;

}





/* BUTTON BACK */

.btn-back{

    background:#eeeeee;

    color:#555;

    border:none;

    border-radius:12px;

    padding:12px 25px;

    font-weight:700;

}



.btn-back:hover{

    background:#ddd;

    color:#333;

}





/* ERROR */

.invalid-feedback{

    color:#dc2626;

}





/* FOOTER */

.footer{

    color:#888;

    font-size:13px;

}





hr{

    border-color:#eee;

}



</style>





<div class="container py-5">


<div class="row justify-content-center">


<div class="col-lg-8">



<div class="card main-card">





<div class="top-header">


<div class="d-flex justify-content-between align-items-center flex-wrap gap-3">



<div>


<h2>

Edit Data Peminjaman

</h2>



<p>

Perbarui data peminjaman buku.

</p>


</div>





<div class="badge-edit">


ID : {{ $peminjaman->id }}


</div>



</div>


</div>







<div class="card-body p-4">





<form action="/peminjaman/{{ $peminjaman->id }}" method="POST">


@csrf

@method('PUT')







<div class="mb-4">


<label>

Nama Peminjam

</label>




<select

name="user_id"

class="form-select @error('user_id') is-invalid @enderror">



@foreach($users as $user)



<option

value="{{ $user->id }}"

{{ old('user_id',$peminjaman->user_id)==$user->id?'selected':'' }}>


{{ $user->name }}


</option>



@endforeach



</select>





@error('user_id')

<div class="invalid-feedback">

{{ $message }}

</div>

@enderror



</div>









<div class="mb-4">


<label>

Buku

</label>





<select

name="buku_id"

class="form-select @error('buku_id') is-invalid @enderror">





@foreach($bukus as $buku)



<option

value="{{ $buku->id }}"

{{ old('buku_id',$peminjaman->buku_id)==$buku->id?'selected':'' }}>


{{ $buku->judul }}


</option>



@endforeach




</select>





@error('buku_id')

<div class="invalid-feedback">

{{ $message }}

</div>

@enderror




</div>









<div class="mb-4">


<label>

Durasi Peminjaman (Hari)

</label>




<input

type="number"

name="durasi"

value="{{ old('durasi',$peminjaman->durasi) }}"

class="form-control @error('durasi') is-invalid @enderror">





@error('durasi')

<div class="invalid-feedback">

{{ $message }}

</div>

@enderror




</div>









<div class="mb-4">


<label>

Biaya

</label>




<input

type="number"

class="form-control"

value="{{ $peminjaman->biaya }}"

readonly>





<small class="text-muted">

Biaya dihitung otomatis saat data diperbarui.

</small>




</div>









<div class="mb-4">


<label>

Status

</label>





<select

name="status"

class="form-select @error('status') is-invalid @enderror">





<option value="Menunggu Konfirmasi"

{{ $peminjaman->status=='Menunggu Konfirmasi'?'selected':'' }}>

Menunggu Konfirmasi

</option>





<option value="Sedang Dipinjam"

{{ $peminjaman->status=='Sedang Dipinjam'?'selected':'' }}>

Sedang Dipinjam

</option>





<option value="Sudah Dikembalikan"

{{ $peminjaman->status=='Sudah Dikembalikan'?'selected':'' }}>

Sudah Dikembalikan

</option>





</select>





@error('status')

<div class="invalid-feedback">

{{ $message }}

</div>

@enderror




</div>








<div class="d-flex gap-3 flex-wrap">



<button

class="btn btn-update">


Update Peminjaman


</button>





<a href="/peminjaman"

class="btn btn-back">


Kembali


</a>




</div>







</form>







<hr class="my-4">






<div class="text-center footer">


UNIVERSITAS METHODIST INDONESIA • Sistem Informasi Perpustakaan Laravel 12


</div>






</div>





</div>





</div>


</div>


</div>


@endsection