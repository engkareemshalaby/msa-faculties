import * as THREE from 'three';

/**
 * Helper to create a realistic procedural spur gear with radial teeth.
 */
function createSpurGear(radius, teeth, thickness, hubMat, toothMat) {
    const group = new THREE.Group();
    const disc = new THREE.Mesh(new THREE.CylinderGeometry(radius, radius, thickness, 32), hubMat);
    disc.rotation.x = Math.PI / 2;
    const hub = new THREE.Mesh(new THREE.CylinderGeometry(radius * 0.38, radius * 0.38, thickness * 1.45, 20), toothMat);
    hub.rotation.x = Math.PI / 2;
    const bore = new THREE.Mesh(new THREE.CylinderGeometry(radius * 0.16, radius * 0.16, thickness * 1.6, 16), new THREE.MeshStandardMaterial({ color: 0x041b30, metalness: 0.5, roughness: 0.4 }));
    bore.rotation.x = Math.PI / 2;
    group.add(disc, hub, bore);

    const toothW = (2 * Math.PI * radius) / (teeth * 2.15);
    const toothH = radius * 0.22;
    const toothGeo = new THREE.BoxGeometry(toothW, toothH, thickness * 0.92);
    for (let i = 0; i < teeth; i++) {
        const angle = (i / teeth) * Math.PI * 2;
        const tooth = new THREE.Mesh(toothGeo, toothMat);
        tooth.position.set(Math.cos(angle) * (radius + toothH * 0.42), Math.sin(angle) * (radius + toothH * 0.42), 0);
        tooth.rotation.z = angle - Math.PI / 2;
        group.add(tooth);
    }

    return group;
}

/**
 * Lightweight, configurable, lazy-loaded Three.js 3D Scene Engine for MSA Faculties.
 * Each faculty configures its own meaningful discipline scene via CMS (`homepage_layout.scene_3d`).
 */
export function mountFacultyScene(container) {
    const sceneKey = container.getAttribute('data-pub-3d-scene') || 'engineering_robotics';
    if (sceneKey === 'none') return;

    const accentHex = container.getAttribute('data-pub-accent') || '#DCA127';
    const navyHex = container.getAttribute('data-pub-navy') || '#062B4B';

    const width = container.clientWidth || 640;
    const height = container.clientHeight || 520;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'low-power' });
    } catch {
        return;
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.75));
    renderer.setSize(width, height);
    renderer.outputColorSpace = THREE.SRGBColorSpace;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 100);
    camera.position.set(0.4, 0.85, 6.9);
    camera.lookAt(0, 0.15, 0);

    // Architectural studio lighting
    const ambient = new THREE.AmbientLight(0xffffff, 0.82);
    const keyLight = new THREE.DirectionalLight(0xffffff, 1.45);
    keyLight.position.set(5, 7, 6);
    const rimLight = new THREE.PointLight(new THREE.Color(accentHex), 2.8, 28);
    rimLight.position.set(-4.5, 2.5, 4.5);
    const underLight = new THREE.DirectionalLight(new THREE.Color(navyHex), 0.9);
    underLight.position.set(-4, -3, -4);
    scene.add(ambient, keyLight, rimLight, underLight);

    const accentMat = new THREE.MeshStandardMaterial({
        color: new THREE.Color(accentHex),
        metalness: 0.52,
        roughness: 0.24,
    });
    const steelMat = new THREE.MeshStandardMaterial({
        color: 0xeaf0f6,
        metalness: 0.45,
        roughness: 0.28,
    });
    const darkMetalMat = new THREE.MeshStandardMaterial({
        color: 0x0d2d4a,
        metalness: 0.55,
        roughness: 0.35,
    });
    const wireMat = new THREE.MeshBasicMaterial({
        color: new THREE.Color(accentHex),
        wireframe: true,
        transparent: true,
        opacity: 0.28,
    });

    const root = new THREE.Group();
    scene.add(root);

    const animParts = [];
    let customTick = null;

    if (sceneKey === 'engineering_robotics') {
        // MEANINGFUL ENGINEERING ASSEMBLY:
        // 1. Calibrated Architectural Blueprint Base Plinth
        const plinth = new THREE.Mesh(new THREE.CylinderGeometry(2.35, 2.55, 0.16, 48), darkMetalMat);
        plinth.position.y = -1.55;
        const plinthRing = new THREE.Mesh(new THREE.TorusGeometry(2.36, 0.03, 12, 72), accentMat);
        plinthRing.rotation.x = Math.PI / 2;
        plinthRing.position.y = -1.46;
        root.add(plinth, plinthRing);

        // 2. Articulated 6-Axis Industrial Robotic Arm (Mechatronics + Industrial Systems)
        const armBase = new THREE.Group();
        armBase.position.set(-0.35, -1.45, 0.15);
        const pedestal = new THREE.Mesh(new THREE.CylinderGeometry(0.55, 0.72, 0.48, 28), steelMat);
        pedestal.position.y = 0.24;
        const collar = new THREE.Mesh(new THREE.CylinderGeometry(0.58, 0.58, 0.12, 28), accentMat);
        collar.position.y = 0.48;
        armBase.add(pedestal, collar);

        // Waist Turret
        const waist = new THREE.Group();
        waist.position.y = 0.56;
        const turretBox = new THREE.Mesh(new THREE.BoxGeometry(0.68, 0.44, 0.64), darkMetalMat);
        turretBox.position.y = 0.22;
        const shoulderHub = new THREE.Mesh(new THREE.CylinderGeometry(0.28, 0.28, 0.78, 24), accentMat);
        shoulderHub.rotation.x = Math.PI / 2;
        shoulderHub.position.y = 0.36;
        waist.add(turretBox, shoulderHub);
        armBase.add(waist);

        // Lower Arm Boom + Hydraulic Piston
        const shoulderPivot = new THREE.Group();
        shoulderPivot.position.set(0, 0.36, 0);
        const lowerBeam = new THREE.Mesh(new THREE.BoxGeometry(0.28, 1.55, 0.32), steelMat);
        lowerBeam.position.y = 0.78;
        const piston = new THREE.Mesh(new THREE.CylinderGeometry(0.065, 0.065, 1.15, 16), accentMat);
        piston.position.set(0.24, 0.62, 0);
        const elbowHub = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.24, 0.52, 24), accentMat);
        elbowHub.rotation.x = Math.PI / 2;
        elbowHub.position.y = 1.54;
        shoulderPivot.add(lowerBeam, piston, elbowHub);
        waist.add(shoulderPivot);

        // Forearm Boom + Wrist + Precision Dual Gripper
        const elbowPivot = new THREE.Group();
        elbowPivot.position.set(0, 1.54, 0);
        const foreArm = new THREE.Mesh(new THREE.BoxGeometry(1.42, 0.22, 0.24), steelMat);
        foreArm.position.x = 0.7;
        const wristCollar = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.16, 0.32, 20), accentMat);
        wristCollar.rotation.z = Math.PI / 2;
        wristCollar.position.x = 1.42;
        const fingerTop = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.06, 0.14), steelMat);
        const fingerBot = new THREE.Mesh(new THREE.BoxGeometry(0.38, 0.06, 0.14), steelMat);
        fingerTop.position.set(1.66, 0.11, 0);
        fingerBot.position.set(1.66, -0.11, 0);
        const laserNode = new THREE.Mesh(new THREE.SphereGeometry(0.08, 16, 16), new THREE.MeshBasicMaterial({ color: new THREE.Color(accentHex) }));
        laserNode.position.set(1.88, 0, 0);
        elbowPivot.add(foreArm, wristCollar, fingerTop, fingerBot, laserNode);
        shoulderPivot.add(elbowPivot);

        root.add(armBase);

        // 3. Counter-Meshing Precision Spur Gear Drive Train (Mechanical Systems)
        const gearLarge = createSpurGear(0.76, 16, 0.18, darkMetalMat, accentMat);
        gearLarge.position.set(1.32, -0.58, -0.45);
        const gearSmall = createSpurGear(0.46, 10, 0.18, steelMat, accentMat);
        gearSmall.position.set(1.32 + 1.12, -0.58 + 0.65, -0.45);
        root.add(gearLarge, gearSmall);

        // 4. Architectural Structural Truss Arc (Architectural & Civil Engineering)
        const archSegments = 14;
        const trussPts = [];
        for (let i = 0; i <= archSegments; i++) {
            const t = (i / archSegments) * Math.PI;
            const rOuter = 2.55;
            const rInner = 2.22;
            const ox = Math.cos(t) * rOuter;
            const oy = Math.sin(t) * rOuter - 1.35;
            const ix = Math.cos(t) * rInner;
            const iy = Math.sin(t) * rInner - 1.35;
            if (i < archSegments) {
                const nt = ((i + 1) / archSegments) * Math.PI;
                const nox = Math.cos(nt) * rOuter;
                const noy = Math.sin(nt) * rOuter - 1.35;
                const nix = Math.cos(nt) * rInner;
                const niy = Math.sin(nt) * rInner - 1.35;
                trussPts.push(
                    new THREE.Vector3(ox, oy, -1.05), new THREE.Vector3(nox, noy, -1.05),
                    new THREE.Vector3(ix, iy, -1.05), new THREE.Vector3(nix, niy, -1.05),
                    new THREE.Vector3(ox, oy, -1.05), new THREE.Vector3(ix, iy, -1.05),
                    new THREE.Vector3(ox, oy, -1.05), new THREE.Vector3(nix, niy, -1.05)
                );
            }
        }
        const trussGeo = new THREE.BufferGeometry().setFromPoints(trussPts);
        const trussLines = new THREE.LineSegments(trussGeo, new THREE.LineBasicMaterial({ color: new THREE.Color(accentHex), transparent: true, opacity: 0.42 }));
        root.add(trussLines);

        // Smooth realistic engineering kinematics loop
        let t = 0;
        customTick = () => {
            t += 0.012;
            waist.rotation.y = Math.sin(t * 0.65) * 0.48;
            shoulderPivot.rotation.z = 0.24 + Math.sin(t * 0.9) * 0.18;
            elbowPivot.rotation.z = -0.32 + Math.cos(t * 0.9) * 0.22;
            const grip = 0.095 + (Math.sin(t * 1.8) + 1) * 0.032;
            fingerTop.position.y = grip;
            fingerBot.position.y = -grip;
            gearLarge.rotation.z += 0.0065;
            gearSmall.rotation.z -= 0.0065 * (16 / 10);
        };
    } else if (sceneKey === 'cs_neural') {
        const nodes = [];
        const nodeGeo = new THREE.SphereGeometry(0.115, 16, 16);
        for (let i = 0; i < 28; i++) {
            const phi = Math.acos(-1 + (2 * i) / 28);
            const theta = Math.sqrt(28 * Math.PI) * phi;
            const r = 1.85;
            const m = new THREE.Mesh(nodeGeo, i % 3 === 0 ? steelMat : accentMat);
            m.position.set(r * Math.cos(theta) * Math.sin(phi), r * Math.sin(theta) * Math.sin(phi), r * Math.cos(phi));
            root.add(m);
            nodes.push(m.position);
        }
        const pts = [];
        for (let i = 0; i < nodes.length; i++) {
            for (let j = i + 1; j < nodes.length; j++) {
                if (nodes[i].distanceTo(nodes[j]) < 1.48) pts.push(nodes[i], nodes[j]);
            }
        }
        const lines = new THREE.LineSegments(new THREE.BufferGeometry().setFromPoints(pts), new THREE.LineBasicMaterial({ color: new THREE.Color(accentHex), transparent: true, opacity: 0.55 }));
        const coreCube = new THREE.Mesh(new THREE.OctahedronGeometry(0.62, 0), accentMat);
        const orbitA = new THREE.Mesh(new THREE.TorusGeometry(2.35, 0.025, 12, 72), steelMat);
        const orbitB = new THREE.Mesh(new THREE.TorusGeometry(2.15, 0.03, 12, 72), accentMat);
        orbitA.rotation.x = Math.PI / 3;
        orbitB.rotation.y = Math.PI / 3;
        root.add(lines, coreCube, orbitA, orbitB);
        animParts.push({ mesh: root, sx: 0.001, sy: 0.004 }, { mesh: coreCube, sx: -0.006, sy: 0.009 }, { mesh: orbitA, sx: 0.003, sy: -0.004 }, { mesh: orbitB, sx: -0.004, sy: 0.003 });
    } else if (sceneKey === 'dentistry_arch') {
        const archGroup = new THREE.Group();
        const unitGeo = new THREE.CapsuleGeometry(0.19, 0.28, 10, 16);
        for (let i = -5; i <= 5; i++) {
            const t = (i / 5) * (Math.PI * 0.48);
            const unit = new THREE.Mesh(unitGeo, Math.abs(i) <= 2 ? steelMat : accentMat);
            unit.position.set(Math.sin(t) * 1.55, Math.cos(t) * 0.12, Math.cos(t) * 1.35 - 0.55);
            unit.rotation.y = -t;
            archGroup.add(unit);
        }
        const scanRingOuter = new THREE.Mesh(new THREE.TorusGeometry(2.25, 0.035, 16, 84), accentMat);
        const scanRingInner = new THREE.Mesh(new THREE.TorusGeometry(1.88, 0.02, 12, 64), steelMat);
        const scanHalo = new THREE.Mesh(new THREE.IcosahedronGeometry(2.05, 1), wireMat);
        scanRingOuter.rotation.x = Math.PI / 2.2;
        scanRingInner.rotation.x = Math.PI / 2.6;
        scanRingInner.rotation.y = Math.PI / 6;
        root.add(archGroup, scanRingOuter, scanRingInner, scanHalo);
        animParts.push({ mesh: archGroup, sx: 0.001, sy: 0.0045 }, { mesh: scanRingOuter, sx: 0.002, sy: -0.005 }, { mesh: scanRingInner, sx: -0.003, sy: 0.004 }, { mesh: scanHalo, sx: -0.0015, sy: -0.0025 });
    } else if (sceneKey === 'biotech_dna') {
        const sphereGeo = new THREE.SphereGeometry(0.11, 14, 14);
        const barGeo = new THREE.CylinderGeometry(0.025, 0.025, 1.5, 8);
        barGeo.rotateZ(Math.PI / 2);
        for (let i = -8; i <= 8; i++) {
            const y = i * 0.24;
            const a = i * 0.45;
            const s1 = new THREE.Mesh(sphereGeo, accentMat);
            const s2 = new THREE.Mesh(sphereGeo, steelMat);
            s1.position.set(Math.cos(a) * 0.8, y, Math.sin(a) * 0.8);
            s2.position.set(-Math.cos(a) * 0.8, y, -Math.sin(a) * 0.8);
            const bar = new THREE.Mesh(barGeo, darkMetalMat);
            bar.position.set(0, y, 0);
            bar.rotation.y = -a;
            root.add(s1, s2, bar);
        }
        animParts.push({ mesh: root, sx: 0.001, sy: 0.006 });
    } else if (sceneKey === 'pharmacy_molecular') {
        const atomGeo = new THREE.SphereGeometry(0.28, 20, 20);
        for (let i = 0; i < 6; i++) {
            const a = (i / 6) * Math.PI * 2;
            const atom = new THREE.Mesh(atomGeo, i % 2 === 0 ? accentMat : steelMat);
            atom.position.set(Math.cos(a) * 1.35, Math.sin(a) * 1.35, i % 2 === 0 ? 0.25 : -0.25);
            root.add(atom);
        }
        const ring = new THREE.Mesh(new THREE.TorusGeometry(1.35, 0.05, 14, 60), steelMat);
        const halo = new THREE.Mesh(new THREE.TorusGeometry(2.05, 0.03, 14, 60), accentMat);
        halo.rotation.x = Math.PI / 2.6;
        root.add(ring, halo);
        animParts.push({ mesh: root, sx: 0.003, sy: 0.005 });
    } else if (sceneKey === 'management_dataviz') {
        [0.8, 1.25, 1.65, 2.1, 2.6].forEach((h, i) => {
            const bar = new THREE.Mesh(new THREE.BoxGeometry(0.42, h, 0.42), i >= 3 ? accentMat : steelMat);
            bar.position.set((i - 2) * 0.68, h / 2 - 1.2, 0);
            root.add(bar);
        });
        const orbit = new THREE.Mesh(new THREE.TorusGeometry(2.15, 0.035, 14, 72), accentMat);
        orbit.rotation.x = Math.PI / 2.2;
        root.add(orbit);
        animParts.push({ mesh: root, sx: 0.001, sy: 0.004 });
    } else {
        const knot = new THREE.Mesh(new THREE.TorusKnotGeometry(1.15, 0.24, 96, 18), accentMat);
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
        targetX = ((e.clientX - rect.left) / rect.width - 0.5) * 0.55;
        targetY = ((e.clientY - rect.top) / rect.height - 0.5) * 0.35;
    };
    container.addEventListener('pointermove', onPointerMove, { passive: true });

    let active = true;
    let rafId = 0;

    const visObserver = new IntersectionObserver((entries) => {
        active = entries[0]?.isIntersecting ?? true;
    }, { threshold: 0.05 });
    visObserver.observe(container);

    const resizeObserver = new ResizeObserver(() => {
        const w = container.clientWidth || 640;
        const h = container.clientHeight || 520;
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

        if (customTick) customTick();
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
