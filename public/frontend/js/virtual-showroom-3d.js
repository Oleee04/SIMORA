/**
 * SIMORA - Virtual Showroom 3D Premium (Dark Architectural Edition)
 * - 6 Tirai Pintu Showroom menempel rata di tembok belakang (3 kiri kasir, 3 kanan kasir)
 * - Kain velvet merah tua berlipat bergelombang + kusen LED + cahaya hangat dari dalam + lightbox merk
 * - Hover tirai: sedikit terbuka + kusen menyala + kursor pointer; Klik: buka halus + kamera maju
 * - Merk tanpa unit: tirai abu gelap, lampu redup, label "Belum ada unit"
 * - Tema gelap elegan charcoal/hitam, aksen merah SIMORA & putih, lantai epoxy reflektif, plafon linear LED
 * - Pencahayaan ACES Filmic + sRGB + selective bloom tipis pada LED & lightbox (60 FPS)
 * - Meja kasir di tengah dengan logo SIMORA menyala + 2 motor display di podium berputar
 * - Seluruh fungsi existing tetap utuh: klik tirai/motor, menu merk 2D, DB count, drag/zoom/Reset Kamera
 */
(function () {
    'use strict';

    function formatRp(num) {
        return 'Rp ' + Math.round(Number(num) || 0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function disposeObject3D(root) {
        if (!root) return;
        const disposedGeos = new Set();
        const disposedMats = new Set();
        const disposedTexs = new Set();
        root.traverse(function (obj) {
            if (obj.geometry && typeof obj.geometry.dispose === 'function' && !disposedGeos.has(obj.geometry)) {
                disposedGeos.add(obj.geometry);
                obj.geometry.dispose();
            }
            if (obj.material) {
                const mats = Array.isArray(obj.material) ? obj.material : [obj.material];
                mats.forEach(function (mat) {
                    if (!mat || disposedMats.has(mat)) return;
                    disposedMats.add(mat);
                    ['map', 'normalMap', 'roughnessMap', 'metalnessMap', 'aoMap', 'emissiveMap'].forEach(function (k) {
                        if (mat[k] && typeof mat[k].dispose === 'function' && !disposedTexs.has(mat[k])) {
                            disposedTexs.add(mat[k]);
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
        const BACK_WALL_Z = -12.0;
        const ROOM_HALF_W = 18.0;
        const CEILING_Y = 8.4;

        let currentMode = 'lobby'; // 'lobby' | 'hero_inspect' | 'curtain_opening' | 'brand' | 'inspect'
        let activeBrand = null;
        let activeSubMerk = 'all';
        let brandMotors = [];
        let currentPage = 0;
        let inspectedMotor = null;
        let autoRotateInspected = true;
        let curtainAnim = null;
        let hoveredCurtainKey = null;
        let hoveredCashier = false;
        let hoveredHeroMotor = false;
        let introAnim = null;
        const HERO_CENTER = new THREE.Vector3(0, 0.95, -3.8);
        const heroOrbit = { yaw: 0.48, pitch: 0.24, radius: 3.7 };
        let heroDisplayRef = null; // { podium, modelHolder, spotLight, ringMat, hoverAmount }

        // =========================================================================
        // 1. SCENE, CAMERA, RENDERER (ACES Filmic + sRGB + Soft Shadow)
        // =========================================================================
        const scene = new THREE.Scene();
        scene.background = new THREE.Color(0x0b0d12);
        scene.fog = new THREE.FogExp2(0x0b0d12, 0.015);

        const initW = Math.max(1, container.clientWidth);
        const initH = Math.max(1, container.clientHeight);
        const camera = new THREE.PerspectiveCamera(46, initW / initH, 0.1, 90);

        const renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
        renderer.setSize(initW, initH);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        renderer.outputEncoding = THREE.sRGBEncoding;
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 0.98;
        renderer.physicallyCorrectLights = false;
        container.innerHTML = '';
        container.appendChild(renderer.domElement);

        // Environment Map studio gelap mewah (strip refleksi ramping agar krom & cat motor berkilau tanpa membuat lantai/tirai pucat)
        try {
            const pmremGenerator = new THREE.PMREMGenerator(renderer);
            pmremGenerator.compileEquirectangularShader();
            const envScene = new THREE.Scene();
            envScene.background = new THREE.Color(0x040508);
            const envStripMat = new THREE.MeshBasicMaterial({ color: 0xd8e0ec });
            const envRedMat = new THREE.MeshBasicMaterial({ color: 0x991b1b });
            [-3.8, 3.8].forEach(function (ex) {
                const strip = new THREE.Mesh(new THREE.PlaneGeometry(7.5, 0.45), envStripMat);
                strip.position.set(ex, 6.5, 0);
                strip.rotation.x = Math.PI / 2;
                envScene.add(strip);
            });
            const sideLightL = new THREE.Mesh(new THREE.PlaneGeometry(8, 0.65), envStripMat);
            sideLightL.position.set(-9, 3.0, 0);
            sideLightL.rotation.y = Math.PI / 2;
            envScene.add(sideLightL);

            const sideLightR = new THREE.Mesh(new THREE.PlaneGeometry(8, 0.55), envRedMat);
            sideLightR.position.set(9, 2.8, 0);
            sideLightR.rotation.y = -Math.PI / 2;
            envScene.add(sideLightR);

            const envRT = pmremGenerator.fromScene(envScene, 0.04);
            scene.environment = envRT.texture;
            pmremGenerator.dispose();
        } catch (e) {}

        // Hitung posisi kamera lobby adaptif (6 tirai utuh di desktop, menyesuaikan di HP)
        function getLobbyCameraPreset() {
            const aspect = Math.max(0.55, camera.aspect || 1.6);
            const vFovRad = THREE.MathUtils.degToRad(camera.fov);
            const hTan = Math.tan(vFovRad / 2) * aspect;
            // Rentang 6 tirai di tembok belakang: x = -12.8 .. +12.8 (setengah lebar = 13.4 termasuk margin)
            const neededDist = 13.6 / hTan;
            const zPos = Math.max(7.2, Math.min(15.2, BACK_WALL_Z + neededDist));
            const yPos = aspect < 1.0 ? 4.3 : 3.55;
            return {
                pos: new THREE.Vector3(0, yPos, zPos),
                look: new THREE.Vector3(0, 2.55, BACK_WALL_Z)
            };
        }

        // =========================================================================
        // 2. PENCAHAYAAN (Ambient rendah, 1 key light soft-shadow, spotlight dramatis)
        // =========================================================================
        const ambientLight = new THREE.AmbientLight(0xcbd5e1, 0.15);
        scene.add(ambientLight);

        const hemiLight = new THREE.HemisphereLight(0xe2e8f0, 0x05070a, 0.16);
        hemiLight.position.set(0, CEILING_Y, 0);
        scene.add(hemiLight);

        // Satu-satunya lampu penghasil bayangan agar performa tetap stabil 60 FPS
        const keyLight = new THREE.DirectionalLight(0xfff7ed, 0.62);
        keyLight.position.set(4, 11, 10);
        keyLight.castShadow = true;
        keyLight.shadow.mapSize.width = 2048;
        keyLight.shadow.mapSize.height = 2048;
        keyLight.shadow.camera.near = 1;
        keyLight.shadow.camera.far = 42;
        keyLight.shadow.camera.left = -18;
        keyLight.shadow.camera.right = 18;
        keyLight.shadow.camera.top = 12;
        keyLight.shadow.camera.bottom = -12;
        keyLight.shadow.bias = -0.0005;
        scene.add(keyLight);

        // Rim light merah halus dari belakang atas untuk siluet showroom premium
        const rimLight = new THREE.DirectionalLight(0xef4444, 0.22);
        rimLight.position.set(-10, 7, -6);
        scene.add(rimLight);

        // =========================================================================
        // 3. TEKSTUR PROSEDURAL & SELECTIVE BLOOM HALO (Tanpa Post-Processing Berat)
        // =========================================================================
        function createGlowTexture(innerRgba, midRgba) {
            const c = document.createElement('canvas');
            c.width = 128;
            c.height = 128;
            const ctx = c.getContext('2d');
            const g = ctx.createRadialGradient(64, 64, 4, 64, 64, 64);
            g.addColorStop(0, innerRgba || 'rgba(255,255,255,0.85)');
            g.addColorStop(0.4, midRgba || 'rgba(255,255,255,0.22)');
            g.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = g;
            ctx.fillRect(0, 0, 128, 128);
            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        const redBloomTex = createGlowTexture('rgba(239,68,68,0.65)', 'rgba(220,38,38,0.16)');
        const whiteBloomTex = createGlowTexture('rgba(255,255,255,0.55)', 'rgba(226,232,240,0.14)');
        const warmGlowTex = createGlowTexture('rgba(255,214,153,0.95)', 'rgba(234,138,52,0.38)');

        // Tekstur kain velvet mewah (merah marun gelap bergradasi lipatan atau charcoal gelap)
        function createVelvetTexture(hasUnits) {
            const c = document.createElement('canvas');
            c.width = 256;
            c.height = 256;
            const ctx = c.getContext('2d');
            const base = hasUnits ? '#5c0810' : '#1b2029';
            const deep = hasUnits ? '#310308' : '#0f1218';
            const ridge = hasUnits ? '#82101b' : '#2a313e';

            ctx.fillStyle = base;
            ctx.fillRect(0, 0, 256, 256);

            // Gradasi lipatan velvet vertikal agar kedalaman kain terasa nyata
            for (let x = 0; x < 256; x += 28) {
                const g = ctx.createLinearGradient(x, 0, x + 28, 0);
                g.addColorStop(0, deep);
                g.addColorStop(0.5, ridge);
                g.addColorStop(1, deep);
                ctx.fillStyle = g;
                ctx.globalAlpha = 0.62;
                ctx.fillRect(x, 0, 28, 256);
            }
            ctx.globalAlpha = 1;

            // Bayangan halus di bagian bawah & atas dekat rel
            const vg = ctx.createLinearGradient(0, 0, 0, 256);
            vg.addColorStop(0, 'rgba(0,0,0,0.45)');
            vg.addColorStop(0.18, 'rgba(0,0,0,0)');
            vg.addColorStop(0.82, 'rgba(0,0,0,0)');
            vg.addColorStop(1, 'rgba(0,0,0,0.48)');
            ctx.fillStyle = vg;
            ctx.fillRect(0, 0, 256, 256);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Tekstur dek podium karbon-hitam elegan untuk turntable motor unggulan
        function createCarbonDeckTexture() {
            const c = document.createElement('canvas');
            c.width = 256;
            c.height = 256;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#090b10';
            ctx.fillRect(0, 0, 256, 256);

            // Cincin konsentris halus pada meja putar podium
            ctx.strokeStyle = 'rgba(255,255,255,0.05)';
            ctx.lineWidth = 2;
            [40, 76, 108].forEach(function (r) {
                ctx.beginPath();
                ctx.arc(128, 128, r, 0, Math.PI * 2);
                ctx.stroke();
            });
            ctx.strokeStyle = 'rgba(220,38,38,0.28)';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.arc(128, 128, 118, 0, Math.PI * 2);
            ctx.stroke();

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Lantai epoxy gelap mengkilap dengan nat halus
        function createDarkEpoxyFloorTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 512;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#0b0e14';
            ctx.fillRect(0, 0, 512, 512);

            const grad = ctx.createLinearGradient(0, 0, 512, 512);
            grad.addColorStop(0, 'rgba(255,255,255,0.025)');
            grad.addColorStop(0.5, 'rgba(0,0,0,0.06)');
            grad.addColorStop(1, 'rgba(255,255,255,0.02)');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 512, 512);

            ctx.strokeStyle = '#05070b';
            ctx.lineWidth = 2;
            for (let i = 0; i <= 512; i += 128) {
                ctx.beginPath(); ctx.moveTo(i, 0); ctx.lineTo(i, 512); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(0, i); ctx.lineTo(512, i); ctx.stroke();
            }
            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(9, 8);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Tembok panel charcoal arsitektural gelap (tanpa garis hijau-biru)
        function createDarkPanelWallTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 256;
            const ctx = c.getContext('2d');
            const grad = ctx.createLinearGradient(0, 0, 0, 256);
            grad.addColorStop(0, '#12161e');
            grad.addColorStop(0.55, '#191e28');
            grad.addColorStop(1, '#10131a');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, 512, 256);

            // Garis panel arsitektural gelap
            ctx.strokeStyle = 'rgba(0, 0, 0, 0.55)';
            ctx.lineWidth = 3;
            for (let x = 0; x <= 512; x += 64) {
                ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, 256); ctx.stroke();
            }
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.04)';
            ctx.lineWidth = 1;
            for (let x = 2; x <= 512; x += 64) {
                ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, 256); ctx.stroke();
            }
            // Garis horizontal panel bawah
            ctx.strokeStyle = 'rgba(0, 0, 0, 0.65)';
            ctx.lineWidth = 4;
            ctx.beginPath(); ctx.moveTo(0, 200); ctx.lineTo(512, 200); ctx.stroke();

            const tex = new THREE.CanvasTexture(c);
            tex.wrapS = THREE.RepeatWrapping;
            tex.repeat.set(6, 1);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Papan nama utama tembok belakang (ukuran & padding pas, TIDAK terpotong)
        function createHeroHeaderSignTexture() {
            const c = document.createElement('canvas');
            c.width = 1024;
            c.height = 200;
            const ctx = c.getContext('2d');

            ctx.fillStyle = '#0d1017';
            ctx.fillRect(0, 0, 1024, 200);

            // Border merah SIMORA elegan
            ctx.strokeStyle = '#dc2626';
            ctx.lineWidth = 6;
            ctx.strokeRect(10, 10, 1004, 180);

            // Aksen garis putih halus dalam
            ctx.strokeStyle = 'rgba(255,255,255,0.16)';
            ctx.lineWidth = 2;
            ctx.strokeRect(20, 20, 984, 160);

            // Teks utama dengan margin aman
            ctx.fillStyle = '#ffffff';
            ctx.font = '900 62px Montserrat, Arial, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('SHOWROOM MOTOR SIMORA', 512, 78);

            // Subjudul jelas & tidak mepet tepi
            ctx.fillStyle = '#f87171';
            ctx.font = '700 28px Inter, Arial, sans-serif';
            ctx.fillText('VIRTUAL SHOWROOM 3D  •  UNIT TERVERIFIKASI & BERGARANSI', 512, 144);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Logo SIMORA menyala untuk bagian depan meja kasir
        function createCashierLogoTexture() {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 180;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#0a0c11';
            ctx.fillRect(0, 0, 512, 180);

            // Glow halus di belakang teks SIMORA
            const glow = ctx.createRadialGradient(256, 78, 12, 256, 78, 180);
            glow.addColorStop(0, 'rgba(220,38,38,0.45)');
            glow.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = glow;
            ctx.fillRect(0, 0, 512, 180);

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.font = '900 72px Montserrat, Arial, sans-serif';
            ctx.fillStyle = '#ffffff';
            ctx.fillText('SIMORA', 256, 74);

            // Garis aksen merah menyala
            ctx.fillStyle = '#ef4444';
            ctx.fillRect(116, 114, 280, 5);

            ctx.fillStyle = '#e2e8f0';
            ctx.font = '700 22px Inter, Arial, sans-serif';
            ctx.fillText('KASIR & RESEPSIONIS  •  KLIK BAYAR', 256, 146);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Lightbox papan nama merk tepat di atas setiap tirai (besar, tajam, kontras tinggi)
        function createCurtainLightboxTexture(label, unitCount) {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 176;
            const ctx = c.getContext('2d');
            const hasUnits = unitCount > 0;

            ctx.fillStyle = hasUnits ? '#11151f' : '#14171d';
            ctx.fillRect(0, 0, 512, 176);

            // Top bar aksen merah (aktif) atau abu gelap (kosong)
            ctx.fillStyle = hasUnits ? '#dc2626' : '#374151';
            ctx.fillRect(0, 0, 512, 12);

            ctx.strokeStyle = hasUnits ? 'rgba(255,255,255,0.55)' : 'rgba(148,163,184,0.25)';
            ctx.lineWidth = 4;
            ctx.strokeRect(6, 16, 500, 154);

            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillStyle = hasUnits ? '#ffffff' : '#94a3b8';
            const fontSize = label.length > 10 ? 44 : 54;
            ctx.font = '900 ' + fontSize + 'px Montserrat, Arial, sans-serif';
            ctx.fillText(label.toUpperCase(), 256, 74);

            ctx.fillStyle = hasUnits ? '#86efac' : '#9ca3af';
            ctx.font = '700 28px Inter, Arial, sans-serif';
            ctx.fillText(hasUnits ? (unitCount + ' Unit Tersedia') : 'Belum ada unit', 256, 134);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // =========================================================================
        // 4. ARSITEKTUR RUANGAN SHOWROOM PREMIUM GELAP (Charcoal, Hitam, LED Merah/Putih)
        // =========================================================================
        const roomGroup = new THREE.Group();

        // Lantai epoxy gelap mengkilap (envMapIntensity dijaga rendah agar tetap hitam mewah & tidak pucat)
        const floorMat = new THREE.MeshStandardMaterial({
            map: createDarkEpoxyFloorTexture(),
            roughness: 0.28,
            metalness: 0.22,
            envMapIntensity: 0.28
        });
        const floor = new THREE.Mesh(new THREE.PlaneGeometry(36, 30), floorMat);
        floor.rotation.x = -Math.PI / 2;
        floor.position.set(0, 0, 3);
        floor.receiveShadow = true;
        roomGroup.add(floor);

        // Garis LED tipis di lantai menggantikan garis kuning bengkel
        const floorLedWhiteMat = new THREE.MeshBasicMaterial({ color: 0xf8fafc });
        const floorLedRedMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });
        const floorBloomRedMat = new THREE.MeshBasicMaterial({
            map: redBloomTex,
            transparent: true,
            opacity: 0.35,
            blending: THREE.AdditiveBlending,
            depthWrite: false
        });

        // Garis LED sejajar menuju kasir & sepanjang depan tirai
        [-2.4, 2.4].forEach(function (lx) {
            const strip = new THREE.Mesh(new THREE.PlaneGeometry(0.055, 16.0), floorLedWhiteMat);
            strip.rotation.x = -Math.PI / 2;
            strip.position.set(lx, 0.008, -2.5);
            roomGroup.add(strip);
        });
        const frontCurtainLed = new THREE.Mesh(new THREE.PlaneGeometry(26.4, 0.06), floorLedRedMat);
        frontCurtainLed.rotation.x = -Math.PI / 2;
        frontCurtainLed.position.set(0, 0.009, BACK_WALL_Z + 1.35);
        roomGroup.add(frontCurtainLed);

        const frontCurtainLedBloom = new THREE.Mesh(new THREE.PlaneGeometry(27.0, 0.65), floorBloomRedMat);
        frontCurtainLedBloom.rotation.x = -Math.PI / 2;
        frontCurtainLedBloom.position.set(0, 0.007, BACK_WALL_Z + 1.35);
        roomGroup.add(frontCurtainLedBloom);

        // Tembok panel charcoal gelap
        const wallMat = new THREE.MeshStandardMaterial({
            map: createDarkPanelWallTexture(),
            roughness: 0.72,
            metalness: 0.12,
            envMapIntensity: 0.22
        });

        const backWall = new THREE.Mesh(new THREE.PlaneGeometry(36, CEILING_Y), wallMat);
        backWall.position.set(0, CEILING_Y / 2, BACK_WALL_Z);
        backWall.receiveShadow = true;
        roomGroup.add(backWall);

        const leftWall = new THREE.Mesh(new THREE.PlaneGeometry(30, CEILING_Y), wallMat);
        leftWall.position.set(-ROOM_HALF_W, CEILING_Y / 2, 3);
        leftWall.rotation.y = Math.PI / 2;
        leftWall.receiveShadow = true;
        roomGroup.add(leftWall);

        const rightWall = new THREE.Mesh(new THREE.PlaneGeometry(30, CEILING_Y), wallMat);
        rightWall.position.set(ROOM_HALF_W, CEILING_Y / 2, 3);
        rightWall.rotation.y = -Math.PI / 2;
        rightWall.receiveShadow = true;
        roomGroup.add(rightWall);

        // Strip LED tipis horizontal di tembok belakang & dinding samping
        const backTopLed = new THREE.Mesh(new THREE.BoxGeometry(34.5, 0.06, 0.05), floorLedRedMat);
        backTopLed.position.set(0, 5.65, BACK_WALL_Z + 0.04);
        roomGroup.add(backTopLed);

        const backTopBloom = new THREE.Mesh(new THREE.PlaneGeometry(35.0, 0.45), floorBloomRedMat);
        backTopBloom.position.set(0, 5.65, BACK_WALL_Z + 0.07);
        roomGroup.add(backTopBloom);

        [-ROOM_HALF_W + 0.05, ROOM_HALF_W - 0.05].forEach(function (wx) {
            const rotY = wx < 0 ? Math.PI / 2 : -Math.PI / 2;
            const sideLed = new THREE.Mesh(new THREE.PlaneGeometry(26, 0.055), floorLedRedMat);
            sideLed.position.set(wx, 5.65, 2.0);
            sideLed.rotation.y = rotY;
            roomGroup.add(sideLed);

            const sideBaseLed = new THREE.Mesh(new THREE.PlaneGeometry(26, 0.045), floorLedWhiteMat);
            sideBaseLed.position.set(wx, 0.14, 2.0);
            sideBaseLed.rotation.y = rotY;
            roomGroup.add(sideBaseLed);
        });

        // Papan Utama "SHOWROOM MOTOR SIMORA" (teks utuh, tidak terpotong, glow tipis)
        const heroSignFrame = new THREE.Mesh(
            new THREE.BoxGeometry(11.4, 2.1, 0.14),
            new THREE.MeshStandardMaterial({ color: 0x090b10, roughness: 0.3, metalness: 0.7 })
        );
        heroSignFrame.position.set(0, 6.85, BACK_WALL_Z + 0.07);
        roomGroup.add(heroSignFrame);

        const heroSignFace = new THREE.Mesh(
            new THREE.PlaneGeometry(11.1, 1.92),
            new THREE.MeshBasicMaterial({ map: createHeroHeaderSignTexture() })
        );
        heroSignFace.position.set(0, 6.85, BACK_WALL_Z + 0.15);
        roomGroup.add(heroSignFace);

        const heroSignHalo = new THREE.Mesh(
            new THREE.PlaneGeometry(12.2, 2.6),
            new THREE.MeshBasicMaterial({
                map: redBloomTex,
                transparent: true,
                opacity: 0.28,
                blending: THREE.AdditiveBlending,
                depthWrite: false
            })
        );
        heroSignHalo.position.set(0, 6.85, BACK_WALL_Z + 0.16);
        roomGroup.add(heroSignHalo);

        // Plafon gelap elegan + lampu linear LED (BUKAN grid putih)
        const ceilingMat = new THREE.MeshStandardMaterial({ color: 0x0d1017, roughness: 0.88, metalness: 0.08 });
        const ceiling = new THREE.Mesh(new THREE.PlaneGeometry(36, 30), ceilingMat);
        ceiling.rotation.x = Math.PI / 2;
        ceiling.position.set(0, CEILING_Y, 3);
        roomGroup.add(ceiling);

        // Lampu linear plafon dengan housing gelap & bloom tipis
        const linearHousingGeo = new THREE.BoxGeometry(10.5, 0.08, 0.16);
        const linearHousingMat = new THREE.MeshStandardMaterial({ color: 0x181c24, roughness: 0.4, metalness: 0.6 });
        const linearGlowGeo = new THREE.PlaneGeometry(10.3, 0.10);
        const linearHaloGeo = new THREE.PlaneGeometry(11.2, 0.75);
        const linearHaloMat = new THREE.MeshBasicMaterial({
            map: whiteBloomTex,
            transparent: true,
            opacity: 0.34,
            blending: THREE.AdditiveBlending,
            depthWrite: false
        });

        [-8.0, -2.5, 3.0].forEach(function (lz) {
            [-7.2, 7.2].forEach(function (lx) {
                const bar = new THREE.Mesh(linearHousingGeo, linearHousingMat);
                bar.position.set(lx, CEILING_Y - 0.05, lz);
                roomGroup.add(bar);

                const strip = new THREE.Mesh(linearGlowGeo, floorLedWhiteMat);
                strip.rotation.x = Math.PI / 2;
                strip.position.set(lx, CEILING_Y - 0.095, lz);
                roomGroup.add(strip);

                const halo = new THREE.Mesh(linearHaloGeo, linearHaloMat);
                halo.rotation.x = Math.PI / 2;
                halo.position.set(lx, CEILING_Y - 0.10, lz);
                roomGroup.add(halo);
            });
        });

        scene.add(roomGroup);

        // =========================================================================
        // 5. GRUP DINAMIS: LOBBY (6 Tirai Tembok + Kasir Tengah + 2 Podium Display)
        // =========================================================================
        const lobbyGroup = new THREE.Group();
        const brandStageGroup = new THREE.Group();
        scene.add(lobbyGroup);
        scene.add(brandStageGroup);

        const clickableCurtains = [];
        const clickablePodiums = [];
        const curtainRefs = {};
        let projectedLabels = [];

        // Helper geometry kain velvet berlipat bergelombang (dipakai ulang untuk performa 60 FPS)
        function createVelvetCurtainGeometry(halfWidth, height, side) {
            const geo = new THREE.PlaneGeometry(halfWidth, height, 20, 14);
            const pos = geo.attributes.position;
            for (let i = 0; i < pos.count; i++) {
                const px = pos.getX(i);
                const py = pos.getY(i);
                // u = 0 di sisi luar (pivot), u = 1 di tengah pertemuan tirai
                const u = side < 0
                    ? (px + halfWidth / 2) / halfWidth
                    : (halfWidth / 2 - px) / halfWidth;
                // v = 0 menyentuh lantai (y = 0), v = 1 di rel atas
                const v = (py + height / 2) / height;

                const localX = side < 0 ? (u * halfWidth) : (-u * halfWidth);
                const localY = v * height;
                // Lipatan velvet bergelombang dalam & lembut
                const wave1 = Math.sin(u * Math.PI * 9) * (0.105 + (1 - v) * 0.025);
                const wave2 = Math.sin(u * Math.PI * 18 + 0.5) * 0.022;
                const localZ = wave1 + wave2;

                pos.setXYZ(i, localX, localY, localZ);
            }
            geo.computeVertexNormals();
            return geo;
        }

        // Tekstur stiker samping Honda BeAT (Hitam Doff + grafis merah-silver + tulisan BEAT)
        function createBeatSideDecalTexture(isRight) {
            const c = document.createElement('canvas');
            c.width = 512;
            c.height = 256;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#14171d';
            ctx.fillRect(0, 0, 512, 256);

            ctx.save();
            if (!isRight) {
                ctx.translate(512, 0);
                ctx.scale(-1, 1);
            }
            // Strip grafis silver metalik
            ctx.fillStyle = '#64748b';
            ctx.beginPath();
            ctx.moveTo(40, 48);
            ctx.lineTo(395, 165);
            ctx.lineTo(340, 205);
            ctx.lineTo(25, 86);
            ctx.closePath();
            ctx.fill();

            // Strip tajam merah Honda
            ctx.fillStyle = '#dc2626';
            ctx.beginPath();
            ctx.moveTo(55, 36);
            ctx.lineTo(360, 148);
            ctx.lineTo(310, 178);
            ctx.lineTo(42, 66);
            ctx.closePath();
            ctx.fill();
            ctx.restore();

            // Tulisan BEAT putih miring tajam
            ctx.save();
            ctx.translate(215, 108);
            ctx.rotate(isRight ? 0.34 : -0.34);
            ctx.fillStyle = '#ffffff';
            ctx.font = 'italic 900 54px Montserrat, Arial, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('BEAT', 0, 0);
            ctx.restore();

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Tekstur stiker tameng depan Honda (Hitam Doff + grafis merah-silver + HONDA)
        function createBeatFrontDecalTexture() {
            const c = document.createElement('canvas');
            c.width = 256;
            c.height = 256;
            const ctx = c.getContext('2d');
            ctx.fillStyle = '#14171d';
            ctx.fillRect(0, 0, 256, 256);

            ctx.fillStyle = '#475569';
            ctx.beginPath();
            ctx.moveTo(18, 95);
            ctx.lineTo(225, 155);
            ctx.lineTo(180, 195);
            ctx.lineTo(12, 138);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#dc2626';
            ctx.beginPath();
            ctx.moveTo(30, 82);
            ctx.lineTo(215, 135);
            ctx.lineTo(175, 158);
            ctx.lineTo(24, 106);
            ctx.closePath();
            ctx.fill();

            ctx.fillStyle = '#ffffff';
            ctx.font = '900 28px Montserrat, Arial, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('HONDA', 128, 72);

            const tex = new THREE.CanvasTexture(c);
            tex.encoding = THREE.sRGBEncoding;
            return tex;
        }

        // Helper motor matic Honda BeAT 3D Hitam Doff + Grafis Merah-Silver (presisi sesuai foto referensi)
        function createShowroomDisplayBike() {
            const bike = new THREE.Group();

            // Material PBR realistis sesuai Honda BeAT Matte Black
            const matteBlackMat = new THREE.MeshStandardMaterial({ color: 0x161920, roughness: 0.44, metalness: 0.25, envMapIntensity: 0.75 });
            const glossBlackMat = new THREE.MeshStandardMaterial({ color: 0x0d1016, roughness: 0.18, metalness: 0.55, envMapIntensity: 1.0 });
            const darkPlasticMat = new THREE.MeshStandardMaterial({ color: 0x1e222b, roughness: 0.78, metalness: 0.08, envMapIntensity: 0.3 });
            const seatMat = new THREE.MeshStandardMaterial({ color: 0x1b1e24, roughness: 0.85, metalness: 0.05 });
            const tireMat = new THREE.MeshStandardMaterial({ color: 0x121418, roughness: 0.88, metalness: 0.06 });
            const chromeMat = new THREE.MeshStandardMaterial({ color: 0xd8dee9, roughness: 0.18, metalness: 0.92, envMapIntensity: 1.15 });
            const alloyDarkMat = new THREE.MeshStandardMaterial({ color: 0x1b2029, roughness: 0.30, metalness: 0.68, envMapIntensity: 0.85 });
            const redAccentMat = new THREE.MeshStandardMaterial({ color: 0xdc2626, roughness: 0.35, metalness: 0.35 });

            // 1. RODA DEPAN & BELAKANG (Velg palang 5 hitam + cakram depan perak, menyentuh y = 0)
            const tireGeo = new THREE.TorusGeometry(0.185, 0.055, 14, 30);
            const rimLipGeo = new THREE.TorusGeometry(0.145, 0.016, 8, 24);
            const hubGeo = new THREE.CylinderGeometry(0.045, 0.045, 0.09, 14);
            const spokeGeo = new THREE.BoxGeometry(0.022, 0.14, 0.024);

            [-0.60, 0.62].forEach(function (wx, idx) {
                const wheel = new THREE.Group();
                wheel.position.set(wx, 0.24, 0);

                const tire = new THREE.Mesh(tireGeo, tireMat);
                tire.castShadow = true;
                wheel.add(tire);

                const rimLip = new THREE.Mesh(rimLipGeo, alloyDarkMat);
                wheel.add(rimLip);

                const hub = new THREE.Mesh(hubGeo, alloyDarkMat);
                hub.rotation.x = Math.PI / 2;
                wheel.add(hub);

                // 5 palang velg sporty
                for (let s = 0; s < 5; s++) {
                    const ang = (s / 5) * Math.PI * 2;
                    const spoke = new THREE.Mesh(spokeGeo, alloyDarkMat);
                    spoke.position.set(Math.sin(ang) * 0.075, Math.cos(ang) * 0.075, 0);
                    spoke.rotation.z = -ang;
                    wheel.add(spoke);
                }

                // Rem cakram perak di roda depan
                if (idx === 1) {
                    const disc = new THREE.Mesh(new THREE.CylinderGeometry(0.105, 0.105, 0.010, 22), chromeMat);
                    disc.rotation.x = Math.PI / 2;
                    disc.position.z = 0.048;
                    wheel.add(disc);
                    const caliper = new THREE.Mesh(new THREE.BoxGeometry(0.055, 0.075, 0.036), alloyDarkMat);
                    caliper.position.set(-0.075, 0.05, 0.048);
                    wheel.add(caliper);
                }
                bike.add(wheel);
            });

            // 2. FORK TELESKOPIK DEPAN & SPAKBOR DEPAN TAJAM
            [-0.075, 0.075].forEach(function (fz) {
                const lowerFork = new THREE.Mesh(new THREE.CylinderGeometry(0.022, 0.024, 0.34, 10), alloyDarkMat);
                lowerFork.position.set(0.56, 0.39, fz);
                lowerFork.rotation.z = 0.34;
                lowerFork.castShadow = true;
                bike.add(lowerFork);

                const innerTube = new THREE.Mesh(new THREE.CylinderGeometry(0.015, 0.015, 0.26, 10), chromeMat);
                innerTube.position.set(0.47, 0.62, fz);
                innerTube.rotation.z = 0.34;
                bike.add(innerTube);
            });

            // Spakbor depan lancip khas BeAT
            const fenderShape = new THREE.Shape();
            fenderShape.moveTo(-0.18, 0.0);
            fenderShape.quadraticCurveTo(0.05, 0.10, 0.28, 0.01);
            fenderShape.lineTo(0.24, -0.02);
            fenderShape.quadraticCurveTo(0.04, 0.06, -0.16, -0.03);
            fenderShape.closePath();
            const fenderGeo = new THREE.ExtrudeGeometry(fenderShape, { depth: 0.14, bevelEnabled: true, bevelSize: 0.012, bevelThickness: 0.012 });
            fenderGeo.center();
            const frontFender = new THREE.Mesh(fenderGeo, matteBlackMat);
            frontFender.position.set(0.65, 0.50, 0);
            frontFender.rotation.z = -0.14;
            frontFender.castShadow = true;
            bike.add(frontFender);

            // 3. DEK KAKI RATA (STEP-THROUGH FLOORBOARD) & BAWAH MESIN
            const footboard = new THREE.Mesh(new THREE.BoxGeometry(0.54, 0.06, 0.34), darkPlasticMat);
            footboard.position.set(0.06, 0.25, 0);
            footboard.castShadow = true;
            footboard.receiveShadow = true;
            bike.add(footboard);

            const underBelly = new THREE.Mesh(new THREE.BoxGeometry(0.62, 0.10, 0.28), matteBlackMat);
            underBelly.position.set(0.04, 0.19, 0);
            bike.add(underBelly);

            // 4. TAMENG DEPAN (FRONT SHIELD) + LAMPU LED V-SHAPE + STIKER HONDA
            const shieldMain = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.54, 0.32), matteBlackMat);
            shieldMain.position.set(0.42, 0.62, 0);
            shieldMain.rotation.z = 0.30;
            shieldMain.castShadow = true;
            bike.add(shieldMain);

            const shieldNose = new THREE.Mesh(new THREE.BoxGeometry(0.22, 0.36, 0.26), glossBlackMat);
            shieldNose.position.set(0.50, 0.72, 0);
            shieldNose.rotation.z = 0.44;
            shieldNose.castShadow = true;
            bike.add(shieldNose);

            // Stiker HONDA kiri & kanan di tameng depan
            const frontDecalMat = new THREE.MeshStandardMaterial({ map: createBeatFrontDecalTexture(), roughness: 0.42, metalness: 0.2 });
            [-0.165, 0.165].forEach(function (sz) {
                const panel = new THREE.Mesh(new THREE.PlaneGeometry(0.24, 0.24), frontDecalMat);
                panel.position.set(0.42, 0.60, sz);
                panel.rotation.y = sz > 0 ? 0 : Math.PI;
                panel.rotation.z = sz > 0 ? 0.28 : -0.28;
                bike.add(panel);
            });

            // Lampu depan LED V-shape bening menyala + aksen sein oranye
            const headlightMain = new THREE.Mesh(
                new THREE.BoxGeometry(0.08, 0.16, 0.24),
                new THREE.MeshBasicMaterial({ color: 0xf8fafc })
            );
            headlightMain.position.set(0.57, 0.68, 0);
            headlightMain.rotation.z = 0.40;
            bike.add(headlightMain);

            [-0.125, 0.125].forEach(function (tz) {
                const blinker = new THREE.Mesh(
                    new THREE.BoxGeometry(0.05, 0.07, 0.04),
                    new THREE.MeshBasicMaterial({ color: 0xf59e0b })
                );
                blinker.position.set(0.55, 0.74, tz);
                blinker.rotation.z = 0.40;
                bike.add(blinker);
            });

            // 5. KEPALA SETANG, GRIP, TUAS REM PERAK, & SPION KEMBAR BERSUDUT
            const headCowl = new THREE.Mesh(new THREE.BoxGeometry(0.20, 0.13, 0.30), glossBlackMat);
            headCowl.position.set(0.37, 0.96, 0);
            headCowl.rotation.z = 0.15;
            headCowl.castShadow = true;
            bike.add(headCowl);

            const visor = new THREE.Mesh(new THREE.BoxGeometry(0.14, 0.08, 0.18), matteBlackMat);
            visor.position.set(0.42, 1.02, 0);
            visor.rotation.z = 0.45;
            bike.add(visor);

            // Setang & grip kiri-kanan + tuas rem krom
            const bar = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.018, 0.64, 10), darkPlasticMat);
            bar.rotation.x = Math.PI / 2;
            bar.position.set(0.33, 0.94, 0);
            bike.add(bar);

            [-0.28, 0.28].forEach(function (gz) {
                const lever = new THREE.Mesh(new THREE.BoxGeometry(0.014, 0.016, 0.13), chromeMat);
                lever.position.set(0.39, 0.93, gz * 0.85);
                lever.rotation.y = gz > 0 ? -0.22 : 0.22;
                bike.add(lever);

                // Tangkai & kaca spion bersudut khas Honda BeAT
                const stalk = new THREE.Mesh(new THREE.CylinderGeometry(0.007, 0.007, 0.18, 8), darkPlasticMat);
                stalk.position.set(0.35, 1.06, gz * 0.68);
                stalk.rotation.x = gz > 0 ? -0.35 : 0.35;
                bike.add(stalk);

                const mirrorHead = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.085, 0.13), matteBlackMat);
                mirrorHead.position.set(0.35, 1.15, gz * 0.85);
                mirrorHead.rotation.y = gz > 0 ? -0.25 : 0.25;
                bike.add(mirrorHead);
            });

            // 6. BODI BELAKANG RAMPING & STIKER "BEAT" MERAH-SILVER
            const rearBodyShape = new THREE.Shape();
            rearBodyShape.moveTo(0.02, 0.28);
            rearBodyShape.lineTo(-0.18, 0.56);
            rearBodyShape.lineTo(-0.78, 0.72);
            rearBodyShape.lineTo(-0.84, 0.62);
            rearBodyShape.lineTo(-0.42, 0.34);
            rearBodyShape.lineTo(-0.08, 0.24);
            rearBodyShape.closePath();

            const rearBodyGeo = new THREE.ExtrudeGeometry(rearBodyShape, { depth: 0.30, bevelEnabled: true, bevelSize: 0.025, bevelThickness: 0.025 });
            rearBodyGeo.translate(0, 0, -0.15);
            const rearBody = new THREE.Mesh(rearBodyGeo, matteBlackMat);
            rearBody.castShadow = true;
            rearBody.receiveShadow = true;
            bike.add(rearBody);

            // Panel stiker BEAT kiri & kanan
            const decalRightMat = new THREE.MeshStandardMaterial({ map: createBeatSideDecalTexture(true), roughness: 0.4, metalness: 0.22 });
            const decalLeftMat = new THREE.MeshStandardMaterial({ map: createBeatSideDecalTexture(false), roughness: 0.4, metalness: 0.22 });

            const sidePanelR = new THREE.Mesh(new THREE.PlaneGeometry(0.54, 0.22), decalRightMat);
            sidePanelR.position.set(-0.42, 0.54, 0.178);
            sidePanelR.rotation.z = -0.22;
            bike.add(sidePanelR);

            const sidePanelL = new THREE.Mesh(new THREE.PlaneGeometry(0.54, 0.22), decalLeftMat);
            sidePanelL.position.set(-0.42, 0.54, -0.178);
            sidePanelL.rotation.y = Math.PI;
            sidePanelL.rotation.z = 0.22;
            bike.add(sidePanelL);

            // 7. JOK HITAM BERTINGKAT & BEHEL BELAKANG
            const seatFront = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.12, 0.28), seatMat);
            seatFront.position.set(-0.18, 0.66, 0);
            seatFront.rotation.z = -0.06;
            seatFront.castShadow = true;
            bike.add(seatFront);

            const seatRear = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.13, 0.30), seatMat);
            seatRear.position.set(-0.52, 0.72, 0);
            seatRear.rotation.z = -0.14;
            seatRear.castShadow = true;
            bike.add(seatRear);

            // Behel pegangan belakang
            const grabRail = new THREE.Mesh(new THREE.TorusGeometry(0.14, 0.018, 8, 18, Math.PI), alloyDarkMat);
            grabRail.rotation.x = Math.PI / 2;
            grabRail.rotation.z = Math.PI / 2;
            grabRail.position.set(-0.72, 0.76, 0);
            bike.add(grabRail);

            // 8. LAMPU BELAKANG MERAH, SPAKBOR BELAKANG, KNALPOT, & SHOCKBREAKER
            const taillight = new THREE.Mesh(
                new THREE.BoxGeometry(0.06, 0.09, 0.17),
                new THREE.MeshBasicMaterial({ color: 0xef4444 })
            );
            taillight.position.set(-0.84, 0.68, 0);
            bike.add(taillight);

            const rearFender = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.30, 0.16), darkPlasticMat);
            rearFender.position.set(-0.88, 0.50, 0);
            rearFender.rotation.z = -0.45;
            bike.add(rearFender);

            // Mesin CVT & cover kipas
            const cvtCase = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.16, 0.24), alloyDarkMat);
            cvtCase.position.set(-0.42, 0.26, -0.04);
            bike.add(cvtCase);

            // Shockbreaker belakang (ulir hitam)
            const shock = new THREE.Mesh(new THREE.CylinderGeometry(0.026, 0.026, 0.30, 10), darkPlasticMat);
            shock.position.set(-0.56, 0.42, -0.13);
            shock.rotation.z = -0.22;
            bike.add(shock);

            // Knalpot hitam miring ke atas dengan pelindung panas (sisi kanan)
            const muffler = new THREE.Mesh(new THREE.CylinderGeometry(0.052, 0.062, 0.48, 14), matteBlackMat);
            muffler.rotation.z = Math.PI / 2 - 0.30;
            muffler.position.set(-0.56, 0.34, 0.175);
            muffler.castShadow = true;
            bike.add(muffler);

            const exhaustPipe = new THREE.Mesh(new THREE.CylinderGeometry(0.018, 0.018, 0.38, 10), darkPlasticMat);
            exhaustPipe.rotation.z = Math.PI / 2 - 0.08;
            exhaustPipe.position.set(-0.24, 0.20, 0.14);
            bike.add(exhaustPipe);

            // Skala proporsional di podium (~1.25x agar tampil gagah di tengah showroom)
            bike.scale.setScalar(1.22);
            return bike;
        }

        // Bangun Meja Kasir Modern di Tengah (dengan Logo SIMORA menyala) + 1 Podium Motor Unggulan
        function buildCenterCashierAndDisplays() {
            heroDisplayRef = null;

            // --- MEJA KASIR TENGAH (Tepat di antara 3 tirai kiri & 3 tirai kanan) ---
            const cashier = new THREE.Group();
            cashier.position.set(0, 0, BACK_WALL_Z + 1.05);

            const obsidianMat = new THREE.MeshStandardMaterial({ color: 0x090c12, roughness: 0.30, metalness: 0.45, envMapIntensity: 0.32 });
            const metalTrimMat = new THREE.MeshStandardMaterial({ color: 0x1e2430, roughness: 0.26, metalness: 0.72, envMapIntensity: 0.42 });
            const counterTopMat = new THREE.MeshStandardMaterial({ color: 0x12161f, roughness: 0.22, metalness: 0.38, envMapIntensity: 0.35 });

            // Badan meja kasir (menyentuh lantai y = 0)
            const body = new THREE.Mesh(new THREE.BoxGeometry(3.5, 1.04, 0.92), obsidianMat);
            body.position.set(0, 0.52, 0);
            body.castShadow = true;
            body.receiveShadow = true;
            cashier.add(body);

            // LED underglow merah di kaki meja kasir
            const underLed = new THREE.Mesh(new THREE.BoxGeometry(3.46, 0.04, 0.94), floorLedRedMat);
            underLed.position.set(0, 0.03, 0);
            cashier.add(underLed);

            const underBloom = new THREE.Mesh(new THREE.PlaneGeometry(4.0, 1.45), floorBloomRedMat);
            underBloom.rotation.x = -Math.PI / 2;
            underBloom.position.set(0, 0.012, 0.15);
            cashier.add(underBloom);

            // Top counter elegan + sekat transaksi
            const top = new THREE.Mesh(new THREE.BoxGeometry(3.68, 0.07, 1.04), counterTopMat);
            top.position.set(0, 1.075, 0);
            top.castShadow = true;
            top.receiveShadow = true;
            cashier.add(top);

            const ledge = new THREE.Mesh(new THREE.BoxGeometry(2.1, 0.18, 0.22), metalTrimMat);
            ledge.position.set(0, 1.20, 0.38);
            cashier.add(ledge);

            // Logo SIMORA menyala di bagian depan meja kasir + bloom tipis
            const logoFace = new THREE.Mesh(
                new THREE.PlaneGeometry(2.8, 0.88),
                new THREE.MeshBasicMaterial({ map: createCashierLogoTexture() })
            );
            logoFace.position.set(0, 0.54, 0.468);
            cashier.add(logoFace);

            const logoHalo = new THREE.Mesh(
                new THREE.PlaneGeometry(3.3, 1.2),
                new THREE.MeshBasicMaterial({
                    map: redBloomTex,
                    transparent: true,
                    opacity: 0.32,
                    blending: THREE.AdditiveBlending,
                    depthWrite: false
                })
            );
            logoHalo.position.set(0, 0.54, 0.475);
            cashier.add(logoHalo);

            // Monitor POS Kasir ramping di atas meja
            const monitorStand = new THREE.Mesh(new THREE.BoxGeometry(0.07, 0.24, 0.07), metalTrimMat);
            monitorStand.position.set(-0.65, 1.22, -0.05);
            cashier.add(monitorStand);

            const monitorBody = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.36, 0.04), obsidianMat);
            monitorBody.position.set(-0.65, 1.42, -0.05);
            monitorBody.rotation.y = 0.2;
            cashier.add(monitorBody);

            const monitorScreen = new THREE.Mesh(
                new THREE.PlaneGeometry(0.52, 0.30),
                new THREE.MeshBasicMaterial({ color: 0x10b981 })
            );
            monitorScreen.position.set(-0.65, 1.42, -0.025);
            monitorScreen.rotation.y = 0.2;
            cashier.add(monitorScreen);

            // Spotlight khusus meja kasir (non-shadow)
            const cashierSpot = new THREE.SpotLight(0xfff5eb, 1.25, 13, Math.PI / 5, 0.55, 1.2);
            cashierSpot.position.set(0, 6.2, BACK_WALL_Z + 3.2);
            cashierSpot.target.position.set(0, 1.0, BACK_WALL_Z + 1.05);
            lobbyGroup.add(cashierSpot);
            lobbyGroup.add(cashierSpot.target);

            // Hitbox klik meja kasir -> arahkan ke Keranjang / Pembayaran
            const hit = new THREE.Mesh(
                new THREE.BoxGeometry(3.7, 2.2, 1.4),
                new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false })
            );
            hit.position.set(0, 1.1, 0);
            hit.userData = { type: 'cashier' };
            cashier.add(hit);
            clickableCurtains.push(hit);
            lobbyGroup.add(cashier);

            // --- SATU MOTOR UNGGULAN DI PODIUM BUNDAR TENGAH (Di Depan Meja Kasir) ---
            const PODIUM_TOP_Y = 0.22;
            const heroGroup = new THREE.Group();
            heroGroup.position.set(HERO_CENTER.x, 0, HERO_CENTER.z);

            const podiumMat = new THREE.MeshStandardMaterial({
                color: 0x080a10,
                roughness: 0.18,
                metalness: 0.70,
                envMapIntensity: 0.38
            });
            const podiumDeckMat = new THREE.MeshStandardMaterial({
                map: createCarbonDeckTexture(),
                roughness: 0.22,
                metalness: 0.45,
                envMapIntensity: 0.35
            });
            const podiumBase = new THREE.Mesh(
                new THREE.CylinderGeometry(1.66, 1.84, PODIUM_TOP_Y, 56),
                [podiumMat, podiumDeckMat, podiumMat]
            );
            podiumBase.position.y = PODIUM_TOP_Y / 2;
            podiumBase.castShadow = true;
            podiumBase.receiveShadow = true;
            heroGroup.add(podiumBase);

            // Dual ring LED merah SIMORA (bibir atas & dasar podium)
            const heroRingMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });
            const heroRing = new THREE.Mesh(new THREE.TorusGeometry(1.67, 0.028, 12, 56), heroRingMat);
            heroRing.rotation.x = Math.PI / 2;
            heroRing.position.y = PODIUM_TOP_Y + 0.005;
            heroGroup.add(heroRing);

            const heroBottomRing = new THREE.Mesh(new THREE.TorusGeometry(1.84, 0.018, 8, 56), floorLedRedMat);
            heroBottomRing.rotation.x = Math.PI / 2;
            heroBottomRing.position.y = 0.018;
            heroGroup.add(heroBottomRing);

            // Pantulan & glow merah halus di lantai sekitar podium
            const heroFloorGlow = new THREE.Mesh(new THREE.PlaneGeometry(4.6, 4.6), floorBloomRedMat);
            heroFloorGlow.rotation.x = -Math.PI / 2;
            heroFloorGlow.position.y = 0.009;
            heroGroup.add(heroFloorGlow);

            // Holder berputar untuk motor unggulan Honda BeAT (sudut awal 3/4 dramatis)
            const modelHolder = new THREE.Group();
            modelHolder.rotation.y = Math.PI * 0.22;
            const placeholderBike = createShowroomDisplayBike();
            placeholderBike.position.y = PODIUM_TOP_Y;
            modelHolder.add(placeholderBike);
            heroGroup.add(modelHolder);

            // Papan kecil di depan podium: "UNIT UNGGULAN SIMORA"
            const plaqueCanvas = document.createElement('canvas');
            plaqueCanvas.width = 512;
            plaqueCanvas.height = 144;
            const pctx = plaqueCanvas.getContext('2d');
            pctx.fillStyle = '#0c1018';
            pctx.fillRect(0, 0, 512, 144);
            pctx.fillStyle = '#dc2626';
            pctx.fillRect(0, 0, 512, 10);
            pctx.strokeStyle = 'rgba(255,255,255,0.4)';
            pctx.lineWidth = 4;
            pctx.strokeRect(6, 14, 500, 124);
            pctx.textAlign = 'center';
            pctx.textBaseline = 'middle';
            pctx.fillStyle = '#ffffff';
            pctx.font = '900 34px Montserrat, Arial, sans-serif';
            pctx.fillText('UNIT UNGGULAN SIMORA', 256, 62);
            pctx.fillStyle = '#fca5a5';
            pctx.font = '700 20px Inter, Arial, sans-serif';
            pctx.fillText('KLIK UNTUK PUTAR 360°', 256, 108);
            const plaqueTex = new THREE.CanvasTexture(plaqueCanvas);
            plaqueTex.encoding = THREE.sRGBEncoding;

            const plaqueStand = new THREE.Group();
            plaqueStand.position.set(0, 0, 2.02);
            const standLeg = new THREE.Mesh(
                new THREE.CylinderGeometry(0.03, 0.045, 0.44, 10),
                new THREE.MeshStandardMaterial({ color: 0x1e2430, roughness: 0.3, metalness: 0.8 })
            );
            standLeg.position.y = 0.22;
            plaqueStand.add(standLeg);
            const standBase = new THREE.Mesh(
                new THREE.CylinderGeometry(0.20, 0.22, 0.03, 16),
                podiumMat
            );
            standBase.position.y = 0.015;
            plaqueStand.add(standBase);
            const plaqueBoard = new THREE.Mesh(
                new THREE.BoxGeometry(1.42, 0.42, 0.04),
                [
                    podiumMat, podiumMat, podiumMat, podiumMat,
                    new THREE.MeshBasicMaterial({ map: plaqueTex }),
                    podiumMat
                ]
            );
            plaqueBoard.position.set(0, 0.50, 0.04);
            plaqueBoard.rotation.x = -0.38;
            plaqueStand.add(plaqueBoard);
            heroGroup.add(plaqueStand);

            // Spotlight dari atas khusus motor unggulan (makin terang saat di-hover)
            const heroSpot = new THREE.SpotLight(0xfffaf0, 1.85, 14, Math.PI / 5.2, 0.55, 1.2);
            heroSpot.position.set(HERO_CENTER.x, 7.2, HERO_CENTER.z + 1.2);
            heroSpot.target.position.set(HERO_CENTER.x, 0.75, HERO_CENTER.z);
            lobbyGroup.add(heroSpot);
            lobbyGroup.add(heroSpot.target);

            // Hitbox klik & hover motor unggulan
            const heroHit = new THREE.Mesh(
                new THREE.CylinderGeometry(1.75, 1.75, 1.85, 18),
                new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false })
            );
            heroHit.position.y = 0.95;
            heroHit.userData = { type: 'hero_motor' };
            heroGroup.add(heroHit);
            clickableCurtains.push(heroHit);

            lobbyGroup.add(heroGroup);

            heroDisplayRef = {
                podium: heroGroup,
                modelHolder: modelHolder,
                spotLight: heroSpot,
                ringMat: heroRingMat,
                hoverAmount: 0
            };

            // Muat model 3D GLB motor unggulan (public/models/display.glb atau fallback model merk tersedia)
            if (gltfLoader && endpoints.displayModel) {
                showLoading('Memuat motor unggulan 3D...', false);
                gltfLoader.load(
                    endpoints.displayModel,
                    function (gltf) {
                        if (!heroDisplayRef || heroDisplayRef.modelHolder !== modelHolder) {
                            hideLoading();
                            return;
                        }
                        const model = gltf.scene;
                        // Skala otomatis pakai bounding box agar proporsional & roda menapak pas di podium
                        const rawBox = new THREE.Box3().setFromObject(model);
                        const rawSize = rawBox.getSize(new THREE.Vector3());
                        const maxDim = Math.max(rawSize.x, rawSize.y, rawSize.z) || 1;
                        const targetDim = 2.25;
                        model.scale.setScalar(targetDim / maxDim);

                        const scaledBox = new THREE.Box3().setFromObject(model);
                        const center = scaledBox.getCenter(new THREE.Vector3());
                        model.position.x -= center.x;
                        model.position.z -= center.z;
                        model.position.y += (PODIUM_TOP_Y - scaledBox.min.y);

                        model.traverse(function (n) {
                            if (n.isMesh) {
                                n.castShadow = true;
                                n.receiveShadow = true;
                                if (n.material) {
                                    const mats = Array.isArray(n.material) ? n.material : [n.material];
                                    mats.forEach(function (m) {
                                        if (m && typeof m.envMapIntensity !== 'undefined') {
                                            m.envMapIntensity = 0.90;
                                        }
                                    });
                                }
                            }
                        });

                        disposeObject3D(modelHolder);
                        modelHolder.clear();
                        modelHolder.add(model);
                        hideLoading();
                    },
                    undefined,
                    function () {
                        // Gagal muat -> tetap pakai placeholder sederhana tanpa error
                        hideLoading();
                    }
                );
            }
        }

        function resetCurtainPose(ref) {
            if (!ref) return;
            ref.hoverAmount = 0;
            if (ref.leftPanel) ref.leftPanel.scale.x = 1;
            if (ref.rightPanel) ref.rightPanel.scale.x = 1;
            if (ref.frameLedMat) {
                ref.frameLedMat.color.setHex(ref.hasUnits ? 0x991b1b : 0x262c38);
            }
            if (ref.warmGlowMat) {
                ref.warmGlowMat.opacity = ref.hasUnits ? 0.55 : 0.12;
            }
        }

        // Bangun 6 Tirai Pintu Showroom MENEMPEL RATA DI TEMBOK BELAKANG (3 kiri kasir, 3 kanan kasir)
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

            // Posisi simetris di tembok belakang: 3 di kiri kasir, 3 di kanan kasir
            const wallSlotsX = [-11.4, -8.0, -4.6, 4.6, 8.0, 11.4];
            const doorW = 2.72;
            const doorH = 4.18;
            const halfW = doorW / 2;

            // Geometri & material yang dipakai ulang (60 FPS friendly)
            const leftVelvetGeo = createVelvetCurtainGeometry(halfW + 0.02, doorH, -1);
            const rightVelvetGeo = createVelvetCurtainGeometry(halfW + 0.02, doorH, 1);
            const jambGeo = new THREE.BoxGeometry(0.16, doorH + 0.16, 0.34);
            const headerGeo = new THREE.BoxGeometry(doorW + 0.32, 0.18, 0.34);
            const rodGeo = new THREE.CylinderGeometry(0.024, 0.024, doorW + 0.06, 12);
            const cavityGeo = new THREE.PlaneGeometry(doorW - 0.04, doorH);
            const warmPlaneGeo = new THREE.PlaneGeometry(doorW - 0.10, doorH - 0.10);
            const lightboxFrameGeo = new THREE.BoxGeometry(doorW + 0.16, 0.92, 0.14);
            const lightboxFaceGeo = new THREE.PlaneGeometry(doorW + 0.04, 0.82);
            const lightboxHaloGeo = new THREE.PlaneGeometry(doorW + 0.65, 1.35);
            const ledSideGeo = new THREE.BoxGeometry(0.032, doorH, 0.04);
            const ledTopGeo = new THREE.BoxGeometry(doorW, 0.032, 0.04);
            const hitGeo = new THREE.BoxGeometry(doorW + 0.30, doorH + 1.35, 0.55);

            const frameMat = new THREE.MeshStandardMaterial({ color: 0x0b0e14, roughness: 0.35, metalness: 0.72 });
            const rodMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, roughness: 0.22, metalness: 0.9 });
            const cavityMat = new THREE.MeshBasicMaterial({ color: 0x09080a });
            const hitMat = new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false });

            const activeVelvetTex = createVelvetTexture(true);
            const emptyVelvetTex = createVelvetTexture(false);
            const activeVelvetMat = new THREE.MeshStandardMaterial({
                map: activeVelvetTex,
                color: 0xffffff,
                roughness: 0.92,
                metalness: 0.0,
                envMapIntensity: 0.12,
                emissive: 0x140204,
                emissiveIntensity: 0.45,
                side: THREE.DoubleSide
            });
            const emptyVelvetMat = new THREE.MeshStandardMaterial({
                map: emptyVelvetTex,
                color: 0xffffff,
                roughness: 0.94,
                metalness: 0.0,
                envMapIntensity: 0.10,
                side: THREE.DoubleSide
            });

            list.slice(0, 6).forEach(function (item, idx) {
                const x = wallSlotsX[idx] !== undefined ? wallSlotsX[idx] : (-11.4 + idx * 4.56);
                const hasUnits = item.unit_count > 0;

                // Booth menempel langsung di tembok belakang (y = 0 menyentuh lantai, z = BACK_WALL_Z)
                const booth = new THREE.Group();
                booth.position.set(x, 0, BACK_WALL_Z);

                // 1. Ceruk belakang gelap + cahaya hangat dari dalam pintu showroom
                const cavity = new THREE.Mesh(cavityGeo, cavityMat);
                cavity.position.set(0, doorH / 2, 0.02);
                booth.add(cavity);

                const warmGlowMat = new THREE.MeshBasicMaterial({
                    map: warmGlowTex,
                    color: hasUnits ? 0xffc878 : 0x334155,
                    transparent: true,
                    opacity: hasUnits ? 0.55 : 0.12,
                    blending: THREE.AdditiveBlending,
                    depthWrite: false
                });
                const warmGlow = new THREE.Mesh(warmPlaneGeo, warmGlowMat);
                warmGlow.position.set(0, doorH / 2, 0.05);
                booth.add(warmGlow);

                // 2. Kusen pintu showroom menempel di tembok (kiri, kanan, atas — tanpa alas lantai!)
                const leftJamb = new THREE.Mesh(jambGeo, frameMat);
                leftJamb.position.set(-halfW - 0.08, (doorH + 0.16) / 2, 0.17);
                leftJamb.castShadow = true;
                leftJamb.receiveShadow = true;
                booth.add(leftJamb);

                const rightJamb = new THREE.Mesh(jambGeo, frameMat);
                rightJamb.position.set(halfW + 0.08, (doorH + 0.16) / 2, 0.17);
                rightJamb.castShadow = true;
                rightJamb.receiveShadow = true;
                booth.add(rightJamb);

                const topHeader = new THREE.Mesh(headerGeo, frameMat);
                topHeader.position.set(0, doorH + 0.09, 0.17);
                topHeader.castShadow = true;
                booth.add(topHeader);

                // Strip LED tipis di sisi dalam kusen (menyala lebih terang saat hover!)
                const frameLedMat = new THREE.MeshBasicMaterial({
                    color: hasUnits ? 0x991b1b : 0x262c38
                });
                const ledL = new THREE.Mesh(ledSideGeo, frameLedMat);
                ledL.position.set(-halfW + 0.015, doorH / 2, 0.31);
                booth.add(ledL);

                const ledR = new THREE.Mesh(ledSideGeo, frameLedMat);
                ledR.position.set(halfW - 0.015, doorH / 2, 0.31);
                booth.add(ledR);

                const ledT = new THREE.Mesh(ledTopGeo, frameLedMat);
                ledT.position.set(0, doorH - 0.01, 0.31);
                booth.add(ledT);

                // 3. Rel tirai metalik di bagian atas kusen
                const rod = new THREE.Mesh(rodGeo, rodMat);
                rod.rotation.z = Math.PI / 2;
                rod.position.set(0, doorH - 0.04, 0.21);
                booth.add(rod);

                // 4. Kain velvet merah tua berlipat (aktif) atau abu gelap (belum ada unit), menyentuh lantai y = 0
                const velvetMat = hasUnits ? activeVelvetMat : emptyVelvetMat;

                const leftPanel = new THREE.Group();
                leftPanel.position.set(-halfW, 0, 0.19);
                const leftMesh = new THREE.Mesh(leftVelvetGeo, velvetMat);
                leftMesh.castShadow = true;
                leftMesh.receiveShadow = true;
                leftPanel.add(leftMesh);
                booth.add(leftPanel);

                const rightPanel = new THREE.Group();
                rightPanel.position.set(halfW, 0, 0.19);
                const rightMesh = new THREE.Mesh(rightVelvetGeo, velvetMat);
                rightMesh.castShadow = true;
                rightMesh.receiveShadow = true;
                rightPanel.add(rightMesh);
                booth.add(rightPanel);

                // 5. Lightbox papan nama merk menempel di tembok tepat di atas tirai
                const lbFrame = new THREE.Mesh(lightboxFrameGeo, frameMat);
                lbFrame.position.set(0, doorH + 0.72, 0.08);
                booth.add(lbFrame);

                const lbFace = new THREE.Mesh(
                    lightboxFaceGeo,
                    new THREE.MeshBasicMaterial({ map: createCurtainLightboxTexture(item.label, item.unit_count) })
                );
                lbFace.position.set(0, doorH + 0.72, 0.155);
                booth.add(lbFace);

                // Selective bloom halus pada lightbox aktif
                if (hasUnits) {
                    const lbHalo = new THREE.Mesh(
                        lightboxHaloGeo,
                        new THREE.MeshBasicMaterial({
                            map: redBloomTex,
                            transparent: true,
                            opacity: 0.26,
                            blending: THREE.AdditiveBlending,
                            depthWrite: false
                        })
                    );
                    lbHalo.position.set(0, doorH + 0.72, 0.165);
                    booth.add(lbHalo);
                }

                // 6. Spotlight di tiap tirai (fokus dramatis, non-shadow agar tetap 60 FPS)
                const spot = new THREE.SpotLight(
                    hasUnits ? 0xfff0dc : 0x94a3b8,
                    hasUnits ? 1.15 : 0.25,
                    11,
                    Math.PI / 6.2,
                    0.72,
                    1.35
                );
                spot.position.set(x, 6.4, BACK_WALL_Z + 2.6);
                spot.target.position.set(x, 2.0, BACK_WALL_Z + 0.15);
                lobbyGroup.add(spot);
                lobbyGroup.add(spot.target);

                // 7. Hitbox transparan untuk hover & klik
                const hit = new THREE.Mesh(hitGeo, hitMat);
                hit.position.set(0, (doorH + 1.1) / 2, 0.25);
                hit.userData = { type: 'curtain', brand: item };
                booth.add(hit);
                clickableCurtains.push(hit);

                curtainRefs[item.key] = {
                    booth: booth,
                    leftPanel: leftPanel,
                    rightPanel: rightPanel,
                    frameLedMat: frameLedMat,
                    warmGlowMat: warmGlowMat,
                    hasUnits: hasUnits,
                    hoverAmount: 0,
                    item: item
                };
                lobbyGroup.add(booth);
            });

            // Meja kasir di tengah + 2 motor display di podium berputar
            buildCenterCashierAndDisplays();
        }

        // =========================================================================
        // 6. KAMERA HALUS + BATASAN AMAN (Tidak Tembus Tembok / Lantai)
        // =========================================================================
        const initCam = getLobbyCameraPreset();
        const camState = {
            pos: initCam.pos.clone(),
            targetPos: initCam.pos.clone(),
            look: initCam.look.clone(),
            targetLook: initCam.look.clone()
        };

        function clampCameraTarget() {
            camState.targetPos.x = Math.max(-11.5, Math.min(11.5, camState.targetPos.x));
            camState.targetPos.y = Math.max(1.35, Math.min(CEILING_Y - 1.4, camState.targetPos.y));
            camState.targetPos.z = Math.max(BACK_WALL_Z + 5.5, Math.min(15.5, camState.targetPos.z));
        }

        function setCameraGoal(pos, look) {
            camState.targetPos.copy(pos);
            camState.targetLook.copy(look);
            clampCameraTarget();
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

        function clearBrandStage() {
            clearMarkers();
            disposeObject3D(brandStageGroup);
            brandStageGroup.clear();
            clickablePodiums.length = 0;
        }

        // =========================================================================
        // 7. RUANG MERK & PODIUM MOTOR (Fungsi Existing Tetap Utuh 100%)
        // =========================================================================
        const PODIUM_SLOTS = [
            { x: -6.2, z: -2.6, rotY: 0.35 },
            { x: 0.0,  z: -3.4, rotY: 0.0  },
            { x: 6.2,  z: -2.6, rotY: -0.35 },
            { x: -5.2, z: 2.8,  rotY: 0.28 },
            { x: 0.0,  z: 2.2,  rotY: 0.0  },
            { x: 5.2,  z: 2.8,  rotY: -0.28 }
        ];

        const textureLoader = new THREE.TextureLoader();
        const gltfLoader = typeof THREE.GLTFLoader !== 'undefined' ? new THREE.GLTFLoader() : null;
        if (gltfLoader && typeof THREE.DRACOLoader !== 'undefined') {
            const draco = new THREE.DRACOLoader();
            draco.setDecoderPath('https://www.gstatic.com/draco/versioned/decoders/1.4.1/');
            gltfLoader.setDRACOLoader(draco);
        }

        function createPhotoDisplayMesh(fotoUrl, onDone) {
            const group = new THREE.Group();
            const frame = new THREE.Mesh(
                new THREE.BoxGeometry(2.35, 1.55, 0.1),
                new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.35, metalness: 0.5 })
            );
            frame.position.y = 1.15;
            frame.castShadow = true;
            group.add(frame);

            const placeholderMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.55 });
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

        function renderBrandPodiumsPage() {
            clearBrandStage();
            const start = currentPage * MAX_PODIUMS;
            const pageItems = brandMotors.slice(start, start + MAX_PODIUMS);

            const podiumBaseGeo = new THREE.CylinderGeometry(1.72, 1.88, 0.32, 36);
            const podiumRingGeo = new THREE.TorusGeometry(1.74, 0.036, 10, 48);
            const podiumHitGeo = new THREE.CylinderGeometry(1.85, 1.85, 2.3, 14);
            const podiumBaseMat = new THREE.MeshStandardMaterial({ color: 0x11151d, roughness: 0.3, metalness: 0.55 });
            const podiumRingMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });
            const podiumHitMat = new THREE.MeshBasicMaterial({ transparent: true, opacity: 0, depthWrite: false });

            pageItems.forEach(function (motor, idx) {
                const slot = PODIUM_SLOTS[idx];
                const podiumGroup = new THREE.Group();
                podiumGroup.position.set(slot.x, 0, slot.z);
                podiumGroup.rotation.y = slot.rotY;
                podiumGroup.userData = { motor: motor, modelLoaded: false };

                const base = new THREE.Mesh(podiumBaseGeo, podiumBaseMat);
                base.position.y = 0.16;
                base.castShadow = true;
                base.receiveShadow = true;
                podiumGroup.add(base);

                const ring = new THREE.Mesh(podiumRingGeo, podiumRingMat);
                ring.rotation.x = Math.PI / 2;
                ring.position.y = 0.32;
                podiumGroup.add(ring);

                const photoVisual = createPhotoDisplayMesh(motor.foto_url);
                photoVisual.name = 'motorVisual';
                podiumGroup.add(photoVisual);

                const hit = new THREE.Mesh(podiumHitGeo, podiumHitMat);
                hit.position.y = 1.15;
                hit.userData = { type: 'podium', motor: motor, podiumGroup: podiumGroup };
                podiumGroup.add(hit);
                clickablePodiums.push(hit);

                brandStageGroup.add(podiumGroup);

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

            setCameraGoal(new THREE.Vector3(0, 4.4, 11.2), new THREE.Vector3(0, 1.1, -0.5));
            setZoneText('Ruang Merk: ' + brandItem.label);

            if (brandListTitle) brandListTitle.textContent = brandItem.label;
            if (brandCatalogLink && endpoints.catalog) {
                brandCatalogLink.href = endpoints.catalog + '?merk=' + encodeURIComponent(brandItem.key);
            }

            document.querySelectorAll('.vs-brand-pill').forEach(function (pill) {
                pill.classList.toggle('active', pill.dataset.brandKey === brandItem.key);
            });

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

        function skipIntroAnim() {
            if (!introAnim) return;
            introAnim = null;
            if (currentMode === 'lobby') {
                const preset = getLobbyCameraPreset();
                setCameraGoal(preset.pos, preset.look);
            }
        }

        function updateHeroOrbitCamera() {
            const x = HERO_CENTER.x + Math.sin(heroOrbit.yaw) * Math.cos(heroOrbit.pitch) * heroOrbit.radius;
            const y = Math.max(1.05, HERO_CENTER.y + Math.sin(heroOrbit.pitch) * heroOrbit.radius);
            const z = HERO_CENTER.z + Math.cos(heroOrbit.yaw) * Math.cos(heroOrbit.pitch) * heroOrbit.radius;
            camState.targetPos.set(x, y, z);
            camState.targetLook.copy(HERO_CENTER);
        }

        function enterHeroInspect() {
            skipIntroAnim();
            currentMode = 'hero_inspect';
            hoveredCurtainKey = null;
            hoveredHeroMotor = false;
            if (welcomeCard) welcomeCard.classList.add('vs-minimized');
            heroOrbit.yaw = 0.52;
            heroOrbit.pitch = 0.24;
            heroOrbit.radius = 3.6;
            updateHeroOrbitCamera();
            setZoneText('Unit Unggulan SIMORA (Geser 360°)');
        }

        function openBrandCurtain(brandItem) {
            if (!brandItem) return;
            skipIntroAnim();
            closeStationPanels();
            clearBrandStage();
            if (inspectDrawer) inspectDrawer.classList.remove('open');

            const ref = curtainRefs[brandItem.key];
            if (!ref || currentMode === 'brand' || currentMode === 'inspect') {
                enterBrandRoom(brandItem, 'all');
                return;
            }

            currentMode = 'curtain_opening';
            hoveredCurtainKey = null;
            hoveredHeroMotor = false;
            if (welcomeCard) welcomeCard.classList.add('vs-minimized');
            showLoading('Membuka tirai ' + brandItem.label + '...', true);

            // Kamera maju mendekat lurus ke pintu tirai di tembok belakang
            const targetPos = ref.booth.position.clone();
            setCameraGoal(
                new THREE.Vector3(targetPos.x, 2.35, targetPos.z + 5.6),
                new THREE.Vector3(targetPos.x, 2.25, targetPos.z)
            );

            curtainAnim = {
                ref: ref,
                brand: brandItem,
                startTime: performance.now(),
                duration: 950
            };
        }

        function finishCurtainAnimationImmediately() {
            if (!curtainAnim) return;
            const brand = curtainAnim.brand;
            const ref = curtainAnim.ref;
            curtainAnim = null;
            if (ref) resetCurtainPose(ref);
            enterBrandRoom(brand, 'all');
        }

        function returnToLobby() {
            skipIntroAnim();
            curtainAnim = null;
            hoveredCurtainKey = null;
            hoveredHeroMotor = false;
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

            const preset = getLobbyCameraPreset();
            setCameraGoal(preset.pos, preset.look);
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
                setCameraGoal(new THREE.Vector3(0, 4.4, 11.2), new THREE.Vector3(0, 1.1, -0.5));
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
                skipIntroAnim();
                if (currentMode === 'lobby') {
                    const preset = getLobbyCameraPreset();
                    setCameraGoal(preset.pos, preset.look);
                } else if (currentMode === 'hero_inspect') {
                    heroOrbit.yaw = 0.52;
                    heroOrbit.pitch = 0.24;
                    heroOrbit.radius = 3.6;
                    updateHeroOrbitCamera();
                } else if (currentMode === 'brand') {
                    setCameraGoal(new THREE.Vector3(0, 4.4, 11.2), new THREE.Vector3(0, 1.1, -0.5));
                } else if (currentMode === 'inspect' && inspectedMotor) {
                    const hit = clickablePodiums.find(function (h) {
                        return h.userData.motor && h.userData.motor.id_produk === inspectedMotor.id_produk;
                    });
                    if (hit && hit.userData.podiumGroup) {
                        const p = hit.userData.podiumGroup.position;
                        setCameraGoal(new THREE.Vector3(p.x, 2.25, p.z + 4.4), new THREE.Vector3(p.x, 1.15, p.z));
                    }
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

        // =========================================================================
        // 8. INTERAKSI POINTER (Hover Tirai, Drag Putar Kamera Terbatas, Klik, Zoom)
        // =========================================================================
        const raycaster = new THREE.Raycaster();
        const mouse = new THREE.Vector2();
        let isDragging = false;
        let dragMoved = false;
        let prevPointer = { x: 0, y: 0 };

        function updateMouseCoords(e) {
            const rect = renderer.domElement.getBoundingClientRect();
            mouse.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            mouse.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        }

        renderer.domElement.addEventListener('pointerdown', function (e) {
            skipIntroAnim();
            isDragging = true;
            dragMoved = false;
            prevPointer = { x: e.clientX, y: e.clientY };
            renderer.domElement.style.cursor = 'grabbing';
        });

        renderer.domElement.addEventListener('pointermove', function (e) {
            if (isDragging) return;
            updateMouseCoords(e);
            raycaster.setFromCamera(mouse, camera);

            if (currentMode === 'lobby') {
                const hits = raycaster.intersectObjects(clickableCurtains, false);
                if (hits.length > 0) {
                    const ud = hits[0].object.userData || {};
                    hoveredCurtainKey = ud.brand ? ud.brand.key : null;
                    hoveredCashier = ud.type === 'cashier';
                    hoveredHeroMotor = ud.type === 'hero_motor';
                    renderer.domElement.style.cursor = 'pointer';
                    return;
                }
                hoveredCurtainKey = null;
                hoveredCashier = false;
                hoveredHeroMotor = false;
                renderer.domElement.style.cursor = 'grab';
            } else if (currentMode === 'hero_inspect') {
                renderer.domElement.style.cursor = 'grab';
            } else if (currentMode === 'brand' || currentMode === 'inspect') {
                const hits = raycaster.intersectObjects(clickablePodiums, false);
                renderer.domElement.style.cursor = hits.length > 0 ? 'pointer' : 'grab';
            }
        });

        renderer.domElement.addEventListener('pointerleave', function () {
            hoveredCurtainKey = null;
            hoveredCashier = false;
            hoveredHeroMotor = false;
        });

        window.addEventListener('pointermove', function (e) {
            if (!isDragging) return;
            const dx = e.clientX - prevPointer.x;
            const dy = e.clientY - prevPointer.y;
            if (Math.abs(dx) > 4 || Math.abs(dy) > 4) dragMoved = true;
            prevPointer = { x: e.clientX, y: e.clientY };

            if (currentMode === 'hero_inspect') {
                heroOrbit.yaw -= dx * 0.011;
                heroOrbit.pitch = Math.max(0.08, Math.min(0.82, heroOrbit.pitch + dy * 0.008));
                updateHeroOrbitCamera();
            } else {
                camState.targetPos.x -= dx * 0.018;
                camState.targetPos.y += dy * 0.012;
                clampCameraTarget();
            }
        });

        window.addEventListener('pointerup', function (e) {
            if (!isDragging) return;
            isDragging = false;
            renderer.domElement.style.cursor = (hoveredCurtainKey || hoveredCashier || hoveredHeroMotor) ? 'pointer' : 'grab';
            if (dragMoved) return;

            updateMouseCoords(e);
            raycaster.setFromCamera(mouse, camera);

            if (currentMode === 'lobby') {
                const hits = raycaster.intersectObjects(clickableCurtains, false);
                if (hits.length > 0) {
                    const ud = hits[0].object.userData || {};
                    if (ud.type === 'hero_motor') {
                        enterHeroInspect();
                    } else if (ud.type === 'cashier') {
                        window.location.href = endpoints.cart || '/cart';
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
            skipIntroAnim();
            if (currentMode === 'hero_inspect') {
                heroOrbit.radius = Math.max(2.4, Math.min(5.8, heroOrbit.radius + e.deltaY * 0.0035));
                updateHeroOrbitCamera();
            } else {
                camState.targetPos.z += e.deltaY * 0.008;
                clampCameraTarget();
            }
        }, { passive: false });

        // =========================================================================
        // 9. PROYEKSI LABEL HARGA & LOOP ANIMASI 60 FPS
        // =========================================================================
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

                sx = Math.max(96, Math.min(width - 96, sx));
                sy = Math.max(92, Math.min(height - 76, sy));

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

        function animate(now) {
            requestAnimationFrame(animate);

            // Animasi intro kamera (~3 detik): mulai dekat motor unggulan lalu mundur hingga seluruh lobby terlihat
            if (introAnim && currentMode === 'lobby') {
                const elapsed = now - introAnim.startTime;
                const progress = Math.min(1, elapsed / introAnim.duration);
                const ease = progress < 0.5
                    ? 4 * progress * progress * progress
                    : 1 - Math.pow(-2 * progress + 2, 3) / 2;
                const goal = getLobbyCameraPreset();
                camState.targetPos.lerpVectors(introAnim.fromPos, goal.pos, ease);
                camState.targetLook.lerpVectors(introAnim.fromLook, goal.look, ease);
                if (progress >= 1) {
                    introAnim = null;
                }
            }

            // Animasi hover tirai & motor unggulan saat di Lobby
            if (currentMode === 'lobby' || currentMode === 'hero_inspect') {
                if (currentMode === 'lobby') {
                    Object.keys(curtainRefs).forEach(function (key) {
                        const ref = curtainRefs[key];
                        const targetHover = (hoveredCurtainKey === key) ? 1 : 0;
                        ref.hoverAmount += (targetHover - ref.hoverAmount) * 0.14;

                        const partScale = 1 - ref.hoverAmount * 0.14;
                        if (ref.leftPanel) ref.leftPanel.scale.x = partScale;
                        if (ref.rightPanel) ref.rightPanel.scale.x = partScale;

                        if (ref.frameLedMat) {
                            if (ref.hoverAmount > 0.08) {
                                ref.frameLedMat.color.setHex(ref.hasUnits ? 0xff4d4d : 0x64748b);
                            } else {
                                ref.frameLedMat.color.setHex(ref.hasUnits ? 0x991b1b : 0x262c38);
                            }
                        }
                        if (ref.warmGlowMat) {
                            const baseOp = ref.hasUnits ? 0.55 : 0.12;
                            ref.warmGlowMat.opacity = baseOp + ref.hoverAmount * (ref.hasUnits ? 0.35 : 0.12);
                        }
                    });
                }

                // Podium motor unggulan berputar pelan + efek hover spotlight makin terang
                if (heroDisplayRef) {
                    if (currentMode === 'lobby') {
                        heroDisplayRef.modelHolder.rotation.y += 0.0045;
                    }
                    const targetHeroHover = (hoveredHeroMotor || currentMode === 'hero_inspect') ? 1 : 0;
                    heroDisplayRef.hoverAmount += (targetHeroHover - heroDisplayRef.hoverAmount) * 0.12;
                    if (heroDisplayRef.spotLight) {
                        heroDisplayRef.spotLight.intensity = 1.85 + heroDisplayRef.hoverAmount * 1.15;
                    }
                    if (heroDisplayRef.ringMat) {
                        heroDisplayRef.ringMat.color.setHex(heroDisplayRef.hoverAmount > 0.2 ? 0xff5a5a : 0xef4444);
                    }
                }
            }

            // Animasi buka tirai halus ke samping saat diklik (~0.95 detik)
            if (curtainAnim) {
                const elapsed = now - curtainAnim.startTime;
                const progress = Math.min(1, elapsed / curtainAnim.duration);
                const ease = 1 - Math.pow(1 - progress, 3);
                const ref = curtainAnim.ref;
                const openScale = Math.max(0.10, 1 - ease * 0.90);
                if (ref.leftPanel) ref.leftPanel.scale.x = openScale;
                if (ref.rightPanel) ref.rightPanel.scale.x = openScale;
                if (ref.frameLedMat) ref.frameLedMat.color.setHex(0xffffff);
                if (ref.warmGlowMat) ref.warmGlowMat.opacity = 0.92;
                if (progress >= 1) {
                    finishCurtainAnimationImmediately();
                }
            }

            // Putar perlahan podium motor yang sedang diinspeksi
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
            if (currentMode === 'lobby') {
                const preset = getLobbyCameraPreset();
                setCameraGoal(preset.pos, preset.look);
            }
        });

        buildLobbyCurtains();
        brandStageGroup.visible = false;

        const initMenu = new URLSearchParams(window.location.search).get('menu');
        if (initMenu) {
            window.vsNavigateMenu(initMenu);
        } else {
            // Animasi intro ~3 detik: kamera mulai dekat motor unggulan lalu mundur hingga seluruh lobby terlihat
            const introFromPos = new THREE.Vector3(2.15, 1.55, -0.35);
            const introFromLook = HERO_CENTER.clone();
            camState.pos.copy(introFromPos);
            camState.targetPos.copy(introFromPos);
            camState.look.copy(introFromLook);
            camState.targetLook.copy(introFromLook);
            introAnim = {
                startTime: performance.now(),
                duration: 3000,
                fromPos: introFromPos,
                fromLook: introFromLook
            };
        }
        animate(performance.now());
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initVirtualShowroom);
    } else {
        initVirtualShowroom();
    }
})();
