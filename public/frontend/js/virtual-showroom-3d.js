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

        // Three.js Scene (Warna arsitektural netral-hangat, TIDAK terlalu putih, bayangan tegas)
        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0x1e2430);
        scene.fog = new THREE.Fog(0x1e2430, 26, 60);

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
        renderer.toneMappingExposure = 1.02;
        container.innerHTML = '';
        container.appendChild(renderer.domElement);

        // Pencahayaan seimbang agar lantai & dinding punya gradasi bayangan nyata
        const ambientLight = new THREE.AmbientLight(0xf1f5f9, 0.45);
        scene.add(ambientLight);

        const hemiLight = new THREE.HemisphereLight(0xf8fafc, 0x334155, 0.45);
        hemiLight.position.set(0, 14, 0);
        scene.add(hemiLight);

        const keyLight = new THREE.DirectionalLight(0xffffff, 1.05);
        keyLight.position.set(8, 15, 11);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 2048;
        keyLight.shadow.mapSize.height = 2048;
        keyLight.shadow.camera.near = 1;
        keyLight.shadow.camera.far = 45;
        keyLight.shadow.camera.left = -18;
        keyLight.shadow.camera.right = 18;
        keyLight.shadow.camera.top = 14;
        keyLight.shadow.camera.bottom = -14;
        keyLight.shadow.bias = -0.0006;
        scene.add(keyLight);

        const rimLight = new THREE.DirectionalLight(0xfee2e2, 0.32);
        rimLight.position.set(-10, 9, -8);
        scene.add(rimLight);

        // Tekstur lantai berpola ubin showroom abu-gelap (tidak silau putih)
        function createFloorTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 512;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#333b48';
            ctx.fillRect(0, 0, 512, 512);
            ctx.strokeStyle = '#262d38';
            ctx.lineWidth = 4;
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

        // Tekstur dinding panel arsitektural abu-hangat + garis aksen merah SIMORA
        function createWallTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 256;
            const ctx = c.getContext('2d');
            const grad = ctx.createLinearGradient(0, 0, 0, 256);
            grad.addColorStop(0, '#475569');
            grad.addColorStop(0.6, '#64748b');
            grad.addColorStop(1, '#334155');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 512, 256);
            ctx.fillStyle = '#dc2626';
            ctx.fillRect(0, 224, 512, 10);
            ctx.strokeStyle = 'rgba(15, 23, 42, 0.25)';
            ctx.lineWidth = 3;
            for (let x = 0; x <= 512; x += 128) {
                ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, 224); ctx.stroke();
            }
            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.repeat.set(4, 1);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Bangun ruang showroom TANPA pilar penghalang
        const roomGroup = new THREE.Group();
        const floor = new THREE.Mesh(
            new THREE.PlaneGeometry(42, 34),
            new THREE.MeshStandardMaterial({ map: createFloorTexture(), roughness: 0.45, metalness: 0.15 })
        );
        floor.rotation.x = -Math.PI / 2;
        floor.receiveShadow = true;
        roomGroup.add(floor);

        const wallMat = new THREE.MeshStandardMaterial({ map: createWallTexture(), roughness: 0.72, metalness: 0.08 });
        const backWall = new THREE.Mesh(new THREE.PlaneGeometry(42, 11), wallMat);
        backWall.position.set(0, 5.5, -13);
        backWall.receiveShadow = true;
        roomGroup.add(backWall);

        const leftWall = new THREE.Mesh(new THREE.PlaneGeometry(34, 11), wallMat);
        leftWall.position.set(-21, 5.5, 4);
        leftWall.rotation.y = Math.PI / 2;
        leftWall.receiveShadow = true;
        roomGroup.add(leftWall);

        const rightWall = new THREE.Mesh(new THREE.PlaneGeometry(34, 11), wallMat);
        rightWall.position.set(21, 5.5, 4);
        rightWall.rotation.y = -Math.PI / 2;
        rightWall.receiveShadow = true;
        roomGroup.add(rightWall);

        // Karpet aksen merah tengah (identitas SIMORA)
        const runner = new THREE.Mesh(
            new THREE.PlaneGeometry(3.2, 18),
            new THREE.MeshStandardMaterial({ color: 0x991b1b, roughness: 0.85, metalness: 0.02 })
        );
        runner.rotation.x = -Math.PI / 2;
        runner.position.set(0, 0.015, 2);
        runner.receiveShadow = true;
        roomGroup.add(runner);
        scene.add(roomGroup);

        // Grup dinamis: Lobby Tirai vs Ruang Podium Merk
        const lobbyGroup = new THREE.Group();
        const brandStageGroup = new THREE.Group();
        scene.add(lobbyGroup);
        scene.add(brandStageGroup);

        const clickableCurtains = [];
        const clickablePodiums = [];
        const curtainRefs = {};
        let projectedLabels = []; // { worldPos, motor, el }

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

        // Bangun 6 Tirai Merk melengkung lembut di Lobby (gorden 2 lapis berlipat dengan tie-back)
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
            const radius = 11.2;
            const spreadAngle = Math.min(Math.PI * 0.68, count * 0.24);
            const curtainHeight = 3.92;
            const rodY = 4.10;

            list.forEach(function (item, idx) {
                const t = count > 1 ? (idx / (count - 1)) - 0.5 : 0;
                const angle = t * spreadAngle;
                const x = Math.sin(angle) * radius;
                const z = -Math.cos(angle) * radius + 3.2;
                const hasUnits = item.unit_count > 0;

                const booth = new THREE.Group();
                booth.position.set(x, 0, z);
                booth.rotation.y = -angle;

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
                if (hits.length > 0 && hits[0].object.userData.brand) {
                    openBrandCurtain(hits[0].object.userData.brand);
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
