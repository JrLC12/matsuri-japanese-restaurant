<!-- ✅ Include GSAP and Plugins -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/Draggable.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/InertiaPlugin.min.js"></script>

<!-- JS libs: Bootstrap, GSAP + Draggable + InertiaPlugin -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo WEB_ROOT?>/assets/js/script.js"></script>

<!-- script for NOREN Curtains -->
<script>

    const panelsGroup = document.getElementById("panels");

    const PANEL_COUNT = 15;

    const VB_WIDTH = 1500;

    const PANEL_WIDTH = VB_WIDTH / PANEL_COUNT;

    const PANEL_HEIGHT = 200;

    const colors = ["#b22222", "#a71f1f"];



    // Build Noren panels

    for (let i = 0; i < PANEL_COUNT; i++) {

        const g = document.createElementNS("http://www.w3.org/2000/svg", "g");

        g.setAttribute("transform", `translate(${i * PANEL_WIDTH},0)`);



        // Panel path (dynamic shape)

        const path = document.createElementNS("http://www.w3.org/2000/svg", "path");

        path.setAttribute("fill", colors[i % 2]);

        g.appendChild(path);



        // Text (祭)

        const text = document.createElementNS("http://www.w3.org/2000/svg", "text");

        text.setAttribute("x", PANEL_WIDTH / 2);

        text.setAttribute("y", PANEL_HEIGHT * 0.6);

        text.setAttribute("text-anchor", "middle");

        text.setAttribute("font-size", PANEL_WIDTH * 0.6);

        text.setAttribute("fill", "#fff");

        text.setAttribute("font-family", "Noto Sans JP, sans-serif");

        text.setAttribute("font-weight", "bold");

        text.textContent = "祭";

        g.appendChild(text);



        panelsGroup.appendChild(g);

    }



    // Gentle flutter config

    const paths = Array.from(document.querySelectorAll("#panels path"));

    const rand = (min, max) => Math.random() * (max - min) + min;



    const panelParams = paths.map((_, i) => ({

        flutterSpeed: rand(0.002, 0.004),

        bendAmp: rand(10, 16),

        offset: i * 0.7

    }));



    function updatePaths(time) {

        paths.forEach((path, i) => {

            const p = panelParams[i];

            const t = time * p.flutterSpeed + p.offset;



            // Bottom edge bending only — no horizontal sway

            const bend = Math.sin(t * 2) * p.bendAmp;



            const topY = 0;

            const bottomMidY = PANEL_HEIGHT + Math.sin(t * 1.2) * 6;

            const bottomLeftY = PANEL_HEIGHT + Math.sin(t * 1.6) * 8 + bend;

            const bottomRightY = PANEL_HEIGHT + Math.cos(t * 1.8) * 8 - bend;



            const ctrlX1 = PANEL_WIDTH * 0.25;

            const ctrlX2 = PANEL_WIDTH * 0.75;



            const d = `

        M 0,${topY}

        L ${PANEL_WIDTH},${topY}

        Q ${ctrlX2},${bottomRightY} ${PANEL_WIDTH / 2},${bottomMidY}

        Q ${ctrlX1},${bottomLeftY} 0,${PANEL_HEIGHT}

        Z`;



            path.setAttribute("d", d);

        });



        requestAnimationFrame(updatePaths);

    }



    requestAnimationFrame(updatePaths);

</script>
<!-- script for carousel -->

<script>

    const IMGS = [

        'https://images.unsplash.com/photo-1528181304800-259b08848526?q=80&w=3870&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1506665531195-3566af2b4dfa?q=80&w=3870&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?q=80&w=3456&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1495103033382-fe343886b671?q=80&w=3870&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1506781961370-37a89d6b3095?q=80&w=3264&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1599576838688-8a6c11263108?q=80&w=3870&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1494094892896-7f14a4433b7a?q=80&w=3870&auto=format&fit=crop',

        'https://plus.unsplash.com/premium_photo-1664910706524-e783eed89e71?q=80&w=3869&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1503788311183-fa3bf9c4bc32?q=80&w=3870&auto=format&fit=crop',

        'https://images.unsplash.com/photo-1585970480901-90d6bb2a48b5?q=80&w=3774&auto=format&fit=crop'

    ];



    const galleryTrack = document.getElementById('galleryTrack');

    const faceCount = IMGS.length;

    const cylinderWidth = window.innerWidth <= 640 ? 1100 : 1800;

    const faceWidth = (cylinderWidth / faceCount) * 1.5;

    const radius = cylinderWidth / (2 * Math.PI);



    // Create main display element dynamically if not present

    let mainDisplay = document.getElementById('mainDisplay');

    if (!mainDisplay) {

        mainDisplay = document.createElement('img');

        mainDisplay.id = 'mainDisplay';

        mainDisplay.className = 'main-img';

        const galleryContainer = document.querySelector('.col-8');

        const mainWrapper = document.createElement('div');

        mainWrapper.className = 'main-display mb-4 text-center';

        mainWrapper.appendChild(mainDisplay);

        galleryContainer.insertBefore(mainWrapper, galleryContainer.firstChild);

    }



    // Initialize main display with first image

    let activeIndex = 0;

    mainDisplay.src = IMGS[activeIndex];



    IMGS.forEach((url, i) => {

        const item = document.createElement('div');

        item.className = 'gallery-item';

        item.style.width = `${faceWidth}px`;

        item.style.transform = `rotateY(${i * (360 / faceCount)}deg) translateZ(${radius}px)`;



        const img = document.createElement('img');

        img.src = url;

        img.className = 'gallery-img';

        item.appendChild(img);

        galleryTrack.appendChild(item);



        // Click sets main display to this image

        item.addEventListener('click', () => {

            mainDisplay.src = IMGS[i];

            activeIndex = i;

        });

    });



    let rotation = 0;

    let startX = 0;

    let dragging = false;



    galleryTrack.addEventListener('mousedown', (e) => {

        dragging = true;

        startX = e.clientX;

    });



    window.addEventListener('mouseup', () => dragging = false);



    window.addEventListener('mousemove', (e) => {

        if (!dragging) return;

        const delta = e.clientX - startX;

        rotation += delta * 0.05;

        galleryTrack.style.transform = `rotateY(${rotation}deg)`;

        startX = e.clientX;



        // Dynamically update main image based on rotation

        const closestIndex = Math.round((-rotation % 360) / (360 / faceCount));

        const index = (closestIndex + faceCount) % faceCount;

        mainDisplay.src = IMGS[index];

    });

</script>