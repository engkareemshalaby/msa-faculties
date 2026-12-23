import * as THREE from 'three';

/**
 * Lightweight, configurable, lazy-loaded Three.js 3D Scene Engine for MSA Faculties.
 * Each faculty selects a discipline scene via CMS (`homepage_layout.scene_3d`).
 * Always renders over/alongside a static WebP fallback; skips mobile / reduced-motion.
 */
export function mountFacultyScene(container) {
    const sceneKey = container.getAttribute('data-pub-3d-scene') || 'engineering_robotics';
    if (sceneKey === 'none') return;

    const accentHex = container.getAttribute('data-pub-accent') || '#DCA127';
    const navyHex = container.getAttribute('data-pub-navy') || '#062B4B';

    const width = container.clientWidth || 520;
    const height = container.clientHeight || 420;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'low-power' });
    } catch {
        return; // Keep static fallback silently if WebGL is unavailable
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
    renderer.setSize(width, height);
    renderer.outputColorSpace = THREE.SRGBColorSpace;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, width / height, 0.1, 100);
    camera.position.set(0, 0.35, 6.2);

    // Architectural studio lighting
    const ambient = new THREE.AmbientLight(0xffffff, 0.72);
    const keyLight = new THREE.DirectionalLight(0xffffff, 1.35);
    keyLight.position.set(4.5, 6, 5.5);
    const rimLight = new THREE.PointLight(new THREE.Color(accentHex), 2.4, 24);
    rimLight.position.set(-4.5, -2.5, 4);
    const fillLight = new THREE.DirectionalLight(new THREE.Color(navyHex), 0.75);
    fillLight.position.set(-5, 3, -4);
    scene.add(ambient, keyLight, rimLight, fillLight);

    const accentMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color(accentHex),
        metalness: 0.42,
        roughness: 0.28,
    });
    const wireMat = new THREE.MeshBasicMaterial({
        color: new THREE.Color(accentHex),
        wireframe: true,
        transparent: true,
        opacity: 0.38,
    });
    const whiteMat = new THREE.MeshStandardMaterial({
        color: 0xf8fafc,
        metalness: 0.22,
        roughness: 0.32,
    });
    const navyMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color(navyHex),
        metalness: 0.35,
        roughness: 0.4,
    });

    const root = new THREE.Group();
    scene.add(root);

    const animParts = [];

    if (sceneKey === 'engineering_robotics') {
        // Architectural Isometric Core + Interlocking Precision Gyroscope Rings + Robotic Articulation Nodes
        const core = new THREE.Mesh(new THREE.OctahedronGeometry(1.15, 0), accentMat);
        const cage = new THREE.Mesh(new THREE.IcosahedronGeometry(1.82, 1), wireMat);
        const ringOuter = new THREE.Mesh(new THREE.TorusGeometry(2.2, 0.045, 16, 80), whiteMat);
        const ringInner = new THREE.Mesh(new THREE.TorusGeometry(1.62, 0.06, 16, 64), accentMat);
        ringInner.rotation.x = Math.PI / 3;
        ringOuter.rotation.y = Math.PI / 5;

        // Articulated robotic orbital satellites
        for (let i = 0; i < 6; i++) {
            const angle = (i / 6) * Math.PI * 2;
            const node = new THREE.Mesh(new THREE.BoxGeometry(0.24, 0.24, 0.24), i % 2 === 0 ? whiteMat : accentMat);
            node.position.set(Math.cos(angle) * 2.2, Math.sin(angle) * 2.2, 0);
            ringOuter.add(node);
        }

        root.add(core, cage, ringOuter, ringInner);
        animParts.push({ mesh: core, sx: 0.004, sy: 0.008 }, { mesh: cage, sx: -0.002, sy: -0.004 }, { mesh: ringOuter, sx: 0.003, sy: 0.005 }, { mesh: ringInner, sx: -0.005, sy: 0.003 });
    } else if (sceneKey === 'cs_neural') {
        const nodes = [];
        const nodeGeo = new THREE.SphereGeometry(0.115, 16, 16);
        for (let i = 0; i < 28; i++) {
            const phi = Math.acos(-1 + (2 * i) / 28);
            const theta = Math.sqrt(28 * Math.PI) * phi;
            const r = 1.85;
            const m = new THREE.Mesh(nodeGeo, i % 3 === 0 ? whiteMat : accentMat);
            m.position.set(r * Math.cos(theta) * Math.sin(phi), r * Math.sin(theta) * Math.sin(phi), r * Math.cos(phi));
            root.add(m);
            nodes.push(m.position);
        }
        const pts = [];
        for (let i = 0; i < nodes.length; i++) {
            for (let j = i + 1; j < nodes.length; j++) {
                if (nodes[i].distanceTo(nodes[j]) < 1.48) {
                    pts.push(nodes[i], nodes[j]);
                }
            }
        }
        const lineGeo = new THREE.BufferGeometry().setFromPoints(pts);
        const lines = new THREE.LineSegments(lineGeo, new THREE.LineBasicMaterial({ color: new THREE.Color(accentHex), transparent: true, opacity: 0.55 }));
        const coreCube = new THREE.Mesh(new THREE.OctahedronGeometry(0.65, 0), accentMat);
        const orbitA = new THREE.Mesh(new THREE.TorusGeometry(2.35, 0.025, 12, 72), whiteMat);
        const orbitB = new THREE.Mesh(new THREE.TorusGeometry(2.15, 0.03, 12, 72), accentMat);
        orbitA.rotation.x = Math.PI / 3;
        orbitB.rotation.y = Math.PI / 3;
        root.add(lines, coreCube, orbitA, orbitB);
        animParts.push(
            { mesh: root, sx: 0.001, sy: 0.004 },
            { mesh: coreCube, sx: -0.006, sy: 0.009 },
            { mesh: orbitA, sx: 0.003, sy: -0.004 },
            { mesh: orbitB, sx: -0.004, sy: 0.003 }
        );
    } else if (sceneKey === 'dentistry_arch') {
        // Sculpted Precision Digital Dentistry Arch + CBCT 3D Scanning Rings
        const archGroup = new THREE.Group();
        const unitGeo = new THREE.CapsuleGeometry(0.19, 0.28, 10, 16);
        for (let i = -5; i <= 5; i++) {
            const t = (i / 5) * (Math.PI * 0.48);
            const x = Math.sin(t) * 1.55;
            const z = Math.cos(t) * 1.35 - 0.55;
            const unit = new THREE.Mesh(unitGeo, Math.abs(i) <= 2 ? whiteMat : accentMat);
            unit.position.set(x, Math.cos(t) * 0.12, z);
            unit.rotation.y = -t;
            archGroup.add(unit);
        }
        const scanRingOuter = new THREE.Mesh(new THREE.TorusGeometry(2.25, 0.035, 16, 84), accentMat);
        const scanRingInner = new THREE.Mesh(new THREE.TorusGeometry(1.88, 0.02, 12, 64), whiteMat);
        const scanHalo = new THREE.Mesh(new THREE.IcosahedronGeometry(2.05, 1), wireMat);
        scanRingOuter.rotation.x = Math.PI / 2.2;
        scanRingInner.rotation.x = Math.PI / 2.6;
        scanRingInner.rotation.y = Math.PI / 6;
        root.add(archGroup, scanRingOuter, scanRingInner, scanHalo);
        animParts.push(
            { mesh: archGroup, sx: 0.001, sy: 0.0045 },
            { mesh: scanRingOuter, sx: 0.002, sy: -0.005 },
            { mesh: scanRingInner, sx: -0.003, sy: 0.004 },
            { mesh: scanHalo, sx: -0.0015, sy: -0.0025 }
        );
    } else if (sceneKey === 'biotech_dna') {
        const sphereGeo = new THREE.SphereGeometry(0.11, 14, 14);
        const barGeo = new THREE.CylinderGeometry(0.025, 0.025, 1.5, 8);
        barGeo.rotateZ(Math.PI / 2);
        for (let i = -8; i <= 8; i++) {
            const y = i * 0.24;
            const a = i * 0.45;
            const s1 = new THREE.Mesh(sphereGeo, accentMat);
            const s2 = new THREE.Mesh(sphereGeo, whiteMat);
            s1.position.set(Math.cos(a) * 0.8, y, Math.sin(a) * 0.8);
            s2.position.set(-Math.cos(a) * 0.8, y, -Math.sin(a) * 0.8);
            const bar = new THREE.Mesh(barGeo, navyMat);
            bar.position.set(0, y, 0);
            bar.rotation.y = -a;
            root.add(s1, s2, bar);
        }
        animParts.push({ mesh: root, sx: 0.001, sy: 0.006 });
    } else if (sceneKey === 'pharmacy_molecular') {
        const atomGeo = new THREE.SphereGeometry(0.28, 20, 20);
        for (let i = 0; i < 6; i++) {
            const a = (i / 6) * Math.PI * 2;
            const atom = new THREE.Mesh(atomGeo, i % 2 === 0 ? accentMat : whiteMat);
            atom.position.set(Math.cos(a) * 1.35, Math.sin(a) * 1.35, (i % 2 === 0 ? 0.25 : -0.25));
            root.add(atom);
        }
        const ring = new THREE.Mesh(new THREE.TorusGeometry(1.35, 0.05, 14, 60), whiteMat);
        const halo = new THREE.Mesh(new THREE.TorusGeometry(2.05, 0.03, 14, 60), accentMat);
        halo.rotation.x = Math.PI / 2.6;
        root.add(ring, halo);
        animParts.push({ mesh: root, sx: 0.003, sy: 0.005 });
    } else if (sceneKey === 'management_dataviz') {
        const heights = [0.8, 1.25, 1.65, 2.1, 2.6];
        heights.forEach((h, i) => {
            const bar = new THREE.Mesh(new THREE.BoxGeometry(0.42, h, 0.42), i >= 3 ? accentMat : whiteMat);
            bar.position.set((i - 2) * 0.68, h / 2 - 1.2, 0);
            root.add(bar);
        });
        const orbit = new THREE.Mesh(new THREE.TorusGeometry(2.15, 0.035, 14, 72), accentMat);
        orbit.rotation.x = Math.PI / 2.2;
        root.add(orbit);
        animParts.push({ mesh: root, sx: 0.001, sy: 0.004 });
    } else {
        // Sculptural Editorial Crystal & Orbital Rings (Dentistry, Arts, Media, Languages, PT, Nutrition)
        const knot = new THREE.Mesh(new THREE.TorusKnotGeometry(1.15, 0.26, 96, 18), accentMat);
        const shell = new THREE.Mesh(new THREE.IcosahedronGeometry(2.05, 1), wireMat);
        root.add(knot, shell);
        animParts.push({ mesh: knot, sx: 0.003, sy: 0.006 }, { mesh: shell, sx: -0.002, sy: -0.003 });
    }

    const mount = container.querySelector('[data-pub-3d-canvas]') || container;
    mount.innerHTML = '';
    mount.appendChild(renderer.domElement);
    container.classList.add('is-3d-ready');

    let targetX = 0;
    let targetY = 0;
    const onPointerMove = (e) => {
        const rect = container.getBoundingClientRect();
        targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 0.65;
        targetY = ((e.clientY - rect.top) / rect.height - 0.5) * 0.45;
    };
    container.addEventListener('pointermove', onPointerMove, { passive: true });

    let active = true;
    let rafId = 0;

    const visObserver = new IntersectionObserver((entries) => {
        active = entries[0]?.isIntersecting ?? true;
    }, { threshold: 0.05 });
    visObserver.observe(container);

    const resizeObserver = new ResizeObserver(() => {
        const w = container.clientWidth || 520;
        const h = container.clientHeight || 420;
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        renderer.setSize(w, h);
    });
    resizeObserver.observe(container);

    const animate = () => {
        rafId = requestAnimationFrame(animate);
        if (!active) return;

        root.rotation.y += (targetX - root.rotation.y) * 0.04;
        root.rotation.x += (targetY - root.rotation.x) * 0.04;

        animParts.forEach((p) => {
            p.mesh.rotation.x += p.sx;
            p.mesh.rotation.y += p.sy;
        });

        renderer.render(scene, camera);
    };
    animate();

    return () => {
        cancelAnimationFrame(rafId);
        container.removeEventListener('pointermove', onPointerMove);
        visObserver.disconnect();
        resizeObserver.disconnect();
        renderer.dispose();
    };
}
