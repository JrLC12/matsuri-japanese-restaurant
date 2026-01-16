<!-- HERO SECTION -->
<section class="snap-section hero-section" id="heroTab">

    <style>
        .h-anim-lantern {

            z-index: 2;

            animation: lanternFloat 6s ease-in-out infinite;

            pointer-events: none;

        }



        /* FLOAT animation (normal) */

        @keyframes lanternFloat {

            0% {

                transform: translateY(0);

                opacity: 0.9;

            }



            50% {

                transform: translateY(-10px);

                opacity: 1;

            }



            100% {

                transform: translateY(0);

                opacity: 0.9;

            }

        }



        /* FLOAT + FLIP animation */

        @keyframes lanternFloatFlipped {

            0% {

                transform: scaleX(-1) translateY(0);

                opacity: 0.9;

            }



            50% {

                transform: scaleX(-1) translateY(-10px);

                opacity: 1;

            }



            100% {

                transform: scaleX(-1) translateY(0);

                opacity: 0.9;

            }

        }
    </style>

    <header class="hero bg-dark text-white d-flex align-items-center justify-content-center pb-5">

        <!-- Black Overlay -->

        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.7);">

        </div>

        <div class="container text-center pb-5">

            <!-- Lanterns (Responsive) -->

            <div class="position-absolute top-0 start-0 w-50 h-100 h-anim-lantern">

                <img src="assets/images/lanterns.png" alt="Lanterns" class="img-fluid h-100" style="object-fit: cover;">

            </div>

            <div class="position-absolute top-0 start-0 w-50 h-100 h-anim-lantern" style="left:-5%;">

                <img src="assets/images/lanterns.png" alt="Lanterns" class="img-fluid h-100" style="object-fit: cover;">

            </div>

            <div class="position-absolute top-0 end-0 w-50 h-100 h-anim-lantern">

                <img src="assets/images/lanterns.png" alt="Lanterns" class="img-fluid h-100"
                    style="object-fit: cover; transform: scaleX(-1);">

            </div>

            <div class="position-absolute top-0 end-0 w-50 h-100 h-anim-lantern" style="right:-5%;">

                <img src="assets/images/lanterns.png" alt="Lanterns" class="img-fluid h-100"
                    style="object-fit: cover; transform: scaleX(-1);">

            </div>



            <!-- Content -->

            <div class="hero-content mb-5">

                <h1 class="hero-title mb-3">祭 <span class="matsuri">Matsuri</span></h1>

                <p class="lead hero-tag mb-3">Authentic Japanese Restaurant <?php echo WEB_ROOT ?></p>

                <p class="hero-sub mb-4">Experience the harmony of tradition and innovation in every carefully

                    crafted

                    dish</p>

                <div class="d-flex justify-content-center gap-3">

                    <a class="btn btn-danger btn-glow btn-lg px-4">Reserve a Table </a>

                    <a class="btn btn-outline-light btn-lg px-4">Order now</a>

                </div>

            </div>

        </div>

    </header>

</section>
<!-- HERO SECTION -->

<!-- MENU SECTION start-->
<section class="snap-section menu-section" id="menuTab">
    <main class="py-lg-5 py-sm-5 py-md-0 wood-bg">
        <div class="container position-relative mb-5">
            <!-- start CONVEYOR BELT SECTION -->
            <div class="conveyor-wrap position-relative top-50 start-50 translate-middle" id="conveyorWrap">
                <div class="belt" id="belt">

                    <div class="belt-item" data-id="1"><img src="assets/images/item1.png" alt="Item 1"
                            draggable="false"></div>

                    <div class="belt-item" data-id="2"><img src="assets/images/item2.png" alt="Item 2"
                            draggable="false"></div>

                    <div class="belt-item" data-id="3"><img src="assets/images/item3.png" alt="Item 3"
                            draggable="false"></div>

                    <div class="belt-item" data-id="4"><img src="assets/images/item4.png" alt="Item 4"
                            draggable="false"></div>

                    <div class="belt-item" data-id="5"><img src="assets/images/item5.png" alt="Item 5"
                            draggable="false"></div>

                    <div class="belt-item" data-id="6"><img src="assets/images/item6.png" alt="Item 6"
                            draggable="false"></div>

                </div>

                <div class="six-marker" title="6 o'clock marker"></div>

            </div>

            <!-- END CONVEYOR BELT SECTION -->



            <!-- Desktop Info Section start-->

            <div class="row info-card-lg d-none d-lg-flex">

                <div class="col-8 p-5">

                    <h1 class="item-name" id="itemTitleDesktop">Item 1</h1>

                    <p class="price" id="itemPriceDesktop">₱2,500.00</p>

                    <p class="description" id="itemDescDesktop">

                        Delicious premium sushi. Delicious premium sushi. Delicious premium sushi. Delicious

                        premium sushi.

                    </p>

                </div>

                <div class="col-4 d-flex justify-content-center align-items-center">

                    <img src="assets/images/item1.png" alt="" id="itemImageDesktop"
                        class="img-fluid mb-3 rounded rotate-negative-35">

                </div>

            </div>

            <!-- Desktop Info Section end-->



            <!-- Mobile Info Section start-->

            <div class="container text-white text-center info-section d-block d-lg-none">

                <div class="info-card mx-auto p-4 mt-3" style="max-width: 380px;">

                    <img id="itemImage" src="assets/images/item1.png" alt="Item Image"
                        class="img-fluid mb-3 rounded shadow">

                    <h3 id="itemTitle">Item 1</h3>

                    <p id="itemPrice" class="price">₱2,500.00</p>

                    <p id="itemDesc">Delicious premium sushi.</p>

                </div>

            </div>

            <!-- Mobile Info Section end-->

        </div>

    </main>

</section>
<!-- MENU SECTION end-->

<!-- ABOUT SECTION START -->
<section class="snap-section about-section" id="aboutTab">
    <style>
        * {

            user-select: none;

            -webkit-user-drag: none;

        }



        .main-display {

            height: 400px;

            width: 100%;

            display: flex;

            justify-content: center;

        }



        .main-img {

            width: 600px;

            max-width: 100%;

            border-radius: 15px;

            border: 4px solid #fff;

            object-fit: cover;

            transition: 0.3s ease;

        }



        .gallery-content {

            display: flex;

            align-items: center;

            justify-content: center;

            perspective: 1000px;

            transform-style: preserve-3d;

            position: relative;

            z-index: 1;

        }



        .gallery-track {

            display: flex;

            justify-content: center;

            align-items: center;

            transform-style: preserve-3d;

            width: 1800px;

            height: auto;

            min-height: 200px;

            cursor: grab;

            transition: transform 1s ease-out;

        }



        .gallery-item {

            position: absolute;

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 8%;

            backface-visibility: hidden;

        }



        .gallery-img {

            pointer-events: none;

            height: 120px;

            width: 300px;

            border-radius: 15px;

            border: 3px solid #fff;

            object-fit: cover;

            transition: 0.3s ease;

        }



        .gallery-item:hover .gallery-img {

            transform: scale(1.05);

        }



        @media (max-width: 768px) {

            .gallery-img {

                height: 100px;

                width: 220px;

            }

        }



        /* ✅ NEW PART: ensure noren is above the gallery */

        #norenSvg {

            position: relative;

            z-index: 5;

            pointer-events: none;

        }
    </style>

    <div class="position-relative"
        style="max-height:950px;height:100vh; overflow:hidden;background:url('assets/images/about-bg.png') center/cover fixed;">

        <div class="position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0,0,0,0.5);">

        </div>

        <!-- SVG NOREN -->

        <svg id="norenSvg" class="mb-5" viewBox="0 0 1500 310" xmlns="http://www.w3.org/2000/svg"
            preserveAspectRatio="xMidYMin slice" style="width:100%;height:auto;display:block;">

            <!-- Wooden Beam -->

            <rect x="0" y="0" width="1500" height="25" rx="4" fill="#a36a3b" />

            <rect x="0" y="0" width="1500" height="6" fill="#c7955b" />

            <g id="panels" transform="translate(0,30)"></g>

        </svg>



        <div class="row container start-50  position-relative  p-0 translate-middle-x" style="top:-20%;z-index:2">

            <div class="col-8">

                <!-- MAIN ACTIVE IMAGE -->

                <div class="main-display text-center ">

                    <img id="mainDisplay" src="" class="main-img" />

                </div>



                <!-- 3D Carousel Track -->

                <div class="gallery-content" style="z-index: 1;">

                    <div class="gallery-track" id="galleryTrack"></div>

                </div>

            </div>

            <!-- <div class="col-4">

                        <div class="px-5 py-5 mx-0 mt-5 top-50">

                            <h1 style=" font-family: 'Merriweather', serif;">About us</h1>

                            Description for item 1. This is description for Item 1 and this description is

                            very long so take time to read this very long description of item 1. Description for item 1.

                            This is description for Item 1 and this description is very long so take time to read this

                            very

                            long description of item 1.Description for item 1. This is description for Item 1 and this

                            description is very long so take time to read this very long description of item 1.

                        </div>

                    </div> -->

            <style>
                .custom-matsuri-about-card {

                    height: 494px;

                    width: 363px;

                    border-radius: 12px;

                    overflow: hidden;

                    font-family: 'Times New Roman', serif;

                    position: relative;

                    top: 35px;

                    z-index: 1;

                }



                .custom-matsuri-label {

                    writing-mode: vertical-rl;

                    text-orientation: mixed;

                    font-weight: bold;

                    font-size: 24px;

                    color: #a63946;

                    right: 10px;

                    top: 60px;

                    z-index: 2;

                    position: absolute;

                }



                /* Pagination dots */

                .pagination-dots {

                    position: absolute;

                    bottom: 150px;

                    right: 25px;

                    display: flex;

                    flex-direction: column;

                    gap: 8px;

                }



                .dot {

                    width: 6px;

                    height: 30px;

                    border-radius: 3px;

                    background-color: #6c757d;

                    /* default secondary */

                    cursor: pointer;

                    transition: all 0.3s;

                }



                .dot.active {

                    background-color: #a63946;

                    /* active color */

                    height: 40px;

                }



                /* Down arrow button */

                .down-arrow-btn {

                    position: absolute;

                    bottom: 20px;

                    left: 50%;

                    transform: translateX(-50%);

                    border: 2px solid #a63946;

                    /* match active dot */

                    background: transparent;

                    border-radius: 50%;

                    width: 40px;

                    height: 40px;

                    display: flex;

                    align-items: center;

                    justify-content: center;

                    cursor: pointer;

                    transition: border-color 0.3s;

                }



                .down-arrow-btn svg {

                    width: 20px;

                    height: 20px;

                    fill: #a63946;

                }
            </style>



            <div class="col-4">

                <div class="custom-matsuri-about-card card position-relative bg-light">



                    <!-- Vertical label -->

                    <div class="custom-matsuri-label d-flex align-items-start">

                        MATSURI

                    </div>



                    <!-- Image -->

                    <img src="assets/images/sakura.png" class="position-absolute"
                        style="top:0; right:0; height:210px; width:310px; object-fit:cover; opacity:0.7; z-index:1;"
                        alt="">



                    <!-- Content -->

                    <div class="card-body pe-5"
                        style="height:100%; overflow-y:auto; position:relative; padding-top:200px;background:#DECDAF;">

                        <p class="description" id="descText">

                            Description for item 1. This is description for Item 1 and this description is very

                            long so take time to read this very long description of item 1.

                        </p>

                    </div>



                    <!-- Pagination Dots -->

                    <div class="pagination-dots" id="paginationDots">

                        <span class="dot"></span>

                        <span class="dot"></span>

                        <span class="dot"></span>

                    </div>



                    <!-- Down Arrow Button -->

                    <button class="down-arrow-btn" id="downArrowBtn">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">

                            <path d="M12 16l-6-6h12z" />

                        </svg>

                    </button>



                </div>

            </div>



            <script>

                const descriptions = [

                    "Description for item 1. This is description for Item 1 and this description is very long so take time to read this very long description of item 1.",

                    "Second description goes here. More text for the second page of the card.",

                    "Third description for item 1. Another long text example for pagination."

                ];



                let current = 0;

                const descText = document.getElementById('descText');

                const dots = document.querySelectorAll('.dot');

                const downArrowBtn = document.getElementById('downArrowBtn');



                // Update pagination dots & arrow color

                function updateDots() {

                    dots.forEach((d, i) => {

                        if (i === current) {

                            d.classList.add('active');

                        } else {

                            d.classList.remove('active');

                        }

                    });

                    // Update down arrow color to match active dot

                    downArrowBtn.style.borderColor = dots[current].classList.contains('active') ? '#a63946' : '#6c757d';

                    downArrowBtn.querySelector('svg').style.fill = dots[current].classList.contains('active') ? '#a63946' : '#6c757d';

                }



                // Click on dots to jump to page

                dots.forEach((dot, idx) => {

                    dot.addEventListener('click', () => {

                        current = idx;

                        descText.innerText = descriptions[current];

                        updateDots();

                    });

                });



                // Click down arrow to go to next page

                downArrowBtn.addEventListener('click', () => {

                    current = (current + 1) % descriptions.length;

                    descText.innerText = descriptions[current];

                    updateDots();

                });



                // Initialize

                descText.innerText = descriptions[current];

                updateDots();

            </script>





        </div>

    </div>
</section>
<!-- ABOUT SECTION END -->

<!-- CONTACT SECTION START -->
<section class="snap-section contact-section" id="contactTab">
    <style>
        .noodle-image-div {
            height: 1500px;
            width: 100%;
            padding: 0px;
            overflow: hidden;
        }

        .noodle-image {
            position: absolute;
            right: -40%;
            height: 100%;
            width: 100%;
            object-fit: contain;
            padding: 0;
            margin: 0;
            filter: drop-shadow(4px 1px 4px red);
            animation: floatImage 5s ease-in-out 1;
        }

        @keyframes floatImage {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(50px);
            }

            100% {
                transform: translateY(px);
            }
        }
    </style>

    <div class="noodle-image-div position-absolute translate-middle-y d-flex">
        <img class="noodle-image" id="noodleImage" src="assets/images/noodle-bg.png" alt="">
    </div>

    <div class="d-flex justify-content-center align-items-center"
        style="height:90%;background:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)) ,url('assets/images/about-bg.png')center/cover fixed;">
        <style>
            .contact-card {
                position: relative;
                display: flex;
                align-items: stretch;
                height: 500px;
                max-width: 1200px;
                width: 1200px;
                background: white;
                border-left: 200px solid #DC3545;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            }

            .contact-card::before {
                content: "";
                position: absolute;
                top: 0;
                left: 50px;
                width: 20px;
                height: 100%;
                background: #DC3545;
            }

            .contact-form {
                margin-left: 70px;
                flex: 1;
                padding: 2rem;
                z-index: 1;
            }

            .contact-form label {
                font-weight: 600;
            }

            .btn-custom {
                background-color: #DC3545;
                color: #fff;
                border: none;
                transition: 0.3s;
            }

            .btn-custom:hover {
                background-color: #8f2e3b;
            }

            @media (max-width: 768px) {
                .contact-card {
                    flex-direction: column;
                    width: 90%;
                    height: auto;
                    border-left: none;
                }

                .contact-card::before {
                    display: none;
                }
            }
        </style>

        <div class="contact-card position-relative">
            <div class="contact-form">
                <h3 class="fw-bold mb-4" style="color:#a63946;">Contact Us</h3>

                <form action="" method="post">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter your email" required>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subject</label>
                        <input type="text" id="subject" class="form-control" placeholder="Subject" required>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea id="content" class="form-control" rows="4" placeholder="Write your message..."
                            required></textarea>
                    </div>

                    <button type="submit" class="btn btn-custom w-100">Send Message</button>
                </form>
            </div>
        </div>


        <div style="position:absolute;height:500px;width:500px;left:100px;bottom:0;">
            <!-- Ramen Bowl -->
            <img src="assets/images/ramen-bowl.png" alt=""
                style="height:100%;width:100%;object-fit:contain;filter:drop-shadow(5px 5px 10px black);position:relative;z-index:1;">

            <!-- Steam SVG -->
            <svg xmlns="http://www.w3.org/2000/svg" width="500" height="500" viewBox="0 0 700 900"
                preserveAspectRatio="xMidYMin meet"
                style="position:absolute;left:50%;bottom:47%;transform:translateX(-50%);overflow:visible;z-index:2;pointer-events:none;">

                <defs>
                    <!-- Softer + wider blur for glow -->
                    <filter id="blur" x="-100%" y="-100%" width="300%" height="300%">
                        <feGaussianBlur stdDeviation="18" result="b" />
                        <feColorMatrix in="b" type="matrix" values="1 0 0 0 0
                  0 1 0 0 0
                  0 0 1 0 0
                  0 0 0 1.5 0" />
                    </filter>

                    <!-- Warm-white gradient -->
                    <linearGradient id="steamGrad" x1="0" x2="0" y1="0" y2="1">
                        <stop offset="0%" stop-color="#ffffff" stop-opacity="1" />
                        <stop offset="100%" stop-color="#fefae2" stop-opacity="0.85" />
                    </linearGradient>
                </defs>

                <g id="steamLayer" fill="url(#steamGrad)" filter="url(#blur)" opacity="0.9">
                    <!-- Wisp 1 -->
                    <g transform="translate(350,300)">
                        <path id="w1" d="M -12 0 
           C -28 -80 -10 -180 10 -260 
           C 25 -340 -5 -420 0 -500" opacity="1">
                            <animateTransform attributeName="transform" type="translate"
                                values="350,300; 350,250; 350,300" dur="5s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="0.6;1;0.6" dur="5s" repeatCount="indefinite" />
                        </path>
                    </g>

                    <!-- Wisp 2 -->
                    <g transform="translate(310,320)">
                        <path id="w2" d="M -8 0 
           C -22 -70 -4 -150 8 -230 
           C 18 -310 0 -390 10 -470" opacity="1">
                            <animateTransform attributeName="transform" type="translate"
                                values="310,320; 310,260; 310,320" dur="6s" begin="1s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="0.5;0.95;0.5" dur="6s" begin="1s"
                                repeatCount="indefinite" />
                        </path>
                    </g>

                    <!-- Wisp 3 -->
                    <g transform="translate(390,310)">
                        <path id="w3" d="M -6 0 
           C -16 -60 -2 -130 10 -190 
           C 18 -250 4 -310 10 -370" opacity="1">
                            <animateTransform attributeName="transform" type="translate"
                                values="390,310; 390,260; 390,310" dur="4.5s" begin="2s" repeatCount="indefinite" />
                            <animate attributeName="opacity" values="0.7;1;0.7" dur="4.5s" begin="2s"
                                repeatCount="indefinite" />
                        </path>
                    </g>
                </g>
            </svg>
        </div>
    </div>

    <footer class="py-4 text-center bg-danger mb-0" style="height:10%;color:white;">
        © Matsuri Demo — replace images in /img/ for real assets.
    </footer>

    <script>
        const noodleImage = document.getElementById('noodleImage');
        noodleImage.addEventListener("scroll" function () {
            noodleImage.style.transform = "translateY(-5px)";
        });
    </script>

</section>
<!-- CONTACT SECTION END -->