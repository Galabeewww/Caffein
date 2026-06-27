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
	<link rel="stylesheet" href="./assets/css/animate/journey-anim.css">
    <link rel="stylesheet" href="./assets/css/animate/navbar-anim.css">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <style>
        body{
            width: 100vw;
            max-width: 100vw;
            overflow-x: hidden;
        }

        .transition-to-black{
            height: 20vh;
            background-image: linear-gradient(#ffffff00, #000);
        }

        .text-red{
            color: #cf0002 !important;
        }
        .transition-to-white-1{
            width: 100%;
            height: 12vh;
            background-image: linear-gradient(#000, #3b3b3b);
        }
        .transition-to-white-2{
            width: 100%;
            height: 5vh;
            background-image: linear-gradient(#181818, #6e6e6e);
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
        }
        .vw-110{
            height: 110vh;
        }
        .wrap-background{
            position:absolute;
            top: 0;
            bottom: 0;
            pointer-events: none;
        }
        .wrap-relative{
            position: relative;
            top: 10vh;
        }

        .wrap-video{
            position: relative;
            overflow: hidden;
            pointer-events: none;
        }

        #myVideo {
			z-index: -1;
			position: absolute;
			top: 50%;
			left: 50%;
            transform: translate(-50%,-50%);
			filter: blur(3px);
			min-height: 100vh;
            object-fit: cover;
		}

	</style>

</head>

<body>
    <nav id="header" class="navbar navbar-expand-lg navbar-light bg-transparent fixed-top">
        <div class="container-lg">
            <a class="navbar-brand" href="#journey">
                <h1 class="text-white tourmaline h1 my-0">Caffein</h1>
            </a>
            <button class="text-white navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <i class="h3 bi bi-list mobile-nav-toggle"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav fw-bold ms-auto">
                    <a class="nav-link text-white poppins" href="#">HOME</a>
                    <a class="nav-link text-white poppins" href="#featured">TRENDING</a>
                    <a class="nav-link text-white poppins" href="/explore">EXPLORE</a>
                    <a class="nav-link text-white poppins" href="/about">ABOUT</a>
                </div>
            </div>
        </div>
    </nav>
    <section class="container-fluid px-0 vh-100 d-flex flex-column">
        <div class="row flex-grow-1 gx-0">
            <div class="container-md d-flex flex-column justify-content-center align-items-center wrap-relative px-0">
                <h2 class="text-center mb-3 text-white montserrat fw-bolder fst-italic">
                    Kunjungi Surga Rasa Kopi
                </h2>
                <h3 class="text-center text-white roboto fw-normal mb-3">
                    Rekomendasi Cafe Terbaik yang Wajib Dicoba!
                </h3>
                <a href="/explore" style="width: max-content;" class="btn btn-outline-light rounded-0 border-3">
                    <h3 class="h3 roboto my-0">
                        EXPLORE
                    </h3>
                </a>
            </div>
        </div>
        <div class=" row transition-to-black gx-0"></div>
    </section>
    <div class="wrap-background w-100 vh-100">
        <div class="wrap-video h-100 w-100">
            <div class="wrap-video h-100 w-100">
                <video autoplay muted loop id="myVideo">
                </video>
            </div>
        </div>
    </div>
    {{-- TRENDING CAFE 1 --}}
    <div id="featured" class="container-fluid min-vh-100 px-0 w-100" style="background:#000;">
        <div class="container h-100 d-none d-lg-flex flex-column justify-content-center">
            <div class="row mb-5">
                <h3 class="montserrat fst-italic text-white">
                    TRENDING CAFE BY US
                </h3>
            </div>
            <div class="row gx-3">
          @foreach ($data->take(3) as $date)
                <div class="col-4">
                    <div class="container-fluid px-0">
                        <div class="row">
                            <img src="{{url('foto_cafe')}}/{{$date->foto_cafe}}" alt="{{ $date->nama }}">
                        </div>
                        <div class="row mt-4">
                            <h5 class="montserrat fst-italic text-white text-center" style=" text-transform: uppercase;">{{ $date->nama }}</h5>
                        </div>
                        <div class="row">
                            <center>
                            <a href="/journeycafe/{{ $date->id }}" class="text-decoration-none text-link" style="width: max-content;">
                                <p class="fs-6 fst-italic fw-bold text-red ">VIEW CAFE <i class="bi bi-arrow-right-circle"></i></p>
                            </a>
                            </center>
                        </div>
                    </div>
                </div>
            @endforeach
            </div>
        </div>

         {{-- TRENDING CAFE 1 END --}}

          {{-- TRENDING CAFE 2 --}}
        <div id="carousel" class="container d-lg-none d-flex flex-column h-100 pt-5">
            <div class="row mb-5">
                <h3 class="montserrat fst-italic text-white text-center">
                    TRENDING CAFE BY US
                </h3>
            </div>
            <div class="row flex-grow-1 d-flex flex-row justify-content-center align-items-center">
                <div class="prev col-2" id="prv" onclick="prevSlide()">
                    <i class="bi bi-caret-left text-white h1 text-end"></i>
                </div>
                <div id="mobile" class="col-8 d-flex justify-content-center align-items-center flex-column" ></div>
                <div class="next col-2" id="nxt" onclick="nextSlide()">
                    <i class="bi bi-caret-right text-white h1 text-start"></i>
                </div>
            </div>

            <div class="game-card-container d-none">
                @foreach ($data->take(3) as $dt)
                <div class="game-card">
                    <div class="row">
                        <img src="{{url('foto_cafe')}}/{{$dt->foto_cafe}}" alt="{{ $dt->nama }}" style=" text-transform: uppercase;">
                    </div>
                    <div class="row mt-4">
                        <h5 class="montserrat fst-italic text-white">{{ $dt->nama }}</h5>
                    </div>
                    <div class="row">
                        <a href="/journeycafe/{{ $dt->id }}" class="text-decoration-none text-link" style="width: max-content;">
                            <p class="fs-6 fst-italic fw-bold text-red">VIEW CAFE <i class="bi bi-arrow-right-circle"></i></p>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
     {{-- TRENDING CAFE 2   --}}
    <div id="support" class="transition-to-white-1"></div>
    <div class="transition-to-white-2"></div>
    <div class="container vh-100 w-100 d-flex justify-content-center flex-column align-items-center relative-opp">
        <img src="image/removebg.png" alt="" style="width: 30%; border-radius: 130px; object-fit: cover" class="mb-3">
        <p class="text-dark tourmaline h1 my-0" style="font-size: 100px">Caffein</p>
        <h3 class="mt-0 montserrat fst-italic fw-bold text-red text-center position-relative journey-sub">Created By CAFFEIN</h3>
    </div>
    <footer class="container-fluid px-0 roboto border-top border-5 border-dark">
        <div class="container-md">
            <h3 class="text-end my-3">
                666 Caffein <br>
                info@the-caffein.agency
            </h3>
            <p class="text-end">
            © 2023 The-Caffein Agency. <br>
            All rights reserved.
            </p>
        </div>
    </footer>

	<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src="./assets/js/navbarAnim.js"></script>
    <script src="./assets/js/lightWeightCarousel.js"></script>
    <script>
        const video = document.querySelector('#myVideo');
        const source = document.createElement('source');
        let isMobile;
        function setMobile(){
            if((window.innerWidth/window.innerHeight)>0.9){
                source.setAttribute('src', './image/vkopi.mp4');
                video.appendChild(source);
                video.play();
                isMobile = false;
            }else{
                source.setAttribute('src', './image/background-mobile.mp4');
                video.appendChild(source);
                video.play();
                isMobile = true;
            }
        }setMobile();

        function checkBg(){
            if(isMobile && (window.innerWidth/window.innerHeight)>0.9){
                video.pause();
                source.setAttribute('src', './image/vkopi.mp4');
                video.load();
                video.play();
                isMobile = false;
            }else if(!isMobile && (window.innerWidth/window.innerHeight)<0.9){
                video.pause();
                source.setAttribute('src', './image/background-mobile.mp4');
                video.load();
                video.play();
                isMobile = true;
            }
        }

        window.addEventListener('resize',checkBg);
    </script>
</body>
</html>
