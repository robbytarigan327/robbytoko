@extends('layout.app')

@section('title','Katalog Buku')

@section('content')

<style>
    body {
        background: #f8fafc;
        font-family: 'Segoe UI', sans-serif;
    }


    /* PANEL */

    .library-panel {

        background: #ffffff;

        border-radius: 25px;

        padding: 30px;

        box-shadow: 0 15px 40px rgba(0, 0, 0, .08);

        border: 1px solid #eeeeee;

    }



    /* HEADER */

    .dashboard-header {

        display: flex;

        justify-content: space-between;

        align-items: center;

        background: linear-gradient(135deg, #ff7a00, #ff4d00);

        padding: 30px;

        border-radius: 20px;

        margin-bottom: 25px;

    }



    .dashboard-header h1 {

        color: white;

        font-size: 32px;

        font-weight: 800;

        margin: 0;

    }



    .dashboard-header p {

        color: #fff1e6;

    }





    /* STAT */

    .stat-box {

        display: flex;

        gap: 20px;

        margin-bottom: 25px;

    }



    .stat-card {

        flex: 1;

        background: white;

        border-radius: 18px;

        padding: 25px;

        border: 1px solid #eeeeee;

        box-shadow: 0 5px 15px rgba(0, 0, 0, .06);

    }



    .stat-card h2 {

        color: #ff5722;

        font-size: 32px;

        font-weight: 800;

    }



    .stat-card span {

        color: #64748b;

    }





    /* SEARCH */

    .search-panel {

        background: #fff7ed;

        padding: 20px;

        border-radius: 18px;

        margin-bottom: 25px;

    }



    .form-control {

        background: white;

        border: 1px solid #ddd;

        color: #333;

        border-radius: 12px;

        padding: 12px;

    }



    .form-control:focus {

        background: white;

        color: #333;

        border-color: #ff5722;

        box-shadow: 0 0 0 .15rem rgba(255, 87, 34, .15);

    }





    /* TABLE */

    .table-box {

        border-radius: 20px;

        overflow: hidden;

        border: 1px solid #eee;

    }



    .table {

        margin: 0;

    }



    .table thead {

        background: #ff5722;

        color: white;

    }



    .table thead th {

        padding: 18px;

        border: none;

    }



    .table td {

        padding: 16px;

        vertical-align: middle;

    }



    .table tbody tr {

        background: white;

        transition: .3s;

    }



    .table tbody tr:hover {

        background: #fff7ed;

    }





    /* IMAGE */

    .cover {

        width: 70px;

        height: 100px;

        object-fit: cover;

        border-radius: 10px;

        border: 2px solid #eee;

    }





    .book-name {

        color: #222;

        font-weight: 700;

    }





    .desc {

        max-width: 220px;

        color: #64748b;

    }






    /* BUTTON */

    .btn {

        border-radius: 10px;

        font-weight: 600;

    }



    .btn-primary {

        background: #ff5722;

        border: none;

    }



    .btn-primary:hover {

        background: #e64a19;

    }



    .btn-success {

        background: #16a34a;

        border: none;

    }



    .btn-danger {

        background: #dc2626;

        border: none;

    }



    .btn-warning {

        background: #f59e0b;

        border: none;

        color: white;

    }



    .btn-secondary {

        background: #64748b;

        border: none;

    }
</style>





<div class="library-panel">



    <div class="dashboard-header">


        <div>

            <h1>
                Sistem Perpustakaan
            
            </h1>


            <p>
                Dashboard Katalog Buku Laravel 12
            </p>


        </div>





        <div>


            @can('isPustakawan')


            <a href="{{ url('/buku/create') }}"
                class="btn btn-success">

                + Tambah Buku

            </a>



            <a href="{{ route('buku.pdf') }}"
                class="btn btn-danger">

                Cetak PDF

            </a>


            @endcan


        </div>



    </div>








    <div class="stat-box">


        <div class="stat-card">

            <h2>

                {{ $data->count() }}

            </h2>

            <span>

                Total Koleksi Buku

            </span>

        </div>






        <div class="stat-card">

            <h2>

                {{ $data->where('stok','>',0)->count() }}

            </h2>

            <span>

                Buku Tersedia

            </span>

        </div>






        <div class="stat-card">

            <h2>

                {{ $data->where('stok',0)->count() }}

            </h2>

            <span>

                Stok Habis

            </span>

        </div>



    </div>









    <div class="search-panel">


        <form action="{{ url('/buku') }}"

            method="GET"

            class="d-flex">


            <input

                type="text"

                name="search"

                class="form-control me-2"

                placeholder="Cari judul atau pengarang..."

                value="{{ request('search') }}">



            <button class="btn btn-primary">

                Cari

            </button>


        </form>


    </div>









    <div class="table-box">


        <table class="table table-hover">


            <thead>


                <tr>

                    <th>No</th>

                    <th>Sampul</th>

                    <th>Judul</th>

                    <th>Pengarang</th>

                    <th>Tahun</th>

                    <th>Stok</th>

                    <th>Sinopsis</th>

                    <th>Aksi</th>

                </tr>


            </thead>





            <tbody>


                @forelse($data as $item)


                <tr>


                    <td>

                        {{ $loop->iteration }}

                    </td>




                    <td>


                        @if($item->sampul_buku)


                        <img

                            src="{{ asset('storage/'.$item->sampul_buku) }}"

                            class="cover">


                        @else


                        <img

                            src="https://via.placeholder.com/70x100"

                            class="cover">


                        @endif


                    </td>





                    <td>

                        <div class="book-name">

                            {{ $item->judul }}

                        </div>

                    </td>





                    <td>

                        {{ $item->pengarang }}

                    </td>




                    <td>

                        {{ $item->tahun_terbit }}

                    </td>





                    <td>


                        @if($item->stok > 0)


                        <span class="badge bg-success">

                            {{ $item->stok }}

                        </span>


                        @else


                        <span class="badge bg-danger">

                            Habis

                        </span>


                        @endif


                    </td>






                    <td>

                        <div class="desc">

                            {{ $item->sinopsis }}

                        </div>

                    </td>







                    <td>



                        @can('isPustakawan')


                        <a href="{{ url('/buku/'.$item->id.'/edit') }}"

                            class="btn btn-warning btn-sm">

                            Edit

                        </a>





                        <form action="{{ url('/buku/'.$item->id) }}"

                            method="POST"

                            class="d-inline">


                            @csrf

                            @method('DELETE')


                            <button

                                class="btn btn-danger btn-sm"

                                onclick="return confirm('Yakin hapus buku?')">

                                Hapus

                            </button>


                        </form>


                        @endcan







                        @cannot('isPustakawan')


                        @if($item->stok > 0)


                        <a href="{{ route('peminjaman.create',['buku_id'=>$item->id]) }}"

                            class="btn btn-primary btn-sm">

                            Pinjam

                        </a>


                        @else


                        <button class="btn btn-secondary btn-sm" disabled>

                            Stok Habis

                        </button>


                        @endif


                        @endcannot



                    </td>



                </tr>



                @empty


                <tr>

                    <td colspan="8" class="text-center py-4">

                        Belum ada data buku

                    </td>

                </tr>


                @endforelse



            </tbody>


        </table>


    </div>




</div>


@endsection