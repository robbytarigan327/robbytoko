@extends('layout.app')

@section('title','Edit Buku')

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

    border:1px solid #eee;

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

    color:#fff3e6;

}





/* FORM */

.form-label{

    color:#333;

    font-weight:600;

}



.form-control{

    background:#fff;

    border:1px solid #ddd;

    border-radius:12px;

    padding:12px 15px;

    color:#333;

}



.form-control:focus{

    border-color:#ff5722;

    box-shadow:0 0 0 .15rem rgba(255,87,34,.15);

}





.form-control::placeholder{

    color:#999;

}





/* IMAGE */

.preview{

    width:180px;

    height:240px;

    object-fit:cover;

    border-radius:12px;

    border:1px solid #ddd;

    padding:5px;

}





.text-muted{

    color:#777!important;

}





/* BUTTON */

.btn-update{

    background:#ff5722;

    color:white;

    border:none;

    border-radius:10px;

    padding:12px 25px;

    font-weight:600;

}



.btn-update:hover{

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

            Edit Buku

        </h2>


        <p>

            Perbarui informasi buku perpustakaan

        </p>


    </div>







    <div class="p-4">





        <form action="{{ url('/buku/'.$buku->id) }}"

              method="POST"

              enctype="multipart/form-data">



            @csrf

            @method('PUT')







            <div class="mb-3">


                <label class="form-label">

                    Judul Buku

                </label>



                <input

                    type="text"

                    name="judul"

                    value="{{ old('judul',$buku->judul) }}"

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

                    value="{{ old('pengarang',$buku->pengarang) }}"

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

                        value="{{ old('tahun_terbit',$buku->tahun_terbit) }}"

                        class="form-control">



                </div>





                <div class="col-md-6 mb-3">


                    <label class="form-label">

                        Stok Buku

                    </label>



                    <input

                        type="number"

                        name="stok"

                        min="0"

                        value="{{ old('stok',$buku->stok) }}"

                        class="form-control">



                </div>



            </div>









            <div class="mb-3">


                <label class="form-label">

                    Sinopsis

                </label>



                <textarea

                    name="sinopsis"

                    rows="5"

                    class="form-control">{{ old('sinopsis',$buku->sinopsis) }}</textarea>



            </div>









            <div class="mb-3">


                <label class="form-label">

                    Sampul Saat Ini

                </label>



                <br>



                @if($buku->sampul_buku)


                    <img

                    src="{{ asset('storage/'.$buku->sampul_buku) }}"

                    class="preview">



                @else


                    <p class="text-muted">

                        Belum ada sampul buku

                    </p>


                @endif



            </div>









            <div class="mb-4">


                <label class="form-label">

                    Ganti Sampul Buku

                </label>



                <input

                    type="file"

                    name="sampul_buku"

                    class="form-control">



            </div>








            <button

                type="submit"

                class="btn btn-update">


                💾 Simpan Perubahan


            </button>





            <a

                href="{{ url('/buku') }}"

                class="btn btn-secondary">


                Kembali


            </a>






        </form>





    </div>



</div>



@endsection