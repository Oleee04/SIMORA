/**
 * SIMORA - Virtual Showroom 3D (Tirai per Merk)
 * - Bebas pilar penghalang, bayangan realistis pada lantai & dinding
 * - Lobby berisi tirai per merk dari database + jumlah unit ("Belum ada unit" jika 0)
 * - Klik tirai / pilih menu merk 2D -> animasi buka tirai (~1 detik, bisa dilewati)
 * - Maksimal 6 podium sekaligus dengan tombol Sebelumnya / Berikutnya
 * - Lazy-load model 3D GLB saat dipilih, fallback tampilan foto studio jika tanpa model 3D
 * - Bebaskan memori GPU (geometry/material/texture dispose) setiap pindah merk / kembali ke lobby
 * - Label harga anti-terpotong & anti-bertumpuk
 */
(function () {
    'use strict';

    function formatRp(num) {
        return 'Rp ' + Math.round(Number(num) || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function disposeObject3D(root) {
        if (!root) return;
        root.traverse(function (obj) {
            if (obj.geometry && typeof obj.geometry.dispose === 'function') {
                obj.geometry.dispose();
            }
            if (obj.material) {
                const mats = Array.isArray(obj.material) ? obj.material : [obj.material];
                mats.forEach(function (mat) {
                    if (!mat) return;
                    ['map', 'normalMap', 'roughnessMap', 'metalnessMap', 'aoMap', 'emissiveMap'].forEach(function (k) {
                        if (mat[k] && typeof mat[k].dispose === 'function') {
                            mat[k].dispose();
                        }
                    });
                    if (typeof mat.dispose === 'function') {
                        mat.dispose();
                    }
                });
            }
        });
    }

    function initVirtualShowroom() {
        const container = document.getElementById('vsCanvasContainer');
        const markersContainer = document.getElementById('vsMarkersContainer');
        const heroSection = document.getElementById('vsHeroSection');
        if (!container || typeof THREE === 'undefined') return;

        let curtainsData = [];
        let endpoints = {};
        try {
            const cEl = document.getElementById('vsCurtainsData');
            if (cEl) curtainsData = JSON.parse(cEl.textContent) || [];
            const eEl = document.getElementById('vsEndpointsData');
            if (eEl) endpoints = JSON.parse(eEl.textContent) || {};
        } catch (err) {
            console.error('Gagal membaca data showroom:', err);
        }

        // Referensi elemen UI
        const zoneLabelEl = document.getElementById('vsCurrentZoneName');
        const loadingBar = document.getElementById('vsLoadingIndicator');
        const loadingText = document.getElementById('vsLoadingText');
        const skipCurtainBtn = document.getElementById('vsSkipCurtainBtn');
        const welcomeCard = document.getElementById('vsWelcomeCard');
        const brandListPanel = document.getElementById('vsBrandListPanel');
        const brandListTitle = document.getElementById('vsBrandListTitle');
        const subMerkBar = document.getElementById('vsSubMerkBar');
        const brandMotorList = document.getElementById('vsBrandMotorList');
        const brandCatalogLink = document.getElementById('vsBrandCatalogLink');
        const podiumPager = document.getElementById('vsPodiumPager');
        const prevPageBtn = document.getElementById('vsPrevPageBtn');
        const nextPageBtn = document.getElementById('vsNextPageBtn');
        const pageInfoEl = document.getElementById('vsPageInfo');
        const inspectDrawer = document.getElementById('vsInspectDrawer');

        // State aplikasi 3D
        const MAX_PODIUMS = 6;
        let currentMode = 'lobby'; // 'lobby' | 'curtain_opening' | 'brand' | 'inspect'
        let activeBrand = null;
        let activeSubMerk = 'all';
        let brandMotors = [];
        let currentPage = 0;
        let inspectedMotor = null;
        let autoRotateInspected = true;
        let curtainAnim = null;
        let curtainSide = 'left'; // 'left' | 'right' (bisa dipindah kiri / kanan)
        try {
            const savedSide = localStorage.getItem('simora_curtain_side');
            if (savedSide === 'left' || savedSide === 'right') curtainSide = savedSide;
        } catch (e) {}

        // Three.js Scene (Interior Workshop/Showroom cerah & bersih sesuai referensi + bayangan realistis)
        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0xdbe2ea);
        scene.fog = new THREE.Fog(0xdbe2ea, 32, 72);

        const camera = new THREE.PerspectiveCamera(
            48,
            Math.max(1, container.clientWidth) / Math.max(1, container.clientHeight),
            0.1,
            100
        );

        const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
        renderer.setSize(container.clientWidth, container.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        renderer.outputEncoding = THREE.sRGBEncoding;
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 0.98;
        container.innerHTML = '';
        container.appendChild(renderer.domElement);

        // Pencahayaan showroom cerah merata dengan bayangan lantai & objek yang tegas
        const ambientLight = new THREE.AmbientLight(0xf8fafc, 0.56);
        scene.add(ambientLight);

        const hemiLight = new THREE.HemisphereLight(0xffffff, 0x94a3b8, 0.52);
        hemiLight.position.set(0, 12, 0);
        scene.add(hemiLight);

        const keyLight = new THREE.DirectionalLight(0xfffdf8, 0.95);
        keyLight.position.set(7, 14, 11);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 2048;
        keyLight.shadow.mapSize.height = 2048;
        keyLight.shadow.camera.near = 1;
        keyLight.shadow.camera.far = 48;
        keyLight.shadow.camera.left = -20;
        keyLight.shadow.camera.right = 20;
        keyLight.shadow.camera.top = 15;
        keyLight.shadow.camera.bottom = -15;
        keyLight.shadow.bias = -0.0005;
        scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xe0f2fe, 0.35);
        rimLight.position.set(-10, 9, -8);
        scene.add(rimLight);

        // Tekstur lantai epoxy/beton bengkel-showroom terang & bersih
        function createFloorTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 512;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#cfd5dc';
            ctx.fillRect(0, 0, 512, 512);
            ctx.strokeStyle = '#b6bec9';
            ctx.lineWidth = 3;
            for (let i = 0; i <= 512; i += 128) {
                ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i, 512); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(0, i); ctx.lineTo(512, i); ctx.stroke();
            }
            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(10, 10);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Tekstur dinding 3 warna khas referensi: abu terang (atas), hijau sage (tengah), biru navy (bawah)
        function createWallTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 256;
            const ctx = c.getContext('2d');
            // Atas: abu-putih bersih
            ctx.fillStyle = '#e3e7ec';
            ctx.fillRect(0, 0, 512, 162);
            // Garis panel vertikal halus
            ctx.strokeStyle = 'rgba(100, 116, 139, 0.18)';
            ctx.lineWidth = 2;
            for (let x = 0; x <= 512; x += 128) {
                ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, 162); ctx.stroke();
            }
            // Strip tengah: hijau sage/teal
            ctx.fillStyle = '#4c8b6f';
            ctx.fillRect(0, 162, 512, 24);
            // Bawah (wainscot): biru royal/navy
            ctx.fillStyle = '#243c7e';
            ctx.fillRect(0, 186, 512, 70);

            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.repeat.set(4, 1);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Tekstur plafon akustik grid kotak-kotak putih-abu seperti referensi
        function createCeilingTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 512;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#e8ecf1';
            ctx.fillRect(0, 0, 512, 512);
            ctx.strokeStyle = '#aeb7c4';
            ctx.lineWidth = 4;
            for (let i = 0; i <= 512; i += 64) {
                ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i, 512); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(0, i); ctx.lineTo(512, i); ctx.stroke();
            }
            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(6, 5);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Helper papan teks/banner dinding & kasir
        function createPanelSignTexture(title, subtitle, bgHex, accentHex) {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 160;
            const ctx = c.getContext('2d');
            ctx.fillStyle = bgHex || '#1e3a8a';
            ctx.fillRect(0, 0, 512, 160);
            ctx.fillStyle = accentHex || '#facc15';
            ctx.fillRect(0, 0, 512, 14);
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 4;
            ctx.strokeRect(8, 20, 496, 132);

            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 42px Montserrat, Arial, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(title, 256, 82);

            if (subtitle) {
                ctx.fillStyle = '#e2e8f0';
                ctx.font = 'bold 24px Inter, Arial, sans-serif';
                ctx.fillText(subtitle, 256, 126);
            }
            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Helper tiang lift hidrolik biru + motor merah + kaki hijau (dipasang di tepi dinding agar bebas penghalang)
        function createHydraulicLiftPost() {
            const g = new THREE.Group();
            const blueMat = new THREE.MeshStandardMaterial({ color: 0x263f8c, roughness: 0.42, metalness: 0.35 });
            const greenMat = new THREE.MeshStandardMaterial({ color: 0x4c8b6f, roughness: 0.5, metalness: 0.25 });
            const redMat = new THREE.MeshStandardMaterial({ color: 0xc83737, roughness: 0.4, metalness: 0.3 });

            // Tiang utama biru
            const col = new THREE.Mesh(new THREE.BoxGeometry(0.38, 4.4, 0.36), blueMat);
            col.position.set(0, 2.2, 0);
            col.castShadow = true;
            col.receiveShadow = true;
            g.add(col);

            // Tutup atas tiang
            const cap = new THREE.Mesh(new THREE.BoxGeometry(0.54, 0.16, 0.50), blueMat);
            cap.position.set(0, 4.46, 0);
            g.add(cap);

            // Motor hidrolik merah di samping atas
            const motor = new THREE.Mesh(new THREE.CylinderGeometry(0.18, 0.18, 0.42, 12), redMat);
            motor.rotation.z = Math.PI / 2;
            motor.position.set(0.30, 3.82, 0.08);
            g.add(motor);

            // Lengan & pelat dasar hijau
            const basePlate = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.10, 0.95), greenMat);
            basePlate.position.set(0, 0.05, 0);
            basePlate.receiveShadow = true;
            g.add(basePlate);

            const arm1 = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.12, 0.22), greenMat);
            arm1.position.set(0.55, 0.14, 0.32);
            arm1.rotation.y = -0.25;
            g.add(arm1);

            const arm2 = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.12, 0.22), greenMat);
            arm2.position.set(0.55, 0.14, -0.32);
            arm2.rotation.y = 0.25;
            g.add(arm2);

            return g;
        }

        // Helper troli perkakas hijau-baja di sisi kiri depan (aksen referensi workshop)
        function createToolTrolley() {
            const g = new THREE.Group();
            const frameMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.35, metalness: 0.7 });
            const shelfMat = new THREE.MeshStandardMaterial({ color: 0x4c8b6f, roughness: 0.55, metalness: 0.2 });
            const darkMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.7 });

            // 3 rak hijau
            [0.24, 0.68, 1.12].forEach(function (ry) {
                const shelf = new THREE.Mesh(new THREE.BoxGeometry(1.45, 0.06, 0.72), shelfMat);
                shelf.position.set(0, ry, 0);
                shelf.castShadow = true;
                shelf.receiveShadow = true;
                g.add(shelf);
            });

            // 4 tiang sudut baja
            [[-0.68, -0.32], [0.68, -0.32], [-0.68, 0.32], [0.68, 0.32]].forEach(function (pt) {
                const leg = new THREE.Mesh(new THREE.BoxGeometry(0.05, 1.16, 0.05), frameMat);
                leg.position.set(pt[0], 0.64, pt[1]);
                g.add(leg);
                const wheel = new THREE.Mesh(new THREE.CylinderGeometry(0.07, 0.07, 0.05, 10), darkMat);
                wheel.rotation.x = Math.PI / 2;
                wheel.position.set(pt[0], 0.07, pt[1]);
                g.add(wheel);
            });

            // Kotak perkakas di rak atas
            const box = new THREE.Mesh(new THREE.BoxGeometry(0.52, 0.22, 0.34), new THREE.MeshStandardMaterial({ color: 0xdc2626, roughness: 0.45 }));
            box.position.set(-0.32, 1.26, 0);
            box.castShadow = true;
            g.add(box);

            return g;
        }

        // Tekstur papan kunci perkakas bengkel (pegboard dengan kunci pas, obeng, tang)
        function createToolPegboardTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 256;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#e2e8f0';
            ctx.fillRect(0, 0, 512, 256);
            ctx.strokeStyle = '#334155';
            ctx.lineWidth = 8;
            ctx.strokeRect(4, 4, 504, 248);

            // Titik-titik lubang pegboard
            ctx.fillStyle = '#94a3b8';
            for (let x = 22; x < 495; x += 22) {
                for (let y = 22; y < 238; y += 22) {
                    ctx.fillRect(x, y, 3, 3);
                }
            }
            // Deretan kunci pas perak
            ctx.fillStyle = '#475569';
            for (let i = 0; i < 8; i++) {
                const wx = 38 + i * 24;
                const wh = 75 + i * 10;
                ctx.fillRect(wx, 34, 8, wh);
                ctx.beginPath(); ctx.arc(wx + 4, 34, 9, 0, Math.PI * 2); ctx.fill();
            }
            // Obeng gagang merah & kuning
            for (let i = 0; i < 6; i++) {
                const sx = 260 + i * 22;
                ctx.fillStyle = i % 2 === 0 ? '#dc2626' : '#eab308';
                ctx.fillRect(sx, 36, 12, 42);
                ctx.fillStyle = '#64748b';
                ctx.fillRect(sx + 4, 78, 4, 72);
            }
            // Kunci roda / tang besar di kanan
            ctx.fillStyle = '#1e3a8a';
            ctx.fillRect(410, 44, 14, 140);
            ctx.fillRect(446, 54, 14, 130);
            ctx.fillStyle = '#dc2626';
            ctx.fillRect(398, 175, 84, 38);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Helper meja hidrolik angkat motor (Scissor Motorcycle Lift Table) khas bengkel motor
        function createMotorcycleLiftTable() {
            const g = new THREE.Group();
            const redMat = new THREE.MeshStandardMaterial({ color: 0xc82828, roughness: 0.45, metalness: 0.35 });
            const steelMat = new THREE.MeshStandardMaterial({ color: 0x64748b, roughness: 0.4, metalness: 0.65 });
            const yellowMat = new THREE.MeshStandardMaterial({ color: 0xeab308, roughness: 0.5 });

            // Rangka dasar di lantai
            const base = new THREE.Mesh(new THREE.BoxGeometry(1.15, 0.08, 2.35), steelMat);
            base.position.set(0, 0.04, 0);
            base.receiveShadow = true;
            g.add(base);

            // Penyangga gunting (scissor legs)
            [-0.36, 0.36].forEach(function (lx) {
                const legA = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.72, 0.10), steelMat);
                legA.position.set(lx, 0.32, 0);
                legA.rotation.x = 0.65;
                g.add(legA);
                const legB = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.72, 0.10), steelMat);
                legB.position.set(lx, 0.32, 0);
                legB.rotation.x = -0.65;
                g.add(legB);
            });

            // Meja dek angkat motor warna merah
            const deck = new THREE.Mesh(new THREE.BoxGeometry(1.18, 0.10, 2.45), redMat);
            deck.position.set(0, 0.56, 0);
            deck.castShadow = true;
            deck.receiveShadow = true;
            g.add(deck);

            // Strip kuning pengaman di sisi dek
            [-0.59, 0.59].forEach(function (sx) {
                const stripe = new THREE.Mesh(new THREE.BoxGeometry(0.02, 0.06, 2.45), yellowMat);
                stripe.position.set(sx, 0.56, 0);
                g.add(stripe);
            });

            // Penjepit roda depan (front wheel chock)
            const chock = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.38, 0.18), steelMat);
            chock.position.set(0, 0.80, -1.02);
            chock.castShadow = true;
            g.add(chock);

            // Ramp miring untuk menaikkan motor
            const ramp = new THREE.Mesh(new THREE.BoxGeometry(0.95, 0.06, 0.95), steelMat);
            ramp.position.set(0, 0.28, 1.56);
            ramp.rotation.x = 0.56;
            ramp.castShadow = true;
            g.add(ramp);

            return g;
        }

        // Helper meja kerja mekanik + papan kunci perkakas (Workbench & Pegboard)
        function createMechanicWorkbench() {
            const g = new THREE.Group();
            const frameMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.55, metalness: 0.4 });
            const redMat = new THREE.MeshStandardMaterial({ color: 0xb91c1c, roughness: 0.48, metalness: 0.25 });
            const woodMat = new THREE.MeshStandardMaterial({ color: 0xb48453, roughness: 0.72 });

            // Badan laci perkakas merah
            const cabinet = new THREE.Mesh(new THREE.BoxGeometry(2.6, 0.88, 0.78), redMat);
            cabinet.position.set(0, 0.44, 0);
            cabinet.castShadow = true;
            cabinet.receiveShadow = true;
            g.add(cabinet);

            // Daun meja kayu tebal
            const top = new THREE.Mesh(new THREE.BoxGeometry(2.74, 0.09, 0.88), woodMat);
            top.position.set(0, 0.92, 0);
            top.castShadow = true;
            top.receiveShadow = true;
            g.add(top);

            // Ragum (bench vise) di sudut meja
            const vise = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.18, 0.22), frameMat);
            vise.position.set(-0.95, 1.05, 0.22);
            g.add(vise);

            // Papan kunci (pegboard) terpasang di belakang meja
            const board = new THREE.Mesh(
                new THREE.BoxGeometry(2.65, 1.25, 0.06),
                [
                    frameMat, frameMat, frameMat, frameMat,
                    new THREE.MeshBasicMaterial({ map: createToolPegboardTexture() }),
                    frameMat
                ]
            );
            board.position.set(0, 1.62, -0.38);
            board.castShadow = true;
            g.add(board);

            return g;
        }

        // Helper rak ban motor & deretan botol oli bengkel
        function createTireAndOilRack() {
            const g = new THREE.Group();
            const rackMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.45, metalness: 0.65 });
            const tireMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.88 });

            // 4 tiang rak
            [[-1.15, -0.35], [1.15, -0.35], [-1.15, 0.35], [1.15, 0.35]].forEach(function (pt) {
                const post = new THREE.Mesh(new THREE.BoxGeometry(0.06, 2.5, 0.06), rackMat);
                post.position.set(pt[0], 1.25, pt[1]);
                g.add(post);
            });

            // 3 tingkat papan rak
            [0.35, 1.22, 2.05].forEach(function (sy) {
                const shelf = new THREE.Mesh(new THREE.BoxGeometry(2.36, 0.06, 0.74), rackMat);
                shelf.position.set(0, sy, 0);
                shelf.receiveShadow = true;
                g.add(shelf);
            });

            // Deretan ban motor 3D di rak bawah & tengah
            const tireGeo = new THREE.TorusGeometry(0.28, 0.095, 10, 18);
            for (let tx = -0.82; tx <= 0.84; tx += 0.28) {
                const t1 = new THREE.Mesh(tireGeo, tireMat);
                t1.rotation.y = Math.PI / 2;
                t1.position.set(tx, 0.72, 0);
                t1.castShadow = true;
                g.add(t1);
            }

            // Botol oli warna-warni (merah, kuning emas, biru) di rak tengah & atas
            const oilColors = [0xdc2626, 0xeab308, 0x2563eb, 0x16a34a];
            for (let ox = -0.95; ox <= 0.96; ox += 0.24) {
                const col = oilColors[Math.abs(Math.round(ox * 10)) % oilColors.length];
                const bottle = new THREE.Mesh(
                    new THREE.CylinderGeometry(0.065, 0.075, 0.32, 10),
                    new THREE.MeshStandardMaterial({ color: col, roughness: 0.4 })
                );
                bottle.position.set(ox, 1.41, 0.08);
                g.add(bottle);

                const jug = new THREE.Mesh(
                    new THREE.BoxGeometry(0.18, 0.30, 0.14),
                    new THREE.MeshStandardMaterial({ color: col, roughness: 0.45 })
                );
                jug.position.set(ox, 2.23, 0);
                g.add(jug);
            }

            return g;
        }

        // Helper kompresor angin bengkel warna merah
        function createAirCompressor() {
            const g = new THREE.Group();
            const redMat = new THREE.MeshStandardMaterial({ color: 0xdc2626, roughness: 0.4, metalness: 0.35 });
            const darkMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.6, metalness: 0.5 });

            const tank = new THREE.Mesh(new THREE.CylinderGeometry(0.26, 0.26, 1.05, 16), redMat);
            tank.rotation.z = Math.PI / 2;
            tank.position.set(0, 0.42, 0);
            tank.castShadow = true;
            g.add(tank);

            const motorHead = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.28, 0.28), darkMat);
            motorHead.position.set(0, 0.76, 0);
            g.add(motorHead);

            [-0.38, 0.38].forEach(function (wx) {
                [-0.22, 0.22].forEach(function (wz) {
                    const wheel = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 0.06, 12), darkMat);
                    wheel.rotation.x = Math.PI / 2;
                    wheel.position.set(wx, 0.12, wz);
                    g.add(wheel);
                });
            });

            return g;
        }

        // Bangun ruang bengkel & showroom cerah (tanpa pilar penghalang di tengah)
        const roomGroup = new THREE.Group();
        const floor = new THREE.Mesh(
            new THREE.PlaneGeometry(42, 34),
            new THREE.MeshStandardMaterial({ map: createFloorTexture(), roughness: 0.52, metalness: 0.08 })
        );
        floor.rotation.x = -Math.PI / 2;
        floor.receiveShadow = true;
        roomGroup.add(floor);

        // Garis keselamatan kuning-hitam lantai bengkel (di belakang menuju pintu rolling door)
        const safetyLineMat = new THREE.MeshStandardMaterial({ color: 0xeab308, roughness: 0.65 });
        [-2.2, 2.2].forEach(function (sx) {
            const lane = new THREE.Mesh(new THREE.PlaneGeometry(0.12, 16), safetyLineMat);
            lane.rotation.x = -Math.PI / 2;
            lane.position.set(sx, 0.016, -2.5);
            roomGroup.add(lane);
        });

        // Plafon grid akustik
        const ceiling = new THREE.Mesh(
            new THREE.PlaneGeometry(42, 34),
            new THREE.MeshStandardMaterial({ map: createCeilingTexture(), roughness: 0.85, metalness: 0.02 })
        );
        ceiling.rotation.x = Math.PI / 2;
        ceiling.position.set(0, 8.6, 2);
        roomGroup.add(ceiling);

        // Deretan lampu neon/LED plafon seperti referensi
        const lightBodyMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.4, metalness: 0.4 });
        const lightTubeMat = new THREE.MeshBasicMaterial({ color: 0xffffff });
        for (let lx = -12; lx <= 12; lx += 8) {
            for (let lz = -7; lz <= 9; lz += 8) {
                const fixture = new THREE.Group();
                const body = new THREE.Mesh(new THREE.BoxGeometry(2.2, 0.12, 0.42), lightBodyMat);
                fixture.add(body);
                const tube = new THREE.Mesh(new THREE.PlaneGeometry(2.05, 0.30), lightTubeMat);
                tube.rotation.x = Math.PI / 2;
                tube.position.y = -0.065;
                fixture.add(tube);
                fixture.position.set(lx, 8.52, lz);
                roomGroup.add(fixture);
            }
        }

        // Balok rangka baja atas (truss beam) di sekeliling dinding atas
        const trussMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.4, metalness: 0.65 });
        const backTruss = new THREE.Mesh(new THREE.BoxGeometry(42, 0.28, 0.28), trussMat);
        backTruss.position.set(0, 7.6, -12.8);
        roomGroup.add(backTruss);

        const wallMat = new THREE.MeshStandardMaterial({ map: createWallTexture(), roughness: 0.72, metalness: 0.06 });
        const backWall = new THREE.Mesh(new THREE.PlaneGeometry(42, 8.8), wallMat);
        backWall.position.set(0, 4.4, -13);
        backWall.receiveShadow = true;
        roomGroup.add(backWall);

        // Pintu Rolling Door Bengkel terbuka di dinding belakang tengah (cahaya siang hari + papan SIMORA)
        const garageFrameMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.45, metalness: 0.55 });
        const garageSky = new THREE.Mesh(
            new THREE.PlaneGeometry(6.8, 4.6),
            new THREE.MeshBasicMaterial({ color: 0xe0f2fe })
        );
        garageSky.position.set(0, 2.35, -12.92);
        roomGroup.add(garageSky);

        // Daun rolling door tergulung di bagian atas pintu
        const rolledDoor = new THREE.Mesh(new THREE.BoxGeometry(7.0, 0.85, 0.28), garageFrameMat);
        rolledDoor.position.set(0, 4.85, -12.82);
        roomGroup.add(rolledDoor);

        // Papan besar "BENGKEL & SHOWROOM SIMORA" di atas pintu belakang
        const backGarageSign = new THREE.Mesh(
            new THREE.PlaneGeometry(7.2, 1.65),
            new THREE.MeshBasicMaterial({ map: createPanelSignTexture('BENGKEL & SHOWROOM SIMORA', 'SERVIS • INSPEKSI • JUAL BELI MOTOR', '#1e3a8a', '#facc15') })
        );
        backGarageSign.position.set(0, 6.25, -12.85);
        roomGroup.add(backGarageSign);

        const leftWall = new THREE.Mesh(new THREE.PlaneGeometry(34, 8.8), wallMat);
        leftWall.position.set(-21, 4.4, 4);
        leftWall.rotation.y = Math.PI / 2;
        leftWall.receiveShadow = true;
        roomGroup.add(leftWall);

        const rightWall = new THREE.Mesh(new THREE.PlaneGeometry(34, 8.8), wallMat);
        rightWall.position.set(21, 4.4, 4);
        rightWall.rotation.y = -Math.PI / 2;
        rightWall.receiveShadow = true;
        roomGroup.add(rightWall);

        // Banner dinding kiri & kanan (identitas bengkel & showroom SIMORA)
        const leftBanner = new THREE.Mesh(
            new THREE.PlaneGeometry(5.6, 1.75),
            new THREE.MeshBasicMaterial({ map: createPanelSignTexture('SIMORA GARAGE', 'INSPEKSI & GARANSI RESMI', '#1e3a8a', '#facc15') })
        );
        leftBanner.position.set(-20.85, 5.4, -2);
        leftBanner.rotation.y = Math.PI / 2;
        roomGroup.add(leftBanner);

        const rightBanner = new THREE.Mesh(
            new THREE.PlaneGeometry(5.6, 1.75),
            new THREE.MeshBasicMaterial({ map: createPanelSignTexture('SHOWROOM 3D', 'BELI & JUAL MOTOR TERPERCAYA', '#243c7e', '#4c8b6f') })
        );
        rightBanner.position.set(20.85, 5.4, -2);
        rightBanner.rotation.y = -Math.PI / 2;
        roomGroup.add(rightBanner);

        // Tiang lift hidrolik biru di sepanjang dinding luar kiri & kanan
        [-6.0, 1.0, 7.5].forEach(function (lz) {
            const liftL = createHydraulicLiftPost();
            liftL.position.set(-16.8, 0, lz);
            roomGroup.add(liftL);
        });
        [-6.0, 1.0, 7.5].forEach(function (rz) {
            const liftR = createHydraulicLiftPost();
            liftR.position.set(16.8, 0, rz);
            liftR.rotation.y = Math.PI;
            roomGroup.add(liftR);
        });

        scene.add(roomGroup);

        // Grup dinamis: Lobby (Tirai Kiri/Kanan + Area Bengkel + Meja Kasir) vs Ruang Podium Merk
        const lobbyGroup = new THREE.Group();
        const brandStageGroup = new THREE.Group();
        scene.add(lobbyGroup);
        scene.add(brandStageGroup);

        const clickableCurtains = [];
        const clickablePodiums = [];
        const curtainRefs = {};
        let projectedLabels = []; // { worldPos, motor, el }

        // Bangun Meja Kasir & Resepsionis + Area Bengkel Aktif di sisi berlawanan dari tirai
        function buildWorkshopAndCashier(oppSign) {
            // 1. Meja Kasir & Resepsionis di sisi depan berlawanan dari tirai
            const cashier = new THREE.Group();
            cashier.position.set(oppSign * 6.5, 0, 3.0);
            cashier.rotation.y = -oppSign * 0.72;

            const blueMat = new THREE.MeshStandardMaterial({ color: 0x243c7e, roughness: 0.48, metalness: 0.15 });
            const greenMat = new THREE.MeshStandardMaterial({ color: 0x4c8b6f, roughness: 0.52, metalness: 0.12 });
            const topMat = new THREE.MeshStandardMaterial({ color: 0xf1f5f9, roughness: 0.35, metalness: 0.1 });
            const darkMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.45, metalness: 0.35 });

            // Badan meja kasir utama
            const body = new THREE.Mesh(new THREE.BoxGeometry(2.8, 1.04, 0.82), blueMat);
            body.position.set(0, 0.52, 0);
            body.castShadow = true;
            body.receiveShadow = true;
            cashier.add(body);

            // Strip aksen hijau sage di bagian tengah depan meja
            const strip = new THREE.Mesh(new THREE.BoxGeometry(2.84, 0.14, 0.84), greenMat);
            strip.position.set(0, 0.78, 0);
            cashier.add(strip);

            // Permukaan meja (countertop)
            const counterTop = new THREE.Mesh(new THREE.BoxGeometry(2.96, 0.08, 0.96), topMat);
            counterTop.position.set(0, 1.08, 0);
            counterTop.castShadow = true;
            counterTop.receiveShadow = true;
            cashier.add(counterTop);

            // Sekat transaksi atas di sisi depan
            const ledge = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.22, 0.24), topMat);
            ledge.position.set(0, 1.22, 0.34);
            ledge.castShadow = true;
            cashier.add(ledge);

            // Papan depan "KASIR SIMORA"
            const frontPlaque = new THREE.Mesh(
                new THREE.PlaneGeometry(2.2, 0.56),
                new THREE.MeshBasicMaterial({ map: createPanelSignTexture('KASIR SIMORA', 'KLIK UNTUK PEMBAYARAN', '#111827', '#dc2626') })
            );
            frontPlaque.position.set(0, 0.42, 0.425);
            cashier.add(frontPlaque);

            // Monitor POS Kasir + layar nyala
            const stand = new THREE.Mesh(new THREE.BoxGeometry(0.08, 0.26, 0.08), darkMat);
            stand.position.set(-0.48, 1.24, -0.05);
            cashier.add(stand);

            const monitor = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.40, 0.05), darkMat);
            monitor.position.set(-0.48, 1.46, -0.05);
            monitor.rotation.y = 0.22;
            monitor.castShadow = true;
            cashier.add(monitor);

            const screenTex = createPanelSignTexture('POS KASIR', 'SIAP MELAYANI', '#064e3b', '#10b981');
            const screen = new THREE.Mesh(new THREE.PlaneGeometry(0.56, 0.34), new THREE.MeshBasicMaterial({ map: screenTex }));
            screen.position.set(-0.48, 1.46, -0.02);
            screen.rotation.y = 0.22;
            cashier.add(screen);

            // Laci kasir & printer struk di kanan meja
            const cashDrawer = new THREE.Mesh(new THREE.BoxGeometry(0.52, 0.12, 0.44), darkMat);
            cashDrawer.position.set(0.58, 1.18, -0.08);
            cashier.add(cashDrawer);

            const printer = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.16, 0.24), darkMat);
            printer.position.set(0.95, 1.20, 0.05);
            cashier.add(printer);

            // Sosok petugas kasir berdiri di belakang meja (seragam merah SIMORA)
            const staff = new THREE.Group();
            staff.position.set(0.05, 0, -0.78);
            const legs = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.14, 0.85, 12), new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.8 }));
            legs.position.y = 0.425;
            staff.add(legs);
            const torso = new THREE.Mesh(new THREE.CylinderGeometry(0.20, 0.17, 0.68, 12), new THREE.MeshStandardMaterial({ color: 0xb91c1c, roughness: 0.65 }));
            torso.position.y = 1.18;
            torso.castShadow = true;
            staff.add(torso);
            const head = new THREE.Mesh(new THREE.SphereGeometry(0.16, 14, 12), new THREE.MeshStandardMaterial({ color: 0xf1c7a6, roughness: 0.7 }));
            head.position.y = 1.68;
            head.castShadow = true;
            staff.add(head);
            const hair = new THREE.Mesh(new THREE.SphereGeometry(0.17, 14, 12, 0, Math.PI * 2, 0, Math.PI * 0.62), new THREE.MeshStandardMaterial({ color: 0x1f2937, roughness: 0.85 }));
            hair.position.set(0, 1.71, -0.02);
            staff.add(hair);
            cashier.add(staff);

            // Tiang & papan gantung "KASIR / RESEPSIONIS"
            const poleMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.35, metalness: 0.75 });
            [-1.15, 1.15].forEach(function (px) {
                const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.025, 0.025, 1.75, 10), poleMat);
                pole.position.set(px, 1.98, -0.35);
                cashier.add(pole);
            });
            const topSign = new THREE.Mesh(
                new THREE.BoxGeometry(2.55, 0.72, 0.08),
                [
                    blueMat, blueMat, blueMat, blueMat,
                    new THREE.MeshBasicMaterial({ map: createPanelSignTexture('KASIR & RESEPSIONIS', 'KERANJANG & PEMBAYARAN', '#243c7e', '#4c8b6f') }),
                    blueMat
                ]
            );
            topSign.position.set(0, 2.86, -0.35);
            topSign.castShadow = true;
            cashier.add(topSign);

            // Hitbox klik meja kasir -> arahkan ke Keranjang / Pembayaran
            const hit = new THREE.Mesh(
                new THREE.BoxGeometry(3.1, 3.2, 1.6),
                new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false })
            );
            hit.position.set(0, 1.6, 0);
            hit.userData = { type: 'cashier' };
            cashier.add(hit);
            clickableCurtains.push(hit);
            lobbyGroup.add(cashier);

            // 2. Area Servis Bengkel Nyata (di belakang & samping meja kasir, berlawanan dengan sisi tirai)
            // Dua meja hidrolik angkat motor (Bay Servis 1 & Bay Servis 2)
            [-2.2, -7.2].forEach(function (bz) {
                const liftTable = createMotorcycleLiftTable();
                liftTable.position.set(oppSign * 5.8, 0, bz);
                liftTable.rotation.y = -oppSign * (Math.PI * 0.42);
                lobbyGroup.add(liftTable);
            });

            // Tiang lift hidrolik biru berdiri di area bay servis
            const bayLift = createHydraulicLiftPost();
            bayLift.position.set(oppSign * 9.8, 0, -4.8);
            bayLift.rotation.y = oppSign > 0 ? Math.PI : 0;
            lobbyGroup.add(bayLift);

            // Meja kerja mekanik + papan kunci perkakas (pegboard)
            const bench = createMechanicWorkbench();
            bench.position.set(oppSign * 10.6, 0, -1.6);
            bench.rotation.y = -oppSign * (Math.PI / 2);
            lobbyGroup.add(bench);

            // Rak ban motor & deretan botol oli
            const tireRack = createTireAndOilRack();
            tireRack.position.set(oppSign * 10.6, 0, -8.2);
            tireRack.rotation.y = -oppSign * (Math.PI / 2);
            lobbyGroup.add(tireRack);

            // Kompresor angin bengkel warna merah
            const compressor = createAirCompressor();
            compressor.position.set(oppSign * 8.4, 0, -10.4);
            compressor.rotation.y = oppSign * 0.4;
            lobbyGroup.add(compressor);

            // Troli perkakas mekanik hijau di dekat bay servis
            const trolley = createToolTrolley();
            trolley.position.set(oppSign * 3.8, 0, -0.4);
            trolley.rotation.y = -oppSign * 0.45;
            lobbyGroup.add(trolley);
        }

        // Helper membuat papan nama tirai (canvas texture kontras tinggi)
        function createCurtainSignTexture(label, unitCount) {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 180;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#111827';
            ctx.fillRect(0, 0, 512, 180);
            ctx.fillStyle = '#dc2626';
            ctx.fillRect(0, 0, 512, 12);
            ctx.strokeStyle = '#ffffff';
            ctx.lineWidth = 4;
            ctx.strokeRect(6, 16, 500, 158);

            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 46px Montserrat, Arial, sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText(label.toUpperCase(), 256, 86);

            ctx.fillStyle = unitCount > 0 ? '#86efac' : '#fca5a5';
            ctx.font = 'bold 30px Inter, Arial, sans-serif';
            ctx.fillText(unitCount > 0 ? (unitCount + ' Unit Tersedia') : 'Belum ada unit', 256, 142);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Helper tekstur kain tirai luar (karamel/emas hangat + lis cokelat tua di ujung bawah)
        function createOuterDrapeTexture(hasUnits) {
            const c = document.createElement('canvas');
            c.width = 128;
            c.height = 256;
            const ctx = c.getContext('2d');

            const baseHex = hasUnits ? '#b67d3d' : '#7d6e5d';
            const shadeHex = hasUnits ? '#966128' : '#635648';
            const trimHex = hasUnits ? '#4e2c18' : '#332c25';

            ctx.fillStyle = baseHex;
            ctx.fillRect(0, 0, 128, 256);

            // Garis lipatan kain vertikal halus agar efek drape makin realistis
            for (let i = 0; i < 128; i += 8) {
                const grad = ctx.createLinearGradient(i, 0, i + 8, 0);
                grad.addColorStop(0, shadeHex);
                grad.addColorStop(0.5, baseHex);
                grad.addColorStop(1, shadeHex);
                ctx.fillStyle = grad;
                ctx.globalAlpha = 0.28;
                ctx.fillRect(i, 0, 8, 256);
            }
            ctx.globalAlpha = 1;

            // Lis tepi bawah gelap (matching referensi gorden)
            ctx.fillStyle = trimHex;
            ctx.fillRect(0, 232, 128, 24);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Helper tirai dalam krem berlipat vertikal (pivot di sisi luar agar saat dibuka mengerut alami)
        function createPleatedInnerCurtain(halfWidth, height, side) {
            const segX = 24;
            const segY = 18;
            const geo = new THREE.PlaneGeometry(halfWidth, height, segX, segY);
            const pos = geo.attributes.position;

            for (let i = 0; i < pos.count; i++) {
                const px = pos.getX(i); // -halfWidth/2 .. +halfWidth/2
                const py = pos.getY(i); // -height/2 .. +height/2

                // u = 0 di sisi luar (pivot), u = 1 di tengah pertemuan tirai
                const u = side < 0
                    ? (px + halfWidth / 2) / halfWidth
                    : (halfWidth / 2 - px) / halfWidth;
                // v = 0 di bawah (lantai), v = 1 di atas (rel)
                const v = (py + height / 2) / height;

                // Geser X sehingga pivot x=0 berada di sisi luar
                const localX = side < 0 ? (u * halfWidth) : (-u * halfWidth);
                const localY = v * height;

                // Lipatan vertikal bergelombang + sedikit efek mengembang di lantai
                const primaryFold = Math.sin(u * Math.PI * 11) * (0.075 + (1 - v) * 0.025);
                const secondaryFold = Math.sin(u * Math.PI * 22 + 0.6) * 0.02;
                const floorPool = Math.pow(1 - v, 3.2) * (0.075 + 0.035 * Math.sin(u * Math.PI * 8));
                const localZ = primaryFold + secondaryFold + floorPool;

                // Sedikit gelombang ujung bawah menyentuh lantai
                const hemRipple = (1 - v) < 0.08 ? Math.sin(u * Math.PI * 11) * 0.025 * (1 - v / 0.08) : 0;

                pos.setXYZ(i, localX, localY + hemRipple, localZ);
            }

            geo.computeVertexNormals();
            return geo;
        }

        // Helper gorden luar tie-back (diikat di sisi luar pada ketinggian tengah, ekor menjuntai dengan lis bawah)
        function createTiedBackOuterDrape(side, height) {
            const segX = 20;
            const segY = 26;
            const geo = new THREE.PlaneGeometry(1, 1, segX, segY);
            const pos = geo.attributes.position;

            const outerEdgeX = side * 1.56;
            const topWidth = 1.24;    // lebar atas (menyisakan tirai krem di tengah)
            const pinchWidth = 0.16;  // lebar saat diikat di pinggir
            const bottomWidth = 0.52; // lebar ekor bawah yang menjuntai
            const tieV = 0.50;        // tinggi titik ikatan (~50% tinggi gorden)

            for (let i = 0; i < pos.count; i++) {
                // u = 0 di sisi luar, u = 1 di tepi dalam gorden
                const rawU = pos.getX(i) + 0.5;
                const u = side < 0 ? rawU : (1 - rawU);
                // v = 0 di bawah, v = 1 di atas
                const v = pos.getY(i) + 0.5;

                let widthAtV;
                let yOffset = 0;
                let zDepth = 0.10;

                if (v >= tieV) {
                    // Bagian atas: melengkung lembut dari rel menuju titik ikatan di samping
                    const s = (v - tieV) / (1 - tieV); // 0 di ikatan .. 1 di rel atas
                    const curve = Math.pow(s, 0.68);
                    widthAtV = pinchWidth + (topWidth - pinchWidth) * curve;

                    // Efek lengkungan swag/juntai kain di bagian dalam atas ikatan
                    yOffset = -Math.sin(s * Math.PI) * Math.pow(u, 1.15) * 0.28;

                    // Volume lipatan menggembung di sekitar ikatan
                    const pleat = Math.sin(u * Math.PI * 8) * (0.045 + 0.03 * s);
                    const swell = Math.sin((1 - s) * Math.PI * 0.85) * Math.sin(u * Math.PI) * 0.13;
                    zDepth = 0.09 + pleat + swell;
                } else {
                    // Bagian bawah: ekor gorden menjuntai & melebar lembut dengan tepi diagonal bertingkat
                    const t = (tieV - v) / tieV; // 0 di ikatan .. 1 di lantai
                    const flare = Math.pow(t, 0.82);
                    widthAtV = pinchWidth + (bottomWidth - pinchWidth) * flare;

                    // Tepi dalam ekor lebih tinggi (membentuk siluet diagonal khas gorden tie-back)
                    yOffset = Math.pow(u, 1.1) * 0.88 * t;

                    const pleat = Math.sin(u * Math.PI * 6 + t * 1.4) * (0.04 + 0.035 * t);
                    const forwardCascade = 0.08 + 0.06 * Math.sin(u * Math.PI) * (1 - 0.35 * t);
                    zDepth = forwardCascade + pleat;
                }

                // Posisi X bergerak ke arah dalam (menuju 0) dari outerEdgeX
                const inwardDir = -side;
                const px = outerEdgeX + inwardDir * (u * widthAtV);
                const py = Math.max(0.02, v * height + yOffset);

                pos.setXYZ(i, px, py, zDepth);
            }

            geo.computeVertexNormals();
            return geo;
        }

        function resetCurtainPose(ref) {
            if (!ref) return;
            if (ref.leftPanel) {
                ref.leftPanel.scale.x = 1;
                ref.leftPanel.position.x = -1.54;
            }
            if (ref.rightPanel) {
                ref.rightPanel.scale.x = 1;
                ref.rightPanel.position.x = 1.54;
            }
            if (ref.leftOuter) {
                ref.leftOuter.position.x = 0;
                ref.leftOuter.rotation.y = 0;
            }
            if (ref.rightOuter) {
                ref.rightOuter.position.x = 0;
                ref.rightOuter.rotation.y = 0;
            }
        }

        // Bangun 6 Tirai Merk berjajar di Sisi Kiri atau Kanan Bengkel + Area Bengkel & Kasir di sisi sebaliknya
        function buildLobbyCurtains() {
            disposeObject3D(lobbyGroup);
            lobbyGroup.clear();
            clickableCurtains.length = 0;

            const list = curtainsData.length ? curtainsData : [
                { key: 'Honda', label: 'Honda', unit_count: 0 },
                { key: 'Yamaha', label: 'Yamaha', unit_count: 0 },
                { key: 'Suzuki', label: 'Suzuki', unit_count: 0 },
                { key: 'Kawasaki', label: 'Kawasaki', unit_count: 0 },
                { key: 'Vespa', label: 'Vespa', unit_count: 0 },
                { key: 'lainnya', label: 'Merk Lainnya', unit_count: 0, is_lainnya: true }
            ];

            const count = list.length;
            const sideSign = curtainSide === 'right' ? 1 : -1; // -1 = Kiri, +1 = Kanan
            const oppSign = -sideSign;
            const curtainHeight = 3.92;
            const rodY = 4.10;

            list.forEach(function (item, idx) {
                const t = count > 1 ? (idx / (count - 1)) : 0.5;
                // Berjajar rapi dari belakang (-10.4) ke depan (+2.6) di sisi kiri/kanan, sedikit miring menghadap pengunjung
                const z = -10.4 + t * 13.0;
                const x = sideSign * (6.2 + t * 2.8);
                const hasUnits = item.unit_count > 0;

                const booth = new THREE.Group();
                booth.position.set(x, 0, z);
                booth.rotation.y = -sideSign * (Math.PI * 0.36);
                booth.scale.setScalar(0.76);

                // Rel gorden metalik ganda (depan & belakang) + ujung finial + cincin gantung
                const rodMat = new THREE.MeshStandardMaterial({
                    color: 0xd1d5db,
                    roughness: 0.25,
                    metalness: 0.85
                });
                const frontRod = new THREE.Mesh(new THREE.CylinderGeometry(0.026, 0.026, 3.36, 14), rodMat);
                frontRod.rotation.z = Math.PI / 2;
                frontRod.position.set(0, rodY, 0.11);
                booth.add(frontRod);

                const backRod = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.022, 3.28, 12), rodMat);
                backRod.rotation.z = Math.PI / 2;
                backRod.position.set(0, rodY - 0.02, -0.04);
                booth.add(backRod);

                // Finial bulat di kiri & kanan rel
                [-1.70, 1.70].forEach(function (fx) {
                    const finial = new THREE.Mesh(new THREE.SphereGeometry(0.052, 12, 10), rodMat);
                    finial.position.set(fx, rodY, 0.11);
                    booth.add(finial);
                });

                // Cincin gorden kecil berjejer di sepanjang rel
                const ringGeo = new THREE.TorusGeometry(0.042, 0.008, 6, 12);
                for (let r = -1.48; r <= 1.49; r += 0.24) {
                    const ring = new THREE.Mesh(ringGeo, rodMat);
                    ring.rotation.y = Math.PI / 2;
                    ring.position.set(r, rodY - 0.03, 0.11);
                    booth.add(ring);
                }

                // Papan nama merk + jumlah unit di atas rel gorden
                const sign = new THREE.Mesh(
                    new THREE.PlaneGeometry(3.0, 1.05),
                    new THREE.MeshBasicMaterial({ map: createCurtainSignTexture(item.label, item.unit_count) })
                );
                sign.position.set(0, 4.78, 0.14);
                booth.add(sign);

                // Lapis 1 (Dalam): Tirai krem/putih gading berlipat vertikal (kiri & kanan, mengerut saat dibuka)
                const innerMat = new THREE.MeshStandardMaterial({
                    color: hasUnits ? 0xf5efe6 : 0xe5e7eb,
                    roughness: 0.88,
                    metalness: 0.02,
                    side: THREE.DoubleSide
                });

                const leftPanel = new THREE.Group();
                leftPanel.position.set(-1.54, 0.14, -0.04);
                const leftInnerMesh = new THREE.Mesh(createPleatedInnerCurtain(1.55, curtainHeight, -1), innerMat);
                leftInnerMesh.castShadow = true;
                leftInnerMesh.receiveShadow = true;
                leftPanel.add(leftInnerMesh);
                booth.add(leftPanel);

                const rightPanel = new THREE.Group();
                rightPanel.position.set(1.54, 0.14, -0.04);
                const rightInnerMesh = new THREE.Mesh(createPleatedInnerCurtain(1.55, curtainHeight, 1), innerMat);
                rightInnerMesh.castShadow = true;
                rightInnerMesh.receiveShadow = true;
                rightPanel.add(rightInnerMesh);
                booth.add(rightPanel);

                // Lapis 2 (Luar): Gorden luar tie-back karamel/emas hangat dengan lis cokelat tua di ujung bawah
                const outerTex = createOuterDrapeTexture(hasUnits);
                const outerMat = new THREE.MeshStandardMaterial({
                    map: outerTex,
                    roughness: 0.78,
                    metalness: 0.05,
                    side: THREE.DoubleSide
                });
                const tieBandMat = new THREE.MeshStandardMaterial({
                    color: hasUnits ? 0x5c361d : 0x3b332b,
                    roughness: 0.7,
                    metalness: 0.08
                });

                const leftOuter = new THREE.Group();
                leftOuter.position.set(0, 0.14, 0);
                const leftDrapeMesh = new THREE.Mesh(createTiedBackOuterDrape(-1, curtainHeight), outerMat);
                leftDrapeMesh.castShadow = true;
                leftDrapeMesh.receiveShadow = true;
                leftOuter.add(leftDrapeMesh);

                // Tali ikatan (tie-back) di sisi kiri
                const leftTie = new THREE.Mesh(new THREE.TorusGeometry(0.115, 0.022, 8, 16, Math.PI * 1.15), tieBandMat);
                leftTie.position.set(-1.46, curtainHeight * 0.50, 0.14);
                leftTie.rotation.set(Math.PI / 2, 0.25, -0.35);
                leftOuter.add(leftTie);
                booth.add(leftOuter);

                const rightOuter = new THREE.Group();
                rightOuter.position.set(0, 0.14, 0);
                const rightDrapeMesh = new THREE.Mesh(createTiedBackOuterDrape(1, curtainHeight), outerMat);
                rightDrapeMesh.castShadow = true;
                rightDrapeMesh.receiveShadow = true;
                rightOuter.add(rightDrapeMesh);

                // Tali ikatan (tie-back) di sisi kanan
                const rightTie = new THREE.Mesh(new THREE.TorusGeometry(0.115, 0.022, 8, 16, Math.PI * 1.15), tieBandMat);
                rightTie.position.set(1.46, curtainHeight * 0.50, 0.14);
                rightTie.rotation.set(Math.PI / 2, -0.25, Math.PI + 0.35);
                rightOuter.add(rightTie);
                booth.add(rightOuter);

                // Alas kecil di bawah tirai
                const base = new THREE.Mesh(
                    new THREE.BoxGeometry(3.35, 0.14, 1.0),
                    new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.5 })
                );
                base.position.set(0, 0.07, 0);
                base.receiveShadow = true;
                booth.add(base);

                // Hitbox transparan untuk memudahkan klik
                const hit = new THREE.Mesh(
                    new THREE.BoxGeometry(3.3, 5.2, 0.65),
                    new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false })
                );
                hit.position.set(0, 2.6, 0.12);
                hit.userData = { type: 'curtain', brand: item };
                booth.add(hit);
                clickableCurtains.push(hit);

                curtainRefs[item.key] = { booth, leftPanel, rightPanel, leftOuter, rightOuter, item };
                lobbyGroup.add(booth);
            });

            // Tambahkan Meja Kasir & Area Bengkel Nyata di sisi berlawanan dari tirai
            buildWorkshopAndCashier(oppSign);
        }

        // Pengaturan kamera halus + orbit drag/scroll
        const camState = {
            pos: new THREE.Vector3(0, 3.8, 12.2),
            targetPos: new THREE.Vector3(0, 3.8, 12.2),
            look: new THREE.Vector3(0, 2.2, -5.5),
            targetLook: new THREE.Vector3(0, 2.2, -5.5),
            orbitYaw: 0,
            orbitPitch: 0.18,
            orbitRadius: 6.2
        };

        function setCameraGoal(pos, look) {
            camState.targetPos.copy(pos);
            camState.targetLook.copy(look);
        }

        function setZoneText(text) {
            if (zoneLabelEl) {
                zoneLabelEl.innerHTML = '<i class="fa fa-compass" aria-hidden="true"></i> ' + text;
            }
        }

        function showLoading(text, showSkip) {
            if (loadingBar) loadingBar.style.display = 'flex';
            if (loadingText) loadingText.textContent = text || 'Memuat aset 3D...';
            if (skipCurtainBtn) skipCurtainBtn.style.display = showSkip ? 'inline-flex' : 'none';
        }

        function hideLoading() {
            if (loadingBar) loadingBar.style.display = 'none';
            if (skipCurtainBtn) skipCurtainBtn.style.display = 'none';
        }

        function clearMarkers() {
            projectedLabels = [];
            if (markersContainer) markersContainer.innerHTML = '';
        }

        // Bebaskan memori seluruh podium merk sebelumnya
        function clearBrandStage() {
            clearMarkers();
            disposeObject3D(brandStageGroup);
            brandStageGroup.clear();
            clickablePodiums.length = 0;
        }

        // Posisi 6 podium yang lega, tidak saling menutupi
        const PODIUM_SLOTS = [
            { x: -6.4, z: -2.4, rotY: 0.35 },
            { x: 0.0,  z: -3.2, rotY: 0.0  },
            { x: 6.4,  z: -2.4, rotY: -0.35 },
            { x: -5.4, z: 3.2,  rotY: 0.28 },
            { x: 0.0,  z: 2.6,  rotY: 0.0  },
            { x: 5.4,  z: 3.2,  rotY: -0.28 }
        ];

        const textureLoader = new THREE.TextureLoader();
        const gltfLoader = typeof THREE.GLTFLoader !== 'undefined' ? new THREE.GLTFLoader() : null;
        if (gltfLoader && typeof THREE.DRACOLoader !== 'undefined') {
            const draco = new THREE.DRACOLoader();
            draco.setDecoderPath('https://www.gstatic.com/draco/versioned/decoders/1.4.1/');
            gltfLoader.setDRACOLoader(draco);
        }

        // Buat tampilan foto studio 3D di atas podium untuk motor tanpa file model 3D
        function createPhotoDisplayMesh(fotoUrl, onDone) {
            const group = new THREE.Group();
            const frame = new THREE.Mesh(
                new THREE.BoxGeometry(2.35, 1.55, 0.1),
                new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.4, metalness: 0.3 })
            );
            frame.position.y = 1.15;
            frame.castShadow = true;
            group.add(frame);

            const placeholderMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.6 });
            const frontPlane = new THREE.Mesh(new THREE.PlaneGeometry(2.2, 1.4), placeholderMat);
            frontPlane.position.set(0, 1.15, 0.06);
            group.add(frontPlane);

            const backPlane = new THREE.Mesh(new THREE.PlaneGeometry(2.2, 1.4), placeholderMat);
            backPlane.position.set(0, 1.15, -0.06);
            backPlane.rotation.y = Math.PI;
            group.add(backPlane);

            textureLoader.load(
                fotoUrl || endpoints.noImage,
                function (tex) {
                    tex.encoding = THREE.sRGBEncoding;
                    placeholderMat.map = tex;
                    placeholderMat.needsUpdate = true;
                    if (onDone) onDone();
                },
                undefined,
                function () {
                    if (onDone) onDone();
                }
            );
            return group;
        }

        // Lazy-load model 3D GLB ke atas podium hanya saat motor dipilih/diinspeksi
        function loadMotor3DIntoPodium(podiumGroup, motor) {
            if (!motor.has_3d_model || !motor.model_3d_url || !gltfLoader || podiumGroup.userData.modelLoaded) {
                return;
            }
            showLoading('Memuat model 3D ' + motor.nama_motor + '...', false);
            gltfLoader.load(
                motor.model_3d_url,
                function (gltf) {
                    const existingDisplay = podiumGroup.getObjectByName('motorVisual');
                    if (existingDisplay) {
                        disposeObject3D(existingDisplay);
                        podiumGroup.remove(existingDisplay);
                    }
                    const model = gltf.scene;
                    const box = new THREE.Box3().setFromObject(model);
                    const size = box.getSize(new THREE.Vector3());
                    const maxDim = Math.max(size.x, size.y, size.z) || 1;
                    const scale = 2.3 / maxDim;
                    model.scale.setScalar(scale);
                    const centeredBox = new THREE.Box3().setFromObject(model);
                    model.position.y = 0.34 - centeredBox.min.y;
                    model.traverse(function (n) {
                        if (n.isMesh) {
                            n.castShadow = true;
                            n.receiveShadow = true;
                        }
                    });
                    model.name = 'motorVisual';
                    podiumGroup.add(model);
                    podiumGroup.userData.modelLoaded = true;
                    hideLoading();
                },
                undefined,
                function () {
                    hideLoading();
                }
            );
        }

        // Render maksimal 6 podium untuk halaman aktif
        function renderBrandPodiumsPage() {
            clearBrandStage();
            const start = currentPage * MAX_PODIUMS;
            const pageItems = brandMotors.slice(start, start + MAX_PODIUMS);

            pageItems.forEach(function (motor, idx) {
                const slot = PODIUM_SLOTS[idx];
                const podiumGroup = new THREE.Group();
                podiumGroup.position.set(slot.x, 0, slot.z);
                podiumGroup.rotation.y = slot.rotY;
                podiumGroup.userData = { motor: motor, modelLoaded: false };

                // Podium silinder elegan dengan aksen ring merah
                const base = new THREE.Mesh(
                    new THREE.CylinderGeometry(1.75, 1.9, 0.32, 36),
                    new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.35, metalness: 0.45 })
                );
                base.position.y = 0.16;
                base.castShadow = true;
                base.receiveShadow = true;
                podiumGroup.add(base);

                const ring = new THREE.Mesh(
                    new THREE.TorusGeometry(1.76, 0.04, 12, 48),
                    new THREE.MeshBasicMaterial({ color: 0xdc2626 })
                );
                ring.rotation.x = Math.PI / 2;
                ring.position.y = 0.32;
                podiumGroup.add(ring);

                // Tampilkan foto terlebih dahulu (ringan; model 3D di-lazy-load saat motor dipilih)
                const photoVisual = createPhotoDisplayMesh(motor.foto_url);
                photoVisual.name = 'motorVisual';
                podiumGroup.add(photoVisual);

                // Hitbox klik podium
                const hit = new THREE.Mesh(
                    new THREE.CylinderGeometry(1.85, 1.85, 2.3, 16),
                    new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false })
                );
                hit.position.y = 1.15;
                hit.userData = { type: 'podium', motor: motor, podiumGroup: podiumGroup };
                podiumGroup.add(hit);
                clickablePodiums.push(hit);

                brandStageGroup.add(podiumGroup);

                // Label harga & nama (HTML overlay dengan anti-potong & anti-tumpuk)
                if (markersContainer) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'vs-price-tag';
                    btn.innerHTML =
                        '<span class="vs-pt-name">' + escapeHtml(motor.nama_motor) + '</span>' +
                        '<strong class="vs-pt-price">' + escapeHtml(motor.harga_formatted) + '</strong>';
                    btn.addEventListener('click', function () {
                        inspectMotorOnPodium(motor, podiumGroup);
                    });
                    markersContainer.appendChild(btn);
                    projectedLabels.push({
                        worldPos: new THREE.Vector3(slot.x, 2.45, slot.z),
                        motor: motor,
                        el: btn
                    });
                }
            });

            // Perbarui kontrol pagination (maks 6 podium per halaman)
            const totalPages = Math.max(1, Math.ceil(brandMotors.length / MAX_PODIUMS));
            if (podiumPager) {
                podiumPager.style.display = brandMotors.length > MAX_PODIUMS ? 'flex' : 'none';
            }
            if (pageInfoEl) {
                pageInfoEl.textContent = 'Podium ' + (currentPage + 1) + ' / ' + totalPages;
            }
            if (prevPageBtn) prevPageBtn.disabled = currentPage <= 0;
            if (nextPageBtn) nextPageBtn.disabled = currentPage >= totalPages - 1;
        }

        function escapeHtml(str) {
            return String(str || '').replace(/[&<>"']/g, function (s) {
                return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[s];
            });
        }

        // Render daftar motor merk di panel kiri (foto, nama, tahun, harga)
        function renderBrandMotorListUI() {
            if (!brandMotorList) return;
            if (!brandMotors.length) {
                brandMotorList.innerHTML =
                    '<div class="vs-cat-empty">' +
                    '<i class="fa fa-motorcycle" style="font-size:24px;display:block;margin-bottom:8px;"></i>' +
                    '<strong>Belum ada unit</strong>' +
                    '<p style="margin:4px 0 0;font-size:12.5px;color:#94a3b8;">Belum ada motor tayang untuk merk ini.</p>' +
                    '</div>';
                return;
            }

            brandMotorList.innerHTML = brandMotors.map(function (m, idx) {
                return (
                    '<button type="button" class="vs-cat-item" data-motor-idx="' + idx + '">' +
                    '<img src="' + escapeHtml(m.foto_url) + '" alt="' + escapeHtml(m.nama_motor) + '" loading="lazy">' +
                    '<div class="vs-cat-item-info">' +
                    '<span class="vs-cat-merk">' + escapeHtml(m.merk) + ' • ' + m.tahun + '</span>' +
                    '<strong>' + escapeHtml(m.nama_motor) + '</strong>' +
                    '<span class="vs-cat-price">' + escapeHtml(m.harga_formatted) + '</span>' +
                    '</div>' +
                    '<i class="fa fa-chevron-right vs-cat-arrow"></i>' +
                    '</button>'
                );
            }).join('');

            brandMotorList.querySelectorAll('.vs-cat-item').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const idx = parseInt(this.dataset.motorIdx, 10);
                    const motor = brandMotors[idx];
                    if (!motor) return;
                    const targetPage = Math.floor(idx / MAX_PODIUMS);
                    if (targetPage !== currentPage) {
                        currentPage = targetPage;
                        renderBrandPodiumsPage();
                    }
                    const podiumHit = clickablePodiums.find(function (h) {
                        return h.userData.motor && h.userData.motor.id_produk === motor.id_produk;
                    });
                    inspectMotorOnPodium(motor, podiumHit ? podiumHit.userData.podiumGroup : null);
                });
            });
        }

        // Inspeksi satu motor di podium 3D + lazy-load model 3D bila tersedia
        function inspectMotorOnPodium(motor, podiumGroup) {
            inspectedMotor = motor;
            currentMode = 'inspect';
            autoRotateInspected = true;

            if (podiumGroup) {
                loadMotor3DIntoPodium(podiumGroup, motor);
                const p = podiumGroup.position;
                setCameraGoal(
                    new THREE.Vector3(p.x, 2.25, p.z + 4.4),
                    new THREE.Vector3(p.x, 1.15, p.z)
                );
            }

            setZoneText('Inspeksi: ' + motor.nama_motor);
            if (brandListPanel) brandListPanel.classList.remove('open');
            if (inspectDrawer) inspectDrawer.classList.add('open');

            const setText = function (id, val) {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };
            setText('vsInspectMerk', motor.merk);
            setText('vsInspectStatus', motor.status);
            setText('vsInspectTitle', motor.nama_motor);
            setText('vsInspectPrice', motor.harga_formatted);
            setText('vsInspectTahun', String(motor.tahun));
            setText('vsInspectKM', Number(motor.km || 0).toLocaleString('id-ID') + ' KM');
            setText('vsInspectCC', motor.kapasitas_mesin + ' CC');
            setText('vsInspectKota', motor.kota || 'Lokasi belum diisi');
            setText('vsInspectKondisi', motor.kondisi || 'Baik');

            const imgEl = document.getElementById('vsInspectImg');
            if (imgEl) imgEl.src = motor.foto_url || endpoints.noImage;

            const detailBtn = document.getElementById('vsInspectDetailBtn');
            if (detailBtn) detailBtn.href = motor.detail_url || '#';
        }

        // Muat motor merk dari API dan tampilkan di ruang merk
        function enterBrandRoom(brandItem, subMerk) {
            activeBrand = brandItem;
            activeSubMerk = subMerk || 'all';
            currentPage = 0;
            inspectedMotor = null;
            currentMode = 'brand';

            lobbyGroup.visible = false;
            brandStageGroup.visible = true;
            if (welcomeCard) welcomeCard.classList.add('vs-minimized');
            if (inspectDrawer) inspectDrawer.classList.remove('open');

            setCameraGoal(new THREE.Vector3(0, 4.6, 11.4), new THREE.Vector3(0, 1.1, -0.4));
            setZoneText('Ruang Merk: ' + brandItem.label);

            if (brandListTitle) brandListTitle.textContent = brandItem.label;
            if (brandCatalogLink && endpoints.catalog) {
                brandCatalogLink.href = endpoints.catalog + '?merk=' + encodeURIComponent(brandItem.key);
            }

            // Highlight tombol merk aktif di menu 2D
            document.querySelectorAll('.vs-brand-pill').forEach(function (pill) {
                pill.classList.toggle('active', pill.dataset.brandKey === brandItem.key);
            });

            // Filter sub-merk khusus "Merk Lainnya"
            if (subMerkBar) {
                if (brandItem.is_lainnya && Array.isArray(brandItem.sub_merks) && brandItem.sub_merks.length > 0) {
                    subMerkBar.style.display = 'flex';
                    let html = '<button type="button" class="vs-cat-chip ' + (activeSubMerk === 'all' ? 'active' : '') + '" data-sub-merk="all">Semua</button>';
                    brandItem.sub_merks.forEach(function (sm) {
                        const label = sm.nama + (sm.unit_count > 0 ? ' (' + sm.unit_count + ')' : '');
                        html += '<button type="button" class="vs-cat-chip ' + (activeSubMerk === sm.nama ? 'active' : '') + '" data-sub-merk="' + escapeHtml(sm.nama) + '">' + escapeHtml(label) + '</button>';
                    });
                    subMerkBar.innerHTML = html;
                    subMerkBar.querySelectorAll('[data-sub-merk]').forEach(function (chip) {
                        chip.addEventListener('click', function () {
                            enterBrandRoom(brandItem, this.dataset.subMerk);
                        });
                    });
                } else {
                    subMerkBar.style.display = 'none';
                    subMerkBar.innerHTML = '';
                }
            }

            showLoading('Memuat daftar motor ' + brandItem.label + '...', false);
            const url = new URL(endpoints.motors || '/api/showroom-motors', window.location.origin);
            url.searchParams.set('merk', brandItem.key);
            if (brandItem.is_lainnya && activeSubMerk !== 'all') {
                url.searchParams.set('sub_merk', activeSubMerk);
            }

            fetch(url.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    brandMotors = Array.isArray(res.motors) ? res.motors : [];
                    renderBrandMotorListUI();
                    renderBrandPodiumsPage();
                    if (brandListPanel) brandListPanel.classList.add('open');
                    hideLoading();
                })
                .catch(function () {
                    brandMotors = [];
                    renderBrandMotorListUI();
                    clearBrandStage();
                    if (brandListPanel) brandListPanel.classList.add('open');
                    hideLoading();
                });
        }

        // Buka tirai merk dengan animasi ~1 detik (bisa dilewati)
        function openBrandCurtain(brandItem) {
            if (!brandItem) return;
            closeStationPanels();
            clearBrandStage(); // Bebaskan memori merk lama sebelum pindah merk
            if (inspectDrawer) inspectDrawer.classList.remove('open');

            const ref = curtainRefs[brandItem.key];
            if (!ref || currentMode === 'brand' || currentMode === 'inspect') {
                enterBrandRoom(brandItem, 'all');
                return;
            }

            currentMode = 'curtain_opening';
            if (welcomeCard) welcomeCard.classList.add('vs-minimized');
            showLoading('Membuka tirai ' + brandItem.label + '...', true);

            const targetPos = ref.booth.position.clone();
            const forward = new THREE.Vector3(0, 0, 1).applyQuaternion(ref.booth.quaternion);
            setCameraGoal(
                targetPos.clone().add(forward.multiplyScalar(5.2)).add(new THREE.Vector3(0, 2.5, 0)),
                targetPos.clone().add(new THREE.Vector3(0, 2.3, 0))
            );

            curtainAnim = {
                ref: ref,
                brand: brandItem,
                startTime: performance.now(),
                duration: 1000
            };
        }

        function finishCurtainAnimationImmediately() {
            if (!curtainAnim) return;
            const brand = curtainAnim.brand;
            const ref = curtainAnim.ref;
            curtainAnim = null;
            if (ref) {
                resetCurtainPose(ref);
            }
            enterBrandRoom(brand, 'all');
        }

        // Kembali ke Lobby Tirai Merk & bebaskan memori podium
        function returnToLobby() {
            curtainAnim = null;
            hideLoading();
            clearBrandStage();
            closeStationPanels();
            if (brandListPanel) brandListPanel.classList.remove('open');
            if (inspectDrawer) inspectDrawer.classList.remove('open');

            Object.values(curtainRefs).forEach(function (r) {
                resetCurtainPose(r);
            });

            lobbyGroup.visible = true;
            brandStageGroup.visible = false;
            currentMode = 'lobby';
            activeBrand = null;
            inspectedMotor = null;

            document.querySelectorAll('.vs-brand-pill').forEach(function (pill) {
                pill.classList.remove('active');
            });

            setCameraGoal(new THREE.Vector3(0, 3.8, 12.2), new THREE.Vector3(0, 2.2, -5.5));
            setZoneText('Lobby Tirai Merk');

            try {
                const url = new URL(window.location.href);
                url.searchParams.delete('menu');
                window.history.replaceState({}, '', url.toString());
            } catch (e) {}

            document.querySelectorAll('#mainMenu li').forEach(function (li) {
                const a = li.querySelector('a[data-vs-menu]');
                if (a) li.classList.toggle('active', a.dataset.vsMenu === 'beranda');
            });
        }

        function closeStationPanels() {
            ['vsStationCaraBeli', 'vsStationTentangKami', 'vsStationKontak'].forEach(function (id) {
                const p = document.getElementById(id);
                if (p) p.classList.remove('open');
            });
        }

        // Kompatibilitas navigasi menu header (Beranda, Motor, Cara Beli, Tentang, Kontak)
        window.vsNavigateMenu = function (menuKey) {
            closeStationPanels();
            if (menuKey === 'beranda' || menuKey === 'overview') {
                returnToLobby();
                return;
            }
            if (menuKey === 'motor') {
                const firstAvailable = curtainsData.find(function (c) { return c.unit_count > 0; }) || curtainsData[0];
                if (firstAvailable) openBrandCurtain(firstAvailable);
                return;
            }
            const panelMap = {
                'cara-beli': 'vsStationCaraBeli',
                'tentang-kami': 'vsStationTentangKami',
                'kontak': 'vsStationKontak'
            };
            const targetId = panelMap[menuKey];
            if (targetId) {
                const panel = document.getElementById(targetId);
                if (panel) panel.classList.add('open');
                if (welcomeCard) welcomeCard.classList.add('vs-minimized');
            }
        };

        document.querySelectorAll('a[data-vs-menu]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                window.vsNavigateMenu(this.dataset.vsMenu);
            });
        });

        // Event tombol HUD
        document.querySelectorAll('.vs-brand-pill').forEach(function (pill) {
            pill.addEventListener('click', function () {
                const key = this.dataset.brandKey;
                const found = curtainsData.find(function (c) { return c.key === key; });
                if (found) openBrandCurtain(found);
            });
        });

        const backToLobbyBtn = document.getElementById('vsBackToLobbyBtn');
        if (backToLobbyBtn) backToLobbyBtn.addEventListener('click', returnToLobby);

        if (skipCurtainBtn) skipCurtainBtn.addEventListener('click', finishCurtainAnimationImmediately);

        const closeWelcomeBtn = document.getElementById('vsCloseWelcomeBtn');
        if (closeWelcomeBtn && welcomeCard) {
            closeWelcomeBtn.addEventListener('click', function () {
                welcomeCard.classList.add('vs-minimized');
            });
        }

        const toggleHeroTextBtn = document.getElementById('vsToggleHeroTextBtn');
        if (toggleHeroTextBtn && welcomeCard) {
            toggleHeroTextBtn.addEventListener('click', function () {
                welcomeCard.classList.toggle('vs-minimized');
            });
        }

        const closeBrandListBtn = document.getElementById('vsCloseBrandListBtn');
        if (closeBrandListBtn && brandListPanel) {
            closeBrandListBtn.addEventListener('click', function () {
                brandListPanel.classList.remove('open');
            });
        }

        if (prevPageBtn) {
            prevPageBtn.addEventListener('click', function () {
                if (currentPage > 0) {
                    currentPage--;
                    renderBrandPodiumsPage();
                }
            });
        }

        if (nextPageBtn) {
            nextPageBtn.addEventListener('click', function () {
                const totalPages = Math.ceil(brandMotors.length / MAX_PODIUMS);
                if (currentPage < totalPages - 1) {
                    currentPage++;
                    renderBrandPodiumsPage();
                }
            });
        }

        function closeInspectToBrand() {
            inspectedMotor = null;
            if (inspectDrawer) inspectDrawer.classList.remove('open');
            if (activeBrand) {
                currentMode = 'brand';
                setCameraGoal(new THREE.Vector3(0, 4.6, 11.4), new THREE.Vector3(0, 1.1, -0.4));
                setZoneText('Ruang Merk: ' + activeBrand.label);
                if (brandListPanel) brandListPanel.classList.add('open');
            } else {
                returnToLobby();
            }
        }

        const closeInspectBtn = document.getElementById('vsCloseInspectBtn');
        if (closeInspectBtn) closeInspectBtn.addEventListener('click', closeInspectToBrand);

        const backToBrandBtn = document.getElementById('vsBackToBrandBtn');
        if (backToBrandBtn) backToBrandBtn.addEventListener('click', closeInspectToBrand);

        const rotateToggleBtn = document.getElementById('vsToggleRotateBtn');
        if (rotateToggleBtn) {
            rotateToggleBtn.addEventListener('click', function () {
                autoRotateInspected = !autoRotateInspected;
                this.classList.toggle('active', autoRotateInspected);
            });
        }

        // Tambah ke keranjang tunggal di header via /cart/sync-showroom
        const addToCart3dBtn = document.getElementById('vsAddToCart3dBtn');
        if (addToCart3dBtn) {
            addToCart3dBtn.addEventListener('click', function () {
                if (!inspectedMotor) return;
                const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                const csrfToken = csrfMeta ? csrfMeta.content : '';
                const formData = new FormData();
                formData.append('ids', inspectedMotor.id_produk);
                if (csrfToken) formData.append('_token', csrfToken);

                fetch(endpoints.syncCart || '/cart/sync-showroom', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {})
                    },
                    body: formData
                })
                    .then(function (r) { return r.ok ? r.json() : null; })
                    .then(function (data) {
                        if (!data) return;
                        if (typeof data.count === 'number') {
                            document.querySelectorAll('[data-header-cart-count]').forEach(function (el) {
                                el.textContent = data.count;
                            });
                        }
                        if (typeof data.total === 'number') {
                            document.querySelectorAll('[data-header-cart-total]').forEach(function (el) {
                                el.textContent = formatRp(data.total);
                            });
                        }
                        const orig = addToCart3dBtn.innerHTML;
                        addToCart3dBtn.innerHTML = '<i class="fa fa-check"></i> Masuk Keranjang';
                        setTimeout(function () { addToCart3dBtn.innerHTML = orig; }, 1400);
                    })
                    .catch(function () {});
            });
        }

        document.querySelectorAll('[data-close-station]').forEach(function (btn) {
            btn.addEventListener('click', closeStationPanels);
        });

        const resetCamBtn = document.getElementById('vsResetCamBtn');
        if (resetCamBtn) {
            resetCamBtn.addEventListener('click', function () {
                if (currentMode === 'lobby') {
                    setCameraGoal(new THREE.Vector3(0, 3.8, 12.2), new THREE.Vector3(0, 2.2, -5.5));
                } else if (currentMode === 'brand') {
                    setCameraGoal(new THREE.Vector3(0, 4.6, 11.4), new THREE.Vector3(0, 1.1, -0.4));
                }
            });
        }

        const curtainSideBtn = document.getElementById('vsCurtainSideBtn');
        const curtainSideLabel = document.getElementById('vsCurtainSideLabel');
        function syncCurtainSideLabel() {
            if (curtainSideLabel) {
                curtainSideLabel.textContent = curtainSide === 'right' ? 'Tirai: Kanan' : 'Tirai: Kiri';
            }
        }
        syncCurtainSideLabel();
        if (curtainSideBtn) {
            curtainSideBtn.addEventListener('click', function () {
                curtainSide = curtainSide === 'left' ? 'right' : 'left';
                try { localStorage.setItem('simora_curtain_side', curtainSide); } catch (e) {}
                syncCurtainSideLabel();
                buildLobbyCurtains();
                if (currentMode !== 'lobby') {
                    returnToLobby();
                }
            });
        }

        const fullscreenBtn = document.getElementById('vsFullscreenBtn');
        if (fullscreenBtn && heroSection) {
            fullscreenBtn.addEventListener('click', function () {
                if (!document.fullscreenElement) {
                    heroSection.requestFullscreen && heroSection.requestFullscreen().catch(function () {});
                } else {
                    document.exitFullscreen && document.exitFullscreen();
                }
            });
        }

        // Interaksi pointer (drag untuk geser sudut pandang, klik untuk buka tirai/inspeksi, wheel untuk zoom)
        const raycaster = new THREE.Raycaster();
        const mouse = new THREE.Vector2();
        let isDragging = false;
        let dragMoved = false;
        let prevPointer = { x: 0, y: 0 };

        renderer.domElement.addEventListener('pointerdown', function (e) {
            isDragging = true;
            dragMoved = false;
            prevPointer = { x: e.clientX, y: e.clientY };
        });

        window.addEventListener('pointermove', function (e) {
            if (!isDragging) return;
            const dx = e.clientX - prevPointer.x;
            const dy = e.clientY - prevPointer.y;
            if (Math.abs(dx) > 4 || Math.abs(dy) > 4) dragMoved = true;
            prevPointer = { x: e.clientX, y: e.clientY };

            camState.targetPos.x = Math.max(-12, Math.min(12, camState.targetPos.x - dx * 0.018));
            camState.targetPos.y = Math.max(1.8, Math.min(8.0, camState.targetPos.y + dy * 0.012));
        });

        window.addEventListener('pointerup', function (e) {
            if (!isDragging) return;
            isDragging = false;
            if (dragMoved) return;

            const rect = renderer.domElement.getBoundingClientRect();
            mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
            raycaster.setFromCamera(mouse, camera);

            if (currentMode === 'lobby') {
                const hits = raycaster.intersectObjects(clickableCurtains, false);
                if (hits.length > 0) {
                    const ud = hits[0].object.userData || {};
                    if (ud.type === 'cashier') {
                        window.location.href = endpoints.cart || '/keranjang';
                    } else if (ud.brand) {
                        openBrandCurtain(ud.brand);
                    }
                }
            } else if (currentMode === 'brand' || currentMode === 'inspect') {
                const hits = raycaster.intersectObjects(clickablePodiums, false);
                if (hits.length > 0 && hits[0].object.userData.motor) {
                    inspectMotorOnPodium(hits[0].object.userData.motor, hits[0].object.userData.podiumGroup);
                }
            }
        });

        renderer.domElement.addEventListener('wheel', function (e) {
            e.preventDefault();
            camState.targetPos.z = Math.max(4.5, Math.min(16.5, camState.targetPos.z + e.deltaY * 0.008));
        }, { passive: false });

        // Proyeksi label harga dengan clamping viewport + anti-tumpuk vertikal
        function updateProjectedPriceLabels() {
            if (!projectedLabels.length || currentMode !== 'brand') {
                projectedLabels.forEach(function (item) { item.el.style.display = 'none'; });
                return;
            }
            const width = container.clientWidth;
            const height = container.clientHeight;
            const placed = [];

            projectedLabels.forEach(function (item) {
                const v = item.worldPos.clone().project(camera);
                if (v.z > 1) {
                    item.el.style.display = 'none';
                    return;
                }
                let sx = (v.x * 0.5 + 0.5) * width;
                let sy = (-v.y * 0.5 + 0.5) * height;

                // Clamp agar label harga tidak terpotong di tepi layar
                sx = Math.max(96, Math.min(width - 96, sx));
                sy = Math.max(92, Math.min(height - 76, sy));

                // Hindari tumpukan dengan label lain
                for (let i = 0; i < placed.length; i++) {
                    const other = placed[i];
                    if (Math.abs(sx - other.x) < 155 && Math.abs(sy - other.y) < 48) {
                        sy = Math.max(92, other.y - 52);
                    }
                }
                placed.push({ x: sx, y: sy });

                item.el.style.display = 'flex';
                item.el.style.left = Math.round(sx) + 'px';
                item.el.style.top = Math.round(sy) + 'px';
            });
        }

        // Loop animasi utama
        function animate(now) {
            requestAnimationFrame(animate);

            // Animasi buka tirai ~1 detik (tirai dalam krem mengerut ke samping, gorden luar menyibak lembut)
            if (curtainAnim) {
                const elapsed = now - curtainAnim.startTime;
                const progress = Math.min(1, elapsed / curtainAnim.duration);
                const ease = 1 - Math.pow(1 - progress, 3);
                const ref = curtainAnim.ref;
                if (ref.leftPanel) ref.leftPanel.scale.x = Math.max(0.14, 1 - ease * 0.86);
                if (ref.rightPanel) ref.rightPanel.scale.x = Math.max(0.14, 1 - ease * 0.86);
                if (ref.leftOuter) {
                    ref.leftOuter.position.x = -ease * 0.22;
                    ref.leftOuter.rotation.y = ease * 0.16;
                }
                if (ref.rightOuter) {
                    ref.rightOuter.position.x = ease * 0.22;
                    ref.rightOuter.rotation.y = -ease * 0.16;
                }
                if (progress >= 1) {
                    finishCurtainAnimationImmediately();
                }
            }

            // Putar perlahan podium yang sedang diinspeksi
            if (currentMode === 'inspect' && autoRotateInspected && inspectedMotor) {
                brandStageGroup.children.forEach(function (podium) {
                    if (podium.userData && podium.userData.motor && podium.userData.motor.id_produk === inspectedMotor.id_produk) {
                        podium.rotation.y += 0.006;
                    }
                });
            }

            camState.pos.lerp(camState.targetPos, 0.08);
            camState.look.lerp(camState.targetLook, 0.08);
            camera.position.copy(camState.pos);
            camera.lookAt(camState.look);

            updateProjectedPriceLabels();
            renderer.render(scene, camera);
        }

        window.addEventListener('resize', function () {
            if (!container) return;
            const w = Math.max(1, container.clientWidth);
            const h = Math.max(1, container.clientHeight);
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
            renderer.setSize(w, h);
        });

        buildLobbyCurtains();
        brandStageGroup.visible = false;
        animate(performance.now());

        // Cek query ?menu= saat pertama kali dibuka
        const initMenu = new URLSearchParams(window.location.search).get('menu');
        if (initMenu) {
            window.vsNavigateMenu(initMenu);
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initVirtualShowroom);
    } else {
        initVirtualShowroom();
    }
})();
