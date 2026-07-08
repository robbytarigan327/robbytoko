@extends('layout.app')

@section('title','Manajemen Peminjaman')

@section('content')

<style>

body{
    background:#f8f8f8;
    font-family:'Segoe UI',sans-serif;
}


/* MAIN CARD */

.main-box{

    background:white;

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

    font-size:32px;

    font-weight:800;

    margin:0;

}


.top-header p{

    margin-top:8px;

    opacity:.9;

}





/* ALERT */

.alert-success{

    background:#fff3e0;

    border:none;

    color:#e65100;

    border-left:5px solid #ff5722;

    border-radius:12px;

}





/* TOTAL BOX */

.total-box{

    background:#fff7ed;

    border-left:5px solid #ff5722;

    padding:18px;

    border-radius:12px;

    color:#333;

}





/* TABLE */

.table{

    margin-bottom:0;

}



.table thead th{

    background:#ff5722;

    color:white;

    border:none;

    text-align:center;

    padding:15px;

}



.table td{

    vertical-align:middle;

    color:#333;

}



.table tbody tr{

    transition:.3s;

}



.table tbody tr:hover{

    background:#fff7ed;

}





/* BADGE */

.badge{

    padding:9px 14px;

    border-radius:20px;

    font-size:12px;

}





/* SELECT */

.form-select{

    border-radius:10px;

    border:1px solid #ddd;

}



.form-select:focus{

    border-color:#ff5722;

    box-shadow:0 0 0 .15rem rgba(255,87,34,.2);

}





/* UPDATE BUTTON */

.btn-update{

    background:#ff5722;

    color:white;

    border:none;

    border-radius:10px;

    padding:7px 16px;

    font-weight:600;

}



.btn-update:hover{

    background:#e64a19;

    color:white;

}





/* BUTTON */

.btn{

    border-radius:10px;

}





</style>





<div class="main-box">


    <div class="top-header">


        <h2>

            Manajemen Peminjaman

        </h2>


        <p class="mb-0">

            Kelola status peminjaman buku perpustakaan.

        </p>


    </div>





    <div class="p-4">



        @if(session('success'))


        <div class="alert alert-success">

            {{ session('success') }}

        </div>


        @endif





        <div class="total-box mb-4">


            Total Data Peminjaman :

            <strong>

                {{ $data->count() }}

            </strong>


        </div>








        <div class="table-responsive">



            <table class="table table-bordered table-hover align-middle">



                <thead>


                    <tr>


                        <th width="100">

                            ID

                        </th>


                        <th>

                            Nama User

                        </th>


                        <th>

                            Buku

                        </th>


                        <th width="100">

                            Durasi

                        </th>


                        <th width="150">

                            Biaya

                        </th>


                        <th width="180">

                            Status

                        </th>


                        <th width="280">

                            Update Status

                        </th>


                    </tr>


                </thead>





                <tbody>



                @forelse($data as $item)



                    <tr>



                        <td class="text-center">


                            #PMJ-{{ str_pad($item->id,4,'0',STR_PAD_LEFT) }}


                        </td>





                        <td>


                            {{ $item->user->name }}


                        </td>





                        <td>


                            {{ $item->buku->judul }}


                        </td>





                        <td class="text-center">


                            {{ $item->durasi }} Hari


                        </td>





                        <td class="fw-bold" style="color:#ff5722">


                            Rp {{ number_format($item->biaya,0,',','.') }}


                        </td>







                        <td class="text-center">



                            @if($item->status == 'Menunggu Konfirmasi')


                                <span class="badge bg-warning text-dark">

                                    Menunggu Konfirmasi

                                </span>



                            @elseif($item->status == 'Sedang Dipinjam')



                                <span class="badge bg-primary">

                                    Sedang Dipinjam

                                </span>



                            @else



                                <span class="badge bg-success">

                                    Sudah Dikembalikan

                                </span>



                            @endif



                        </td>







                        <td>



                            <form

                                action="/admin/peminjaman/{{ $item->id }}"

                                method="POST"

                                class="d-flex gap-2">



                                @csrf

                                @method('PUT')







                                <select

                                    name="status"

                                    class="form-select form-select-sm">





                                    <option value="Menunggu Konfirmasi"

                                    {{ $item->status=='Menunggu Konfirmasi'?'selected':'' }}>


                                        Menunggu Konfirmasi


                                    </option>







                                    <option value="Sedang Dipinjam"

                                    {{ $item->status=='SedangDipinjam'?'selected':'' }}>


                                        Sedang Dipinjam


                                    </option>







                                    <option value="Sudah Dikembalikan"

                                    {{ $item->status=='Sudah Dikembalikan'?'selected':'' }}>


                                        Sudah Dikembalikan


                                    </option>




                                </select>







                                <button

                                    type="submit"

                                    class="btn btn-update btn-sm">


                                    Update


                                </button>




                            </form>



                        </td>




                    </tr>





                @empty





                    <tr>


                        <td colspan="7" class="text-center py-4 text-muted">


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