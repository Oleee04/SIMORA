/**
 * SIMORA - 3D Interactive Virtual Showroom (2026 Concept)
 * Volumetric 3D Photo-Matched Motorcycle Models + Clean HUD
 */
(function () {
    'use strict';

    function initVirtualShowroom() {
        const container = document.getElementById('vsCanvasContainer');
        const heroSection = document.getElementById('vsHeroSection');
        if (!container || typeof THREE === 'undefined') return;

        let rawMotors = [];
        const dataEl = document.getElementById('vsMotorsData');
        if (dataEl) {
            try {
                rawMotors = JSON.parse(dataEl.textContent);
            } catch (err) {
                console.error('Failed to parse showroom motors JSON:', err);
            }
        }

        // Pre-cutout transparent motorcycle images matching the exact bikes
        const studioCutouts = [
            '/frontend/cutouts/motor_vario.png',
            '/frontend/cutouts/motor_beat_black.png',
            '/frontend/cutouts/motor_aerox.png',
            '/frontend/cutouts/motor_beat_red.png'
        ];

        const defaultShowcase = [
            {
                id: 'PNY001',
                name: 'Honda Vario 125 CBS ISS',
                merk: 'Honda',
                tipe: 'Matic',
                tahun: 2023,
                cc: 125,
                km: 4200,
                kondisi: 'Sangat Baik',
                harga: 18500000,
                status: 'Tersedia',
                color: 0x2563eb,
                foto: studioCutouts[0],
                zone: 'matic'
            },
            {
                id: 'SHOW02',
                name: 'Honda BeAT Street eSP',
                merk: 'Honda',
                tipe: 'Matic',
                tahun: 2023,
                cc: 110,
                km: 3800,
                kondisi: 'Sangat Baik',
                harga: 16200000,
                status: 'Tersedia',
                color: 0xe50914,
                foto: studioCutouts[1],
                zone: 'matic'
            },
            {
                id: 'SHOW03',
                name: 'Honda BeAT Sporty CBS Merah Putih',
                merk: 'Honda',
                tipe: 'Matic',
                tahun: 2022,
                cc: 110,
                km: 6100,
                kondisi: 'Sangat Baik',
                harga: 15400000,
                status: 'Tersedia',
                color: 0xdc2626,
                foto: studioCutouts[3],
                zone: 'featured'
            },
            {
                id: 'SHOW04',
                name: 'Yamaha Aerox 155 Connected',
                merk: 'Yamaha',
                tipe: 'Sport',
                tahun: 2023,
                cc: 155,
                km: 3900,
                kondisi: 'Sangat Baik',
                harga: 24900000,
                status: 'Tersedia',
                color: 0xeab308,
                foto: studioCutouts[2],
                zone: 'featured'
            },
            {
                id: 'SHOW05',
                name: 'Yamaha Aerox 155 CyberCity',
                merk: 'Yamaha',
                tipe: 'Matic',
                tahun: 2023,
                cc: 155,
                km: 3400,
                kondisi: 'Sangat Baik',
                harga: 25500000,
                status: 'Tersedia',
                color: 0xf59e0b,
                foto: studioCutouts[2],
                zone: 'sport'
            },
            {
                id: 'SHOW06',
                name: 'Honda Vario 150 Exclusive Matte Blue',
                merk: 'Honda',
                tipe: 'Matic',
                tahun: 2022,
                cc: 150,
                km: 5500,
                kondisi: 'Sangat Baik',
                harga: 21800000,
                status: 'Tersedia',
                color: 0x0284c7,
                foto: studioCutouts[0],
                zone: 'sport'
            }
        ];

        const brandColors = {
            Honda: 0xe50914,
            Yamaha: 0xeab308,
            Kawasaki: 0x16a34a,
            Suzuki: 0x0284c7,
            Benelli: 0xd97706,
            Yadea: 0x10b981
        };

        const podiumPositions = [
            { x: 7.5, z: 5.0, rotY: -0.55, zone: 'sport', aisleLabel: 'Baris Kanan Depan • Pinggir Jalan' },
            { x: 7.5, z: 0.4, rotY: -0.45, zone: 'sport', aisleLabel: 'Baris Kanan Tengah • Pinggir Jalan' },
            { x: 7.5, z: -9.2, rotY: -0.35, zone: 'sport', aisleLabel: 'Baris Kanan Belakang • Pinggir Jalan' },
            { x: -7.5, z: 5.0, rotY: 0.55, zone: 'matic', aisleLabel: 'Baris Kiri Depan • Zona Matic' },
            { x: -7.5, z: 0.5, rotY: 0.45, zone: 'matic', aisleLabel: 'Baris Kiri Tengah • Zona Matic' },
            { x: 0.0, z: -9.2, rotY: 0.0, zone: 'featured', aisleLabel: 'Centerpiece Podium • Unit Unggulan Utama' }
        ];

        const motors = podiumPositions.map((pos, idx) => {
            const dbItem = rawMotors[idx];
            if (dbItem) {
                return {
                    index: idx,
                    id: dbItem.id_produk,
                    name: dbItem.nama_motor,
                    merk: dbItem.merk || 'Honda',
                    tipe: dbItem.tipe || 'Matic',
                    tahun: dbItem.tahun || 2022,
                    cc: dbItem.kapasitas_mesin || 150,
                    km: dbItem.km || 5000,
                    kondisi: dbItem.kondisi || 'Sangat Baik',
                    harga: parseFloat(dbItem.harga) || 16000000,
                    status: dbItem.status || 'Tersedia',
                    foto: dbItem.foto_url || studioCutouts[idx % studioCutouts.length],
                    detailUrl: dbItem.detail_url || '#',
                    cartUrl: dbItem.cart_url || '',
                    color: brandColors[dbItem.merk] || defaultShowcase[idx % defaultShowcase.length].color,
                    pos: pos,
                    zone: pos.zone,
                    isReal: true
                };
            } else {
                const fb = defaultShowcase[idx % defaultShowcase.length];
                return {
                    index: idx,
                    id: fb.id,
                    name: fb.name,
                    merk: fb.merk,
                    tipe: fb.tipe,
                    tahun: fb.tahun,
                    cc: fb.cc,
                    km: fb.km,
                    kondisi: fb.kondisi,
                    harga: fb.harga,
                    status: fb.status,
                    foto: fb.foto,
                    detailUrl: '/produk/all?merk=' + encodeURIComponent(fb.merk),
                    cartUrl: '',
                    color: fb.color,
                    pos: pos,
                    zone: pos.zone,
                    isReal: false
                };
            }
        });

        function formatRp(num) {
            return 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        let showroomCart = [];
        try {
            const saved = sessionStorage.getItem('mm_showroom_cart');
            if (saved) showroomCart = JSON.parse(saved);
        } catch (e) {}

        // Scene, Camera, Renderer (Modern Automotive Workshop & Inspection Bay)
        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0xf1f5f9);
        scene.fog = new THREE.FogExp2(0xf1f5f9, 0.0055);

        const camera = new THREE.PerspectiveCamera(
            50,
            container.clientWidth / container.clientHeight,
            0.1,
            120
        );

        const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        container.innerHTML = '';
        container.appendChild(renderer.domElement);

        // Crisp High-CRI Workshop Lighting (Matching Reference Photo)
        scene.add(new THREE.AmbientLight(0xffffff, 1.12));

        const hemiLight = new THREE.HemisphereLight(0xffffff, 0xcfd8dc, 0.72);
        hemiLight.position.set(0, 14, 0);
        scene.add(hemiLight);

        const mainSpot = new THREE.DirectionalLight(0xffffff, 0.88);
        mainSpot.position.set(6, 16, 10);
        mainSpot.castShadow = true;
        mainSpot.shadow.mapSize.width = 1024;
        mainSpot.shadow.mapSize.height = 1024;
        scene.add(mainSpot);

        const frontFill = new THREE.DirectionalLight(0xf8fafc, 0.5);
        frontFill.position.set(-6, 9, 12);
        scene.add(frontFill);

        // Authentic Workshop Floor (Light Gray Polished Epoxy Concrete + Burgundy Inspection Bay Boundary Markings)
        function createWorkshopFloorTexture() {
            const canvas = document.createElement('canvas');
            canvas.width = 1024;
            canvas.height = 1024;
            const ctx = canvas.getContext('2d');

            // Smooth light-gray polished epoxy floor base
            ctx.fillStyle = '#dde2e8';
            ctx.fillRect(0, 0, 1024, 1024);

            // Subtle epoxy concrete sheen & micro-speckle
            for (let i = 0; i < 400; i++) {
                const sx = Math.random() * 1024;
                const sy = Math.random() * 1024;
                const sr = Math.random() * 2 + 1;
                ctx.fillStyle = Math.random() > 0.5 ? 'rgba(255,255,255,0.35)' : 'rgba(148,163,184,0.18)';
                ctx.beginPath();
                ctx.arc(sx, sy, sr, 0, Math.PI * 2);
                ctx.fill();
            }

            // Dark-Red / Burgundy Painted Inspection Bay Lines (Exactly as in Reference Photo)
            ctx.strokeStyle = '#8b1522';
            ctx.lineWidth = 14;
            ctx.lineJoin = 'miter';

            // Outer Master Inspection Area Rectangle
            ctx.strokeRect(110, 110, 804, 804);

            // Inner bay partition boundary
            ctx.lineWidth = 8;
            ctx.strokeRect(170, 170, 684, 684);

            // Vehicle Bay Divider Lanes
            ctx.beginPath();
            ctx.moveTo(512, 170);
            ctx.lineTo(512, 854);
            ctx.moveTo(170, 512);
            ctx.lineTo(854, 512);
            ctx.stroke();

            // Inspection Bay Wheel Alignment Target Stops (Corner Brackets)
            const corners = [
                [220, 220], [804, 220], [220, 804], [804, 804],
                [360, 360], [664, 360], [360, 664], [664, 664]
            ];
            ctx.lineWidth = 6;
            corners.forEach(([cx, cy]) => {
                ctx.strokeRect(cx - 16, cy - 16, 32, 32);
            });

            const tex = new THREE.CanvasTexture(canvas);
            tex.wrapS = THREE.RepeatWrapping;
            tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(1, 1);
            return tex;
        }

        const floor = new THREE.Mesh(
            new THREE.PlaneGeometry(36, 36),
            new THREE.MeshStandardMaterial({
                map: createWorkshopFloorTexture(),
                roughness: 0.18,
                metalness: 0.10
            })
        );
        floor.rotation.x = -Math.PI / 2;
        floor.receiveShadow = true;
        scene.add(floor);

        // Central Red Showroom Runway
        const carpet = new THREE.Mesh(
            new THREE.PlaneGeometry(3.0, 20),
            new THREE.MeshStandardMaterial({ color: 0x99060d, roughness: 0.65 })
        );
        carpet.rotation.x = -Math.PI / 2;
        carpet.position.set(0, 0.01, 1.0);
        scene.add(carpet);

        [-1.52, 1.52].forEach(xStrip => {
            const strip = new THREE.Mesh(
                new THREE.PlaneGeometry(0.06, 20),
                new THREE.MeshBasicMaterial({ color: 0xe50914 })
            );
            strip.rotation.x = -Math.PI / 2;
            strip.position.set(xStrip, 0.015, 1.0);
            scene.add(strip);
        });

        // Dedicated Red Carpet Corridor: Straight from Cashier Counter (-7.8) across Showroom to the Street (+14.3)!
        const branchCarpet = new THREE.Mesh(
            new THREE.PlaneGeometry(22.1, 2.6),
            new THREE.MeshStandardMaterial({ color: 0x99060d, roughness: 0.65 })
        );
        branchCarpet.rotation.x = -Math.PI / 2;
        branchCarpet.position.set(3.25, 0.012, -4.2);
        scene.add(branchCarpet);

        [-1.32, 1.32].forEach(zStrip => {
            const strip = new THREE.Mesh(
                new THREE.PlaneGeometry(22.1, 0.06),
                new THREE.MeshBasicMaterial({ color: 0xe50914 })
            );
            strip.rotation.x = -Math.PI / 2;
            strip.position.set(3.25, 0.016, -4.2 + zStrip);
            scene.add(strip);
        });

        // Sidewalk Welcome Red Carpet Extension (x = 14.3 to 18.3 right to the roadside curb!)
        const sidewalkCarpet = new THREE.Mesh(
            new THREE.PlaneGeometry(4.0, 2.6),
            new THREE.MeshStandardMaterial({ color: 0x99060d, roughness: 0.68 })
        );
        sidewalkCarpet.rotation.x = -Math.PI / 2;
        sidewalkCarpet.position.set(16.3, 0.145, -4.2);
        scene.add(sidewalkCarpet);

        [-1.32, 1.32].forEach(zStrip => {
            const strip = new THREE.Mesh(
                new THREE.PlaneGeometry(4.0, 0.06),
                new THREE.MeshBasicMaterial({ color: 0xe50914 })
            );
            strip.rotation.x = -Math.PI / 2;
            strip.position.set(16.3, 0.148, -4.2 + zStrip);
            scene.add(strip);
        });

        // Two-Tone Workshop Walls: White Ceramic Square Tiles (Lower 42%) + Clean Plaster (Upper 58%) + Dark Trim Rail
        function createWorkshopWallTexture() {
            const canvas = document.createElement('canvas');
            canvas.width = 1024;
            canvas.height = 1024;
            const ctx = canvas.getContext('2d');

            // Upper 55%: Clean off-white plaster
            ctx.fillStyle = '#f8fafc';
            ctx.fillRect(0, 0, 1024, 560);

            // Middle Dark Dado/Trim Border Rail
            ctx.fillStyle = '#334155';
            ctx.fillRect(0, 560, 1024, 16);

            // Lower 45%: Light ceramic square grid tiles (Exact match with Reference Photo)
            const tileStartY = 576;
            const tileRows = 10;
            const tileCols = 20;
            const tileW = 1024 / tileCols;
            const tileH = (1024 - tileStartY) / tileRows;

            ctx.fillStyle = '#ebf0f5';
            ctx.fillRect(0, tileStartY, 1024, 1024 - tileStartY);

            for (let r = 0; r < tileRows; r++) {
                for (let c = 0; c < tileCols; c++) {
                    const tx = c * tileW;
                    const ty = tileStartY + r * tileH;

                    ctx.fillStyle = ((r + c) % 3 === 0) ? '#e6ecf2' : '#ebf0f5';
                    ctx.fillRect(tx + 1, ty + 1, tileW - 2, tileH - 2);

                    ctx.strokeStyle = '#cbd5e1';
                    ctx.lineWidth = 1.5;
                    ctx.strokeRect(tx, ty, tileW, tileH);
                }
            }

            const tex = new THREE.CanvasTexture(canvas);
            tex.wrapS = THREE.RepeatWrapping;
            tex.wrapT = THREE.ClampToEdgeWrapping;
            return tex;
        }

        const wallTexture = createWorkshopWallTexture();
        const wallMat = new THREE.MeshStandardMaterial({
            map: wallTexture,
            roughness: 0.35,
            metalness: 0.05
        });

        const backWall = new THREE.Mesh(new THREE.BoxGeometry(32, 9, 0.6), wallMat);
        backWall.position.set(0, 4.5, -13.2);
        scene.add(backWall);

        const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.6, 9, 28), wallMat);
        leftWall.position.set(-14.2, 4.5, 0);
        scene.add(leftWall);

        // Open Right Wall: Modern Roadside Showroom Facade (End Corner Pillars + Overhead Canopy + Street Outside!)
        const pillarMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.35, metalness: 0.6 });
        [-12.8, 11.2].forEach(pz => {
            const pillar = new THREE.Mesh(new THREE.BoxGeometry(0.65, 8.6, 0.65), pillarMat);
            pillar.position.set(14.2, 4.3, pz);
            pillar.castShadow = true;
            scene.add(pillar);
        });

        // Overhead Showroom Fascia Beam & Red Accent Strip
        const fasciaBeam = new THREE.Mesh(new THREE.BoxGeometry(0.8, 1.5, 25.4), wallMat);
        fasciaBeam.position.set(14.2, 7.85, -0.9);
        scene.add(fasciaBeam);

        const fasciaNeon = new THREE.Mesh(
            new THREE.BoxGeometry(0.86, 0.12, 25.4),
            new THREE.MeshBasicMaterial({ color: 0xe50914 })
        );
        fasciaNeon.position.set(14.2, 7.08, -0.9);
        scene.add(fasciaNeon);

        // Rooftop Showroom Logo Signboard ("MM SIMORA" on top of building facade)
        const rooftopSignGroup = new THREE.Group();
        rooftopSignGroup.position.set(14.2, 9.65, -2.0);

        // Support Steel Brackets connecting sign to fasciaBeam top (y = 8.6)
        [-3.6, 0, 3.6].forEach(bz => {
            const bracket = new THREE.Mesh(
                new THREE.BoxGeometry(0.32, 0.45, 0.28),
                pillarMat
            );
            bracket.position.set(0, -0.95, bz);
            rooftopSignGroup.add(bracket);
        });

        // Glowing Red Neon Frame around Rooftop Sign
        const signNeonBorder = new THREE.Mesh(
            new THREE.BoxGeometry(0.42, 1.98, 10.68),
            new THREE.MeshBasicMaterial({ color: 0xe50914 })
        );
        rooftopSignGroup.add(signNeonBorder);

        // Main Illuminated Lightbox Cabinet
        const signCabinet = new THREE.Mesh(
            new THREE.BoxGeometry(0.46, 1.88, 10.56),
            new THREE.MeshStandardMaterial({ color: 0x0f131d, roughness: 0.25, metalness: 0.7 })
        );
        rooftopSignGroup.add(signCabinet);

        // High-Res SIMORA Logo Canvas
        const roofLogoCanvas = document.createElement('canvas');
        roofLogoCanvas.width = 1024;
        roofLogoCanvas.height = 192;
        const rlCtx = roofLogoCanvas.getContext('2d');

        function drawRooftopSign(logoImg) {
            const rlGrad = rlCtx.createLinearGradient(0, 0, 1024, 192);
            rlGrad.addColorStop(0, '#090c14');
            rlGrad.addColorStop(0.5, '#16090e');
            rlGrad.addColorStop(1, '#090c14');
            rlCtx.fillStyle = rlGrad;
            rlCtx.fillRect(0, 0, 1024, 192);

            rlCtx.fillStyle = '#e50914';
            rlCtx.fillRect(0, 0, 1024, 7);
            rlCtx.fillRect(0, 185, 1024, 7);

            // White circular medallion so the red MM logo pops cleanly at night/evening
            rlCtx.fillStyle = '#ffffff';
            rlCtx.beginPath();
            rlCtx.arc(145, 96, 62, 0, Math.PI * 2);
            rlCtx.fill();

            rlCtx.strokeStyle = '#e50914';
            rlCtx.lineWidth = 4;
            rlCtx.beginPath();
            rlCtx.arc(145, 96, 62, 0, Math.PI * 2);
            rlCtx.stroke();

            if (logoImg) {
                rlCtx.drawImage(logoImg, 145 - 45, 96 - 40, 90, 80);
            } else {
                rlCtx.fillStyle = '#e50914';
                rlCtx.font = 'italic 900 44px Montserrat, Arial, sans-serif';
                rlCtx.fillText('MM', 105, 111);
            }

            // Brand Name: SIMO (White) + RA (Red)
            rlCtx.font = '900 84px Montserrat, Arial, sans-serif';
            rlCtx.fillStyle = '#ffffff';
            rlCtx.fillText('SIMO', 245, 106);

            rlCtx.fillStyle = '#e50914';
            rlCtx.fillText('RA', 495, 106);

            // Tagline below
            rlCtx.fillStyle = '#cbd5e1';
            rlCtx.font = 'bold 21px Inter, Arial, sans-serif';
            rlCtx.fillText('SHOWROOM MOTOR BEKAS BERKUALITAS  •  JAKARTA SELATAN', 244, 148);
        }

        drawRooftopSign(null);
        const roofLogoTex = new THREE.CanvasTexture(roofLogoCanvas);
        roofLogoTex.anisotropy = 8;

        const mmLogoImg = new Image();
        mmLogoImg.crossOrigin = 'anonymous';
        mmLogoImg.onload = function () {
            drawRooftopSign(mmLogoImg);
            roofLogoTex.needsUpdate = true;
        };
        mmLogoImg.src = '/frontend/img/logo-mm.png';

        // Front Face (+X facing the street)
        const roofLogoFront = new THREE.Mesh(
            new THREE.PlaneGeometry(10.35, 1.78),
            new THREE.MeshBasicMaterial({ map: roofLogoTex })
        );
        roofLogoFront.rotation.y = Math.PI / 2;
        roofLogoFront.position.x = 0.24;
        rooftopSignGroup.add(roofLogoFront);

        // Back Face (-X facing inside showroom)
        const roofLogoBack = new THREE.Mesh(
            new THREE.PlaneGeometry(10.35, 1.78),
            new THREE.MeshBasicMaterial({ map: roofLogoTex })
        );
        roofLogoBack.rotation.y = -Math.PI / 2;
        roofLogoBack.position.x = -0.24;
        rooftopSignGroup.add(roofLogoBack);

        scene.add(rooftopSignGroup);

        // === OUTSIDE ROADSIDE STREET ENVIRONMENT (Pinggir Jalan Raya) ===
        const roadsideGroup = new THREE.Group();

        // 1. Concrete Sidewalk / Trotoar (x = 14.5 to 18.5)
        const sidewalk = new THREE.Mesh(
            new THREE.BoxGeometry(4.2, 0.16, 76),
            new THREE.MeshStandardMaterial({ color: 0x333847, roughness: 0.85 })
        );
        sidewalk.position.set(16.4, 0.06, 0);
        sidewalk.receiveShadow = true;
        roadsideGroup.add(sidewalk);

        // Indonesian Black-White Curb Blocks (Kanstin Pinggir Jalan)
        for (let cz = -34; cz <= 34; cz += 2.0) {
            const isWhite = (Math.abs(Math.round(cz / 2)) % 2 === 0);
            const curb = new THREE.Mesh(
                new THREE.BoxGeometry(0.28, 0.22, 1.92),
                new THREE.MeshStandardMaterial({ color: isWhite ? 0xe2e8f0 : 0x1e293b, roughness: 0.7 })
            );
            curb.position.set(18.5, 0.11, cz);
            roadsideGroup.add(curb);
        }

        // 2. Two-Lane Asphalt Road (Jalan Raya, x = 18.6 to 31.6)
        const road = new THREE.Mesh(
            new THREE.PlaneGeometry(13.5, 84),
            new THREE.MeshStandardMaterial({ color: 0x161922, roughness: 0.88 })
        );
        road.rotation.x = -Math.PI / 2;
        road.position.set(25.3, 0.01, 0);
        road.receiveShadow = true;
        roadsideGroup.add(road);

        // Double Yellow Center Road Line
        [-0.14, 0.14].forEach(offset => {
            const yellowLine = new THREE.Mesh(
                new THREE.PlaneGeometry(0.12, 82),
                new THREE.MeshBasicMaterial({ color: 0xfacc15 })
            );
            yellowLine.rotation.x = -Math.PI / 2;
            yellowLine.position.set(25.3 + offset, 0.02, 0);
            roadsideGroup.add(yellowLine);
        });

        // Dashed White Lane Dividers
        for (let lz = -36; lz <= 36; lz += 5.0) {
            [22.0, 28.6].forEach(lx => {
                const dash = new THREE.Mesh(
                    new THREE.PlaneGeometry(0.14, 2.4),
                    new THREE.MeshBasicMaterial({ color: 0xe2e8f0 })
                );
                dash.rotation.x = -Math.PI / 2;
                dash.position.set(lx, 0.02, lz);
                roadsideGroup.add(dash);
            });
        }

        // Opposite Sidewalk
        const oppSidewalk = new THREE.Mesh(
            new THREE.BoxGeometry(5.0, 0.18, 84),
            new THREE.MeshStandardMaterial({ color: 0x2b303e, roughness: 0.85 })
        );
        oppSidewalk.position.set(34.2, 0.08, 0);
        roadsideGroup.add(oppSidewalk);

        // 3. Roadside Neon Pylon / Totem Sign ("SIMORA")
        const pylonBase = new THREE.Mesh(
            new THREE.BoxGeometry(0.9, 5.2, 1.5),
            new THREE.MeshStandardMaterial({ color: 0x181c28, roughness: 0.3, metalness: 0.5 })
        );
        pylonBase.position.set(17.1, 2.6, -6.5);
        roadsideGroup.add(pylonBase);

        const pylonCanvas = document.createElement('canvas');
        pylonCanvas.width = 256;
        pylonCanvas.height = 512;
        const pyCtx = pylonCanvas.getContext('2d');
        pyCtx.fillStyle = '#120709';
        pyCtx.fillRect(0, 0, 256, 512);
        pyCtx.strokeStyle = '#e50914';
        pyCtx.lineWidth = 10;
        pyCtx.strokeRect(8, 8, 240, 496);
        pyCtx.fillStyle = '#e50914';
        pyCtx.fillRect(24, 34, 208, 95);
        pyCtx.fillStyle = '#ffffff';
        pyCtx.font = '900 42px Montserrat, Arial, sans-serif';
        pyCtx.fillText('SIMORA', 42, 95);
        pyCtx.fillStyle = '#4ade80';
        pyCtx.font = 'bold 26px Inter, Arial, sans-serif';
        pyCtx.fillText('BUKA', 84, 210);
        pyCtx.fillStyle = '#ffffff';
        pyCtx.font = 'bold 22px Inter, Arial, sans-serif';
        pyCtx.fillText('08.00 - 20.00', 48, 250);
        pyCtx.fillStyle = '#cbd5e1';
        pyCtx.font = '600 18px Inter, Arial, sans-serif';
        pyCtx.fillText('MOTOR BEKAS', 54, 330);
        pyCtx.fillText('BERKUALITAS', 56, 360);
        pyCtx.fillStyle = '#fca5a5';
        pyCtx.fillText('JL. KLP. 3 NO.22', 44, 430);
        pyCtx.fillText('JAKARTA SELATAN', 36, 460);

        const pylonFace = new THREE.Mesh(
            new THREE.PlaneGeometry(1.36, 4.8),
            new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(pylonCanvas) })
        );
        pylonFace.rotation.y = -Math.PI / 2;
        pylonFace.position.set(16.63, 2.6, -6.5);
        roadsideGroup.add(pylonFace);

        // 4. Street Lamps (Lampu Jalan PJU) with Warm Glow (Positioned away from center entrance)
        const poleMat = new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.7, roughness: 0.3 });
        [-14, 7.6, 16].forEach(sz => {
            const lampGroup = new THREE.Group();
            lampGroup.position.set(17.9, 0, sz);

            const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.11, 6.8, 12), poleMat);
            pole.position.y = 3.4;
            lampGroup.add(pole);

            const arm = new THREE.Mesh(new THREE.BoxGeometry(1.8, 0.1, 0.1), poleMat);
            arm.position.set(0.85, 6.7, 0);
            lampGroup.add(arm);

            const bulb = new THREE.Mesh(
                new THREE.BoxGeometry(0.55, 0.12, 0.28),
                new THREE.MeshBasicMaterial({ color: 0xfef08a })
            );
            bulb.position.set(1.65, 6.62, 0);
            lampGroup.add(bulb);

            const lightPool = new THREE.PointLight(0xfde68a, 1.1, 16);
            lightPool.position.set(1.8, 6.0, 0);
            lampGroup.add(lightPool);

            roadsideGroup.add(lampGroup);
        });

        // 5. Roadside Trees along Sidewalk & Across Street
        const trunkMat = new THREE.MeshStandardMaterial({ color: 0x451a03, roughness: 0.9 });
        const leafMat = new THREE.MeshStandardMaterial({ color: 0x15803d, roughness: 0.75 });
        const treeCoords = [
            { x: 17.2, z: -17 }, { x: 17.2, z: 7.5 }, { x: 17.2, z: 18 },
            { x: 33.2, z: -18 }, { x: 33.2, z: -4 }, { x: 33.2, z: 10 }, { x: 33.2, z: 22 }
        ];
        treeCoords.forEach(tc => {
            const tree = new THREE.Group();
            tree.position.set(tc.x, 0, tc.z);
            const trunk = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.24, 2.4, 10), trunkMat);
            trunk.position.y = 1.2;
            tree.add(trunk);
            const crown1 = new THREE.Mesh(new THREE.SphereGeometry(1.25, 14, 12), leafMat);
            crown1.position.y = 3.1;
            tree.add(crown1);
            const crown2 = new THREE.Mesh(new THREE.SphereGeometry(0.9, 12, 10), leafMat);
            crown2.position.set(0.45, 3.7, 0.3);
            tree.add(crown2);
            roadsideGroup.add(tree);
        });

        // 6. Across-the-Street Ruko / City Buildings with Glowing Windows
        const rukoColors = [0x1e293b, 0x27272a, 0x1f2937, 0x1e1b4b];
        for (let bz = -28; bz <= 28; bz += 11) {
            const bHeight = 8 + (Math.abs(bz) % 5);
            const building = new THREE.Mesh(
                new THREE.BoxGeometry(6.5, bHeight, 9.2),
                new THREE.MeshStandardMaterial({
                    color: rukoColors[Math.abs(bz) % rukoColors.length],
                    roughness: 0.8
                })
            );
            building.position.set(39.5, bHeight / 2, bz);
            roadsideGroup.add(building);

            // Warm Glowing Shop Windows facing the road
            for (let wy = 2.2; wy < bHeight - 1.5; wy += 2.6) {
                [-2.4, 0, 2.4].forEach(wz => {
                    const win = new THREE.Mesh(
                        new THREE.PlaneGeometry(1.5, 1.3),
                        new THREE.MeshBasicMaterial({ color: (wy < 3 ? 0xfef3c7 : 0x38bdf8) })
                    );
                    win.rotation.y = -Math.PI / 2;
                    win.position.set(36.2, wy, bz + wz);
                    roadsideGroup.add(win);
                });
            }
        }

        // 7. Animated Passing Vehicles on the Road (Mobil Melintas - Napak & Realistis!)
        const roadVehicles = [];
        function createRoadCar(colorHex, laneX, startZ, speedZ) {
            const car = new THREE.Group();
            const cMat = new THREE.MeshStandardMaterial({ color: colorHex, metalness: 0.65, roughness: 0.22 });
            const glassCabinMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.1, metalness: 0.6 });
            const tireMat = new THREE.MeshStandardMaterial({ color: 0x111318, roughness: 0.85 });
            const alloyMat = new THREE.MeshStandardMaterial({ color: 0xd4d4d8, metalness: 0.9, roughness: 0.2 });

            // Grounded Underbody Shadow on Asphalt
            const carShadow = new THREE.Mesh(
                new THREE.PlaneGeometry(2.3, 4.7),
                new THREE.MeshBasicMaterial({ color: 0x000000, transparent: true, opacity: 0.58, depthWrite: false })
            );
            carShadow.rotation.x = -Math.PI / 2;
            carShadow.position.y = 0.025;
            car.add(carShadow);

            // Lower Chassis + Hood/Trunk
            const chassis = new THREE.Mesh(new THREE.BoxGeometry(1.88, 0.58, 4.25), cMat);
            chassis.position.y = 0.54;
            car.add(chassis);

            // Sloped Cabin Roof + Dark Tinted Windows
            const roof = new THREE.Mesh(new THREE.BoxGeometry(1.58, 0.52, 2.05), cMat);
            roof.position.set(0, 1.06, -0.1);
            car.add(roof);

            const glassBand = new THREE.Mesh(new THREE.BoxGeometry(1.62, 0.42, 2.25), glassCabinMat);
            glassBand.position.set(0, 1.04, -0.1);
            car.add(glassBand);

            // 4 Wheels touching y = 0.01 flush on road + Alloy Rims
            [[-0.92, 1.32], [0.92, 1.32], [-0.92, -1.32], [0.92, -1.32]].forEach(([wx, wz]) => {
                const tire = new THREE.Mesh(new THREE.CylinderGeometry(0.35, 0.35, 0.24, 18), tireMat);
                tire.rotation.z = Math.PI / 2;
                tire.position.set(wx, 0.35, wz);
                car.add(tire);

                const rim = new THREE.Mesh(new THREE.CylinderGeometry(0.21, 0.21, 0.26, 14), alloyMat);
                rim.rotation.z = Math.PI / 2;
                rim.position.set(wx, 0.35, wz);
                car.add(rim);
            });

            // Headlights (+Z front) & Taillights (-Z rear) + Road Light Beam
            const dirSign = speedZ > 0 ? 1 : -1;
            const headZ = dirSign * 2.13;
            const tailZ = -dirSign * 2.13;
            [-0.6, 0.6].forEach(lx => {
                const hl = new THREE.Mesh(
                    new THREE.BoxGeometry(0.38, 0.16, 0.06),
                    new THREE.MeshBasicMaterial({ color: 0xfef9c3 })
                );
                hl.position.set(lx, 0.62, headZ);
                car.add(hl);

                const tl = new THREE.Mesh(
                    new THREE.BoxGeometry(0.42, 0.14, 0.06),
                    new THREE.MeshBasicMaterial({ color: 0xef4444 })
                );
                tl.position.set(lx, 0.62, tailZ);
                car.add(tl);
            });

            // Soft Headlight Glow on the Asphalt ahead of the Car
            const beam = new THREE.Mesh(
                new THREE.PlaneGeometry(2.1, 3.8),
                new THREE.MeshBasicMaterial({ color: 0xfef08a, transparent: true, opacity: 0.14, depthWrite: false })
            );
            beam.rotation.x = -Math.PI / 2;
            beam.position.set(0, 0.03, dirSign * 4.0);
            car.add(beam);

            car.position.set(laneX, 0.01, startZ);
            roadsideGroup.add(car);
            roadVehicles.push({ mesh: car, speedZ: speedZ });
        }

        createRoadCar(0xe50914, 21.8, -22, 8.5);
        createRoadCar(0xe2e8f0, 21.8, 12, 8.5);
        createRoadCar(0x3b82f6, 28.4, 25, -9.8);
        createRoadCar(0xf59e0b, 28.4, -10, -9.8);

        scene.add(roadsideGroup);

        // Suspended Overhead Industrial Conduit Light Rails (Exact match with reference image)
        const ceilingConduits = new THREE.Group();
        ceilingConduits.position.y = 7.4;

        // Long horizontal steel conduit rails
        [-4.5, 0, 4.5].forEach(rx => {
            const pipe = new THREE.Mesh(
                new THREE.CylinderGeometry(0.025, 0.025, 24, 12),
                new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.9, roughness: 0.2 })
            );
            pipe.position.set(rx, 0, -1);
            ceilingConduits.add(pipe);

            // Vertical hanger drop rods from high ceiling
            [-8, -4, 0, 4, 8].forEach(hz => {
                const rod = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.012, 0.012, 1.2, 8),
                    new THREE.MeshStandardMaterial({ color: 0x64748b, metalness: 0.85, roughness: 0.25 })
                );
                rod.position.set(rx, 0.6, hz);
                ceilingConduits.add(rod);
            });
        });

        // 6 Suspended Horizontal Dual-Tube Fluorescent / LED Industrial Light Fixtures
        const tubePositions = [
            { x: -5.2, z: -6.5 },
            { x: 0, z: -6.5 },
            { x: 5.2, z: -6.5 },
            { x: -5.2, z: 2.5 },
            { x: 0, z: 2.5 },
            { x: 5.2, z: 2.5 }
        ];

        tubePositions.forEach(tp => {
            const fixture = new THREE.Group();
            fixture.position.set(tp.x, 0, tp.z);

            // Metal reflector hood
            const hood = new THREE.Mesh(
                new THREE.BoxGeometry(0.38, 0.08, 2.6),
                new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.7, roughness: 0.3 })
            );
            fixture.add(hood);

            // Dual glowing fluorescent white tubes
            [-0.09, 0.09].forEach(tx => {
                const tube = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.022, 0.022, 2.45, 12),
                    new THREE.MeshBasicMaterial({ color: 0xffffff })
                );
                tube.rotation.x = Math.PI / 2;
                tube.position.set(tx, -0.04, 0);
                fixture.add(tube);
            });

            ceilingConduits.add(fixture);
        });

        scene.add(ceilingConduits);

        // Workshop Backwall Equipment Station (Exact match with reference image!)
        function buildWorkshopEquipmentGroup() {
            const group = new THREE.Group();
            group.position.set(0, 0, -12.82);

            const metalMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.85, roughness: 0.25 });
            const darkSteelMat = new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.8, roughness: 0.35 });
            const toolRedMat = new THREE.MeshStandardMaterial({ color: 0xdc2626, metalness: 0.4, roughness: 0.4 });
            const toolBlackMat = new THREE.MeshStandardMaterial({ color: 0x18181b, metalness: 0.5, roughness: 0.5 });
            const chromeMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, metalness: 0.95, roughness: 0.1 });
            const tireRubberMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.85, metalness: 0.05 });

            // 1. Two Large Wooden Tool Pegboards / Shadow Boards
            function createPegboard(xPos) {
                const pbGroup = new THREE.Group();
                pbGroup.position.set(xPos, 2.65, 0);

                const frame = new THREE.Mesh(new THREE.BoxGeometry(3.2, 1.6, 0.04), metalMat);
                pbGroup.add(frame);

                const pCanvas = document.createElement('canvas');
                pCanvas.width = 512;
                pCanvas.height = 256;
                const pctx = pCanvas.getContext('2d');

                pctx.fillStyle = '#d8cbb5';
                pctx.fillRect(0, 0, 512, 256);

                pctx.fillStyle = '#a89882';
                for (let py = 12; py < 256; py += 16) {
                    for (let px = 12; px < 512; px += 16) {
                        pctx.beginPath();
                        pctx.arc(px, py, 1.8, 0, Math.PI * 2);
                        pctx.fill();
                    }
                }

                pctx.fillStyle = 'rgba(185, 28, 28, 0.35)';
                for (let w = 0; w < 10; w++) {
                    pctx.fillRect(35 + w * 28, 30, 10, 70 + w * 8);
                }

                const pbTex = new THREE.CanvasTexture(pCanvas);
                const board = new THREE.Mesh(
                    new THREE.PlaneGeometry(3.14, 1.54),
                    new THREE.MeshStandardMaterial({ map: pbTex, roughness: 0.6 })
                );
                board.position.z = 0.022;
                pbGroup.add(board);

                // Hanging 3D Tools
                for (let i = 0; i < 9; i++) {
                    const wx = -1.25 + i * 0.32;
                    const wrenchLen = 0.35 + i * 0.04;
                    const wrench = new THREE.Mesh(
                        new THREE.BoxGeometry(0.04, wrenchLen, 0.02),
                        i % 2 === 0 ? toolRedMat : chromeMat
                    );
                    wrench.position.set(wx, 0.15, 0.04);
                    pbGroup.add(wrench);

                    const head = new THREE.Mesh(new THREE.CylinderGeometry(0.035, 0.035, 0.02, 12), chromeMat);
                    head.rotation.x = Math.PI / 2;
                    head.position.set(wx, 0.15 + wrenchLen / 2, 0.04);
                    pbGroup.add(head);
                }

                for (let j = 0; j < 5; j++) {
                    const px = -0.9 + j * 0.45;
                    const plier = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.28, 0.02), toolRedMat);
                    plier.position.set(px, -0.42, 0.04);
                    pbGroup.add(plier);
                }

                return pbGroup;
            }

            group.add(createPegboard(-2.4));
            group.add(createPegboard(2.4));

            // 2. Tire Rack with Motorcycle Tires
            const tireRack = new THREE.Group();
            tireRack.position.set(0, 0.55, 0.25);

            const rackFrameMat = new THREE.MeshStandardMaterial({ color: 0x1d4ed8, metalness: 0.7, roughness: 0.3 });
            const rackBase = new THREE.Mesh(new THREE.BoxGeometry(1.8, 0.08, 0.6), rackFrameMat);
            tireRack.add(rackBase);

            [-0.85, 0.85].forEach(rx => {
                const post = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 1.1, 12), rackFrameMat);
                post.position.set(rx, 0.55, 0);
                tireRack.add(post);
            });
            const topBar = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 1.76, 12), rackFrameMat);
            topBar.rotation.z = Math.PI / 2;
            topBar.position.set(0, 1.05, 0);
            tireRack.add(topBar);

            for (let t = 0; t < 4; t++) {
                const tire = new THREE.Mesh(
                    new THREE.TorusGeometry(0.32, 0.11, 16, 32),
                    tireRubberMat
                );
                tire.rotation.y = Math.PI / 2;
                tire.position.set(-0.55 + t * 0.36, 0.45, 0);
                tireRack.add(tire);
            }
            group.add(tireRack);

            // 3. Rolling Utility Carts
            function createUtilityCart(xPos, hasDiagnosticScreen) {
                const cart = new THREE.Group();
                cart.position.set(xPos, 0, 0.28);

                [-0.45, 0.45].forEach(cx => {
                    [-0.28, 0.28].forEach(cz => {
                        const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 0.95, 8), chromeMat);
                        leg.position.set(cx, 0.5, cz);
                        cart.add(leg);
                    });
                });

                [0.15, 0.55, 0.95].forEach(sy => {
                    const shelf = new THREE.Mesh(new THREE.BoxGeometry(1.0, 0.04, 0.64), metalMat);
                    shelf.position.set(0, sy, 0);
                    cart.add(shelf);
                });

                const canColors = [0xdc2626, 0x2563eb, 0x16a34a, 0xf59e0b];
                for (let k = 0; k < 6; k++) {
                    const can = new THREE.Mesh(
                        new THREE.CylinderGeometry(0.038, 0.038, 0.16, 12),
                        new THREE.MeshStandardMaterial({ color: canColors[k % canColors.length], metalness: 0.8, roughness: 0.2 })
                    );
                    can.position.set(-0.35 + (k % 3) * 0.25, 0.65 + (k > 2 ? 0.4 : 0), -0.15 + Math.floor(k / 3) * 0.3);
                    cart.add(can);
                }

                if (hasDiagnosticScreen) {
                    const screenStand = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.25, 0.08), darkSteelMat);
                    screenStand.position.set(0, 1.08, 0);
                    cart.add(screenStand);

                    const screen = new THREE.Mesh(
                        new THREE.BoxGeometry(0.65, 0.42, 0.04),
                        new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.2 })
                    );
                    screen.position.set(0, 1.3, 0);
                    cart.add(screen);

                    const dCanvas = document.createElement('canvas');
                    dCanvas.width = 256;
                    dCanvas.height = 160;
                    const dctx = dCanvas.getContext('2d');
                    dctx.fillStyle = '#090d16';
                    dctx.fillRect(0, 0, 256, 160);
                    dctx.fillStyle = '#22c55e';
                    dctx.font = 'bold 15px sans-serif';
                    dctx.fillText('SIMORA DIAGNOSTIC', 12, 28);
                    dctx.fillStyle = '#38bdf8';
                    dctx.font = '12px sans-serif';
                    dctx.fillText('• Engine ECU: PASSED (100%)', 12, 58);
                    dctx.fillText('• Fuel Injection: 14.7 AFR', 12, 84);
                    dctx.fillText('• Battery: 12.8V Healthy', 12, 110);
                    dctx.fillText('• ABS / Braking: OK', 12, 136);

                    const dScreenFace = new THREE.Mesh(
                        new THREE.PlaneGeometry(0.61, 0.38),
                        new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(dCanvas) })
                    );
                    dScreenFace.position.set(0, 1.3, 0.025);
                    cart.add(dScreenFace);
                }

                return cart;
            }

            group.add(createUtilityCart(-4.2, false));
            group.add(createUtilityCart(4.4, true));

            // 4. Blue Workshop Tool Cabinets with Drawers
            function createToolChest(xPos) {
                const chest = new THREE.Group();
                chest.position.set(xPos, 0, 0.32);

                const blueCabinetMat = new THREE.MeshStandardMaterial({ color: 0x1d4ed8, metalness: 0.65, roughness: 0.35 });
                const body = new THREE.Mesh(new THREE.BoxGeometry(1.4, 0.96, 0.65), blueCabinetMat);
                body.position.y = 0.52;
                chest.add(body);

                const topMat = new THREE.Mesh(new THREE.BoxGeometry(1.44, 0.04, 0.68), darkSteelMat);
                topMat.position.y = 1.02;
                chest.add(topMat);

                for (let d = 0; d < 5; d++) {
                    const handle = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.03, 0.03), chromeMat);
                    handle.position.set(0, 0.22 + d * 0.17, 0.34);
                    chest.add(handle);
                }

                return chest;
            }

            group.add(createToolChest(6.3));
            group.add(createToolChest(7.9));

            // 5. Red Fire Extinguisher on Wall
            const extGroup = new THREE.Group();
            extGroup.position.set(-7.8, 2.2, 0.08);

            const extTank = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.65, 16), toolRedMat);
            extGroup.add(extTank);

            const extTop = new THREE.Mesh(new THREE.SphereGeometry(0.12, 12, 8), toolRedMat);
            extTop.position.y = 0.32;
            extGroup.add(extTop);

            const extValve = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.14, 0.08), chromeMat);
            extValve.position.y = 0.44;
            extGroup.add(extValve);

            const extHose = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.015, 0.5, 8), toolBlackMat);
            extHose.position.set(0.12, 0.1, 0);
            extGroup.add(extHose);

            group.add(extGroup);

            // 6. Wall-Mounted Air Hose Reel
            const airReelGroup = new THREE.Group();
            airReelGroup.position.set(9.6, 2.1, 0.12);

            const reelDrum = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.24, 0.15, 20), toolBlackMat);
            reelDrum.rotation.x = Math.PI / 2;
            airReelGroup.add(reelDrum);

            const reelHose = new THREE.Mesh(new THREE.TorusGeometry(0.22, 0.03, 8, 24), toolBlackMat);
            airReelGroup.add(reelHose);

            const reelBracket = new THREE.Mesh(new THREE.BoxGeometry(0.12, 0.35, 0.24), metalMat);
            reelBracket.position.z = -0.06;
            airReelGroup.add(reelBracket);

            group.add(airReelGroup);

            // 7. Electrical Conduits & Junction Boxes
            [-6.2, -0.1, 9.8].forEach(ex => {
                const conduit = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.018, 5.5, 8), chromeMat);
                conduit.position.set(ex, 4.2, 0.03);
                group.add(conduit);

                const jBox = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.18, 0.06), metalMat);
                jBox.position.set(ex, 2.4, 0.04);
                group.add(jBox);
            });

            // 8. Hydraulic Wheel / Tire Service Machine
            const tireMachine = new THREE.Group();
            tireMachine.position.set(-10.2, 0, 0.35);

            const tmBase = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.85, 0.85), toolRedMat);
            tmBase.position.y = 0.42;
            tireMachine.add(tmBase);

            const tmTurntable = new THREE.Mesh(new THREE.CylinderGeometry(0.42, 0.42, 0.08, 20), darkSteelMat);
            tmTurntable.position.y = 0.88;
            tireMachine.add(tmTurntable);

            const tmColumn = new THREE.Mesh(new THREE.BoxGeometry(0.18, 1.45, 0.18), darkSteelMat);
            tmColumn.position.set(-0.35, 1.25, -0.28);
            tireMachine.add(tmColumn);

            const tmArm = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.12, 0.12), chromeMat);
            tmArm.position.set(0, 1.85, -0.15);
            tireMachine.add(tmArm);

            group.add(tireMachine);

            return group;
        }

        const workshopBackwallStation = buildWorkshopEquipmentGroup();
        scene.add(workshopBackwallStation);

        // Dynamic Back Wall Digital Inspection Billboard (Overhead above the tool station)
        const billboardCanvas = document.createElement('canvas');
        billboardCanvas.width = 1024;
        billboardCanvas.height = 320;
        const billboardCtx = billboardCanvas.getContext('2d');
        const billboardTexture = new THREE.CanvasTexture(billboardCanvas);

        function updateWallBillboard(motor) {
            const ctx = billboardCtx;
            const m = motor || motors[0];

            const grad = ctx.createLinearGradient(0, 0, 1024, 320);
            grad.addColorStop(0, '#0b1120');
            grad.addColorStop(0.5, '#111827');
            grad.addColorStop(1, '#0f172a');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 1024, 320);

            ctx.strokeStyle = '#e50914';
            ctx.lineWidth = 5;
            ctx.strokeRect(8, 8, 1008, 304);

            ctx.fillStyle = '#e50914';
            ctx.fillRect(40, 24, 340, 32);
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 16px Montserrat, Arial, sans-serif';
            ctx.fillText('SIMORA INSPECTION CENTER', 52, 46);

            ctx.fillStyle = '#38bdf8';
            ctx.font = 'bold 16px Inter, Arial, sans-serif';
            ctx.fillText('• 100% QUALITY ASSURED • SERTIFIKASI MESIN & RANGKA', 400, 46);

            ctx.fillStyle = '#ffffff';
            ctx.font = '900 38px Montserrat, Arial, sans-serif';
            ctx.fillText((m.name || 'MOTOR PILIHAN').toUpperCase().substring(0, 28), 40, 108);

            ctx.fillStyle = '#cbd5e1';
            ctx.font = 'bold 20px Inter, Arial, sans-serif';
            ctx.fillText(`${m.merk} • ${m.tipe} • Tahun ${m.tahun} • ${m.cc} CC • Odo: ${m.km.toLocaleString('id-ID')} km`, 40, 146);

            ctx.fillStyle = 'rgba(255,255,255,0.06)';
            ctx.fillRect(40, 172, 220, 74);
            ctx.fillRect(280, 172, 220, 74);
            ctx.fillRect(520, 172, 340, 74);

            ctx.fillStyle = '#22c55e';
            ctx.font = '900 28px Montserrat, Arial, sans-serif';
            ctx.fillText('LULUS 100%', 58, 214);
            ctx.fillStyle = '#38bdf8';
            ctx.fillText('5.0 ★ RATING', 298, 214);
            ctx.fillStyle = '#4ade80';
            ctx.fillText(formatRp(m.harga), 538, 214);

            ctx.fillStyle = '#94a3b8';
            ctx.font = '600 13px Inter, Arial, sans-serif';
            ctx.fillText('SURAT & MESIN AMAN', 58, 236);
            ctx.fillText('INSPEKSI KELISTRIKAN', 298, 236);
            ctx.fillText('HARGA JUJUR BERGARANSI', 538, 236);

            const isSold = (m.status || '').toLowerCase() === 'terjual';
            ctx.fillStyle = isSold ? '#7f1d1d' : '#e50914';
            ctx.fillRect(40, 262, 300, 32);
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 15px Montserrat, Arial, sans-serif';
            ctx.fillText(isSold ? '✕ UNIT TELAH TERJUAL' : '● UNIT TERSEDIA DI BAY INI', 56, 284);

            billboardTexture.needsUpdate = true;
        }

        updateWallBillboard(motors[0]);

        const billboardMesh = new THREE.Mesh(
            new THREE.PlaneGeometry(9.8, 2.7),
            new THREE.MeshBasicMaterial({ map: billboardTexture })
        );
        billboardMesh.position.set(0, 6.45, -12.85);
        billboardMesh.rotation.y = 0;
        scene.add(billboardMesh);

        // Side Wall Zone Headers
        function createZoneSign(text, subtext, accentHex) {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 140;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#181c28';
            ctx.fillRect(0, 0, 512, 140);
            ctx.strokeStyle = accentHex;
            ctx.lineWidth = 5;
            ctx.strokeRect(5, 5, 502, 130);

            ctx.fillStyle = accentHex;
            ctx.font = '900 34px Montserrat, Arial, sans-serif';
            ctx.fillText(text, 26, 62);

            ctx.fillStyle = '#cbd5e1';
            ctx.font = '600 20px Inter, Arial, sans-serif';
            ctx.fillText(subtext, 26, 102);

            return new THREE.Mesh(
                new THREE.PlaneGeometry(6.2, 1.7),
                new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(c) })
            );
        }

        // Dedicated 3D Board "PANDUAN CARA BELI" on the empty Lobby Rear Wall (z = +12.22)
        function createCaraBeliBoardMesh() {
            const c = document.createElement('canvas');
            c.width = 1024;
            c.height = 420;
            const ctx = c.getContext('2d');

            const grad = ctx.createLinearGradient(0, 0, 1024, 420);
            grad.addColorStop(0, '#111522');
            grad.addColorStop(0.5, '#1b0d12');
            grad.addColorStop(1, '#10141f');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 1024, 420);

            ctx.strokeStyle = '#e50914';
            ctx.lineWidth = 7;
            ctx.strokeRect(12, 12, 1000, 396);

            ctx.fillStyle = '#e50914';
            ctx.fillRect(52, 42, 320, 38);
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 19px Montserrat, Arial, sans-serif';
            ctx.fillText('PANDUAN PEMBELIAN RESMI', 68, 68);

            ctx.fillStyle = '#ffffff';
            ctx.font = '900 46px Montserrat, Arial, sans-serif';
            ctx.fillText('CARA BELI DI SIMORA', 52, 142);

            const steps = [
                { n: '01', t: 'Pilih Motor', d: 'Cek unit di podium 3D' },
                { n: '02', t: 'Keranjang', d: 'Simpan unit pilihanmu' },
                { n: '03', t: 'Checkout', d: 'Ambil / kirim ekspedisi' },
                { n: '04', t: 'Pembayaran', d: 'Tunai atau non-tunai' },
                { n: '05', t: 'Serah Terima', d: 'Unit & surat lengkap' }
            ];

            steps.forEach((s, i) => {
                const bx = 52 + i * 188;
                ctx.fillStyle = 'rgba(255,255,255,0.07)';
                ctx.fillRect(bx, 182, 174, 150);
                ctx.fillStyle = '#e50914';
                ctx.fillRect(bx, 182, 174, 6);

                ctx.fillStyle = '#ff4d57';
                ctx.font = '900 32px Montserrat, Arial, sans-serif';
                ctx.fillText(s.n, bx + 18, 232);

                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 20px Montserrat, Arial, sans-serif';
                ctx.fillText(s.t, bx + 18, 272);

                ctx.fillStyle = '#cbd5e1';
                ctx.font = '600 14px Inter, Arial, sans-serif';
                ctx.fillText(s.d, bx + 18, 304);
            });

            ctx.fillStyle = 'rgba(22, 163, 74, 0.22)';
            ctx.fillRect(52, 348, 920, 40);
            ctx.fillStyle = '#86efac';
            ctx.font = 'bold 18px Inter, Arial, sans-serif';
            ctx.fillText('✓ Transaksi Aman & Transparan   •   Butuh Bantuan? Chat Admin WA 0895-1447-1233', 76, 374);

            const tex = new THREE.CanvasTexture(c);
            tex.anisotropy = 4;
            const mesh = new THREE.Mesh(
                new THREE.PlaneGeometry(10.2, 4.2),
                new THREE.MeshBasicMaterial({ map: tex })
            );
            mesh.position.set(0, 4.2, 12.22);
            mesh.rotation.y = Math.PI;
            mesh.userData = { stationMenu: 'cara-beli' };
            return mesh;
        }

        const caraBeliBoardMesh = createCaraBeliBoardMesh();
        scene.add(caraBeliBoardMesh);

        const rightSign = createZoneSign('KONTAK & LOKASI', 'Jl. Klp. 3 No.22 Jaksel • WA 0812-3456-7890', '#3b82f6');
        rightSign.rotation.y = -Math.PI / 2;
        rightSign.position.set(13.85, 6.2, 0);
        rightSign.userData = { stationMenu: 'kontak' };
        scene.add(rightSign);

        // Rear Entrance Wall (Behind Lobby)
        const frontWallBehindCashier = new THREE.Mesh(new THREE.BoxGeometry(32, 9, 0.6), wallMat);
        frontWallBehindCashier.position.set(0, 4.5, 12.6);
        scene.add(frontWallBehindCashier);

        // Dedicated 3D Banner "TENTANG KAMI" directly behind the Cashier Counter
        function createAboutUsBannerMesh() {
            const c = document.createElement('canvas');
            c.width = 1024;
            c.height = 420;
            const ctx = c.getContext('2d');

            const grad = ctx.createLinearGradient(0, 0, 1024, 420);
            grad.addColorStop(0, '#12080a');
            grad.addColorStop(0.5, '#210a0f');
            grad.addColorStop(1, '#0f131f');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 1024, 420);

            ctx.strokeStyle = '#e50914';
            ctx.lineWidth = 7;
            ctx.strokeRect(12, 12, 1000, 396);

            // Top badge
            ctx.fillStyle = '#e50914';
            ctx.fillRect(54, 42, 340, 38);
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 19px Montserrat, Arial, sans-serif';
            ctx.fillText('TENTANG KAMI • PROFIL SHOWROOM', 70, 68);

            // Main Title
            ctx.fillStyle = '#ffffff';
            ctx.font = '900 50px Montserrat, Arial, sans-serif';
            ctx.fillText('SIMORA', 54, 146);

            // Tagline
            ctx.fillStyle = '#fca5a5';
            ctx.font = 'bold 23px Inter, Arial, sans-serif';
            ctx.fillText('Showroom Motor Bekas Berkualitas, Aman & Terpercaya di Jakarta Selatan', 54, 188);

            // 3 Pillars
            const pillars = [
                { title: '100% AMAN', sub: 'Surat STNK & BPKB Lengkap' },
                { title: 'TERJAMIN', sub: 'Lulus Inspeksi Mesin & Rangka' },
                { title: 'TRANSPARAN', sub: 'Harga Jujur & Garansi Unit' }
            ];
            pillars.forEach((p, i) => {
                const bx = 54 + i * 310;
                ctx.fillStyle = 'rgba(255,255,255,0.08)';
                ctx.fillRect(bx, 218, 290, 96);
                ctx.fillStyle = '#e50914';
                ctx.fillRect(bx, 218, 6, 96);

                ctx.fillStyle = '#ffffff';
                ctx.font = '900 28px Montserrat, Arial, sans-serif';
                ctx.fillText(p.title, bx + 22, 262);

                ctx.fillStyle = '#cbd5e1';
                ctx.font = '600 16px Inter, Arial, sans-serif';
                ctx.fillText(p.sub, bx + 22, 294);
            });

            // Footer address bar
            ctx.fillStyle = 'rgba(229, 9, 20, 0.22)';
            ctx.fillRect(54, 336, 916, 44);
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 16px Inter, Arial, sans-serif';
            ctx.fillText('📍 Jl. Klp. 3 No.22, Lenteng Agung, Jagakarsa, Jakarta Selatan 12620  •  ⏰ 08.00 - 20.00 WIB', 58, 365);

            const tex = new THREE.CanvasTexture(c);
            tex.anisotropy = 4;
            const mesh = new THREE.Mesh(
                new THREE.PlaneGeometry(10.6, 4.3),
                new THREE.MeshBasicMaterial({ map: tex })
            );
            mesh.position.set(-13.85, 4.35, -4.2);
            mesh.rotation.y = Math.PI / 2; // Directly behind cashier on Left Wall, facing +X (toward street)!
            return mesh;
        }

        const aboutBannerMesh = createAboutUsBannerMesh();
        scene.add(aboutBannerMesh);

        // Cashier Counter & 3D Staff (Facing +X directly towards the roadside & street!)
        const cashierGroup = new THREE.Group();
        cashierGroup.position.set(-8.8, 0, -4.2);
        cashierGroup.rotation.y = Math.PI / 2;

        const deskBody = new THREE.Mesh(
            new THREE.BoxGeometry(4.4, 1.12, 1.2),
            new THREE.MeshStandardMaterial({ color: 0x1e2230, roughness: 0.3, metalness: 0.4 })
        );
        deskBody.position.y = 0.56;
        deskBody.castShadow = true;
        cashierGroup.add(deskBody);

        const deskTop = new THREE.Mesh(
            new THREE.BoxGeometry(4.6, 0.1, 1.38),
            new THREE.MeshStandardMaterial({ color: 0xe50914, roughness: 0.25 })
        );
        deskTop.position.y = 1.14;
        cashierGroup.add(deskTop);

        // Front Cashier Desk Signage ("MEJA KASIR & ADMIN" facing +Z toward visitors)
        const deskSignCanvas = document.createElement('canvas');
        deskSignCanvas.width = 512;
        deskSignCanvas.height = 110;
        const dsCtx = deskSignCanvas.getContext('2d');
        dsCtx.fillStyle = '#141722';
        dsCtx.fillRect(0, 0, 512, 110);
        dsCtx.strokeStyle = '#e50914';
        dsCtx.lineWidth = 4;
        dsCtx.strokeRect(4, 4, 504, 102);
        dsCtx.fillStyle = '#ffffff';
        dsCtx.font = '900 28px Montserrat, Arial, sans-serif';
        dsCtx.fillText('MEJA KASIR & ADMIN', 86, 52);
        dsCtx.fillStyle = '#fca5a5';
        dsCtx.font = 'bold 17px Inter, Arial, sans-serif';
        dsCtx.fillText('SIMORA • LAYANAN TRANSAKSI', 98, 84);

        const deskSignMesh = new THREE.Mesh(
            new THREE.PlaneGeometry(3.2, 0.68),
            new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(deskSignCanvas) })
        );
        deskSignMesh.position.set(0, 0.58, 0.61);
        deskSignMesh.rotation.y = 0;
        cashierGroup.add(deskSignMesh);

        // Dual Cashier Monitors placed to the left & right so the 3D cashier stands cleanly in the center!
        [-1.35, 1.35].forEach(xPos => {
            const stand = new THREE.Mesh(
                new THREE.CylinderGeometry(0.04, 0.12, 0.32, 16),
                new THREE.MeshStandardMaterial({ color: 0x111111 })
            );
            stand.position.set(xPos, 1.34, 0.1);
            cashierGroup.add(stand);

            const monitor = new THREE.Mesh(
                new THREE.BoxGeometry(0.84, 0.5, 0.05),
                new THREE.MeshStandardMaterial({ color: 0x09090b })
            );
            monitor.position.set(xPos, 1.64, 0.1);
            monitor.rotation.y = xPos < 0 ? -0.22 : 0.22;
            cashierGroup.add(monitor);

            const screen = new THREE.Mesh(
                new THREE.PlaneGeometry(0.76, 0.42),
                new THREE.MeshBasicMaterial({ color: 0x1e293b })
            );
            screen.position.set(0, 0, -0.03);
            screen.rotation.y = Math.PI;
            monitor.add(screen);
        });

        // 3D Person (Admin / Staff Kasir SIMORA) standing behind the counter facing visitors (+Z)!
        const cashierStaff = new THREE.Group();
        cashierStaff.position.set(0, 0, -0.95);
        cashierStaff.rotation.y = 0;

        const skinMat = new THREE.MeshStandardMaterial({ color: 0xf1c29b, roughness: 0.55 });
        const uniformMat = new THREE.MeshStandardMaterial({ color: 0xe50914, roughness: 0.45 });
        const vestMat = new THREE.MeshStandardMaterial({ color: 0x181b26, roughness: 0.5 });
        const hairMat = new THREE.MeshStandardMaterial({ color: 0x1c1917, roughness: 0.7 });
        const pantsMat = new THREE.MeshStandardMaterial({ color: 0x111827, roughness: 0.7 });
        const whiteMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.3 });

        // Legs / Lower Body
        [-0.14, 0.14].forEach(lx => {
            const leg = new THREE.Mesh(new THREE.CylinderGeometry(0.095, 0.085, 0.88, 14), pantsMat);
            leg.position.set(lx, 0.44, 0);
            cashierStaff.add(leg);
        });

        // Upper Body (Animated for breathing)
        const staffTorsoGroup = new THREE.Group();
        staffTorsoGroup.position.y = 0.88;

        // Torso (Red SIMORA Polo + Dark Vest)
        const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.21, 0.62, 20), uniformMat);
        torso.position.y = 0.31;
        torso.castShadow = true;
        staffTorsoGroup.add(torso);

        // White Collar
        const collar = new THREE.Mesh(new THREE.TorusGeometry(0.11, 0.025, 10, 20), whiteMat);
        collar.rotation.x = Math.PI / 2;
        collar.position.y = 0.62;
        staffTorsoGroup.add(collar);

        // Name Tag Badge on Chest
        const nameTag = new THREE.Mesh(new THREE.BoxGeometry(0.11, 0.05, 0.02), whiteMat);
        nameTag.position.set(0.1, 0.44, 0.22);
        staffTorsoGroup.add(nameTag);

        // Head Group (Animated for gentle nod/look)
        const staffHeadGroup = new THREE.Group();
        staffHeadGroup.position.y = 0.65;

        const neck = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.075, 0.12, 14), skinMat);
        neck.position.y = 0.04;
        staffHeadGroup.add(neck);

        const head = new THREE.Mesh(new THREE.SphereGeometry(0.185, 24, 24), skinMat);
        head.position.y = 0.22;
        head.castShadow = true;
        staffHeadGroup.add(head);

        // Sculpted Hair Cap
        const hairTop = new THREE.Mesh(
            new THREE.SphereGeometry(0.194, 24, 18, 0, Math.PI * 2, 0, Math.PI * 0.58),
            hairMat
        );
        hairTop.position.y = 0.235;
        hairTop.rotation.x = -0.18;
        staffHeadGroup.add(hairTop);

        // Eyes
        [-0.062, 0.062].forEach(ex => {
            const eye = new THREE.Mesh(new THREE.SphereGeometry(0.018, 10, 10), hairMat);
            eye.position.set(ex, 0.23, 0.165);
            staffHeadGroup.add(eye);
        });

        // Friendly Smile
        const smile = new THREE.Mesh(
            new THREE.TorusGeometry(0.036, 0.008, 8, 16, Math.PI),
            new THREE.MeshBasicMaterial({ color: 0x991b1b })
        );
        smile.position.set(0, 0.165, 0.168);
        smile.rotation.z = Math.PI;
        staffHeadGroup.add(smile);

        // Customer Service Headset + Mic
        const headsetBand = new THREE.Mesh(
            new THREE.TorusGeometry(0.195, 0.012, 8, 24, Math.PI),
            vestMat
        );
        headsetBand.position.y = 0.23;
        staffHeadGroup.add(headsetBand);

        const earCup = new THREE.Mesh(new THREE.CylinderGeometry(0.042, 0.042, 0.03, 14), vestMat);
        earCup.rotation.z = Math.PI / 2;
        earCup.position.set(-0.195, 0.21, 0);
        staffHeadGroup.add(earCup);

        const micBoom = new THREE.Mesh(new THREE.CylinderGeometry(0.006, 0.006, 0.16, 8), vestMat);
        micBoom.rotation.x = Math.PI / 2.3;
        micBoom.rotation.z = -0.5;
        micBoom.position.set(-0.13, 0.17, 0.1);
        staffHeadGroup.add(micBoom);

        staffTorsoGroup.add(staffHeadGroup);

        // Left Arm (Resting toward counter)
        const leftArmGroup = new THREE.Group();
        leftArmGroup.position.set(-0.29, 0.54, 0);
        const leftUpper = new THREE.Mesh(new THREE.CylinderGeometry(0.068, 0.06, 0.34, 12), uniformMat);
        leftUpper.position.y = -0.15;
        leftArmGroup.add(leftUpper);
        const leftFore = new THREE.Mesh(new THREE.CylinderGeometry(0.055, 0.048, 0.28, 12), skinMat);
        leftFore.position.set(0.02, -0.35, 0.12);
        leftFore.rotation.x = -0.85;
        leftArmGroup.add(leftFore);
        const leftHand = new THREE.Mesh(new THREE.SphereGeometry(0.052, 12, 12), skinMat);
        leftHand.position.set(0.03, -0.44, 0.23);
        leftArmGroup.add(leftHand);
        staffTorsoGroup.add(leftArmGroup);

        // Right Arm (Animated Friendly Wave!)
        const rightArmGroup = new THREE.Group();
        rightArmGroup.position.set(0.29, 0.54, 0);
        const rightUpper = new THREE.Mesh(new THREE.CylinderGeometry(0.068, 0.06, 0.3, 12), uniformMat);
        rightUpper.position.set(0.08, 0.06, 0.04);
        rightUpper.rotation.z = -1.1;
        rightArmGroup.add(rightUpper);

        const rightForeGroup = new THREE.Group();
        rightForeGroup.position.set(0.2, 0.14, 0.06);
        const rightFore = new THREE.Mesh(new THREE.CylinderGeometry(0.052, 0.046, 0.28, 12), skinMat);
        rightFore.position.y = 0.12;
        rightForeGroup.add(rightFore);
        const rightHand = new THREE.Mesh(new THREE.SphereGeometry(0.055, 12, 12), skinMat);
        rightHand.position.y = 0.27;
        rightForeGroup.add(rightHand);
        rightArmGroup.add(rightForeGroup);
        staffTorsoGroup.add(rightArmGroup);

        cashierStaff.add(staffTorsoGroup);
        cashierGroup.add(cashierStaff);

        scene.add(cashierGroup);

        /**
         * Build a Volumetric 3D Extruded Motorcycle directly from its Product Photo!
         * Automatically removes studio background if present and stacks 24 3D depth slices
         * so the 3D model on the podium matches the product image 100%!
         */
        const interactableObjects = [];
        const podiumGroups = [];

        function createShadowTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 256;
            const ctx = c.getContext('2d');

            // Wide soft chassis underbody shadow
            const bodyGrad = ctx.createRadialGradient(256, 128, 18, 256, 128, 225);
            bodyGrad.addColorStop(0, 'rgba(0,0,0,0.72)');
            bodyGrad.addColorStop(0.55, 'rgba(0,0,0,0.42)');
            bodyGrad.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = bodyGrad;
            ctx.fillRect(0, 0, 512, 256);

            // Deep dark contact shadows right under rear & front tire treads
            [142, 372].forEach(tx => {
                const tireGrad = ctx.createRadialGradient(tx, 134, 4, tx, 134, 68);
                tireGrad.addColorStop(0, 'rgba(0,0,0,0.95)');
                tireGrad.addColorStop(0.5, 'rgba(0,0,0,0.65)');
                tireGrad.addColorStop(1, 'rgba(0,0,0,0)');
                ctx.fillStyle = tireGrad;
                ctx.fillRect(tx - 70, 64, 140, 140);
            });

            return new THREE.CanvasTexture(c);
        }

        const contactShadowTex = createShadowTexture();

        // ==========================================
        // REAL 3D GLTF MOTORCYCLE ENGINE & SPEC STANDS
        // ==========================================
        let masterMotorcycleGltf = null;
        let isGltfLoaded = false;

        const motorStyles = [
            // 0: NEW Vario 125 - Candy Racing Red & Gloss Carbon, Gold Rims
            { body: 0xd90429, second: 0x18181b, rim: 0xd4af37, name: 'Honda Racing Red & Gold' },
            // 1: BeAT Sporty CBS - Gloss White & Racing Red, Dark Rims
            { body: 0xffffff, second: 0xd90429, rim: 0x222222, name: 'Pearl White Sport' },
            // 2: Vario 150 Exclusive - Matte Deep Navy Blue & Gunmetal, Bronze Gold Rims
            { body: 0x0f2b5c, second: 0x1f2937, rim: 0xb45309, name: 'Matte Royal Blue & Bronze' },
            // 3: Aerox 155 Connected - Cyber Yellow & Midnight Onyx, Black Rims
            { body: 0xfacc15, second: 0x09090b, rim: 0x18181b, name: 'Cyber Sport Yellow' },
            // 4: Aerox 155 Cyber City - Neon Cyan & Electric Purple Racing Trim
            { body: 0x06b6d4, second: 0x4f46e5, rim: 0x06b6d4, name: 'Cyber City Cyan' },
            // 5: NMAX 155 / Unit Unggulan - Stealth Onyx & Titanium Gold
            { body: 0x1c1917, second: 0x44403c, rim: 0xd4af37, name: 'Stealth Onyx & Titanium Gold' }
        ];

        function createSpecStand(motor) {
            const stand = new THREE.Group();

            // Round weighted base
            const base = new THREE.Mesh(
                new THREE.CylinderGeometry(0.18, 0.20, 0.03, 20),
                new THREE.MeshStandardMaterial({ color: 0x18181b, metalness: 0.8, roughness: 0.2 })
            );
            base.position.y = 0.015;
            stand.add(base);

            // Chrome stem rod
            const stem = new THREE.Mesh(
                new THREE.CylinderGeometry(0.018, 0.018, 0.95, 12),
                new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.95, roughness: 0.08 })
            );
            stem.position.y = 0.50;
            stand.add(stem);

            // Angled plaque holder
            const holder = new THREE.Group();
            holder.position.set(0, 0.98, 0);
            holder.rotation.x = -0.58; // Tilted toward reader

            // Glass backing
            const backPlt = new THREE.Mesh(
                new THREE.BoxGeometry(0.64, 0.44, 0.02),
                new THREE.MeshStandardMaterial({ color: 0x09090b, metalness: 0.85, roughness: 0.2 })
            );
            holder.add(backPlt);

            // Info Canvas Sheet
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 350;
            const ctx = c.getContext('2d');
            const sheetTex = new THREE.CanvasTexture(c);
            sheetTex.anisotropy = 4;

            function renderPlaqueCanvas(m) {
                ctx.fillStyle = '#0b1120';
                ctx.fillRect(0, 0, 512, 350);

                // Top brand bar
                const barColor = m.color ? ('#' + m.color.toString(16).padStart(6, '0')) : '#e50914';
                ctx.fillStyle = barColor;
                ctx.fillRect(0, 0, 512, 10);

                // Badge
                ctx.fillStyle = '#1e293b';
                ctx.beginPath();
                ctx.arc(36, 42, 14, 0, Math.PI * 2);
                ctx.fill();
                ctx.fillStyle = barColor;
                ctx.beginPath();
                ctx.arc(36, 42, 8, 0, Math.PI * 2);
                ctx.fill();

                ctx.fillStyle = '#38bdf8';
                ctx.font = 'bold 15px sans-serif';
                ctx.fillText('SIMORA REALTIME', 58, 48);

                // Model Name
                ctx.fillStyle = '#ffffff';
                ctx.font = 'bold 26px sans-serif';
                const safeName = m.name.length > 22 ? m.name.substring(0, 20) + '...' : m.name;
                ctx.fillText(safeName, 24, 100);

                // Specs pill
                ctx.fillStyle = '#94a3b8';
                ctx.font = '19px sans-serif';
                ctx.fillText(`${m.merk} • ${m.tipe} • Tahun ${m.tahun}`, 24, 138);
                ctx.fillText(`KM: ${m.km.toLocaleString('id-ID')} km • ${m.cc} CC`, 24, 172);

                // Price
                ctx.fillStyle = '#4ade80';
                ctx.font = 'bold 34px sans-serif';
                ctx.fillText(formatRp(m.harga), 24, 235);

                // Verified / Status Box
                const isSold = (m.status || '').toLowerCase() === 'terjual';
                ctx.fillStyle = isSold ? '#7f1d1d' : '#1e293b';
                ctx.fillRect(24, 268, 464, 54);
                ctx.fillStyle = isSold ? '#f87171' : '#22c55e';
                ctx.font = 'bold 17px sans-serif';
                ctx.fillText(isSold ? '✕ UNIT TELAH TERJUAL' : '✓ LULUS INSPEKSI 100% • SURAT LENGKAP', 44, 302);

                sheetTex.needsUpdate = true;
            }

            renderPlaqueCanvas(motor);

            const infoFace = new THREE.Mesh(
                new THREE.PlaneGeometry(0.62, 0.42),
                new THREE.MeshBasicMaterial({ map: sheetTex })
            );
            infoFace.position.z = 0.012;
            holder.add(infoFace);

            stand.add(holder);
            stand.userData = {
                updateTexture: renderPlaqueCanvas
            };
            return stand;
        }

        function createLoadingPlaceholder(motor) {
            const ph = new THREE.Group();
            // Luminous turntable inner ring
            const pRing = new THREE.Mesh(
                new THREE.TorusGeometry(0.85, 0.02, 8, 32),
                new THREE.MeshBasicMaterial({ color: motor.color || 0xe50914 })
            );
            pRing.rotation.x = Math.PI / 2;
            pRing.position.y = 0.01;
            ph.add(pRing);

            // Sleek showroom holographic pillar
            const halo = new THREE.Mesh(
                new THREE.CylinderGeometry(0.6, 0.7, 0.8, 24, 1, true),
                new THREE.MeshBasicMaterial({
                    color: motor.color || 0x38bdf8,
                    transparent: true,
                    opacity: 0.18,
                    side: THREE.DoubleSide
                })
            );
            halo.position.y = 0.42;
            ph.add(halo);

            return ph;
        }

        function applyMasterModelToAllPodiums() {
            if (!masterMotorcycleGltf) return;

            // Calculate bounding box of the master model
            const masterBox = new THREE.Box3().setFromObject(masterMotorcycleGltf);
            const size = new THREE.Vector3();
            masterBox.getSize(size);
            const center = new THREE.Vector3();
            masterBox.getCenter(center);

            // Longest dimension in motorcycle_clean.glb is size.x (~0.206)
            const targetLength = 2.24;
            const maxDim = Math.max(size.x, size.z);
            const scaleFactor = targetLength / maxDim;

            podiumGroups.forEach((pGroup, idx) => {
                const motor = pGroup.userData.motor;
                const turntable = pGroup.userData.turntableGroup;
                if (!turntable) return;

                // Clear placeholder
                while (turntable.children.length > 0) {
                    turntable.remove(turntable.children[0]);
                }

                const bikeClone = masterMotorcycleGltf.clone(true);
                const style = motorStyles[idx % motorStyles.length];
                const bodyColor = motor.color || style.body;
                const secondColor = style.second;
                const rimColor = style.rim;

                bikeClone.traverse((child) => {
                    if (child.isMesh && child.material) {
                        const origMat = child.material;
                        const mats = Array.isArray(origMat) ? origMat : [origMat];
                        const newMats = mats.map(m => {
                            const cloned = m.clone();
                            const matName = (m.name || '').toLowerCase();
                            const meshName = (child.name || '').toLowerCase();

                            // 1. Car Paint / Primary Bodywork
                            if (matName.includes('carpaint') || meshName.includes('carpaint') || meshName.includes('body001') || meshName.includes('body_03')) {
                                if (matName.includes('second') || meshName.includes('second')) {
                                    cloned.color = new THREE.Color(secondColor);
                                    cloned.roughness = 0.28;
                                    cloned.metalness = 0.65;
                                } else {
                                    cloned.color = new THREE.Color(bodyColor);
                                    cloned.roughness = 0.16;
                                    cloned.metalness = 0.88;
                                }
                            }
                            // 2. Mirror Chrome (Exhaust pipe, front stanchions, mirrors)
                            else if (matName.includes('chrome') || matName.includes('mirror') || meshName.includes('chrome')) {
                                cloned.color = new THREE.Color(0xf8fafc);
                                cloned.roughness = 0.05;
                                cloned.metalness = 0.98;
                            }
                            // 3. Brembo Gold Calipers & Upside Down Front Forks
                            else if (matName.includes('gold') || meshName.includes('calipper') || meshName.includes('gold')) {
                                cloned.color = new THREE.Color(0xd4af37);
                                cloned.roughness = 0.22;
                                cloned.metalness = 0.92;
                            }
                            // 4. Drilled Steel Brake Discs & Engine Matte Metal
                            else if (matName.includes('brakedisk') || matName.includes('mattemetal') || meshName.includes('engine') || meshName.includes('disk')) {
                                cloned.color = new THREE.Color(0x383a42);
                                cloned.roughness = 0.38;
                                cloned.metalness = 0.82;
                            }
                            // 5. Wheels & Rims
                            else if (matName.includes('rim') || matName.includes('bronze') || meshName.includes('rim')) {
                                cloned.color = new THREE.Color(rimColor);
                                cloned.roughness = 0.25;
                                cloned.metalness = 0.82;
                            }
                            // 6. Rubber Tires with Treads
                            else if (matName.includes('tire') || matName.includes('black') || meshName.includes('tire')) {
                                cloned.color = new THREE.Color(0x18181b);
                                cloned.roughness = 0.88;
                                cloned.metalness = 0.04;
                            }
                            // 7. Glass Headlights & Indicators
                            else if (matName.includes('glass') || meshName.includes('glass')) {
                                cloned.transparent = true;
                                cloned.opacity = 0.82;
                                cloned.roughness = 0.08;
                                cloned.metalness = 0.12;
                            }

                            return cloned;
                        });

                        child.material = Array.isArray(origMat) ? newMats : newMats[0];
                        child.castShadow = true;
                        child.receiveShadow = true;
                    }
                });

                bikeClone.scale.set(scaleFactor, scaleFactor, scaleFactor);

                // Center precisely horizontally and ground tires flush on topPad (y = 0.00)!
                bikeClone.position.x = -center.x * scaleFactor;
                bikeClone.position.y = -masterBox.min.y * scaleFactor;
                bikeClone.position.z = -center.z * scaleFactor;

                // Ground Contact Shadow directly under tires on podium surface
                const shadowMesh = new THREE.Mesh(
                    new THREE.PlaneGeometry(2.35, 1.05),
                    new THREE.MeshBasicMaterial({
                        map: contactShadowTex,
                        transparent: true,
                        opacity: 0.92,
                        depthWrite: false
                    })
                );
                shadowMesh.rotation.x = -Math.PI / 2;
                shadowMesh.position.y = 0.005;
                turntable.add(shadowMesh);

                turntable.add(bikeClone);
            });

            isGltfLoaded = true;
        }

        function initGltfMotorcycles() {
            if (!window.THREE || !THREE.GLTFLoader) {
                console.warn('GLTFLoader not ready, retrying in 200ms...');
                setTimeout(initGltfMotorcycles, 200);
                return;
            }

            const loader = new THREE.GLTFLoader();
            if (THREE.DRACOLoader) {
                const dracoLoader = new THREE.DRACOLoader();
                dracoLoader.setDecoderPath('/frontend/js/draco/');
                loader.setDRACOLoader(dracoLoader);
            }

            const primaryUrl = '/frontend/models/motorcycle_nik.glb';
            const fallbackUrl = '/frontend/models/motorcycle_clean_opt.glb';

            function loadModel(url, isFallback) {
                loader.load(
                    url,
                    function (gltf) {
                        masterMotorcycleGltf = gltf.scene;
                        applyMasterModelToAllPodiums();
                    },
                    undefined,
                    function (err) {
                        console.warn('Could not load 3D model from ' + url, err);
                        if (!isFallback) {
                            console.log('Loading fallback 3D model: ' + fallbackUrl);
                            loadModel(fallbackUrl, true);
                        }
                    }
                );
            }

            loadModel(primaryUrl, false);
        }

        function create3DPodiumWithPhotoBike(motor) {
            const group = new THREE.Group();

            // 1. Workshop Hydraulic Inspection Turntable Base
            const baseMesh = new THREE.Mesh(
                new THREE.CylinderGeometry(1.75, 1.88, 0.16, 36),
                new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.25, metalness: 0.75 })
            );
            baseMesh.position.y = 0.08;
            baseMesh.receiveShadow = true;
            baseMesh.castShadow = true;
            group.add(baseMesh);

            // Inner Low-Profile Service Turntable Plate
            const topPad = new THREE.Mesh(
                new THREE.CylinderGeometry(1.62, 1.62, 0.03, 36),
                new THREE.MeshStandardMaterial({ color: 0x475569, roughness: 0.22, metalness: 0.65 })
            );
            topPad.position.y = 0.17;
            group.add(topPad);

            // Service Bay Red Chamfer Ring
            const ringMesh = new THREE.Mesh(
                new THREE.TorusGeometry(1.76, 0.035, 12, 48),
                new THREE.MeshBasicMaterial({ color: 0x991b1b })
            );
            ringMesh.rotation.x = Math.PI / 2;
            ringMesh.position.y = 0.16;
            group.add(ringMesh);

            // 2. Rotating Turntable Group (Contains the REAL 3D Motorcycle)
            const turntableGroup = new THREE.Group();
            turntableGroup.position.y = 0.245;
            turntableGroup.rotation.y = 0.45;
            group.add(turntableGroup);

            // Placeholder while GLTF loads
            const placeholder = createLoadingPlaceholder(motor);
            turntableGroup.add(placeholder);

            // 3. Showroom Acrylic Spec Plaque beside each podium
            const specStand = createSpecStand(motor);
            specStand.position.set(1.42, 0, 0.68);
            specStand.rotation.y = -Math.PI / 3.4;
            group.add(specStand);

            group.position.set(motor.pos.x, 0, motor.pos.z);
            group.rotation.y = motor.pos.rotY;

            // Click Hit Cylinder
            const hitBox = new THREE.Mesh(
                new THREE.CylinderGeometry(1.85, 1.85, 2.4, 16),
                new THREE.MeshBasicMaterial({ visible: false })
            );
            hitBox.position.y = 1.2;
            hitBox.userData = { motorIndex: motor.index };
            group.add(hitBox);
            interactableObjects.push(hitBox);

            group.userData = {
                motor: motor,
                turntableGroup: turntableGroup,
                bikeGroup: turntableGroup,
                ringMesh: ringMesh,
                specStand: specStand
            };

            scene.add(group);
            podiumGroups.push(group);
        }

        motors.forEach(create3DPodiumWithPhotoBike);
        initGltfMotorcycles();

        // Cashier Hitbox (Facing street at x = -8.8, z = -4.2)
        const cashierHitBox = new THREE.Mesh(
            new THREE.BoxGeometry(2.4, 2.4, 4.8),
            new THREE.MeshBasicMaterial({ visible: false })
        );
        cashierHitBox.position.set(-8.8, 1.2, -4.2);
        cashierHitBox.userData = { isCashier: true };
        scene.add(cashierHitBox);
        interactableObjects.push(cashierHitBox);

        // Compact 2D Projected Markers
        const markersContainer = document.getElementById('vsMarkersContainer');
        const markerElements = [];

        function rebuildMarkers() {
            if (!markersContainer) return;
            markersContainer.innerHTML = '';
            markerElements.length = 0;
            motors.forEach((m, idx) => {
                const el = document.createElement('button');
                el.type = 'button';
                el.className = 'vs-3d-marker';
                if ((m.status || '').toLowerCase() === 'terjual') {
                    el.classList.add('is-sold');
                }
                el.dataset.index = idx;
                el.innerHTML = `
                    <span class="vs-marker-top">
                        <span class="vs-marker-merk">${m.merk}</span>
                        <span class="vs-marker-price">${formatRp(m.harga)}</span>
                    </span>
                    <span class="vs-marker-title">${m.name}</span>
                `;
                el.addEventListener('click', function (e) {
                    e.stopPropagation();
                    inspectMotor(idx);
                });
                markersContainer.appendChild(el);
                markerElements.push({ el: el, motor: m });
            });
        }
        rebuildMarkers();

        // Realtime Visual Feedback Flash
        function flashRealtimeBadge() {
            const badge = document.getElementById('vsRealtimeLiveBadge');
            if (badge) {
                badge.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                badge.style.transform = 'scale(1.15)';
                badge.style.backgroundColor = 'rgba(34, 197, 94, 0.35)';
                badge.style.borderColor = '#4ade80';
                setTimeout(() => {
                    badge.style.transform = '';
                    badge.style.backgroundColor = '';
                    badge.style.borderColor = '';
                }, 900);
            }
        }

        // Realtime Polling Engine (Fetches live motor updates from DB)
        let isRealtimeSyncing = false;
        async function fetchRealtimeShowroomMotors() {
            if (isRealtimeSyncing) return;
            isRealtimeSyncing = true;
            try {
                const res = await fetch('/api/showroom-motors?_=' + Date.now());
                if (!res.ok) return;
                const json = await res.json();
                if (json && json.status === 'success' && Array.isArray(json.motors)) {
                    applyRealtimeMotorsUpdate(json.motors);
                }
            } catch (err) {
                // Silently keep current data if network offline
            } finally {
                isRealtimeSyncing = false;
            }
        }

        function applyRealtimeMotorsUpdate(newMotors) {
            if (!Array.isArray(newMotors) || newMotors.length === 0) return;
            let hasChanged = false;

            newMotors.slice(0, motors.length).forEach((dbItem, idx) => {
                const m = motors[idx];
                if (!m) return;

                const newPrice = parseFloat(dbItem.harga) || 0;
                const newStatus = dbItem.status || 'Tersedia';
                const newName = dbItem.nama_motor || m.name;

                if (
                    m.name !== newName ||
                    m.harga !== newPrice ||
                    m.status !== newStatus ||
                    m.id !== dbItem.id_produk
                ) {
                    hasChanged = true;
                    m.id = dbItem.id_produk;
                    m.name = newName;
                    m.merk = dbItem.merk || m.merk;
                    m.tipe = dbItem.tipe || m.tipe;
                    m.tahun = parseInt(dbItem.tahun) || m.tahun;
                    m.cc = parseInt(dbItem.kapasitas_mesin) || m.cc;
                    m.km = parseInt(dbItem.km) || m.km;
                    m.kondisi = dbItem.kondisi || m.kondisi;
                    m.harga = newPrice;
                    m.status = newStatus;
                    m.detailUrl = dbItem.detail_url || m.detailUrl;
                    m.cartUrl = dbItem.cart_url || m.cartUrl;

                    const podGroup = podiumGroups[idx];
                    if (podGroup && podGroup.userData && podGroup.userData.specStand && podGroup.userData.specStand.userData && typeof podGroup.userData.specStand.userData.updateTexture === 'function') {
                        podGroup.userData.specStand.userData.updateTexture(m);
                    }
                }
            });

            if (hasChanged) {
                rebuildMarkers();
                const activeMotor = (inspectedMotorIndex !== null && motors[inspectedMotorIndex]) ? motors[inspectedMotorIndex] : motors[0];
                updateWallBillboard(activeMotor);
                flashRealtimeBadge();
            }
        }

        // Start Periodic Polling (Every 8 seconds) and on Window Focus
        setInterval(fetchRealtimeShowroomMotors, 8000);
        window.addEventListener('focus', fetchRealtimeShowroomMotors);

        // Camera & Walkthrough State
        let inIntro = true;
        let introProgress = 0;
        let inspectedMotorIndex = null;
        let autoRotateInspect = true;

        const camPos = new THREE.Vector3(27.2, 3.2, -3.5);
        const targetCamPos = new THREE.Vector3(24.2, 2.55, -4.2);
        let camYaw = Math.PI / 2;
        let camPitch = 0.02;
        let targetYaw = Math.PI / 2;
        let targetPitch = 0.02;
        const lookTarget = new THREE.Vector3(-8.8, 3.1, -4.2);
        const currentLook = new THREE.Vector3(-8.8, 3.1, -4.2);
        let useExplicitLookTarget = false;

        const zonePresets = {
            overview: {
                pos: new THREE.Vector3(24.2, 2.55, -4.2),
                look: new THREE.Vector3(-8.8, 3.1, -4.2),
                label: 'Pinggir Jalan • Depan Showroom',
                menuKey: 'beranda',
                prompt: 'Kamu di Pinggir Jalan depan SIMORA menghadap Kasir. Ikuti karpet merah untuk masuk ke showroom.'
            },
            motor: {
                pos: new THREE.Vector3(0, 3.4, 7.8),
                look: new THREE.Vector3(0, 1.6, -3.2),
                label: 'Katalog Motor 3D',
                menuKey: 'motor',
                panelId: 'vsStationMotor',
                prompt: 'Kamu di Ruang Pamer Katalog 3D. Pilih unit motor di podium untuk inspeksi 360°.'
            },
            'cara-beli': {
                pos: new THREE.Vector3(1.8, 2.5, 2.2),
                look: new THREE.Vector3(-1.4, 3.85, 12.2),
                label: 'Panduan Cara Beli',
                menuKey: 'cara-beli',
                panelId: 'vsStationCaraBeli',
                prompt: 'Kamu di Papan Panduan Cara Beli 3D. Ikuti 5 langkah mudah pembelian motor di SIMORA.'
            },
            'tentang-kami': {
                pos: new THREE.Vector3(-4.4, 2.75, -4.2),
                look: new THREE.Vector3(-13.85, 3.8, -4.2),
                label: 'Tentang SIMORA',
                menuKey: 'tentang-kami',
                panelId: 'vsStationTentangKami',
                prompt: 'Kamu di Area Profil Showroom di Belakang Meja Kasir. Pelajari keunggulan dan jaminan mutu SIMORA.'
            },
            kontak: {
                pos: new THREE.Vector3(3.2, 2.35, 0.4),
                look: new THREE.Vector3(24.0, 2.2, -1.5),
                label: 'Kontak & Lokasi Showroom',
                menuKey: 'kontak',
                panelId: 'vsStationKontak',
                prompt: 'Kamu di Area Terbuka Pinggir Jalan Raya (Jl. Klp. 3 No.22, Lenteng Agung, Jagakarsa, Jakarta Selatan). Hubungi WhatsApp atau lihat lokasi showroom.'
            },
            cashier: {
                pos: new THREE.Vector3(-4.4, 2.15, -4.2),
                look: new THREE.Vector3(-9.2, 1.65, -4.2),
                label: 'Meja Kasir & Admin',
                menuKey: 'cashier',
                prompt: 'Kamu di Meja Kasir & Admin SIMORA (Menghadap Jalan Raya). Staf kami siap melayani transaksi.'
            }
        };

        const skipIntroBtn = document.getElementById('vsSkipIntroBtn');
        const aislePromptEl = document.getElementById('vsAislePromptText');
        const currentZoneEl = document.getElementById('vsCurrentZoneName');
        const welcomeCard = document.getElementById('vsWelcomeCard');
        const inspectDrawer = document.getElementById('vsInspectDrawer');
        const allStationPanels = document.querySelectorAll('.vs-station-panel');

        function setAislePrompt(text) {
            if (aislePromptEl && aislePromptEl.textContent !== text) {
                aislePromptEl.textContent = text;
            }
        }

        function setZoneLabel(label) {
            if (currentZoneEl) {
                currentZoneEl.innerHTML = `<i class="fa fa-compass"></i> ${label}`;
            }
        }

        function finishIntro() {
            if (!inIntro) return;
            inIntro = false;
            if (skipIntroBtn) skipIntroBtn.classList.add('vs-hidden');
        }

        function closeAllStationPanels() {
            allStationPanels.forEach(p => p.classList.remove('open'));
            if (heroSection && inspectedMotorIndex === null) {
                heroSection.classList.remove('is-inspecting');
            }
        }

        function syncMainNavbarActive(menuKey) {
            document.querySelectorAll('#mainMenu li').forEach(li => {
                const a = li.querySelector('a[data-vs-menu]');
                if (a) {
                    li.classList.toggle('active', a.dataset.vsMenu === menuKey);
                }
            });
        }

        // Render Dynamic 3D Motor Catalog inside #vsStationMotor
        const catalogListEl = document.getElementById('vsCatalogList');
        function renderCatalogList(filterVal = 'all') {
            if (!catalogListEl) return;
            const filtered = motors.filter(m => {
                if (filterVal === 'all') return true;
                return m.merk.toLowerCase() === filterVal.toLowerCase() ||
                       m.tipe.toLowerCase() === filterVal.toLowerCase();
            });

            if (filtered.length === 0) {
                catalogListEl.innerHTML = '<div class="vs-cat-empty">Tidak ada unit pada filter ini.</div>';
                return;
            }

            catalogListEl.innerHTML = filtered.map(m => `
                <button type="button" class="vs-cat-item" data-motor-idx="${m.index}">
                    <img src="${m.foto}" alt="${m.name}" onerror="this.src='/frontend/cutouts/motor_vario.png'">
                    <div class="vs-cat-item-info">
                        <span class="vs-cat-merk">${m.merk} • ${m.tahun}</span>
                        <strong>${m.name}</strong>
                        <span class="vs-cat-price">${formatRp(m.harga)}</span>
                    </div>
                    <i class="fa fa-chevron-right vs-cat-arrow"></i>
                </button>
            `).join('');

            catalogListEl.querySelectorAll('.vs-cat-item').forEach(btn => {
                btn.addEventListener('click', function () {
                    const mIdx = parseInt(this.dataset.motorIdx, 10);
                    closeAllStationPanels();
                    inspectMotor(mIdx);
                });
            });
        }

        renderCatalogList('all');

        document.querySelectorAll('.vs-cat-chip').forEach(chip => {
            chip.addEventListener('click', function () {
                document.querySelectorAll('.vs-cat-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                renderCatalogList(this.dataset.catFilter);
            });
        });

        document.querySelectorAll('[data-close-station]').forEach(btn => {
            btn.addEventListener('click', function () {
                closeAllStationPanels();
                teleportToZone('overview');
            });
        });

        if (skipIntroBtn) {
            skipIntroBtn.addEventListener('click', function () {
                finishIntro();
                teleportToZone('overview');
            });
        }

        function teleportToZone(zoneKey) {
            const normalizedKey = (zoneKey === 'beranda') ? 'overview' : zoneKey;
            finishIntro();
            closeInspectDrawer(false);
            closeAllStationPanels();

            const preset = zonePresets[normalizedKey] || zonePresets.overview;
            targetCamPos.copy(preset.pos);
            lookTarget.copy(preset.look);
            useExplicitLookTarget = true;

            const dir = new THREE.Vector3().subVectors(preset.look, preset.pos).normalize();
            targetYaw = Math.atan2(-dir.x, -dir.z);
            targetPitch = Math.asin(Math.max(-0.45, Math.min(0.45, dir.y)));
            camYaw = targetYaw;
            camPitch = targetPitch;

            setZoneLabel(preset.label);
            setAislePrompt(preset.prompt);
            syncMainNavbarActive(preset.menuKey || 'beranda');

            document.querySelectorAll('.vs-zone-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.zone === normalizedKey);
            });

            if (preset.panelId) {
                if (welcomeCard) welcomeCard.classList.add('vs-minimized');
                if (heroSection) heroSection.classList.add('is-inspecting');
                const panel = document.getElementById(preset.panelId);
                if (panel) panel.classList.add('open');
            } else if (normalizedKey === 'overview') {
                if (welcomeCard) welcomeCard.classList.remove('vs-minimized');
            }

            if (normalizedKey === 'cashier') {
                if (welcomeCard) welcomeCard.classList.add('vs-minimized');
                openReceiptModal();
            }
        }

        window.vsNavigateMenu = function (menuKey) {
            teleportToZone(menuKey);
            if (heroSection) {
                heroSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
            try {
                const url = new URL(window.location.href);
                if (menuKey === 'beranda' || menuKey === 'overview') {
                    url.searchParams.delete('menu');
                } else {
                    url.searchParams.set('menu', menuKey);
                }
                window.history.replaceState({}, '', url.toString());
            } catch (e) {}
        };

        // Intercept all top website navbar links so every menu navigates inside the 3D Showroom!
        document.querySelectorAll('a[data-vs-menu]').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const menuKey = this.dataset.vsMenu;
                window.vsNavigateMenu(menuKey);
            });
        });

        // Auto-focus 3D station if URL has ?menu=...
        try {
            const initMenu = new URLSearchParams(window.location.search).get('menu');
            if (initMenu && (zonePresets[initMenu] || initMenu === 'beranda')) {
                setTimeout(() => teleportToZone(initMenu), 120);
            }
        } catch (e) {}

        document.querySelectorAll('.vs-zone-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                window.vsNavigateMenu(btn.dataset.zone);
            });
        });

        // Inspect Motor
        function inspectMotor(idx) {
            finishIntro();
            closeAllStationPanels();
            const m = motors[idx];
            if (!m) return;

            inspectedMotorIndex = idx;
            updateWallBillboard(m);

            if (welcomeCard) welcomeCard.classList.add('vs-minimized');
            if (heroSection) heroSection.classList.add('is-inspecting');

            const dirX = m.pos.x < -3 ? 2.6 : (m.pos.x > 3 ? -2.6 : 0.4);
            const dirZ = m.pos.z < -5 ? 2.8 : 2.3;

            targetCamPos.set(m.pos.x + dirX, 1.55, m.pos.z + dirZ);
            lookTarget.set(m.pos.x + (dirX * 0.15), 1.1, m.pos.z);
            useExplicitLookTarget = true;

            setZoneLabel(m.name);
            setAislePrompt(`Inspeksi 3D: ${m.name} (${m.merk} • ${m.tahun}). Model 3D sesuai foto asli unit.`);

            const imgEl = document.getElementById('vsInspectImg');
            if (imgEl) {
                imgEl.src = m.foto || studioCutouts[0];
                imgEl.onerror = function () {
                    this.src = studioCutouts[0];
                };
            }

            const merkEl = document.getElementById('vsInspectMerk');
            if (merkEl) merkEl.textContent = m.merk;

            const statusEl = document.getElementById('vsInspectStatus');
            if (statusEl) statusEl.textContent = m.status;

            const titleEl = document.getElementById('vsInspectTitle');
            if (titleEl) titleEl.textContent = m.name;

            const priceEl = document.getElementById('vsInspectPrice');
            if (priceEl) priceEl.textContent = formatRp(m.harga);

            const tahunEl = document.getElementById('vsInspectTahun');
            if (tahunEl) tahunEl.textContent = m.tahun;

            const tipeEl = document.getElementById('vsInspectTipe');
            if (tipeEl) tipeEl.textContent = m.tipe;

            const ccEl = document.getElementById('vsInspectCC');
            if (ccEl) ccEl.textContent = m.cc + ' CC';

            const kmEl = document.getElementById('vsInspectKM');
            if (kmEl) kmEl.textContent = m.km.toLocaleString('id-ID') + ' KM';

            const kondisiEl = document.getElementById('vsInspectKondisi');
            if (kondisiEl) kondisiEl.textContent = m.kondisi;

            const detailLink = document.getElementById('vsInspectDetailBtn');
            if (detailLink) detailLink.href = m.detailUrl;

            const realOrderForm = document.getElementById('vsInspectOrderForm');
            if (realOrderForm) {
                if (m.isReal && m.cartUrl) {
                    realOrderForm.action = m.cartUrl;
                    realOrderForm.style.display = 'block';
                } else {
                    realOrderForm.style.display = 'none';
                }
            }

            if (inspectDrawer) {
                inspectDrawer.classList.add('open');
            }
        }

        function closeInspectDrawer(resetCam = true) {
            inspectedMotorIndex = null;
            if (inspectDrawer) inspectDrawer.classList.remove('open');
            if (heroSection) heroSection.classList.remove('is-inspecting');
            if (resetCam) teleportToZone('overview');
        }

        ['vsCloseInspectBtn', 'vsBackToShowroomBtn'].forEach(id => {
            const btn = document.getElementById(id);
            if (btn) {
                btn.addEventListener('click', function () {
                    closeInspectDrawer(true);
                });
            }
        });

        const rotateToggleBtn = document.getElementById('vsToggleRotateBtn');
        if (rotateToggleBtn) {
            rotateToggleBtn.addEventListener('click', function () {
                autoRotateInspect = !autoRotateInspect;
                rotateToggleBtn.classList.toggle('active', autoRotateInspect);
            });
        }

        // Welcome Card Toggle & Close
        const toggleHeroTextBtn = document.getElementById('vsToggleHeroTextBtn');
        if (toggleHeroTextBtn && welcomeCard) {
            toggleHeroTextBtn.addEventListener('click', function () {
                welcomeCard.classList.toggle('vs-minimized');
            });
        }

        const closeWelcomeBtn = document.getElementById('vsCloseWelcomeBtn');
        if (closeWelcomeBtn && welcomeCard) {
            closeWelcomeBtn.addEventListener('click', function () {
                welcomeCard.classList.add('vs-minimized');
            });
        }

        // Showroom Cart / Struk Belanja
        function syncShowroomToServer() {
            try {
                const ids = showroomCart.map(item => item.id).filter(Boolean);
                const csrfMeta = document.querySelector('meta[name="csrf-token"]') || document.querySelector('input[name="_token"]');
                const csrfToken = csrfMeta ? (csrfMeta.content || csrfMeta.value) : '';

                const formData = new FormData();
                formData.append('ids', ids.join(','));
                formData.append('replace', '1');
                if (csrfToken) formData.append('_token', csrfToken);

                fetch('/cart/sync-showroom', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
                    },
                    body: formData
                })
                    .then(r => (r.ok ? r.json() : null))
                    .then(data => {
                        if (!data) return;
                        if (typeof data.count === 'number') {
                            document.querySelectorAll('[data-header-cart-count]').forEach(el => {
                                el.textContent = data.count;
                            });
                        }
                        if (typeof data.total === 'number') {
                            document.querySelectorAll('[data-header-cart-total]').forEach(el => {
                                el.textContent = formatRp(data.total);
                            });
                        }
                    })
                    .catch(() => {});
            } catch (err) {}
        }

        function saveAndRenderCart() {
            try {
                sessionStorage.setItem('mm_showroom_cart', JSON.stringify(showroomCart));
            } catch (e) {}

            const count = showroomCart.length;
            const total = showroomCart.reduce((sum, item) => sum + (Number(item.harga) || 0), 0);

            document.querySelectorAll('[data-header-cart-count]').forEach(el => {
                if (count > 0) el.textContent = count;
            });
            document.querySelectorAll('[data-header-cart-total]').forEach(el => {
                if (count > 0) el.textContent = formatRp(total);
            });

            const listEl = document.getElementById('vsReceiptList');
            const receiptTotalEl = document.getElementById('vsReceiptTotalValue');
            if (receiptTotalEl) receiptTotalEl.textContent = formatRp(total);

            // Update checkout form hidden ids
            const receiptCheckoutIds = document.getElementById('vsReceiptCheckoutIds');
            if (receiptCheckoutIds) {
                receiptCheckoutIds.value = showroomCart.map(item => item.id).filter(Boolean).join(',');
            }

            if (listEl) {
                if (count === 0) {
                    listEl.innerHTML = `
                        <div class="vs-receipt-empty">
                            <i class="fa fa-motorcycle"></i>
                            <p>Belum ada unit motor di struk pilihanmu.</p>
                            <span>Klik motor di podium 3D lalu tekan <strong>"+ Masukkan ke Struk Pilihan"</strong>.</span>
                        </div>
                    `;
                } else {
                    listEl.innerHTML = showroomCart.map((item, idx) => `
                        <div class="vs-receipt-item">
                            <div class="vs-receipt-item-info">
                                <span class="vs-receipt-item-merk">${item.merk} • ${item.tipe} (${item.tahun})</span>
                                <strong>${item.name}</strong>
                                <small>Kondisi: ${item.kondisi} • ${item.cc} CC</small>
                            </div>
                            <div class="vs-receipt-item-right">
                                <span class="vs-receipt-item-price">${formatRp(item.harga)}</span>
                                <button type="button" class="vs-receipt-remove" data-rm="${idx}" title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    `).join('');

                    listEl.querySelectorAll('.vs-receipt-remove').forEach(btn => {
                        btn.addEventListener('click', function () {
                            const rmIdx = parseInt(this.dataset.rm, 10);
                            showroomCart.splice(rmIdx, 1);
                            saveAndRenderCart();
                            syncShowroomToServer();
                        });
                    });
                }
            }
        }

        saveAndRenderCart();

        // Submit listener untuk form Checkout Struk Showroom
        const receiptCheckoutForm = document.getElementById('vsReceiptCheckoutForm');
        if (receiptCheckoutForm) {
            receiptCheckoutForm.addEventListener('submit', function (e) {
                const ids = showroomCart.map(item => item.id).filter(Boolean);
                if (ids.length === 0) {
                    e.preventDefault();
                    alert('Belum ada unit motor di struk pilihanmu. Silakan pilih motor di showroom terlebih dahulu.');
                    return false;
                }
                const receiptCheckoutIds = document.getElementById('vsReceiptCheckoutIds');
                if (receiptCheckoutIds) {
                    receiptCheckoutIds.value = ids.join(',');
                }
            });
        }

        const addToBasketBtn = document.getElementById('vsAddToBasketBtn');
        if (addToBasketBtn) {
            addToBasketBtn.addEventListener('click', function () {
                if (inspectedMotorIndex === null) return;
                const m = motors[inspectedMotorIndex];
                if (!m) return;

                const exists = showroomCart.some(item => item.id === m.id && item.name === m.name);
                if (!exists) {
                    showroomCart.push({
                        id: m.id,
                        name: m.name,
                        merk: m.merk,
                        tipe: m.tipe,
                        tahun: m.tahun,
                        cc: m.cc,
                        kondisi: m.kondisi,
                        harga: m.harga,
                        detailUrl: m.detailUrl
                    });
                    saveAndRenderCart();
                    syncShowroomToServer();
                }

                const origHTML = addToBasketBtn.innerHTML;
                addToBasketBtn.innerHTML = '<i class="fa fa-check"></i> Masuk ke Struk Pilihan!';
                addToBasketBtn.classList.add('added');
                setTimeout(() => {
                    addToBasketBtn.innerHTML = origHTML;
                    addToBasketBtn.classList.remove('added');
                }, 1300);
            });
        }

        const receiptModal = document.getElementById('vsReceiptModal');
        function openReceiptModal() {
            saveAndRenderCart();
            if (receiptModal) receiptModal.classList.add('open');
        }

        function closeReceiptModal() {
            if (receiptModal) receiptModal.classList.remove('open');
        }

        function focusCashierAndOpenReceipt() {
            teleportToZone('cashier');
            openReceiptModal();
        }

        ['vsOpenReceiptBtn', 'vsFloatingBasketBtn'].forEach(btnId => {
            const btn = document.getElementById(btnId);
            if (btn) btn.addEventListener('click', focusCashierAndOpenReceipt);
        });

        const closeReceiptBtn = document.getElementById('vsCloseReceiptBtn');
        if (closeReceiptBtn) closeReceiptBtn.addEventListener('click', closeReceiptModal);

        // Fullscreen Button
        const fullscreenBtn = document.getElementById('vsFullscreenBtn');
        if (fullscreenBtn && heroSection) {
            fullscreenBtn.addEventListener('click', function () {
                if (!document.fullscreenElement) {
                    if (heroSection.requestFullscreen) heroSection.requestFullscreen();
                } else {
                    if (document.exitFullscreen) document.exitFullscreen();
                }
            });
        }

        // Keyboard Controls
        const keys = { w: false, a: false, s: false, d: false };
        window.addEventListener('keydown', function (e) {
            const tag = (e.target && e.target.tagName) ? e.target.tagName.toLowerCase() : '';
            if (tag === 'input' || tag === 'textarea' || tag === 'select') return;

            const k = e.key.toLowerCase();
            if (k === 'w' || e.key === 'ArrowUp') keys.w = true;
            if (k === 's' || e.key === 'ArrowDown') keys.s = true;
            if (k === 'a' || e.key === 'ArrowLeft') keys.a = true;
            if (k === 'd' || e.key === 'ArrowRight') keys.d = true;

            if (keys.w || keys.a || keys.s || keys.d) {
                if (e.key.startsWith('Arrow')) e.preventDefault();
                finishIntro();
                useExplicitLookTarget = false;
                if (welcomeCard) welcomeCard.classList.add('vs-minimized');
                if (inspectedMotorIndex !== null) closeInspectDrawer(false);
            }
        });

        window.addEventListener('keyup', function (e) {
            const k = e.key.toLowerCase();
            if (k === 'w' || e.key === 'ArrowUp') keys.w = false;
            if (k === 's' || e.key === 'ArrowDown') keys.s = false;
            if (k === 'a' || e.key === 'ArrowLeft') keys.a = false;
            if (k === 'd' || e.key === 'ArrowRight') keys.d = false;
        });

        // On-Screen Navigation Capsule
        document.querySelectorAll('.vs-dpad-btn').forEach(btn => {
            const dir = btn.dataset.dir;
            const startMove = (e) => {
                e.preventDefault();
                finishIntro();
                useExplicitLookTarget = false;
                if (welcomeCard) welcomeCard.classList.add('vs-minimized');
                if (inspectedMotorIndex !== null) closeInspectDrawer(false);
                if (dir === 'up') keys.w = true;
                if (dir === 'down') keys.s = true;
                if (dir === 'left') keys.a = true;
                if (dir === 'right') keys.d = true;
                if (dir === 'reset') teleportToZone('overview');
            };
            const endMove = () => {
                keys.w = keys.s = keys.a = keys.d = false;
            };
            btn.addEventListener('mousedown', startMove);
            btn.addEventListener('touchstart', startMove, { passive: false });
            window.addEventListener('mouseup', endMove);
            window.addEventListener('touchend', endMove);
        });

        // Mouse & Touch Look + Raycast Click
        let isDragging = false;
        let dragDistance = 0;
        let prevX = 0;
        let prevY = 0;
        const raycaster = new THREE.Raycaster();
        const mouse = new THREE.Vector2();

        renderer.domElement.addEventListener('mousedown', function (e) {
            isDragging = true;
            dragDistance = 0;
            prevX = e.clientX;
            prevY = e.clientY;
        });

        window.addEventListener('mousemove', function (e) {
            if (!isDragging) return;
            const dx = e.clientX - prevX;
            const dy = e.clientY - prevY;
            dragDistance += Math.abs(dx) + Math.abs(dy);
            prevX = e.clientX;
            prevY = e.clientY;

            if (dragDistance > 5) {
                finishIntro();
                useExplicitLookTarget = false;
                targetYaw -= dx * 0.0045;
                targetPitch = Math.max(-0.38, Math.min(0.32, targetPitch - dy * 0.0035));
            }
        });

        window.addEventListener('mouseup', function () {
            isDragging = false;
        });

        renderer.domElement.addEventListener('touchstart', function (e) {
            if (e.touches.length === 1) {
                isDragging = true;
                dragDistance = 0;
                prevX = e.touches[0].clientX;
                prevY = e.touches[0].clientY;
            }
        }, { passive: true });

        renderer.domElement.addEventListener('touchmove', function (e) {
            if (!isDragging || e.touches.length !== 1) return;
            const dx = e.touches[0].clientX - prevX;
            const dy = e.touches[0].clientY - prevY;
            dragDistance += Math.abs(dx) + Math.abs(dy);
            prevX = e.touches[0].clientX;
            prevY = e.touches[0].clientY;

            if (dragDistance > 6) {
                finishIntro();
                useExplicitLookTarget = false;
                targetYaw -= dx * 0.005;
                targetPitch = Math.max(-0.38, Math.min(0.32, targetPitch - dy * 0.004));
            }
        }, { passive: true });

        renderer.domElement.addEventListener('touchend', function () {
            isDragging = false;
        });

        renderer.domElement.addEventListener('click', function (e) {
            if (dragDistance > 10) return;

            const rect = renderer.domElement.getBoundingClientRect();
            mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;

            raycaster.setFromCamera(mouse, camera);
            const hits = raycaster.intersectObjects(interactableObjects, false);
            if (hits.length > 0) {
                const data = hits[0].object.userData;
                if (typeof data.motorIndex === 'number') {
                    inspectMotor(data.motorIndex);
                } else if (data.isCashier) {
                    focusCashierAndOpenReceipt();
                }
            }
        });

        // Sync with Floating Search Filter Box
        document.querySelectorAll('.search-floating .custom-select-option').forEach(opt => {
            opt.addEventListener('click', function () {
                const val = (this.dataset.value || '').toLowerCase();
                if (!val) return;
                const matchedIdx = motors.findIndex(m =>
                    m.merk.toLowerCase() === val || m.tipe.toLowerCase() === val
                );
                if (matchedIdx !== -1) inspectMotor(matchedIdx);
            });
        });

        window.addEventListener('resize', function () {
            if (!container) return;
            camera.aspect = container.clientWidth / container.clientHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(container.clientWidth, container.clientHeight);
        });

        const clock = new THREE.Clock();

        function animate() {
            requestAnimationFrame(animate);
            const dt = Math.min(clock.getDelta(), 0.1);
            const elapsed = clock.getElapsedTime();

            if (inIntro) {
                introProgress += dt * 0.32;
                camPos.lerp(targetCamPos, 0.04);
                currentLook.lerp(lookTarget, 0.05);
                camera.position.copy(camPos);
                camera.lookAt(currentLook);
                if (introProgress >= 1.0 || camPos.distanceTo(targetCamPos) < 0.25) {
                    finishIntro();
                }
            } else {
                const moveSpeed = 5.4 * dt;
                const forward = new THREE.Vector3(-Math.sin(camYaw), 0, -Math.cos(camYaw));
                const right = new THREE.Vector3(Math.cos(camYaw), 0, -Math.sin(camYaw));

                if (keys.w) targetCamPos.addScaledVector(forward, moveSpeed);
                if (keys.s) targetCamPos.addScaledVector(forward, -moveSpeed);
                if (keys.a) {
                    targetYaw += 1.35 * dt;
                    targetCamPos.addScaledVector(right, -moveSpeed * 0.5);
                }
                if (keys.d) {
                    targetYaw -= 1.35 * dt;
                    targetCamPos.addScaledVector(right, moveSpeed * 0.5);
                }

                targetCamPos.x = Math.max(-11.2, Math.min(26.5, targetCamPos.x));
                targetCamPos.z = Math.max(-11.0, Math.min(10.8, targetCamPos.z));

                camPos.lerp(targetCamPos, 0.1);
                camYaw += (targetYaw - camYaw) * 0.12;
                camPitch += (targetPitch - camPitch) * 0.12;

                camera.position.copy(camPos);

                if (useExplicitLookTarget) {
                    currentLook.lerp(lookTarget, 0.1);
                    camera.lookAt(currentLook);
                } else {
                    const freeLook = new THREE.Vector3(
                        camPos.x - Math.sin(camYaw) * 6,
                        camPos.y + Math.sin(camPitch) * 6,
                        camPos.z - Math.cos(camYaw) * 6
                    );
                    currentLook.lerp(freeLook, 0.18);
                    camera.lookAt(currentLook);
                }

                if (inspectedMotorIndex === null) {
                    let nearestDist = 999;
                    let nearestMotor = null;
                    motors.forEach(m => {
                        const d = Math.hypot(camPos.x - m.pos.x, camPos.z - m.pos.z);
                        if (d < nearestDist) {
                            nearestDist = d;
                            nearestMotor = m;
                        }
                    });
                    if (nearestMotor && nearestDist < 4.5) {
                        setAislePrompt(`Kamu di ${nearestMotor.pos.aisleLabel}. Klik ${nearestMotor.name} untuk detail.`);
                    }
                }
            }

            // Smooth 3D Motorcycle Turntable 360 Rotation
            podiumGroups.forEach((pGroup, idx) => {
                const turntable = pGroup.userData.turntableGroup || pGroup.userData.bikeGroup;
                if (!turntable) return;

                if (inspectedMotorIndex === idx) {
                    if (autoRotateInspect) {
                        turntable.rotation.y += dt * 0.72; // Smooth 360 inspection spin
                    }
                } else {
                    turntable.rotation.y += dt * 0.20; // Continuous luxury showroom turntable rotation
                }
            });

            // Project 3D Floating Markers
            const width = container.clientWidth;
            const height = container.clientHeight;
            const widthHalf = width / 2;
            const heightHalf = height / 2;

            markerElements.forEach(item => {
                if (inspectedMotorIndex !== null) {
                    item.el.style.opacity = '0';
                    item.el.style.pointerEvents = 'none';
                    return;
                }

                const worldPos = new THREE.Vector3(item.motor.pos.x, 2.25, item.motor.pos.z);
                const dist = camera.position.distanceTo(worldPos);
                const proj = worldPos.clone().project(camera);

                if (proj.z > 1 || dist > 23) {
                    item.el.style.opacity = '0';
                    item.el.style.pointerEvents = 'none';
                } else {
                    const x = (proj.x * widthHalf) + widthHalf;
                    const y = -(proj.y * heightHalf) + heightHalf;

                    if (y < 68 || y > height - 65) {
                        item.el.style.opacity = '0';
                        item.el.style.pointerEvents = 'none';
                    } else {
                        item.el.style.opacity = dist < 16 ? '0.96' : '0.6';
                        item.el.style.pointerEvents = 'auto';
                        item.el.style.transform = `translate(-50%, -100%) translate3d(${Math.round(x)}px, ${Math.round(y)}px, 0)`;
                    }
                }
            });

            // Animate 3D Cashier Person (Gentle Breathing, Friendly Wave & Head Nod)
            if (typeof staffTorsoGroup !== 'undefined') {
                staffTorsoGroup.position.y = 0.88 + Math.sin(elapsed * 2.1) * 0.014;
                staffHeadGroup.rotation.y = Math.sin(elapsed * 0.9) * 0.14;
                staffHeadGroup.rotation.x = Math.sin(elapsed * 1.6) * 0.04;
                rightForeGroup.rotation.z = -0.25 + Math.sin(elapsed * 4.2) * 0.28;
            }

            // Animate Passing Roadside Vehicles (Jalan Raya di Luar Showroom)
            if (typeof roadVehicles !== 'undefined') {
                roadVehicles.forEach(v => {
                    v.mesh.position.z += v.speedZ * dt;
                    if (v.speedZ > 0 && v.mesh.position.z > 40) v.mesh.position.z = -40;
                    if (v.speedZ < 0 && v.mesh.position.z < -40) v.mesh.position.z = 40;
                });
            }

            renderer.render(scene, camera);
        }

        animate();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initVirtualShowroom);
    } else {
        initVirtualShowroom();
    }
})();
