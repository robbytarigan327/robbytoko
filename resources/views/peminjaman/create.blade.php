@extends('layout.app')

@section('title','Form Peminjaman')

@section('content')


<style>


body{

    background:#f8f8f8;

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

    margin:0;

    font-size:30px;

    font-weight:800;

}



.top-header p{

    margin-top:8px;

    opacity:.9;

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



.form-select option{

    background:white;

    color:#333;

}





/* BUTTON */

.btn-save{

    background:#ff5722;

    color:white;

    border:none;

    padding:12px 28px;

    border-radius:12px;

    font-weight:700;

}



.btn-save:hover{

    background:#e64a19;

    color:white;

}





.btn-back{

    background:#eee;

    color:#555;

    border:none;

    padding:12px 28px;

    border-radius:12px;

    font-weight:700;

}



.btn-back:hover{

    background:#ddd;

    color:#333;

}





/* INFO BOX */

.info-box{

    background:#fff7ed;

    color:#7c2d12;

    border-left:5px solid #ff5722;

    border-radius:12px;

    padding:18px;

}





/* ALERT */

.alert-success{

    background:#fff3e0;

    color:#e65100;

    border:none;

    border-left:5px solid #ff5722;

}



.alert-danger{

    background:#fee2e2;

    color:#991b1b;

    border:none;

}





.invalid-feedback{

    color:#dc2626;

}





</style>





<div class="container py-5">


<div class="row justify-content-center">


<div class="col-lg-8">


<div class="card main-card">





<div class="top-header">


<h2>

📚 Form Peminjaman Buku

</h2>



<p class="mb-0">

Silakan isi data peminjaman buku.

</p>



</div>







<div class="card-body p-4">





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







<form action="{{ route('peminjaman.store') }}" method="POST">


@csrf







<div class="mb-4">


<label>

Buku

</label>





<select

name="buku_id"

class="form-select @error('buku_id') is-invalid @enderror">



<option value="">

-- Pilih Buku --

</option>





@foreach($bukus as $buku)



<option

value="{{ $buku->id }}"

{{ old('buku_id',request('buku'))==$buku->id?'selected':'' }}>



{{ $buku->judul }}

(Stok : {{ $buku->stok }})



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

min="1"

value="{{ old('durasi',3) }}"

class="form-control @error('durasi') is-invalid @enderror">





@error('durasi')


<div class="invalid-feedback">

{{ $message }}

</div>


@enderror




</div>









<div class="info-box mb-4">


<b>

Ketentuan Peminjaman

</b>



<ul class="mb-0 mt-2">


<li>

Pinjam maksimal 3 hari gratis.

</li>


<li>

Lebih dari 3 hari dikenakan Rp2.000/hari.

</li>


<li>

Status awal otomatis Menunggu Konfirmasi.

</li>


<li>

Stok buku otomatis berkurang.

</li>


</ul>



</div>









<div class="d-flex gap-3">





<button

type="submit"

class="btn btn-save">



Pinjam Buku



</button>








<a

href="{{ route('buku.index') }}"

class="btn btn-back">



Kembali



</a>






</div>







</form>






</div>






</div>



</div>



</div>


</div>


@endsection