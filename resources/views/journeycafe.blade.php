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
	<link rel="stylesheet" href="../../assets/css/kelompok2-custom.css">
	<link rel="stylesheet" href="../../assets/css/animate/fade-in-anim.css">
    <link rel="stylesheet" href="../../assets/css/animate/navbar-anim-light.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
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
                <h1 class="text-black tourmaline h1 my-0">Caffein</h1>
            </a>
            <button class="text-black navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <i class="h3 bi bi-list mobile-nav-toggle"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="fw-bold ms-auto">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link text-black poppins" href="/">HOME</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-black poppins" href="/explore">EXPLORE</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-black poppins" href="/about">ABOUT</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
	<div class="head-spacing"></div>
	<div class="container">
		<article class="row content gx-md-4 roboto border-bottom border-2 border-dark py-5 d-flex">
			<div class="col-md">
				<img src="{{ asset('foto_cafe/'.$data->foto_cafe) }}"class="img-fluid"/>
			</div>
			<section class="col-md align-self-center">
				<h2 class="my-2 text-center text-md-start mb-3" style=" text-transform: uppercase;">{{ $data->nama }}</h2>
                <h6><i class="bi bi-star-fill" style="margin-right: 10px;"></i>Rating {{ $data->ulasan }}</h6>
                <h6><i class="bi bi-geo-alt-fill" style="margin-right: 10px;"></i>{{ $data->alamat }} <i class="bi bi-telephone-fill" style="margin-right: 5px;"></i>{{ $data->kontak }}</h6>
                <h6><i class="bi bi-clock-fill" style="margin-right: 10px;"></i>{{ $data->jam }}</h6>
                <p class="text-center text-md-start ">
                    {{ $data->desc }}
				</p>

                <!-- Button trigger modal -->
                <button type="button" class="btn btn-dark mt-3" data-bs-toggle="modal" data-bs-target="#exampleModal">
                    Lihat Menu
                </button>
                <!-- Modal -->
                <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Foto Menu</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                        <p class="text-center"><img src="{{ asset('foto_menu/'.$data->foto_menu) }}" alt="menu" style="width: 300px;object-fit: cover;" class="img-fluid"></p>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                    </div>
                </div>
				{{-- <p class="fw-bold ">
					<a class="text-decoration-none text-dark text-center text-lg-end d-block" href="read1.html">READ MORE</a>
                </p> --}}
				</h3>
			</section>
		</article>
        <div class="row pt-3 d-flex justify-content-center flex-row">
			<a href="/explore" style="width:max-content;"  class="text-decoration-none text-dark text-center text-lg-start d-block text-decoration-none text-link">
				<p class="display-3 Montserrat fst-italic text-center">
					<i class="bi bi-arrow-left-circle"></i> Back
				</p>
			</a>
		</div>



		<!--Footer-->
		<footer class="row gx-0 px-0 roboto">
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
</body>
</html>
