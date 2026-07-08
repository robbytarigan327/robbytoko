@extends('layout.app')

@section('title','Data Peminjaman Buku')

@section('content')

<style>

body{
    background:
    linear-gradient(
        135deg,
        #fff7ed,
        #ffffff,
        #ffedd5
    );
}


/* MAIN BOX */

.main-box{

    background:white;

    border:1px solid #fed7aa;

    border-radius:18px;

    overflow:hidden;

    box-shadow:
    0 10px 30px rgba(249,115,22,.15);

}



/* HEADER */

.top-header{

    background:
    linear-gradient(
        135deg,
        #f97316,
        #ea580c
    );

    color:white;

    padding:30px;

}



.top-header h1{

    font-size:28px;

    font-weight:700;

    margin:0;

}



.top-header p{

    color:#ffedd5;

    margin-top:8px;

}



/* BUTTON TAMBAH */

.btn-add{

    background:white;

    color:#ea580c;

    border:none;

    border-radius:10px;

    padding:10px 20px;

    font-weight:600;

}



.btn-add:hover{

    background:#fff7ed;

    color:#ea580c;

}





/* TOTAL DATA */

.total-box{

    background:#fff7ed;

    color:#9a3412;

    border-left:5px solid #f97316;

    padding:12px 20px;

    border-radius:10px;

    font-weight:600;

}





/* TABLE */

.table{

    color:#44403c;

    margin:0;

}



.table thead{

    background:#fff7ed;

}



.table thead th{

    color:#9a3412;

    border-color:#fed7aa;

    padding:15px;

}



.table td{

    border-color:#fed7aa;

    padding:15px;

    vertical-align:middle;

}



.table tbody tr{

    background:white;

}



.table tbody tr:hover{

    background:#fff7ed;

}





/* STATUS */

.badge-status{

    padding:8px 12px;

    border-radius:10px;

    font-size:12px;

}



.status-wait{

    background:#fef3c7;

    color:#92400e;

}



.status-borrow{

    background:#ffedd5;

    color:#c2410c;

}



.status-done{

    background:#dcfce7;

    color:#166534;

}





/* BUTTON AKSI */

.btn-edit{

    background:#f59e0b;

    color:white;

    border:none;

    border-radius:8px;

}



.btn-edit:hover{

    background:#d97706;

    color:white;

}





.btn-delete{

    background:#dc2626;

    color:white;

    border:none;

    border-radius:8px;

}



.btn-delete:hover{

    background:#b91c1c;

    color:white;

}





/* ALERT */

.alert-success{

    background:#dcfce7;

    color:#166534;

    border:1px solid #86efac;

    border-radius:12px;

}



</style>





<div class="main-box">



<div class="top-header">


<div class="d-flex justify-content-between align-items-center flex-wrap gap-3">


<div>


<h1>
Data Peminjaman Buku
</h1>


<p>
Sistem Informasi Perpustakaan Laravel 12
</p>


</div>





@can('isAnggota')


<a href="{{ url('/peminjaman/create') }}"
class="btn btn-add">

+ Tambah Peminjaman

</a>


@endcan



</div>


</div>







<div class="p-4">



@if(session('success'))


<div class="alert alert-success">

{{ session('success') }}

</div>


@endif





<div class="mb-4">


<span class="total-box">

Total Data :
{{ $data->count() }}

</span>


</div>








<div class="table-responsive">


<table class="table table-hover align-middle">


<thead>


<tr>


<th width="60">
No
</th>


<th>
Nama Anggota
</th>


<th>
Judul Buku
</th>


<th width="120">
Durasi
</th>


<th width="160">
Biaya
</th>


<th width="200">
Status
</th>



@can('isPustakawan')


<th width="180">
Aksi
</th>


@endcan


</tr>


</thead>






<tbody>



@forelse($data as $item)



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


<span class="badge badge-status status-wait">

Menunggu Konfirmasi

</span>




@elseif($item->status=="Sedang Dipinjam")



<span class="badge badge-status status-borrow">

Sedang Dipinjam

</span>




@else



<span class="badge badge-status status-done">

Sudah Dikembalikan

</span>




@endif



</td>









@can('isPustakawan')


<td>


<div class="d-flex gap-2">



<a href="{{ url('/peminjaman/'.$item->id.'/edit') }}"
class="btn btn-edit btn-sm">


Edit


</a>





<form action="{{ url('/peminjaman/'.$item->id) }}"
method="POST"
onsubmit="return confirm('Yakin ingin menghapus data ini?')">


@csrf

@method('DELETE')



<button class="btn btn-delete btn-sm">


Hapus


</button>


</form>



</div>


</td>



@endcan






</tr>





@empty



<tr>


<td colspan="7" class="text-center py-4">


Belum ada data peminjaman.


</td>


</tr>




@endforelse





</tbody>


</table>


</div>



</div>



</div>



@endsection