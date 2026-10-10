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
        this.setupEruptionSystem();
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

    // Sistem Aliran Lava Meluber (Cascading Molten Magma Streams)
    setupLavaFlows() {
        if (!this.volcanoMesh) return;
        const textureLoader = new THREE.TextureLoader();
        const rockyLavaTex = textureLoader.load('volcano/rocky_lava_texture.png');
        rockyLavaTex.wrapS = THREE.RepeatWrapping;
        rockyLavaTex.wrapT = THREE.RepeatWrapping;
        rockyLavaTex.repeat.set(1.5, 7.0);
        rockyLavaTex.colorSpace = THREE.SRGBColorSpace;
        this.rockyLavaTex = rockyLavaTex;

        this.lavaFlowMat = new THREE.MeshStandardMaterial({
            map: rockyLavaTex,
            emissiveMap: rockyLavaTex,
            emissive: new THREE.Color(0xff4400),
            emissiveIntensity: 0.1,
            roughness: 0.35,
            metalness: 0.15,
            transparent: true,
            opacity: 0.0,
            depthWrite: false,
            side: THREE.DoubleSide
        });

        const raycaster = new THREE.Raycaster();
        const streams2D = [
            // Jalur 1: Lembah Utama Depan (Front Gully)
            [
                [0.174, 0.023], [0.176, 0.07], [0.180, 0.14], [0.185, 0.22], [0.190, 0.32], [0.198, 0.44], [0.205, 0.58]
            ],
            // Jalur 2: Lereng Barat / Kiri (West Ridge)
            [
                [0.174, 0.023], [0.135, 0.05], [0.075, 0.11], [0.005, 0.19], [-0.075, 0.28], [-0.155, 0.39], [-0.245, 0.52]
            ],
            // Jalur 3: Lereng Timur / Kanan (East Ridge)
            [
                [0.174, 0.023], [0.225, 0.04], [0.295, 0.09], [0.385, 0.16], [0.485, 0.26], [0.595, 0.38], [0.705, 0.52]
            ],
            // Jalur 4: Lereng Belakang / Kaldera Samping (Back Ridge)
            [
                [0.174, 0.023], [0.215, -0.04], [0.275, -0.12], [0.355, -0.22], [0.445, -0.34], [0.545, -0.48]
            ]
        ];

        this.lavaFlowMeshes = [];
        this.lavaFlowGroup = new THREE.Group();

        streams2D.forEach((pts2D) => {
            const sampledPoints = [];
            for (let i = 0; i < pts2D.length; i++) {
                const [x, z] = pts2D[i];
                raycaster.set(new THREE.Vector3(x, 1.2, z), new THREE.Vector3(0, -1, 0));
                const hits = raycaster.intersectObject(this.volcanoMesh, true);
                if (hits.length > 0) {
                    const hit = hits[0];
                    const pt = hit.point.clone().addScaledVector(hit.face.normal, 0.006);
                    sampledPoints.push(pt);
                } else {
                    sampledPoints.push(new THREE.Vector3(x, 0.345 - i * 0.055, z));
                }
            }

            if (sampledPoints.length < 2) return;

            const curve = new THREE.CatmullRomCurve3(sampledPoints);
            const divisions = 36;
            const curvePoints = curve.getPoints(divisions);

            const geom = new THREE.BufferGeometry();
            const positions = [];
            const uvs = [];
            const indices = [];

            const startWidth = 0.035;
            const endWidth = 0.072;

            for (let i = 0; i <= divisions; i++) {
                const t = i / divisions;
                const p = curvePoints[i];
                const tangent = curve.getTangent(t).normalize();
                const up = new THREE.Vector3(0, 1, 0);
                const side = new THREE.Vector3().crossVectors(tangent, up).normalize();
                const w = THREE.MathUtils.lerp(startWidth, endWidth, t);

                const pLeft = p.clone().addScaledVector(side, -w * 0.5);
                const pRight = p.clone().addScaledVector(side, w * 0.5);

                positions.push(pLeft.x, pLeft.y, pLeft.z);
                positions.push(pRight.x, pRight.y, pRight.z);

                uvs.push(0, t * 6.0);
                uvs.push(1, t * 6.0);

                if (i < divisions) {
                    const base = i * 2;
                    indices.push(base, base + 1, base + 2);
                    indices.push(base + 1, base + 3, base + 2);
                }
            }

            geom.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
            geom.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
            geom.setIndex(indices);
            geom.computeVertexNormals();

            const mesh = new THREE.Mesh(geom, this.lavaFlowMat);
            mesh.renderOrder = 3;
            this.lavaFlowGroup.add(mesh);
            this.lavaFlowMeshes.push(mesh);
        });

        // Cahaya termal lelehan lava di lereng
        this.lavaStreamLight1 = new THREE.PointLight(0xff3a00, 0, 4.0);
        this.lavaStreamLight1.position.set(0.18, 0.22, 0.25);
        this.volcanoGroup.add(this.lavaStreamLight1);

        this.lavaStreamLight2 = new THREE.PointLight(0xff4400, 0, 3.5);
        this.lavaStreamLight2.position.set(0.04, 0.16, 0.22);
        this.volcanoGroup.add(this.lavaStreamLight2);

        this.volcanoGroup.add(this.lavaFlowGroup);
    }

    setupEruptionSystem() {
        this.eruptionTimer = 60.0;
        this.isErupting = false;
        this.eruptionElapsed = 0;
        this.eruptionDuration = 14.0;
        this.eruptionShake = 0;

        const craterOrigin = new THREE.Vector3(0.174, 0.345, 0.023);
        const textureLoader = new THREE.TextureLoader();

        // 1. Kilatan Cahaya Termal Kawah & Ledakan Detonasi
        this.eruptionLight = new THREE.PointLight(0xff4400, 0, 20.0);
        this.eruptionLight.position.set(craterOrigin.x, craterOrigin.y + 0.12, craterOrigin.z);
        this.volcanoGroup.add(this.eruptionLight);

        // 2. Cincin Gelombang Kejut Ledakan (Detonation Shockwave Ring)
        const ringGeo = new THREE.RingGeometry(0.04, 0.25, 48);
        const ringMat = new THREE.MeshBasicMaterial({
            color: 0xff6611,
            transparent: true,
            opacity: 0,
            side: THREE.DoubleSide,
            depthWrite: false,
            blending: THREE.AdditiveBlending
        });
        this.eruptionShockRing = new THREE.Mesh(ringGeo, ringMat);
        this.eruptionShockRing.rotation.x = -Math.PI / 2;
        this.eruptionShockRing.position.set(craterOrigin.x, craterOrigin.y + 0.02, craterOrigin.z);
        this.eruptionShockRing.renderOrder = 4;
        this.volcanoGroup.add(this.eruptionShockRing);

        // 3. Kolom Awan Abu Vulkanik Berkelanjutan (Continuous Volumetric Pyroclastic Plume)
        const ashTex = textureLoader.load('volcano/texture_ash_puff.png');
        ashTex.colorSpace = THREE.SRGBColorSpace;

        const ashCount = this.isMobile ? 180 : 340;
        const ashGeo = new THREE.BufferGeometry();
        const ashPositions = new Float32Array(ashCount * 3);
        const ashSizes = new Float32Array(ashCount);
        const ashAngles = new Float32Array(ashCount);
        const ashProgress = new Float32Array(ashCount);
        const ashColors = new Float32Array(ashCount * 3);

        this.ashData = [];
        for (let i = 0; i < ashCount; i++) {
            ashPositions[i * 3] = craterOrigin.x;
            ashPositions[i * 3 + 1] = -999;
            ashPositions[i * 3 + 2] = craterOrigin.z;

            let layerType = 0;
            if (i < ashCount * 0.45) layerType = 0;
            else if (i < ashCount * 0.82) layerType = 1;
            else layerType = 2;

            ashSizes[i] = layerType === 0 ? (this.isMobile ? 0.35 : 0.52) : (this.isMobile ? 0.58 : 0.88);
            ashAngles[i] = Math.random() * Math.PI * 2;
            ashProgress[i] = 0.0;

            ashColors[i * 3] = 0.85;
            ashColors[i * 3 + 1] = 0.82;
            ashColors[i * 3 + 2] = 0.80;

            this.ashData.push({
                active: false,
                delay: 0,
                layerType: layerType,
                vx: 0,
                vy: 0,
                vz: 0,
                angle: ashAngles[i],
                rotSpeed: (Math.random() - 0.5) * 0.45,
                life: 0,
                maxLife: 0
            });
        }

        ashGeo.setAttribute('position', new THREE.BufferAttribute(ashPositions, 3));
        ashGeo.setAttribute('aSize', new THREE.BufferAttribute(ashSizes, 1));
        ashGeo.setAttribute('aAngle', new THREE.BufferAttribute(ashAngles, 1));
        ashGeo.setAttribute('aLifeProgress', new THREE.BufferAttribute(ashProgress, 1));
        ashGeo.setAttribute('aColor', new THREE.BufferAttribute(ashColors, 3));

        const ashShaderMat = new THREE.ShaderMaterial({
            uniforms: {
                uTexture: { value: ashTex }
            },
            vertexShader: `
                attribute float aSize;
                attribute float aAngle;
                attribute float aLifeProgress;
                attribute vec3 aColor;

                varying float vAngle;
                varying float vLifeProgress;
                varying vec3 vColor;

                void main() {
                    vAngle = aAngle;
                    vLifeProgress = aLifeProgress;
                    vColor = aColor;

                    vec4 mvPos = modelViewMatrix * vec4(position, 1.0);
                    float currentScale = aSize * (1.0 + aLifeProgress * 2.8);
                    gl_PointSize = currentScale * (380.0 / -mvPos.z);
                    gl_Position = projectionMatrix * mvPos;
                }
            `,
            fragmentShader: `
                uniform sampler2D uTexture;
                varying float vAngle;
                varying float vLifeProgress;
                varying vec3 vColor;

                void main() {
                    vec2 uv = gl_PointCoord - 0.5;
                    float s = sin(vAngle);
                    float c = cos(vAngle);
                    uv = mat2(c, -s, s, c) * uv + 0.5;

                    if (uv.x < 0.0 || uv.x > 1.0 || uv.y < 0.0 || uv.y > 1.0) discard;

                    vec4 tex = texture2D(uTexture, uv);

                    float fadeIn = smoothstep(0.0, 0.08, vLifeProgress);
                    float fadeOut = 1.0 - smoothstep(0.68, 1.0, vLifeProgress);
                    float alpha = tex.a * fadeIn * fadeOut * 0.96;

                    if (alpha < 0.015) discard;

                    gl_FragColor = vec4(tex.rgb * vColor, alpha);
                }
            `,
            transparent: true,
            depthWrite: false,
            blending: THREE.NormalBlending
        });

        this.ashParticles = new THREE.Points(ashGeo, ashShaderMat);
        this.ashParticles.frustumCulled = false;
        this.ashParticles.renderOrder = 2;
        this.volcanoGroup.add(this.ashParticles);

        // 4. Air Mancur Magma Pijar Berkelanjutan & Lontaran Bom Lava (Additive Incandescent Ejecta)
        const bombTex = textureLoader.load('volcano/texture_lava_bomb.png');
        bombTex.colorSpace = THREE.SRGBColorSpace;

        const bombCount = this.isMobile ? 220 : 380;
        const bombGeo = new THREE.BufferGeometry();
        const bombPositions = new Float32Array(bombCount * 3);
        const bombColors = new Float32Array(bombCount * 3);
        const bombSizes = new Float32Array(bombCount);

        this.bombData = [];
        for (let i = 0; i < bombCount; i++) {
            bombPositions[i * 3] = craterOrigin.x;
            bombPositions[i * 3 + 1] = -999;
            bombPositions[i * 3 + 2] = craterOrigin.z;

            bombColors[i * 3] = 3.0;
            bombColors[i * 3 + 1] = 2.4;
            bombColors[i * 3 + 2] = 1.2;

            const isFountain = i < (bombCount * 0.65);
            bombSizes[i] = isFountain ? (0.045 + Math.random() * 0.040) : (0.095 + Math.random() * 0.075);

            this.bombData.push({
                active: false,
                delay: 0,
                isFountain: isFountain,
                vx: 0,
                vy: 0,
                vz: 0,
                life: 0,
                maxLife: 0,
                isGrounded: false
            });
        }

        bombGeo.setAttribute('position', new THREE.BufferAttribute(bombPositions, 3));
        bombGeo.setAttribute('color', new THREE.BufferAttribute(bombColors, 3));
        bombGeo.setAttribute('aSize', new THREE.BufferAttribute(bombSizes, 1));

        const bombShaderMat = new THREE.ShaderMaterial({
            uniforms: {
                uTexture: { value: bombTex }
            },
            vertexShader: `
                attribute float aSize;
                attribute vec3 color;
                varying vec3 vColor;
                void main() {
                    vColor = color;
                    vec4 mvPos = modelViewMatrix * vec4(position, 1.0);
                    gl_PointSize = aSize * (360.0 / -mvPos.z);
                    gl_Position = projectionMatrix * mvPos;
                }
            `,
            fragmentShader: `
                uniform sampler2D uTexture;
                varying vec3 vColor;
                void main() {
                    vec4 tex = texture2D(uTexture, gl_PointCoord);
                    if (tex.a < 0.015) discard;
                    gl_FragColor = vec4(tex.rgb * vColor, tex.a);
                }
            `,
            transparent: true,
            depthWrite: false,
            blending: THREE.AdditiveBlending
        });

        this.bombParticles = new THREE.Points(bombGeo, bombShaderMat);
        this.bombParticles.frustumCulled = false;
        this.bombParticles.renderOrder = 10;
        this.volcanoGroup.add(this.bombParticles);

        window.triggerVolcanicEruption = (e) => {
            if (e && e.preventDefault) e.preventDefault();
            this.triggerEruption(true);
        };
    }

    triggerEruption(force = false) {
        if (this.isErupting && !force) return;
        this.isErupting = true;
        this.eruptionElapsed = 0;
        this.eruptionTimer = 60.0;
        this.eruptionShake = 2.4;

        if (window.playVolcanicEruptionSound) {
            window.playVolcanicEruptionSound();
        }

        const craterOrigin = new THREE.Vector3(0.174, 0.345, 0.023);

        // Siapkan lontaran bom lava & air mancur pijar
        const bombCount = this.bombData.length;
        for (let i = 0; i < bombCount; i++) {
            const b = this.bombData[i];
            b.active = false;
            b.isGrounded = false;
            b.life = 0;

            const angle = Math.random() * Math.PI * 2;
            if (b.isFountain) {
                b.delay = Math.random() * 0.9;
                b.maxLife = 0.9 + Math.random() * 1.1;
                const spread = 0.05 + Math.random() * 0.14;
                b.vx = Math.cos(angle) * spread;
                b.vz = Math.sin(angle) * spread;
                b.vy = 0.95 + Math.random() * 1.25;
            } else {
                b.delay = Math.random() * 2.2;
                b.maxLife = 2.6 + Math.random() * 2.8;
                const spread = 0.12 + Math.random() * 0.38;
                b.vx = Math.cos(angle) * spread;
                b.vz = Math.sin(angle) * spread;
                b.vy = 1.35 + Math.random() * 1.55;
            }
        }

        // Siapkan semburan kolom abu piroklastik berkelanjutan
        const ashCount = this.ashData.length;
        for (let i = 0; i < ashCount; i++) {
            const a = this.ashData[i];
            a.active = false;
            a.life = 0;

            const angle = Math.random() * Math.PI * 2;
            const radialX = Math.cos(angle);
            const radialZ = Math.sin(angle);

            if (a.layerType === 0) {
                a.delay = (i / (ashCount * 0.45)) * 2.2;
                a.maxLife = 5.5 + Math.random() * 3.5;
                a.vy = 0.58 + Math.random() * 0.38;
                a.vx = radialX * (0.015 + Math.random() * 0.04);
                a.vz = radialZ * (0.015 + Math.random() * 0.04);
            } else if (a.layerType === 1) {
                a.delay = 0.5 + Math.random() * 3.2;
                a.maxLife = 7.0 + Math.random() * 4.5;
                a.vy = 0.30 + Math.random() * 0.32;
                a.vx = radialX * (0.08 + Math.random() * 0.20);
                a.vz = radialZ * (0.08 + Math.random() * 0.20);
            } else {
                a.delay = Math.random() * 2.0;
                a.maxLife = 4.0 + Math.random() * 3.0;
                a.vy = 0.12 + Math.random() * 0.15;
                a.vx = radialX * (0.06 + Math.random() * 0.14);
                a.vz = radialZ * (0.06 + Math.random() * 0.14);
            }
        }
    }

    updateEruption(delta, time) {
        const craterOrigin = new THREE.Vector3(0.174, 0.345, 0.023);

        if (this.isErupting) {
            this.eruptionElapsed += delta;

            // 1. Kilatan cahaya kawah
            if (this.eruptionLight) {
                if (this.eruptionElapsed < 0.35) {
                    this.eruptionLight.intensity = (this.eruptionElapsed / 0.35) * 20.0;
                } else {
                    const decay = Math.max(0, 1.0 - (this.eruptionElapsed - 0.35) / 5.5);
                    this.eruptionLight.intensity = decay * 20.0;
                }
            }

            // 2. Kilatan lava kawah
            if (this.lavaMaterial && this.lavaMaterial.uniforms) {
                const blastPulse = Math.max(1.0, 1.0 + (1.0 - Math.min(1.0, this.eruptionElapsed / 3.0)) * 6.0);
                this.lavaMaterial.uniforms.uIntensity.value = blastPulse;
            }

            // 3. Gelombang kejut detonation ring
            if (this.eruptionShockRing) {
                if (this.eruptionElapsed < 1.3) {
                    const prog = this.eruptionElapsed / 1.3;
                    const scale = 0.3 + prog * 10.0;
                    this.eruptionShockRing.scale.set(scale, scale, scale);
                    this.eruptionShockRing.material.opacity = (1.0 - prog) * 0.92;
                } else {
                    this.eruptionShockRing.material.opacity = 0;
                }
            }

            // 4. Simulasi Lava Meluber Pada Permukaan Gunung (Shader Surface Overflow)
            if (this.volcanoUniforms) {
                this.volcanoUniforms.uTime.value = time;
                const flowProg = Math.min(1.0, this.eruptionElapsed / 2.2);
                this.volcanoUniforms.uLavaFlow.value = flowProg;
            }

            if (this.eruptionElapsed >= this.eruptionDuration) {
                this.isErupting = false;
                this.eruptionTimer = 60.0;
            }
        } else {
            this.eruptionTimer -= delta;
            if (this.eruptionTimer <= 0) {
                this.triggerEruption();
            }

            if (this.volcanoUniforms && this.volcanoUniforms.uLavaFlow.value > 0) {
                this.volcanoUniforms.uTime.value = time;
                this.volcanoUniforms.uLavaFlow.value = Math.max(0, this.volcanoUniforms.uLavaFlow.value - delta * 0.15);
            }
        }

        // Teks timer HUD
        const timerEl = document.getElementById('eruption-timer-text');
        if (timerEl) {
            if (this.isErupting) {
                timerEl.textContent = '🔥 Erupsi Aktif!';
            } else {
                const s = Math.max(0, Math.ceil(this.eruptionTimer));
                timerEl.textContent = 'Erupsi: 00:' + s.toString().padStart(2, '0');
            }
        }

        // 5. Pergerakan Bom Lava & Air Mancur Magma Pijar Berkelanjutan
        if (this.bombParticles && this.bombData) {
            const positions = this.bombParticles.geometry.attributes.position.array;
            const colors = this.bombParticles.geometry.attributes.color.array;

            for (let i = 0; i < this.bombData.length; i++) {
                const b = this.bombData[i];

                if (!b.active) {
                    if (this.isErupting && this.eruptionElapsed >= b.delay) {
                        b.active = true;
                        b.isGrounded = false;
                        positions[i * 3] = craterOrigin.x + (Math.random() - 0.5) * 0.035;
                        positions[i * 3 + 1] = craterOrigin.y + 0.01;
                        positions[i * 3 + 2] = craterOrigin.z + (Math.random() - 0.5) * 0.035;
                    } else {
                        positions[i * 3 + 1] = -999;
                        continue;
                    }
                }

                b.life += delta;
                if (b.life >= b.maxLife || positions[i * 3 + 1] < -0.10) {
                    if (this.isErupting && b.isFountain) {
                        b.life = 0;
                        positions[i * 3] = craterOrigin.x + (Math.random() - 0.5) * 0.035;
                        positions[i * 3 + 1] = craterOrigin.y + 0.01;
                        positions[i * 3 + 2] = craterOrigin.z + (Math.random() - 0.5) * 0.035;
                        const angle = Math.random() * Math.PI * 2;
                        const spread = 0.05 + Math.random() * 0.14;
                        b.vx = Math.cos(angle) * spread;
                        b.vz = Math.sin(angle) * spread;
                        b.vy = 0.95 + Math.random() * 1.25;
                    } else {
                        b.active = false;
                        positions[i * 3 + 1] = -999;
                        continue;
                    }
                }

                if (b.vy < 0 && positions[i * 3 + 1] < (craterOrigin.y - 0.16) && !b.isGrounded) {
                    b.isGrounded = true;
                    b.vx *= 0.35;
                    b.vz *= 0.35;
                }

                if (!b.isGrounded) {
                    b.vy -= 1.15 * delta;
                    b.vx *= 0.994;
                    b.vz *= 0.994;
                    positions[i * 3] += b.vx * delta;
                    positions[i * 3 + 1] += b.vy * delta;
                    positions[i * 3 + 2] += b.vz * delta;
                } else {
                    positions[i * 3] += b.vx * delta * 0.4;
                    positions[i * 3 + 1] -= 0.05 * delta;
                    positions[i * 3 + 2] += b.vz * delta * 0.4;
                }

                const lifeProg = b.life / b.maxLife;
                if (lifeProg < 0.25) {
                    colors[i * 3] = 3.0;
                    colors[i * 3 + 1] = 2.4;
                    colors[i * 3 + 2] = 1.2;
                } else if (lifeProg < 0.60) {
                    const t = (lifeProg - 0.25) / 0.35;
                    colors[i * 3] = THREE.MathUtils.lerp(3.0, 1.8, t);
                    colors[i * 3 + 1] = THREE.MathUtils.lerp(2.4, 0.70, t);
                    colors[i * 3 + 2] = THREE.MathUtils.lerp(1.2, 0.08, t);
                } else {
                    const t = (lifeProg - 0.60) / 0.40;
                    const fade = 1.0 - t;
                    colors[i * 3] = THREE.MathUtils.lerp(1.8, 0.65, t) * fade;
                    colors[i * 3 + 1] = 0.20 * fade;
                    colors[i * 3 + 2] = 0.02 * fade;
                }
            }

            this.bombParticles.geometry.attributes.position.needsUpdate = true;
            this.bombParticles.geometry.attributes.color.needsUpdate = true;
        }

        // 6. Pergerakan Kolom Awan Abu Vulkanik 3 Lapisan (Shader-Driven)
        if (this.ashParticles && this.ashData) {
            const positions = this.ashParticles.geometry.attributes.position.array;
            const angles = this.ashParticles.geometry.attributes.aAngle.array;
            const progress = this.ashParticles.geometry.attributes.aLifeProgress.array;
            const colors = this.ashParticles.geometry.attributes.aColor.array;

            for (let i = 0; i < this.ashData.length; i++) {
                const a = this.ashData[i];

                if (!a.active) {
                    if (this.isErupting && this.eruptionElapsed >= a.delay) {
                        a.active = true;
                        positions[i * 3] = craterOrigin.x + (Math.random() - 0.5) * 0.035;
                        positions[i * 3 + 1] = craterOrigin.y;
                        positions[i * 3 + 2] = craterOrigin.z + (Math.random() - 0.5) * 0.035;
                    } else {
                        positions[i * 3 + 1] = -999;
                        continue;
                    }
                }

                a.life += delta;
                if (a.life >= a.maxLife) {
                    if (this.isErupting && a.layerType === 0) {
                        a.life = 0;
                        positions[i * 3] = craterOrigin.x + (Math.random() - 0.5) * 0.035;
                        positions[i * 3 + 1] = craterOrigin.y;
                        positions[i * 3 + 2] = craterOrigin.z + (Math.random() - 0.5) * 0.035;
                    } else {
                        a.active = false;
                        positions[i * 3 + 1] = -999;
                        continue;
                    }
                }

                const lifeProg = a.life / a.maxLife;
                progress[i] = lifeProg;

                a.angle += a.rotSpeed * delta;
                angles[i] = a.angle;

                positions[i * 3 + 1] += a.vy * delta;
                const heightFromCrater = positions[i * 3 + 1] - craterOrigin.y;
                const expansionMult = 1.0 + Math.min(3.2, heightFromCrater * 1.8);
                positions[i * 3] += (a.vx * expansionMult + Math.sin(time * 0.8 + i) * 0.02) * delta;
                positions[i * 3 + 2] += (a.vz * expansionMult + Math.cos(time * 0.7 + i) * 0.02) * delta;

                const thermalGlow = Math.max(0.0, 1.0 - heightFromCrater * 2.5);

                colors[i * 3] = THREE.MathUtils.lerp(0.35, 1.45, thermalGlow);
                colors[i * 3 + 1] = THREE.MathUtils.lerp(0.32, 0.85, thermalGlow);
                colors[i * 3 + 2] = THREE.MathUtils.lerp(0.30, 0.35, thermalGlow);
            }

            this.ashParticles.geometry.attributes.position.needsUpdate = true;
            this.ashParticles.geometry.attributes.aAngle.needsUpdate = true;
            this.ashParticles.geometry.attributes.aLifeProgress.needsUpdate = true;
            this.ashParticles.geometry.attributes.aColor.needsUpdate = true;
        }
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

        const darkVolcanoTex = textureLoader.load('volcano/text2.jpg', (tex) => { 
            tex.colorSpace = THREE.SRGBColorSpace; 
            tex.flipY = false; 
        });

        const rockyLavaTex = textureLoader.load('volcano/rocky_lava_texture.png');
        rockyLavaTex.wrapS = THREE.RepeatWrapping;
        rockyLavaTex.wrapT = THREE.RepeatWrapping;
        rockyLavaTex.repeat.set(4.0, 4.0);
        rockyLavaTex.colorSpace = THREE.SRGBColorSpace;
        this.rockyLavaTex = rockyLavaTex;

        this.volcanoUniforms = {
            uLavaFlow: { value: 0.0 },
            uTime: { value: 0.0 },
            uLavaTex: { value: rockyLavaTex }
        };

        const volcanoMat = new THREE.MeshStandardMaterial({ 
            map: darkVolcanoTex, 
            roughness: 0.86, 
            metalness: 0.06, 
            color: new THREE.Color(0.95, 0.95, 0.95) 
        });

        volcanoMat.onBeforeCompile = (shader) => {
            shader.uniforms.uLavaFlow = this.volcanoUniforms.uLavaFlow;
            shader.uniforms.uTime = this.volcanoUniforms.uTime;
            shader.uniforms.uLavaTex = this.volcanoUniforms.uLavaTex;

            shader.fragmentShader = shader.fragmentShader.replace(
                '#include <common>',
                `#include <common>
                uniform float uLavaFlow;
                uniform float uTime;
                uniform sampler2D uLavaTex;
                `
            );

            shader.fragmentShader = shader.fragmentShader.replace(
                '#include <emissivemap_fragment>',
                `#include <emissivemap_fragment>
                #ifdef USE_MAP
                if (uLavaFlow > 0.001) {
                    vec2 craterUV = vec2(0.53, 0.49);
                    vec2 delta = vMapUv - craterUV;
                    float dist = length(delta);
                    float ang = atan(delta.y, delta.x);
                    
                    // 1. Danau Magma Kawah Inti (Caldera Core Lake)
                    float calderaMask = 1.0 - smoothstep(0.012, 0.042, dist);
                    vec2 calderaUv = vMapUv * 26.0 + vec2(sin(uTime * 1.8 + dist * 40.0) * 0.04, cos(uTime * 1.4) * 0.04);
                    vec4 calderaTex = texture2D(uLavaTex, calderaUv);
                    
                    // 2. Aliran Lava Meluber Menuruni Lereng (Braided Lava River Channels)
                    // Sungai 1: Menuruni lereng depan kiri (lembah utama menghadap kamera)
                    float meander1 = sin(dist * 38.0) * 0.14 + cos(dist * 75.0) * 0.06;
                    float diff1 = abs(ang - (-1.85) + meander1);
                    diff1 = min(diff1, 6.28318 - diff1);
                    float width1 = 0.045 + dist * 0.16;
                    float river1 = 1.0 - smoothstep(width1 * 0.25, width1, diff1);
                    float reach1 = smoothstep(uLavaFlow * 0.34, uLavaFlow * 0.34 - 0.04, dist);
                    float bank1 = exp(-diff1 * 24.0) * 0.5;
                    float stream1 = (river1 + bank1) * reach1;
                    
                    // Sungai 2: Cabang lereng depan tengah-kanan
                    float meander2 = sin(dist * 42.0 + 1.2) * 0.12;
                    float diff2 = abs(ang - (-1.35) + meander2);
                    diff2 = min(diff2, 6.28318 - diff2);
                    float width2 = 0.040 + dist * 0.14;
                    float river2 = 1.0 - smoothstep(width2 * 0.20, width2, diff2);
                    float reach2 = smoothstep(uLavaFlow * 0.28, uLavaFlow * 0.28 - 0.04, dist);
                    float bank2 = exp(-diff2 * 24.0) * 0.5;
                    float stream2 = (river2 + bank2) * reach2;
                    
                    // Sungai 3: Cabang lereng kanan depan
                    float meander3 = cos(dist * 35.0 - 0.8) * 0.13;
                    float diff3 = abs(ang - (-0.75) + meander3);
                    diff3 = min(diff3, 6.28318 - diff3);
                    float width3 = 0.042 + dist * 0.15;
                    float river3 = 1.0 - smoothstep(width3 * 0.20, width3, diff3);
                    float reach3 = smoothstep(uLavaFlow * 0.32, uLavaFlow * 0.32 - 0.04, dist);
                    float bank3 = exp(-diff3 * 24.0) * 0.5;
                    float stream3 = (river3 + bank3) * reach3;
                    
                    // Sungai 4: Aliran lereng samping barat
                    float meander4 = sin(dist * 30.0 + 2.0) * 0.15;
                    float diff4 = abs(ang - 2.20 + meander4);
                    diff4 = min(diff4, 6.28318 - diff4);
                    float width4 = 0.040 + dist * 0.14;
                    float river4 = 1.0 - smoothstep(width4 * 0.22, width4, diff4);
                    float reach4 = smoothstep(uLavaFlow * 0.24, uLavaFlow * 0.24 - 0.04, dist);
                    float bank4 = exp(-diff4 * 24.0) * 0.5;
                    float stream4 = (river4 + bank4) * reach4;
                    
                    float allStreams = max(max(stream1, stream2), max(stream3, stream4));
                    
                    // 3. Tekstur Aliran Mengalir Menuruni Lereng (Downhill Flowing Molten Crust)
                    vec2 streamUv = vec2(ang * 3.5, dist * 24.0 - uTime * 0.32);
                    vec4 streamLava = texture2D(uLavaTex, streamUv);
                    
                    // Inti aliran berpendar membara, kerak basalt mendingin di tepian
                    float moltenCore = smoothstep(0.20, 0.80, streamLava.r) * allStreams;
                    float totalLava = max(calderaMask, moltenCore) * uLavaFlow;
                    
                    if (totalLava > 0.01) {
                        // Gradasi warna magma: Putih keemasan (sangat panas) -> Kuning oranye -> Merah pijar membara
                        vec3 coreFire = mix(vec3(1.0, 0.22, 0.02), vec3(1.0, 0.88, 0.35), streamLava.r);
                        vec3 hotWhite = mix(coreFire, vec3(1.0, 0.98, 0.85), smoothstep(0.70, 0.98, streamLava.r) * (calderaMask + allStreams));
                        totalEmissiveRadiance += hotWhite * totalLava * 3.2;
                    }
                }
                #endif
                `
            );
        };

        gltfLoader.load('volcano/volcano_island.glb', (gltf) => {
            gltf.scene.traverse((c) => { 
                if (c.isMesh) {
                    c.material = volcanoMat;
                    this.volcanoMesh = c;
                }
            });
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

        let shakeX = 0, shakeY = 0, shakeZ = 0;
        if (this.eruptionShake > 0.01) {
            const shake = this.eruptionShake * 0.0075;
            shakeX = (Math.random() - 0.5) * shake;
            shakeY = (Math.random() - 0.5) * shake * 0.6;
            shakeZ = (Math.random() - 0.5) * shake * 0.5;
            this.eruptionShake = Math.max(0, this.eruptionShake - delta * 0.75);
        }
        this.camera.position.set(camState.pos.x + driftX + shakeX, camState.pos.y + driftY + shakeY, camState.pos.z + shakeZ);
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

        if (this.updateEruption) {
            this.updateEruption(delta, time);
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
