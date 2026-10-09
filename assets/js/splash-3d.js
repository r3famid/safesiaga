/**
 * SafeSiaga - Scroll-Driven Volcano 3D Exploration & Educational Experience
 * Powered by Three.js
 */

import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { RGBELoader } from 'three/addons/loaders/RGBELoader.js';

// Camera Waypoints along the mountain ascent
const WAYPOINTS = [
    { p: 0.00, pos: new THREE.Vector3(0.00, 0.52, 2.65),   look: new THREE.Vector3(0.08, 0.26, 0.00),   label: "Overview Pulau" },
    { p: 0.15, pos: new THREE.Vector3(-0.70, 0.28, 2.10),  look: new THREE.Vector3(-0.05, 0.28, 0.25),  label: "Kaki Gunung" },
    { p: 0.30, pos: new THREE.Vector3(-0.45, 0.38, 1.45),  look: new THREE.Vector3(0.05, 0.35, 0.15),   label: "Lereng Bawah" },
    { p: 0.50, pos: new THREE.Vector3(-0.20, 0.48, 0.95),  look: new THREE.Vector3(0.14, 0.40, 0.08),   label: "Lereng Tengah" },
    { p: 0.70, pos: new THREE.Vector3(0.02, 0.58, 0.55),   look: new THREE.Vector3(0.16, 0.40, 0.04),   label: "Lereng Atas" },
    { p: 0.85, pos: new THREE.Vector3(0.12, 0.54, 0.28),   look: new THREE.Vector3(0.17, 0.35, 0.02),   label: "Puncak Gunung" },
    { p: 1.00, pos: new THREE.Vector3(0.16, 0.48, 0.17),   look: new THREE.Vector3(0.174, 0.325, 0.023), label: "Kawah Vulkanik" }
];

const EDU_DATA = {
    kawah: { icon: 'volcano', iconClass: 'text-orange-400', title: 'Kawah Utama (Crater Vent & Kaldera)', desc: 'Bukaan melingkar di puncak gunung api yang menjadi saluran utama keluarnya magma, gas bertekanan tinggi, dan material piroklastik dari kedalaman bumi menuju atmosfer bebas.', badgeColor: 'bg-orange-600 text-white' },
    lava: { icon: 'local_fire_department', iconClass: 'text-red-400', title: 'Lava Pijar (Molten Magma)', desc: 'Batuan silikat cair bersuhu 700°C–1.200°C yang terdorong keluar dari dapur magma melalui pipa kepundan kawah. Membentuk kerak basaltik kehitaman saat mengalami pendinginan cepat di udara terbuka.', badgeColor: 'bg-red-600 text-white' },
    gas: { icon: 'air', iconClass: 'text-amber-400', title: 'Gas Vulkanik (Volcanic Gases)', desc: 'Campuran uap air (H₂O), gas asam beracun karbon dioksida (CO₂), belerang dioksida (SO₂), dan hidrogen sulfida (H₂S) bertekanan tinggi yang mengindikasikan tingkat dinamika pergerakan magma dangkal.', badgeColor: 'bg-amber-600 text-white' },
    fumarol: { icon: 'heat', iconClass: 'text-teal-400', title: 'Fumarol & Solfatara', desc: 'Lubang atau celah retakan di dinding kaldera yang secara konstan menghembuskan uap air panas bertekanan tinggi serta gas belerang pekat, sering meninggalkan endapan kristal sulfur kuning.', badgeColor: 'bg-teal-600 text-white' },
    material: { icon: 'terrain', iconClass: 'text-slate-300', title: 'Material Vulkanik & Piroklastik', desc: 'Fragmen padat hasil lontaran erupsi seperti bom vulkanik (piroklas berdiameter >64mm), kerikil lapili, batu apung berpori, dan partikel debu abu silika tajam yang mengendap di bibir kawah.', badgeColor: 'bg-slate-700 text-white' },
    magma: { icon: 'electric_bolt', iconClass: 'text-amber-500', title: 'Aktivitas & Dinamika Dapur Magma', desc: 'Akumulasi batuan cair bertekanan dan bertemperatur ekstrem di kedalaman kerak bumi yang terus mengalami konveksi termal, mendesak fluida vulkanik naik ke permukaan melalui saluran magma utama.', badgeColor: 'bg-amber-700 text-white' }
};

const HOTSPOTS_3D = [
    { id: 'kawah',    pos: new THREE.Vector3(0.120, 0.345, -0.010) },
    { id: 'lava',     pos: new THREE.Vector3(0.174, 0.330, 0.023) },
    { id: 'gas',      pos: new THREE.Vector3(0.150, 0.370, 0.035) },
    { id: 'fumarol',  pos: new THREE.Vector3(0.195, 0.355, 0.055) },
    { id: 'material', pos: new THREE.Vector3(0.240, 0.360, 0.070) },
    { id: 'magma',    pos: new THREE.Vector3(0.174, 0.295, 0.023) }
];

class SafeSiagaScrollExploration {
    constructor() {
        this.container = document.getElementById('safesiaga-splash-screen');
        this.canvas = document.getElementById('safesiaga-splash-canvas');
        this.loadingBox = document.getElementById('splash-loading-box');
        this.progressBar = document.getElementById('splash-progress-bar');
        this.loadingText = document.getElementById('splash-loading-text');
        this.scrollHint = document.getElementById('splash-scroll-hint');
        this.actionBox = document.getElementById('splash-action-box');
        this.startBtn = document.getElementById('btn-start-exploration');
        this.quickSkipBtn = document.getElementById('btn-quick-skip');
        this.topBrand = document.getElementById('splash-top-brand');
        this.journeyTracker = document.getElementById('volcano-journey-tracker');
        this.hotspotsContainer = document.getElementById('crater-hotspots-container');
        this.eduPanel = document.getElementById('crater-edu-panel');
        this.eduTitle = document.getElementById('edu-title');
        this.eduDesc = document.getElementById('edu-desc');
        this.eduDashboardBtn = document.getElementById('btn-edu-dashboard');
        this.scrollTopBtn = document.getElementById('btn-scroll-top');

        // Ambient Volcano & Nature Audio HUD elements
        this.btnAudio = document.getElementById('btn-splash-audio');
        this.audioIcon = document.getElementById('splash-audio-icon');
        this.audioText = document.getElementById('splash-audio-text');
        this.audioBadge = document.getElementById('splash-audio-badge');

        this.audioCtx = null;
        this.masterGain = null;
        this.oceanGain = null;
        this.windGain = null;
        this.rumbleGain = null;
        this.lavaGain = null;
        this.audioBuffers = {};
        this.audioSources = {};
        this.isAudioPlaying = false;
        this.lastBubbleTime = 0;

        if (!this.container || !this.canvas) {
            console.warn('[SafeSiaga 3D] Elements not found.');
            return;
        }

        window.safesiagaApp = this;
        window.__safesiaga_instance = this;

        this.scene = null;
        this.camera = null;
        this.renderer = null;
        this.clock = new THREE.Clock();
        this.animFrameId = null;

        this.volcanoGroup = new THREE.Group();
        this.skyMesh = null;
        this.oceanMesh = null;
        this.outerOceanMesh = null;
        this.oceanMaterial = null;
        this.waterNormalTex = null;
        this.lavaMaterial = null;
        this.craterLight = null;
        this.boat = null;
        this.smokeParticles = null;
        this.boatLight = null;

        this.baseBoatPos = new THREE.Vector3(1.6, -0.13, -0.9);
        this.baseBoatRot = new THREE.Euler(0, -Math.PI * 0.25, 0);

        this.scrollProgress = 0.0;
        this.targetScrollProgress = 0.0;
        this.isTransitioning = false;
        this.isSceneActive = true;
        this.activeEduTab = 'kawah';
        this.isLoaded = false;

        this.currentCamPos = WAYPOINTS[0].pos.clone();
        this.currentLookAt = WAYPOINTS[0].look.clone();

        this.isMobile = window.innerWidth < 768;

        this.init();
    }

    init() {
        this.setupRenderer();
        this.setupScene();
        this.setupCamera();
        this.setupLights();
        this.setupCraterLava();
        this.setupSmokeParticles();
        this.loadAssets();
        this.bindEvents();

        this.animate = this.animate.bind(this);
        this.animFrameId = requestAnimationFrame(this.animate);
        window.safeSiagaExplorationInstance = this;

        // Fallback safety timeout for initial brand splash loader (max 1.8s)
        setTimeout(() => {
            if (window.dismissInitialBrandLoader) {
                window.dismissInitialBrandLoader();
            } else {
                const initialLoader = document.getElementById('safesiaga-initial-loader');
                if (initialLoader && initialLoader.style.display !== 'none') {
                    initialLoader.style.opacity = '0';
                    initialLoader.style.pointerEvents = 'none';
                    setTimeout(() => { initialLoader.style.display = 'none'; }, 600);
                }
            }
        }, 1800);
    }

    setupRenderer() {
        this.renderer = new THREE.WebGLRenderer({
            canvas: this.canvas,
            antialias: !this.isMobile,
            alpha: false,
            powerPreference: 'high-performance',
            stencil: false
        });
        this.renderer.setSize(window.innerWidth, window.innerHeight);
        const maxDPR = this.isMobile ? 1.0 : 2;
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, maxDPR));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.10;
        this.renderer.outputColorSpace = THREE.SRGBColorSpace;
    }

    setupScene() {
        this.scene = new THREE.Scene();
        this.scene.fog = new THREE.FogExp2(0x131a26, 0.0032);
        this.scene.add(this.volcanoGroup);
    }

    getEffectiveFov() {
        const aspect = window.innerWidth / window.innerHeight;
        if (aspect < 0.65) return 48; // Phone portrait (e.g. 339x689)
        if (aspect < 0.95) return 38; // Tablet portrait
        return 30; // Desktop widescreen
    }

    setupCamera() {
        const aspect = window.innerWidth / window.innerHeight;
        this.camera = new THREE.PerspectiveCamera(this.getEffectiveFov(), aspect, 0.08, 160);
        this.camera.position.copy(this.currentCamPos);
        this.camera.lookAt(this.currentLookAt);
    }

    setupLights() {
        const hemiLight = new THREE.HemisphereLight(0xfff1e6, 0x111b2b, 0.85);
        hemiLight.position.set(0, 20, 0);
        this.scene.add(hemiLight);

        const ambientLight = new THREE.AmbientLight(0xffffff, 0.30);
        this.scene.add(ambientLight);

        const sunLight = new THREE.DirectionalLight(0xffa35c, 2.2);
        sunLight.position.set(5.5, 6.2, 4.0);
        this.scene.add(sunLight);

        const fillLight = new THREE.DirectionalLight(0x7fb2d9, 0.55);
        fillLight.position.set(-4.5, 4.0, -3.2);
        this.scene.add(fillLight);

        this.craterLight = new THREE.PointLight(0xff4500, 2.4, 3.0, 2.0);
        this.craterLight.position.set(0.174, 0.36, 0.023);
        this.volcanoGroup.add(this.craterLight);

        this.boatLight = new THREE.PointLight(0xffeedd, 0.60, 2.0, 2.0);
        this.scene.add(this.boatLight);
    }

    setupCraterLava() {
        const textureLoader = new THREE.TextureLoader();
        const rockyLavaTex = textureLoader.load('volcano/rocky_lava_texture.png', (tex) => {
            tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
            tex.colorSpace = THREE.SRGBColorSpace;
        });

        const lavaGeo = new THREE.CircleGeometry(0.098, 48);
        this.lavaMaterial = new THREE.ShaderMaterial({
            uniforms: { uLavaTex: { value: rockyLavaTex }, uTime: { value: 0 }, uIntensity: { value: 1.0 } },
            vertexShader: `varying vec2 vUv; void main() { vUv = uv; gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0); }`,
            fragmentShader: `
                uniform sampler2D uLavaTex; uniform float uTime; uniform float uIntensity; varying vec2 vUv;
                void main() {
                    vec2 center = vec2(0.5, 0.5); float dist = distance(vUv, center) * 2.0;
                    vec2 flow1 = vec2(sin(uTime * 0.14), cos(uTime * 0.10)) * 0.04;
                    vec2 flow2 = vec2(-cos(uTime * 0.12), sin(uTime * 0.16)) * 0.04;
                    vec4 s1 = texture2D(uLavaTex, (vUv - 0.5) * 1.4 + 0.5 + flow1);
                    vec4 s2 = texture2D(uLavaTex, (vUv - 0.5) * 1.7 + 0.5 + flow2);
                    vec3 col = mix(s1.rgb, s2.rgb, 0.42);
                    float heat = dot(col, vec3(0.40, 0.45, 0.15));
                    float isMolten = smoothstep(0.35, 0.75, heat);
                    float pulse = 0.88 + 0.22 * sin(uTime * 1.8 + dist * 3.0);
                    col += vec3(0.35, 0.18, 0.02) * isMolten * pulse;
                    col += vec3(0.20, 0.08, 0.01) * (1.0 - smoothstep(0.0, 0.85, dist)) * isMolten;
                    float alpha = smoothstep(1.0, 0.70, dist);
                    gl_FragColor = vec4(col * uIntensity, alpha);
                }
            `,
            transparent: true, side: THREE.DoubleSide
        });

        this.lavaMesh = new THREE.Mesh(lavaGeo, this.lavaMaterial);
        this.lavaMesh.rotation.x = -Math.PI / 2 + 0.05;
        this.lavaMesh.rotation.y = 0.08;
        this.lavaMesh.position.set(0.174, 0.328, 0.023);
        this.volcanoGroup.add(this.lavaMesh);
    }

    setupSmokeParticles() {
        const puffCanvas = document.createElement('canvas');
        puffCanvas.width = puffCanvas.height = 128;
        const ctx = puffCanvas.getContext('2d');
        const grad = ctx.createRadialGradient(64, 64, 0, 64, 64, 64);
        grad.addColorStop(0, 'rgba(255,255,255,0.85)');
        grad.addColorStop(0.35, 'rgba(225,235,245,0.55)');
        grad.addColorStop(0.70, 'rgba(185,205,220,0.22)');
        grad.addColorStop(1, 'rgba(150,175,195,0)');
        ctx.fillStyle = grad;
        ctx.beginPath(); ctx.arc(64, 64, 64, 0, Math.PI * 2); ctx.fill();

        const smokeTex = new THREE.CanvasTexture(puffCanvas);
        const particleCount = this.isMobile ? 24 : 42;
        const geom = new THREE.BufferGeometry();
        const positions = new Float32Array(particleCount * 3);
        this.smokeData = [];
        const craterOrigin = new THREE.Vector3(0.174, 0.345, 0.023);

        for (let i = 0; i < particleCount; i++) {
            const progress = i / particleCount;
            positions[i*3]   = craterOrigin.x + (Math.random()-0.5)*0.05;
            positions[i*3+1] = craterOrigin.y + progress * 1.5;
            positions[i*3+2] = craterOrigin.z + (Math.random()-0.5)*0.05;
            this.smokeData.push({ origY: craterOrigin.y, speedY: 0.16+Math.random()*0.10, driftX: 0.02+(Math.random()-0.5)*0.05, driftZ: (Math.random()-0.5)*0.05, seed: Math.random()*100, maxHeight: 1.6+Math.random()*0.4 });
        }

        geom.setAttribute('position', new THREE.BufferAttribute(positions, 3));
        this.smokeParticles = new THREE.Points(geom, new THREE.PointsMaterial({ size: 0.35, map: smokeTex, transparent: true, opacity: 0.46, depthWrite: false, blending: THREE.NormalBlending, color: 0xf0f5fa }));
        this.volcanoGroup.add(this.smokeParticles);
    }

    getOceanWave(x, z, time) {
        return Math.sin(x*1.60+z*1.15+time*1.30)*0.015 + Math.cos(x*0.85-z*1.50+time*1.05)*0.010 + Math.sin((x+z)*2.10+time*1.70)*0.005;
    }

    setLoadingProgress(pct, text) {
        if (this.progressBar) this.progressBar.style.width = `${pct}%`;
        if (this.loadingText && text) this.loadingText.textContent = text;
    }

    loadAssets() {
        const gltfLoader = new GLTFLoader();
        const textureLoader = new THREE.TextureLoader();
        let loadedCount = 0;
        const totalItems = 4;
        const msgs = ['Memuat peta lingkungan HDRI...', 'Menyiapkan lautan...', 'Memuat gunung berapi...', 'Menyiapkan lingkungan eksplorasi...'];

        const updateProgress = () => {
            loadedCount++;
            this.setLoadingProgress(Math.round((loadedCount/totalItems)*100), msgs[loadedCount-1] || 'Siap!');
            if (loadedCount >= totalItems) setTimeout(() => this.onAllAssetsLoaded(), 400);
        };

        this.waterNormalTex = textureLoader.load('volcano/ocean_waves_normal.png', (tex) => {
            tex.wrapS = tex.wrapT = THREE.RepeatWrapping;
            tex.repeat.set(24, 24);
        });

        const rgbeLoader = new RGBELoader();
        const pmremGenerator = new THREE.PMREMGenerator(this.renderer);
        pmremGenerator.compileEquirectangularShader();

        rgbeLoader.load('volcano/the_sky_is_on_fire_sunset.hdr', (texture) => {
            texture.mapping = THREE.EquirectangularReflectionMapping;
            this.scene.environment = texture;
            this.scene.background = texture;
            if (this.scene.backgroundBlurriness !== undefined) this.scene.backgroundBlurriness = 0.008;
            if (this.scene.backgroundIntensity !== undefined) this.scene.backgroundIntensity = 0.95;
            pmremGenerator.dispose();
            updateProgress();
        }, undefined, () => {
            this.scene.background = new THREE.Color(0x0e1724);
            updateProgress();
        });

        gltfLoader.load('volcano/ocean.glb', (gltf) => {
            this.oceanMaterial = new THREE.MeshStandardMaterial({
                color: new THREE.Color(0x082030),
                roughness: 0.12,
                metalness: 0.15,
                normalMap: this.waterNormalTex,
                normalScale: new THREE.Vector2(0.95, 0.95),
                envMapIntensity: 2.2,
                transparent: true,
                opacity: 0.96
            });
            const oceanObj = gltf.scene;
            oceanObj.traverse((c) => { if (c.isMesh) c.material = this.oceanMaterial; });
            oceanObj.scale.set(1.0, 0.038, 1.0);
            oceanObj.position.set(0, -0.145, 0);
            this.oceanMesh = oceanObj;
            this.scene.add(this.oceanMesh);
            const outerGeo = new THREE.PlaneGeometry(300, 300, 16, 16);
            this.outerOceanMesh = new THREE.Mesh(outerGeo, this.oceanMaterial);
            this.outerOceanMesh.rotation.x = -Math.PI / 2;
            this.outerOceanMesh.position.y = -0.148;
            this.scene.add(this.outerOceanMesh);
            updateProgress();
        }, undefined, () => updateProgress());

        const darkVolcanoTex = textureLoader.load('volcano/text2.jpg', (tex) => { tex.colorSpace = THREE.SRGBColorSpace; tex.flipY = false; });
        gltfLoader.load('volcano/volcano_island.glb', (gltf) => {
            gltf.scene.traverse((c) => { if (c.isMesh && c.material) c.material = new THREE.MeshStandardMaterial({ map: darkVolcanoTex, roughness: 0.88, metalness: 0.04, color: new THREE.Color(0.92, 0.92, 0.92) }); });
            this.volcanoGroup.add(gltf.scene);
            updateProgress();
        }, undefined, () => updateProgress());

        gltfLoader.load('volcano/boat.glb', (gltf) => {
            this.boat = gltf.scene;
            this.boat.position.copy(this.baseBoatPos);
            this.boat.rotation.copy(this.baseBoatRot);
            this.boat.scale.set(0.28, 0.28, 0.28);
            this.boat.traverse((c) => { if (c.isMesh && c.material) { c.castShadow = true; c.receiveShadow = true; c.material.needsUpdate = true; if (c.material.map) c.material.map.colorSpace = THREE.SRGBColorSpace; } });
            this.scene.add(this.boat);
            updateProgress();
        }, undefined, () => updateProgress());
    }

    setLoadingProgress(pct, text) {
        if (this.progressBar) this.progressBar.style.width = `${pct}%`;
        if (this.loadingText) this.loadingText.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-ping"></span>${text}`;
        const pctEl = document.getElementById('splash-loading-pct');
        if (pctEl) pctEl.innerText = `${pct}%`;

        // Update Full-Screen Brand Splash Loader
        const initialBar = document.getElementById('initial-loader-bar');
        const initialPct = document.getElementById('initial-loader-pct');
        const initialStatus = document.getElementById('initial-loader-status');
        if (initialBar) initialBar.style.width = `${pct}%`;
        if (initialPct) initialPct.innerText = `${pct}%`;
        if (initialStatus && text) {
            initialStatus.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-orange-400 animate-ping"></span>${text}`;
        }
    }

    onAllAssetsLoaded() {
        this.isLoaded = true;
        this.setLoadingProgress(100, 'Selamat Datang di SafeSiaga!');

        // Smooth cinematic fade-out of the Initial Brand Splash Screen
        if (window.dismissInitialBrandLoader) {
            window.dismissInitialBrandLoader();
        } else {
            const initialLoader = document.getElementById('safesiaga-initial-loader');
            if (initialLoader) {
                initialLoader.style.pointerEvents = 'none';
                initialLoader.style.opacity = '0';
                setTimeout(() => { initialLoader.style.display = 'none'; }, 600);
            }
        }

        if (this.loadingBox) {
            this.loadingBox.style.transition = 'opacity 0.5s ease';
            this.loadingBox.style.opacity = '0';
            setTimeout(() => {
                this.loadingBox.style.display = 'none';
                if (this.scrollHint) { this.scrollHint.classList.remove('hidden'); requestAnimationFrame(() => { this.scrollHint.style.opacity = '1'; }); }
                if (this.actionBox) { this.actionBox.classList.remove('hidden'); requestAnimationFrame(() => { this.actionBox.style.opacity = '1'; this.actionBox.style.transform = 'translateY(0)'; }); }
                if (this.journeyTracker) { this.journeyTracker.style.opacity = '1'; this.journeyTracker.style.transform = 'translateY(-50%) translateX(0)'; }
                // Subtle invite pulse on Audio Button
                if (this.btnAudio && !this.isAudioPlaying) {
                    this.btnAudio.classList.add('ring-2', 'ring-orange-400/50');
                    setTimeout(() => {
                        if (this.btnAudio && !this.isAudioPlaying) {
                            this.btnAudio.classList.remove('ring-2', 'ring-orange-400/50');
                        }
                    }, 4000);
                }
            }, 400);
        }
    }

    interpolateCamera(t) {
        t = THREE.MathUtils.clamp(t, 0, 1);
        let i = 0;
        while (i < WAYPOINTS.length - 1 && WAYPOINTS[i + 1].p < t) i++;
        if (i >= WAYPOINTS.length - 1) return { pos: WAYPOINTS[WAYPOINTS.length-1].pos.clone(), look: WAYPOINTS[WAYPOINTS.length-1].look.clone(), index: WAYPOINTS.length-1 };
        const p0 = WAYPOINTS[i].p, p1 = WAYPOINTS[i+1].p;
        const rawRatio = (t - p0) / (p1 - p0);
        const sr = rawRatio * rawRatio * (3 - 2 * rawRatio);
        return { pos: new THREE.Vector3().lerpVectors(WAYPOINTS[i].pos, WAYPOINTS[i+1].pos, sr), look: new THREE.Vector3().lerpVectors(WAYPOINTS[i].look, WAYPOINTS[i+1].look, sr), index: rawRatio > 0.5 ? i+1 : i };
    }

    updateUIState(progress, activeIndex) {
        if (this.topBrand) {
            const o = Math.max(0, 1.0 - progress * 4.5);
            this.topBrand.style.opacity = o;
            this.topBrand.style.transform = `translateY(${(1.0 - o) * 14}px)`;
            this.topBrand.style.pointerEvents = o > 0.1 ? 'auto' : 'none';
        }
        if (this.scrollHint) {
            const o = Math.max(0, 1.0 - progress * 6.0);
            this.scrollHint.style.opacity = o;
            this.scrollHint.style.pointerEvents = o > 0.1 ? 'auto' : 'none';
        }
        if (this.actionBox) {
            this.actionBox.style.opacity = '0';
            this.actionBox.style.pointerEvents = 'none';
        }

        document.querySelectorAll('.journey-step-btn').forEach((btn, idx) => {
            const dot = btn.querySelector('.step-dot'), label = btn.querySelector('.step-label');
            if (idx === activeIndex) {
                if (dot) dot.className = 'absolute -left-[21px] top-1/2 -translate-y-1/2 step-dot w-2.5 h-2.5 rounded-full bg-white ring-4 ring-white/20 transition-all';
                if (label) {
                    label.className = 'step-label font-poppins text-white font-semibold transition-colors';
                }
            } else {
                if (dot) dot.className = 'absolute -left-[21px] top-1/2 -translate-y-1/2 step-dot w-2.5 h-2.5 rounded-full bg-slate-600 transition-all';
                if (label) {
                    label.className = 'step-label font-poppins text-slate-400 group-hover:text-slate-200 transition-colors';
                }
            }
        });

        if (progress >= 0.94) {
            const o = Math.min(1.0, (progress - 0.94) / 0.05);
            if (this.eduPanel) { this.eduPanel.style.opacity = o; this.eduPanel.style.transform = `translateY(${(1.0-o)*24}px)`; this.eduPanel.style.pointerEvents = o > 0.5 ? 'auto' : 'none'; }
            if (this.hotspotsContainer) { this.hotspotsContainer.style.opacity = o; this.hotspotsContainer.style.pointerEvents = o > 0.5 ? 'auto' : 'none'; }
        } else {
            if (this.eduPanel) { this.eduPanel.style.opacity = '0'; this.eduPanel.style.transform = 'translateY(24px)'; this.eduPanel.style.pointerEvents = 'none'; }
            if (this.hotspotsContainer) { this.hotspotsContainer.style.opacity = '0'; this.hotspotsContainer.style.pointerEvents = 'none'; }
        }
    }

    updateHotspotProjections() {
        if (!this.camera || this.scrollProgress < 0.85) return;
        const w = window.innerWidth, h = window.innerHeight;
        HOTSPOTS_3D.forEach((item) => {
            const el = document.getElementById(`hotspot-${item.id}`);
            if (!el) return;
            const v = item.pos.clone().project(this.camera);
            if (v.z < 1.0) { const x = (v.x*0.5+0.5)*w, y = (-v.y*0.5+0.5)*h; el.style.transform = `translate3d(${x}px,${y}px,0)`; el.style.display = 'block'; }
            else el.style.display = 'none';
        });
    }

    selectEduTab(tabKey) {
        if (!EDU_DATA[tabKey]) return;
        this.activeEduTab = tabKey;
        const data = EDU_DATA[tabKey];
        document.querySelectorAll('.edu-tab-btn').forEach((btn) => {
            const t = btn.getAttribute('data-tab');
            btn.className = t === tabKey
                ? `edu-tab-btn active px-1 py-1.5 rounded-lg text-center font-semibold text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 ${data.badgeColor} shadow-md ring-1 ring-white/30`
                : `edu-tab-btn px-1 py-1.5 rounded-lg text-center font-medium text-[10px] md:text-xs transition-all flex flex-col items-center gap-0.5 text-slate-400 hover:text-white hover:bg-slate-800/60`;
        });
        document.querySelectorAll('.hotspot-item').forEach((h) => h.classList.remove('ring-2', 'ring-amber-400', 'scale-105'));
        const hs = document.getElementById(`hotspot-${tabKey}`);
        if (hs) hs.classList.add('ring-2', 'ring-amber-400', 'scale-105');
        if (this.eduTitle) this.eduTitle.innerHTML = `<span class="material-symbols-outlined text-base ${data.iconClass}">${data.icon}</span><span>${data.title}</span>`;
        if (this.eduDesc) this.eduDesc.innerText = data.desc;

        const btnInterior = document.getElementById('btn-explore-interior');
        if (btnInterior) {
            if (tabKey === 'magma') {
                btnInterior.href = 'eksplorasi-gunung.php?depth=0.70';
                btnInterior.innerHTML = `<span class="material-symbols-outlined text-base">electric_bolt</span><span>Selami Dapur Magma (Sesi 2)</span><span class="material-symbols-outlined text-sm">arrow_forward</span>`;
                btnInterior.className = 'w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-amber-600 via-orange-600 to-red-600 hover:from-amber-500 hover:to-orange-500 text-white font-bold text-xs tracking-wider uppercase transition-all duration-200 flex items-center justify-center gap-2 shadow-lg shadow-orange-950/70 cursor-pointer ring-2 ring-amber-400 animate-pulse hover:scale-[1.01] text-decoration-none';
            } else {
                btnInterior.href = 'eksplorasi-gunung.php?depth=0.0';
                btnInterior.innerHTML = `<span class="material-symbols-outlined text-base">travel_explore</span><span>Jelajahi Interior Gunung (Sesi 2)</span><span class="material-symbols-outlined text-sm">arrow_forward</span>`;
                btnInterior.className = 'w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-orange-600 via-amber-600 to-orange-500 hover:from-orange-500 hover:to-amber-400 text-white font-bold text-xs tracking-wider uppercase transition-all duration-200 flex items-center justify-center gap-2 shadow-lg shadow-orange-950/60 cursor-pointer ring-1 ring-orange-400/40 hover:scale-[1.01] text-decoration-none';
            }
        }
    }

    startDashboardTransition() {
        if (this.isTransitioning) return;
        this.isTransitioning = true;
        // Fade out audio gracefully over 0.8s
        if (window.splashAudioFadeOut) {
            window.splashAudioFadeOut();
        } else if (this.audioCtx && this.masterGain && this.audioCtx.state === 'running') {
            this.masterGain.gain.setTargetAtTime(0.001, this.audioCtx.currentTime, 0.25);
            setTimeout(() => {
                if (this.audioCtx && this.audioCtx.state === 'running') {
                    this.audioCtx.suspend();
                }
            }, 800);
        }
        if (this.container) { this.container.style.transition = 'opacity 0.9s ease-out'; this.container.style.opacity = '0'; }
        setTimeout(() => {
            if (this.container) this.container.style.display = 'none';
            this.isSceneActive = false;
            if (this.animFrameId) { cancelAnimationFrame(this.animFrameId); this.animFrameId = null; }
            document.body.classList.remove('overflow-hidden');
            try { sessionStorage.setItem('safesiaga_splash_viewed', 'true'); } catch (e) {}
            window.scrollTo({ top: 0, behavior: 'instant' });
        }, 950);
    }

    reopenSplash() {
        if (!this.container) return;
        this.container.style.display = 'block';
        this.container.style.transition = 'opacity 0.6s ease-in';
        requestAnimationFrame(() => { this.container.style.opacity = '1'; });
        this.scrollProgress = 0.0; this.targetScrollProgress = 0.0;
        this.currentCamPos.copy(WAYPOINTS[0].pos); this.currentLookAt.copy(WAYPOINTS[0].look);
        this.camera.position.copy(this.currentCamPos); this.camera.lookAt(this.currentLookAt);
        this.isTransitioning = false; this.isSceneActive = true;
        document.body.classList.add('overflow-hidden');
        if (!this.animFrameId) this.animFrameId = requestAnimationFrame(this.animate);

        // Restore audio if previously active
        if (window.splashAudioResume) {
            window.splashAudioResume();
        } else if (this.audioCtx && this.isAudioPlaying) {
            if (this.masterGain) this.masterGain.gain.setValueAtTime(0.75, this.audioCtx.currentTime);
            if (this.audioCtx.state === 'suspended') this.audioCtx.resume();
            this.updateAudioMix(0.0);
        }
    }

    async fetchAndDecodeAudio(url) {
        try {
            const res = await fetch(url);
            if (!res.ok) throw new Error(`HTTP ${res.status}`);
            const arrayBuffer = await res.arrayBuffer();
            return await this.audioCtx.decodeAudioData(arrayBuffer);
        } catch (err) {
            console.warn('[SafeSiaga Audio] Error loading audio track:', url, err);
            return null;
        }
    }

    initAudio() {
        if (this.audioCtx) {
            if (this.audioCtx.state === 'suspended') {
                this.audioCtx.resume();
            }
            this.isAudioPlaying = true;
            this.setAudioUIActive(true);
            this.updateAudioMix(this.scrollProgress);
            return;
        }

        const AudioContextClass = window.AudioContext || window.webkitAudioContext;
        if (!AudioContextClass) return;

        this.audioCtx = new AudioContextClass();

        this.masterGain = this.audioCtx.createGain();
        this.masterGain.gain.setValueAtTime(0.75, this.audioCtx.currentTime);
        this.masterGain.connect(this.audioCtx.destination);

        // 4 Environmental Gain Channels (Web Audio Node graph)
        this.oceanGain = this.audioCtx.createGain();
        this.oceanGain.gain.setValueAtTime(0.65, this.audioCtx.currentTime);
        this.oceanGain.connect(this.masterGain);

        this.windGain = this.audioCtx.createGain();
        this.windGain.gain.setValueAtTime(0.25, this.audioCtx.currentTime);
        this.windGain.connect(this.masterGain);

        this.rumbleGain = this.audioCtx.createGain();
        this.rumbleGain.gain.setValueAtTime(0.02, this.audioCtx.currentTime);
        this.rumbleGain.connect(this.masterGain);

        this.lavaGain = this.audioCtx.createGain();
        this.lavaGain.gain.setValueAtTime(0.00, this.audioCtx.currentTime);
        this.lavaGain.connect(this.masterGain);

        const tracks = [
            { key: 'ocean', url: 'volcano/audio_ocean.m4a', gain: this.oceanGain },
            { key: 'wind', url: 'volcano/audio_wind.m4a', gain: this.windGain },
            { key: 'rumble', url: 'volcano/audio_rumble.m4a', gain: this.rumbleGain },
            { key: 'lava', url: 'volcano/audio_lava.m4a', gain: this.lavaGain }
        ];

        tracks.forEach(t => {
            this.fetchAndDecodeAudio(t.url).then(buffer => {
                if (!buffer || !this.audioCtx) return;
                this.audioBuffers[t.key] = buffer;
                const src = this.audioCtx.createBufferSource();
                src.buffer = buffer;
                src.loop = true;
                src.connect(t.gain);
                src.start(0);
                this.audioSources[t.key] = src;
            });
        });

        this.isAudioPlaying = true;
        this.setAudioUIActive(true);
        this.updateAudioMix(this.scrollProgress);
    }

    setAudioUIActive(isActive) {
        if (!this.btnAudio) return;
        if (isActive) {
            this.btnAudio.classList.add('border-orange-500/80', 'bg-orange-950/60', 'text-orange-300', 'shadow-[0_0_15px_rgba(249,115,22,0.4)]');
            this.btnAudio.classList.remove('border-white/20', 'bg-slate-950/70', 'text-slate-200');
            if (this.audioIcon) {
                this.audioIcon.textContent = 'volume_up';
                this.audioIcon.classList.add('animate-pulse');
            }
            if (this.audioText) this.audioText.textContent = 'Audio: Aktif';
            if (this.audioBadge) this.audioBadge.textContent = 'Aktif';
            this.btnAudio.setAttribute('title', 'Audio Aktif (Klik untuk Mematikan Suara)');
        } else {
            this.btnAudio.classList.remove('border-orange-500/80', 'bg-orange-950/60', 'text-orange-300', 'shadow-[0_0_15px_rgba(249,115,22,0.4)]');
            this.btnAudio.classList.add('border-white/20', 'bg-slate-950/70', 'text-slate-200');
            if (this.audioIcon) {
                this.audioIcon.textContent = 'volume_off';
                this.audioIcon.classList.remove('animate-pulse');
            }
            if (this.audioText) this.audioText.textContent = 'Audio: Nonaktif';
            if (this.audioBadge) this.audioBadge.textContent = 'Audio';
            this.btnAudio.setAttribute('title', 'Aktifkan Suara Alam (Ombak Laut, Angin Gunung & Gemuruh Kawah)');
        }
    }

    toggleAudio() {
        if (window.toggleSplashAudio) {
            window.toggleSplashAudio();
            return;
        }
        if (!this.audioCtx) {
            this.initAudio();
        } else if (this.audioCtx.state === 'suspended') {
            this.audioCtx.resume();
            this.isAudioPlaying = true;
            this.setAudioUIActive(true);
            this.updateAudioMix(this.scrollProgress);
        } else {
            this.audioCtx.suspend();
            this.isAudioPlaying = false;
            this.setAudioUIActive(false);
        }
    }

    updateAudioMix(progress) {
        if (!this.audioCtx || !this.isAudioPlaying || this.audioCtx.state !== 'running') return;
        const now = this.audioCtx.currentTime;
        const p = THREE.MathUtils.clamp(progress, 0, 1);

        // 1. Ombak Laut (Sea Waves): Dominan di permukaan p=0.0..0.15, mereda saat mulai mendaki lereng
        const oceanVol = Math.max(0, 0.72 * (1.0 - (p / 0.32)));
        if (this.oceanGain) this.oceanGain.gain.setTargetAtTime(oceanVol, now, 0.12);

        // 2. Angin Gunung (Mountain Wind Ambiance):
        // Sejuk di pantai (0.22), menderu kencang di lereng (p=0.25..0.75 mencapai 0.75), tetap bertiup di puncak (0.50)
        let windVol = 0.22;
        if (p < 0.60) {
            windVol = 0.22 + (p / 0.60) * 0.53;
        } else {
            windVol = 0.75 - ((p - 0.60) / 0.40) * 0.25;
        }
        if (this.windGain) this.windGain.gain.setTargetAtTime(windVol, now, 0.12);

        // 3. Gemuruh Seismik / Vulkanik (Volcanic Subterranean Rumble):
        // Bergetar halus di kaki gunung, menggelegar dahsyat saat mendekati kawah aktif
        const rumbleVol = Math.min(0.72, 0.02 + Math.pow(p, 1.8) * 0.70);
        if (this.rumbleGain) this.rumbleGain.gain.setTargetAtTime(rumbleVol, now, 0.12);

        // 4. Gejolak Didih Lava Kawah (Boiling Lava Churn):
        // Muncul ketika berada di bibir kawah dan kaldera (p > 0.68), memuncak di p=1.00
        let lavaVol = 0.0;
        if (p > 0.68) {
            lavaVol = Math.pow((p - 0.68) / 0.32, 1.3) * 0.85;
        }
        if (this.lavaGain) this.lavaGain.gain.setTargetAtTime(lavaVol, now, 0.12);

        // 5. Letupan Gelembung Magma Kental Organik (Viscous Bubble Burst Synthesizer)
        if (p >= 0.86) {
            const timeNow = performance.now();
            if (timeNow - this.lastBubbleTime > (1000 + Math.random() * 1800)) {
                this.triggerMagmaBubble(p);
                this.lastBubbleTime = timeNow;
            }
        }
    }

    triggerMagmaBubble(progress) {
        if (!this.audioCtx || !this.isAudioPlaying || this.audioCtx.state !== 'running' || !this.masterGain) return;
        const now = this.audioCtx.currentTime;
        const osc = this.audioCtx.createOscillator();
        const bGain = this.audioCtx.createGain();
        const bFilter = this.audioCtx.createBiquadFilter();

        const startFreq = 140 + Math.random() * 120;
        const endFreq = 45 + Math.random() * 30;
        const duration = 0.09 + Math.random() * 0.12;

        osc.type = Math.random() > 0.45 ? 'sine' : 'triangle';
        osc.frequency.setValueAtTime(startFreq, now);
        osc.frequency.exponentialRampToValueAtTime(Math.max(25, endFreq), now + duration);

        bFilter.type = 'bandpass';
        bFilter.frequency.setValueAtTime(startFreq * 1.1, now);
        bFilter.Q.setValueAtTime(2.4, now);

        const craterFactor = Math.min(1.0, Math.max(0.2, (progress - 0.85) / 0.15));
        const peakVol = (0.08 + Math.random() * 0.12) * craterFactor;

        bGain.gain.setValueAtTime(0.0001, now);
        bGain.gain.exponentialRampToValueAtTime(peakVol, now + 0.015);
        bGain.gain.exponentialRampToValueAtTime(0.0001, now + duration);

        osc.connect(bFilter);
        bFilter.connect(bGain);
        bGain.connect(this.masterGain);

        osc.start(now);
        osc.stop(now + duration + 0.04);
    }

    bindEvents() {
        window.addEventListener('wheel', (e) => {
            if (!this.isSceneActive || this.isTransitioning) return;
            e.preventDefault();
            this.targetScrollProgress = THREE.MathUtils.clamp(this.targetScrollProgress + e.deltaY * 0.00065, 0.0, 1.0);
        }, { passive: false });

        let touchStartY = 0;
        window.addEventListener('touchstart', (e) => { if (!this.isSceneActive || this.isTransitioning) return; if (e.touches.length) touchStartY = e.touches[0].clientY; }, { passive: true });
        window.addEventListener('touchmove', (e) => {
            if (!this.isSceneActive || this.isTransitioning) return;
            if (e.touches.length) { const dy = touchStartY - e.touches[0].clientY; touchStartY = e.touches[0].clientY; this.targetScrollProgress = THREE.MathUtils.clamp(this.targetScrollProgress + dy * 0.0018, 0.0, 1.0); }
        }, { passive: true });

        window.addEventListener('keydown', (e) => {
            if (!this.isSceneActive || this.isTransitioning) return;
            if (e.key === 'ArrowDown' || e.key === 'PageDown') this.targetScrollProgress = THREE.MathUtils.clamp(this.targetScrollProgress + 0.12, 0.0, 1.0);
            else if (e.key === 'ArrowUp' || e.key === 'PageUp') this.targetScrollProgress = THREE.MathUtils.clamp(this.targetScrollProgress - 0.12, 0.0, 1.0);
            else if (e.key === 'Escape') this.startDashboardTransition();
        });

        document.querySelectorAll('.journey-step-btn').forEach((btn) => {
            btn.addEventListener('click', (e) => { e.preventDefault(); const si = parseInt(btn.getAttribute('data-step')||'0',10); if (WAYPOINTS[si]) this.targetScrollProgress = WAYPOINTS[si].p; });
        });

        if (this.scrollHint) this.scrollHint.addEventListener('click', () => { this.targetScrollProgress = 0.15; });

        if (this.startBtn) this.startBtn.addEventListener('click', (e) => { e.preventDefault(); this.targetScrollProgress = 0.15; });
        if (this.quickSkipBtn) this.quickSkipBtn.addEventListener('click', (e) => { e.preventDefault(); this.startDashboardTransition(); });
        if (this.eduDashboardBtn) this.eduDashboardBtn.addEventListener('click', (e) => { e.preventDefault(); this.startDashboardTransition(); });
        if (this.scrollTopBtn) this.scrollTopBtn.addEventListener('click', (e) => { e.preventDefault(); this.targetScrollProgress = 0.0; });

        document.querySelectorAll('.edu-tab-btn').forEach((btn) => { btn.addEventListener('click', (e) => { e.preventDefault(); const tab = btn.getAttribute('data-tab'); if (tab) this.selectEduTab(tab); }); });
        HOTSPOTS_3D.forEach((h) => { const el = document.getElementById(`hotspot-${h.id}`); if (el) el.addEventListener('click', (e) => { e.stopPropagation(); this.selectEduTab(h.id); }); });

        window.addEventListener('resize', () => {
            if (this.camera && this.renderer) {
                this.camera.aspect = window.innerWidth / window.innerHeight;
                this.camera.fov = this.getEffectiveFov();
                this.camera.updateProjectionMatrix();
                this.renderer.setSize(window.innerWidth, window.innerHeight);
                this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, window.innerWidth < 768 ? 1.0 : 2));
            }
        });

        window.openSafeSiagaSplash = () => this.reopenSplash();
    }

    animate() {
        if (!this.isSceneActive) return;
        this.animFrameId = requestAnimationFrame(this.animate);

        const delta = this.clock.getDelta();
        const time = this.clock.getElapsedTime();

        this.scrollProgress += (this.targetScrollProgress - this.scrollProgress) * 0.085;

        const camState = this.interpolateCamera(this.scrollProgress);

        let driftX = 0, driftY = 0;
        if (this.scrollProgress < 0.05) { driftX = Math.sin(time * 0.18) * 0.08; driftY = Math.cos(time * 0.22) * 0.03; }

        this.camera.position.set(camState.pos.x + driftX, camState.pos.y + driftY, camState.pos.z);
        this.camera.lookAt(camState.look);

        if (this.skyMesh) this.skyMesh.position.set(this.camera.position.x, this.camera.position.y - 12.0, this.camera.position.z);

        this.updateUIState(this.scrollProgress, camState.index);
        this.updateHotspotProjections();
        if (window.updateSplashAudioMix) {
            window.updateSplashAudioMix(this.scrollProgress);
        } else {
            this.updateAudioMix(this.scrollProgress);
        }

        if (this.waterNormalTex) { this.waterNormalTex.offset.x = time * 0.016; this.waterNormalTex.offset.y = time * 0.012; }
        if (this.oceanMesh) this.oceanMesh.position.y = -0.145 + Math.sin(time * 0.8) * 0.003;

        const lavaPulse = 0.92 + 0.12 * Math.sin(time * 1.6) + 0.06 * Math.cos(time * 2.8);
        if (this.lavaMaterial && this.lavaMaterial.uniforms) { this.lavaMaterial.uniforms.uTime.value = time; this.lavaMaterial.uniforms.uIntensity.value = lavaPulse; }
        if (this.craterLight) this.craterLight.intensity = 2.2 * lavaPulse;

        if (this.smokeParticles && this.smokeData) {
            const positions = this.smokeParticles.geometry.attributes.position.array;
            const co = new THREE.Vector3(0.174, 0.345, 0.023);
            for (let i = 0; i < this.smokeData.length; i++) {
                const d = this.smokeData[i];
                let py = positions[i*3+1] + d.speedY * delta;
                if (py > d.origY + d.maxHeight) { py = d.origY; positions[i*3] = co.x+(Math.random()-0.5)*0.05; positions[i*3+2] = co.z+(Math.random()-0.5)*0.05; }
                else { positions[i*3] += Math.sin(time*0.8+d.seed)*d.driftX*delta; positions[i*3+2] += Math.cos(time*0.7+d.seed)*d.driftZ*delta; }
                positions[i*3+1] = py;
            }
            this.smokeParticles.geometry.attributes.position.needsUpdate = true;
        }

        if (this.boat) {
            const bx = this.baseBoatPos.x + Math.sin(time*0.30)*0.006;
            const bz = this.baseBoatPos.z + Math.cos(time*0.25)*0.006;
            const wH = this.getOceanWave(bx, bz, time);
            const sX = this.getOceanWave(bx+0.12,bz,time) - this.getOceanWave(bx-0.12,bz,time);
            const sZ = this.getOceanWave(bx,bz+0.12,time) - this.getOceanWave(bx,bz-0.12,time);
            this.boat.position.set(bx, this.baseBoatPos.y + wH, bz);
            this.boat.rotation.x = this.baseBoatRot.x + (sZ/0.24)*0.12;
            this.boat.rotation.z = this.baseBoatRot.z - (sX/0.24)*0.10;
            this.boat.rotation.y = this.baseBoatRot.y + Math.sin(time*0.15)*0.015;
            if (this.boatLight) this.boatLight.position.set(this.boat.position.x, this.boat.position.y + 0.16, this.boat.position.z);
        }

        this.renderer.render(this.scene, this.camera);
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => new SafeSiagaScrollExploration());
} else {
    new SafeSiagaScrollExploration();
}
