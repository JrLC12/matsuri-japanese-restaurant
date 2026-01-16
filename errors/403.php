<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Japanese Lantern Scene - Error Page</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --background: hsl(0, 0%, 5%);
            --foreground: hsl(35, 25%, 90%);
            --primary: hsl(8, 75%, 65%);
            --lantern-pink: hsl(8, 100%, 80%);
            --lantern-coral: hsl(8, 75%, 65%);
            --gold: hsl(35, 45%, 55%);
            --gold-bright: hsl(45, 80%, 60%);
            --muted-foreground: hsl(35, 15%, 60%);
            --glow-lantern: 0 0 40px hsl(8 75% 65% / 0.6);
            
        }

        body {
            margin: 0;
            padding: 0;
            overflow: hidden;
            background-color: var(--background);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', 'Cantarell', sans-serif;
            color: var(--foreground);
        }

        #canvas-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: 1;
        }

        .content {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .error-container {
            max-width: 42rem;
        }

        .japanese-char {
            font-size: 8rem;
            font-weight: bold;
            margin-bottom: 1rem;
            background: linear-gradient(180deg, var(--lantern-pink) 0%, var(--lantern-coral) 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        .error-code {
            font-size: 6rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: var(--gold-bright);
        }

        .error-title {
            font-size: 2.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            color: var(--foreground);
        }

        .error-message {
            font-size: 1.25rem;
            color: var(--muted-foreground);
            margin-bottom: 2rem;
            max-width: 28rem;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            justify-content: center;
        }

        .btn-primary-custom {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            font-size: 1.125rem;
            border-radius: 0.5rem;
            box-shadow: var(--glow-lantern);
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-primary-custom:hover {
            transform: scale(1.05);
            background-color: hsl(8, 75%, 60%);
        }

        .btn-outline-custom {
            background-color: transparent;
            color: var(--gold);
            border: 1px solid var(--gold);
            padding: 0.75rem 2rem;
            font-size: 1.125rem;
            border-radius: 0.5rem;
            transition: all 0.3s;
            cursor: pointer;
        }

        .btn-outline-custom:hover {
            background-color: hsl(35, 45%, 55%, 0.1);
        }

        .gradient-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 8rem;
            background: linear-gradient(to top, var(--background), transparent);
            pointer-events: none;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.5;
            }
        }

        @media (min-width: 768px) {
            .japanese-char {
                font-size: 9rem;
            }

            .error-code {
                font-size: 8rem;
            }

            .error-title {
                font-size: 4rem;
            }

            .btn-container {
                flex-direction: row;
            }
        }
    </style>
</head>

<body>
    <div id="canvas-container"></div>

    <div class="content">
        <div class="error-container">
            <!-- Japanese character for "lost" -->
            <div class="japanese-char">祭</div>

            <h1 class="error-code">403</h1>

            <h2 class="error-title">Access Forbidden</h2>

            <p class="error-message">
                The lantern’s flame guards this path from uninvited souls.
                Only those with the keeper’s blessing may pass beyond.
            </p>

            <div class="btn-container">
                <button class="btn-primary-custom" onclick="window.location.href='../'">
                    Return to Home
                </button>
                <button class="btn-outline-custom" onclick="window.history.back()">
                    Go Back
                </button>
            </div>
        </div>
    </div>

    <div class="gradient-overlay"></div>

    <!-- Three.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

    <script>
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true
        });

        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.shadowMap.enabled = true;
        document.getElementById('canvas-container').appendChild(renderer.domElement);

        camera.position.set(0, 0, 10);

        const ambientLight = new THREE.AmbientLight(0xffffff, 0.2);
        scene.add(ambientLight);

        const directionalLight = new THREE.DirectionalLight(0xffffff, 0.2);
        directionalLight.position.set(10, 10, 5);
        scene.add(directionalLight);

        scene.fog = new THREE.Fog(0x0d0d0d, 5, 20);

        const lanternColors = [0xffb3b3, 0xffc9c9, 0xff9999, 0xffcccc];

        class FloatingLantern {
            constructor(position, scale = 1, speed = 1, colorIndex = 0) {
                this.group = new THREE.Group();
                this.position = position;
                this.scale = scale;
                this.speed = speed;
                this.offset = Math.random() * Math.PI * 2;
                this.color = lanternColors[colorIndex];

                this.createLantern();
                this.group.position.set(position[0], position[1], position[2]);
                scene.add(this.group);
            }

            createLantern() {
                const paperGeometry = new THREE.CylinderGeometry(
                    0.4 * this.scale,
                    0.4 * this.scale,
                    1.2 * this.scale,
                    16
                )

                const paperMaterial = new THREE.MeshStandardMaterial({
                    color: this.color,
                    emissive: this.color,
                    emissiveIntensity: 0.6,
                    transparent: true,
                    opacity: 0.85,
                    roughness: 0.8
                });
                this.paperMesh = new THREE.Mesh(paperGeometry, paperMaterial);
                this.paperMesh.castShadow = true;
                this.group.add(this.paperMesh);

                const ribPositions = [0.4, 0.2, 0, -0.2, -0.4];
                ribPositions.forEach(y => {
                    const ribGeometry = new THREE.TorusGeometry(
                        0.42 * this.scale,
                        0.02 * this.scale,
                        8,
                        16
                    );
                    const ribMaterial = new THREE.MeshStandardMaterial({ color: 0x8b4513 });
                    const rib = new THREE.Mesh(ribGeometry, ribMaterial);
                    rib.position.y = y * this.scale;
                    this.group.add(rib);
                });

                // Top cap
                const topCapGeometry = new THREE.CylinderGeometry(
                    0.25 * this.scale,
                    0.42 * this.scale,
                    0.2 * this.scale,
                    16
                );
                const capMaterial = new THREE.MeshStandardMaterial({
                    color: 0x8B4513,
                    metalness: 0.3
                });
                const topCap = new THREE.Mesh(topCapGeometry, capMaterial);
                topCap.position.y = 0.65 * this.scale;
                this.group.add(topCap);

                // Bottom tassel holder
                const bottomCapGeometry = new THREE.CylinderGeometry(
                    0.42 * this.scale,
                    0.25 * this.scale,
                    0.2 * this.scale,
                    16
                );
                const bottomCap = new THREE.Mesh(bottomCapGeometry, capMaterial);
                bottomCap.position.y = -0.65 * this.scale;
                this.group.add(bottomCap);

                // Tassel
                const tasselGeometry = new THREE.ConeGeometry(
                    0.08 * this.scale,
                    0.3 * this.scale,
                    8
                );
                const tasselMaterial = new THREE.MeshStandardMaterial({ color: 0xd4af37 });
                const tassel = new THREE.Mesh(tasselGeometry, tasselMaterial);
                tassel.position.y = -0.85 * this.scale;
                this.group.add(tassel);

                // Point lights for glow
                this.glowGroup = new THREE.Group();

                const pointLight1 = new THREE.PointLight(this.color, 2.5, 4, 2);
                this.glowGroup.add(pointLight1);

                const pointLight2 = new THREE.PointLight(this.color, 1, 2);
                this.glowGroup.add(pointLight2);

                this.group.add(this.glowGroup);
            }
            update(time) {
                // Floating behavior (gentle up & down)
                const floatY = Math.sin(time * this.speed + this.offset) * 0.3;

                // Orbit parameters
                const orbitSpeed = 0.1 * this.speed;
                const radius = Math.sqrt(this.position[0] ** 2 + this.position[2] ** 2);
                const angle = Math.atan2(this.position[2], this.position[0]) + time * orbitSpeed;

                // Orbit around center while floating
                this.group.position.x = Math.cos(angle) * radius;
                this.group.position.z = Math.sin(angle) * radius;
                this.group.position.y = this.position[1] + floatY; // <-- FLOAT added here

                // Optional: slight rotation for realism
                this.group.rotation.y = Math.sin(time * 0.3 + this.offset) * 0.3;
            }

        }

        // Create lanterns
        const lanterns = [
            // Left cluster
            new FloatingLantern([-5, 2.5, -3], 0.9, 0.7, 0),
            new FloatingLantern([-4, 0.5, -2], 1.1, 0.9, 1),
            new FloatingLantern([-5.5, -1, -4], 0.8, 0.6, 2),
            new FloatingLantern([-3.5, -2.5, -1.5], 0.95, 0.8, 3),

            // Right cluster
            new FloatingLantern([5, 2, -3], 0.85, 0.75, 1),
            new FloatingLantern([4, 0, -2], 1.05, 0.85, 0),
            new FloatingLantern([5.5, -1.5, -4], 0.9, 0.65, 3),
            new FloatingLantern([3.5, -3, -1.5], 1, 0.7, 2),

            // Center background
            new FloatingLantern([0, 3.5, -6], 0.7, 0.5, 0),
            new FloatingLantern([-1.5, 1.5, -5], 0.75, 0.6, 2),
            new FloatingLantern([1.5, -0.5, -5.5], 0.8, 0.55, 1),
            new FloatingLantern([0, -2, -6.5], 0.7, 0.65, 3),

            // Far background ambiance
            new FloatingLantern([-2.5, 2, -8], 0.5, 0.4, 1),
            new FloatingLantern([2.5, 1, -8.5], 0.55, 0.45, 0),
            new FloatingLantern([0, -1, -9], 0.5, 0.35, 2)
        ];

        // Auto-rotate camera
        let autoRotateAngle = 0;

        // Animation loop
        function animate() {
            requestAnimationFrame(animate);

            const time = performance.now() * 0.001;

            // Update lanterns
            lanterns.forEach(lantern => {
                lantern.update(time);
            });

            // Auto-rotate camera slowly
            autoRotateAngle += 0.003;
            camera.position.x = Math.sin(autoRotateAngle) * 0.5;
            camera.lookAt(0, 0, 0);

            renderer.render(scene, camera);
        }

        // Handle window resize
        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });

        // Start animation
        animate();
    </script>
</body>

</html>