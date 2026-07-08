@extends('layout.app')

@section('title','Tambah Buku')

@section('content')

<style>

body{
    background:#f8fafc;
}


/* CARD */

.main-card{

    background:#ffffff;

    border-radius:18px;

    overflow:hidden;

    box-shadow:0 10px 30px rgba(0,0,0,.08);

    border:1px solid #eeeeee;

}



/* HEADER */

.top-header{

    background:linear-gradient(135deg,#ff7a00,#ff4d00);

    color:white;

    padding:30px;

}



.top-header h2{

    margin:0;

    font-size:30px;

    font-weight:700;

}



.top-header p{

    margin-top:8px;

    margin-bottom:0;

    color:#fff1e6;

}





/* LABEL */

.form-label{

    color:#333;

    font-weight:600;

}





/* INPUT */

.form-control{

    background:#ffffff;

    color:#333;

    border:1px solid #ddd;

    border-radius:12px;

    padding:12px 15px;

}



.form-control:focus{

    background:#fff;

    color:#333;

    border-color:#ff5722;

    box-shadow:0 0 0 .15rem rgba(255,87,34,.15);

}



.form-control::placeholder{

    color:#999;

}



textarea.form-control{

    resize:none;

}





/* BUTTON */

.btn-save{

    background:#ff5722;

    color:white;

    border:none;

    border-radius:10px;

    padding:12px 25px;

    font-weight:600;

}



.btn-save:hover{

    background:#e64a19;

    color:white;

}





.btn-secondary{

    background:#6b7280;

    border:none;

    border-radius:10px;

    padding:12px 25px;

}



.btn-secondary:hover{

    background:#4b5563;

}





.invalid-feedback{

    display:block;

}



</style>





<div class="main-card">



    <div class="top-header">


        <h2>

            Tambah Buku

        </h2>


        <p>

            Tambahkan data buku baru ke sistem perpustakaan

        </p>


    </div>








    <div class="p-4">



        <form action="{{ url('/buku/store') }}"

              method="POST"

              enctype="multipart/form-data">



            @csrf







            <div class="mb-3">


                <label class="form-label">

                    Judul Buku

                </label>



                <input

                    type="text"

                    name="judul"

                    value="{{ old('judul') }}"

                    placeholder="Masukkan judul buku"

                    class="form-control @error('judul') is-invalid @enderror">



                @error('judul')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror



            </div>









            <div class="mb-3">


                <label class="form-label">

                    Pengarang

                </label>



                <input

                    type="text"

                    name="pengarang"

                    value="{{ old('pengarang') }}"

                    placeholder="Masukkan nama pengarang"

                    class="form-control @error('pengarang') is-invalid @enderror">



                @error('pengarang')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror



            </div>









            <div class="row">


                <div class="col-md-6 mb-3">


                    <label class="form-label">

                        Tahun Terbit

                    </label>



                    <input

                        type="number"

                        name="tahun_terbit"

                        value="{{ old('tahun_terbit') }}"

                        placeholder="Contoh: 2024"

                        class="form-control @error('tahun_terbit') is-invalid @enderror">



                    @error('tahun_terbit')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror



                </div>






                <div class="col-md-6 mb-3">


                    <label class="form-label">

                        Stok Buku

                    </label>



                    <input

                        type="number"

                        name="stok"

                        min="0"

                        value="{{ old('stok',1) }}"

                        class="form-control @error('stok') is-invalid @enderror">



                    @error('stok')

                    <div class="invalid-feedback">

                        {{ $message }}

                    </div>

                    @enderror



                </div>


            </div>









            <div class="mb-3">


                <label class="form-label">

                    Sinopsis

                </label>



                <textarea

                    name="sinopsis"

                    rows="5"

                    placeholder="Masukkan sinopsis buku"

                    class="form-control @error('sinopsis') is-invalid @enderror">{{ old('sinopsis') }}</textarea>



                @error('sinopsis')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror



            </div>









            <div class="mb-4">


                <label class="form-label">

                    Sampul Buku

                </label>



                <input

                    type="file"

                    name="sampul_buku"

                    class="form-control @error('sampul_buku') is-invalid @enderror">



                @error('sampul_buku')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror



            </div>








            <button type="submit"

                    class="btn btn-save">


                📚 Simpan Buku


            </button>





            <a href="{{ url('/buku') }}"

               class="btn btn-secondary">


                Kembali


            </a>





        </form>



    </div>




</div>



@endsection