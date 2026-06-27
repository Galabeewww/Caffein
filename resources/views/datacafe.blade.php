<!DOCTYPE html>
<html lang="en">


<head>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>CAFFEIN</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
		integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
	<link href="assets/css/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@1,400;1,700;1,900&family=Poppins:wght@700&family=Roboto&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="./assets/css/kelompok2-custom.css">
	<link rel="stylesheet" href="./assets/css/animate/fade-in-anim.css">
    <link rel="stylesheet" href="./assets/css/animate/navbar-anim-light.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4bw+/aepP/YC94hEpVNVgiZdgIC5+VKNBQNGCHeKRQN+PtmoHDEXuppvnDJzQIu9" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.css" integrity="sha512-3pIirOrwegjM6erE5gPSwkUzO+3cTjpnV9lexlNZqvupR64iZBnOOTiiLPb9M36zpMScbmUNIcHUqKD47M719g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .head-spacing{
            height: 3.5rem;
        }
    </style>
</head>

<body>
	<nav id="header" class="navbar pb-0 navbar-expand-lg navbar-light bg-white fixed-top">
        <div class="container-lg border-bottom border-2 border-dark">
            <a class="navbar-brand" href="#">
                <h1 class="text-black tourmaline h1 my-0">A-Caffein</h1>
            </a>
            <button class="text-black navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <i class="h3 bi bi-list mobile-nav-toggle"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="fw-bold ms-auto">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link text-black poppins">Hi, {{ Auth::user()->name }}</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-black poppins">|</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-black poppins" href="/login">Logout</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
	<div class="head-spacing"></div>
	<div class="container">
        <a href="/tambahcafe" class="btn btn-success mt-5 mb-3">Tambah Data</a>
        <table class="table-3">
            <thead>
              <tr>
                <th scope="col">#</th>
                <th scope="col">Nama</th>
                <th scope="col">Gambar</th>
                <th scope="col">Deskripsi</th>
                <th scope="col">Alamat</th>
                <th scope="col">Kontak</th>
                <th scope="col">Operasional</th>
                <th scope="col">Menu</th>
                <th scope="col">Ulasan</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody class="table-group-divider">
                @php
                    $no =1;
                @endphp
                @foreach ($data as $index => $datacafe)
                <tr>
                    <th scope="row">{{ $index + $data->firstItem() }}</th>
                    <td>{{ $datacafe->nama }}</td>
                    <td> <img src="{{ asset('foto_cafe/'.$datacafe->foto_cafe) }}" alt="" width="50px" height="50px" style="object-fit: cover;"></td>
                    <td>{{ $datacafe->desc }}</td>
                    <td>{{ $datacafe->alamat }}</td>
                    <td>{{ $datacafe->kontak }}</td>
                    <td>{{ $datacafe->jam }}</td>
                    <td><img src="{{ asset('foto_menu/'.$datacafe->foto_menu) }}" alt="" width="50px" height="50px" style="object-fit: cover;"></td>
                    <td>{{ $datacafe->ulasan }}</td>
                    <td>{{ $datacafe->created_at }}</td>
                    <td>
                        <a href="/tampilcafe/{{ $datacafe->id }}" class="btn btn-success"><i class="bi bi-pen"></i></a>
                        <a href="#" type="button" class="btn btn-danger delete " data-id="{{ $datacafe->id }}" data-name="{{ $datacafe->nama }}"><i class="bi bi-trash3"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
          </table>
          <div class="d-flex justify-content-center mt-5">
            {{  $data->links() }}
        </div>


		<!--Footer-->
		<footer class="row gx-0 px-0 roboto">
            <hr>
            <h3 class="text-end my-3">
                666 Caffein <br>
                info@the-caffein.agency
            </h3>
            <p class="text-end">
            © 2023 The-caffein Agency. <br>
            All rights reserved.
            </p>
        </footer>
	</div>

	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
	<script src="./assets/js/fadeInAnim.js"></script>
    <script src="./assets/js/navbarAnimLight.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-HwwvtgBNo3bZJJLYd8oVXjrBZt8cqVSpeBNS5n7C8IVInixGAoxmnlMuBnhbgrkm" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha256-2Pmvv0kuTBOenSvLm6bvfBSSHrUJ+3A7x6P5Ebd07/g=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</body>
<script>
    $('.delete').click(function(){
        var cafeid = $(this).attr('data-id');
        var cafenama = $(this).attr('data-name');
        Swal.fire({
            title: 'Kamu Yakin?',
            text: "Akan menghapus data "+cafenama+" ",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Delete'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "/hapuscafe/"+cafeid+""
                Swal.fire(
                'Terhapus',
                'Data anda telah dihapus.',
                'success'
                )
            } else {
                Swal.fire('Data tidak jadi dihapus')
            }
        });
    });
  </script>

  <script>
    @if (Session::has('success'))
    toastr.success("{{ Session::get('success') }}")
    @endif
  </script>
</html>
