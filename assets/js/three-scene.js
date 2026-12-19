import * as THREE from 'https://unpkg.com/three@0.160.0/build/three.module.js';

const prefersReducedMotion = () =>
  window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function hasWebGL() {
  try {
    const canvas = document.createElement('canvas');
    return !!(window.WebGLRenderingContext && (canvas.getContext('webgl') || canvas.getContext('experimental-webgl')));
  } catch {
    return false;
  }
}

function renderFallbackSvg(container, label = 'Interactive 3D Biology Visual') {
  container.innerHTML = `
    <svg viewBox="0 0 420 280" class="w-100 h-100" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="${label}">
      <defs>
        <linearGradient id="fbGrad" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stop-color="#123C32"/>
          <stop offset="100%" stop-color="#25B77A"/>
        </linearGradient>
      </defs>
      <circle cx="210" cy="140" r="105" fill="#D9F5E8" opacity="0.65"/>
      <path d="M90 80 C140 80, 140 160, 190 160 C240 160, 240 80, 290 80 C340 80, 340 160, 370 160" stroke="url(#fbGrad)" stroke-width="6" fill="none" stroke-linecap="round"/>
      <path d="M90 160 C140 160, 140 80, 190 80 C240 80, 240 160, 290 160 C340 160, 340 80, 370 80" stroke="#F2B544" stroke-width="5" fill="none" stroke-linecap="round"/>
      <text x="210" y="250" text-anchor="middle" font-family="Poppins, sans-serif" font-size="13" font-weight="600" fill="#123C32">${label}</text>
    </svg>
  `;
}

function createDnaGroup(THREE_NS, turns = 2.4, pairs = 22, radius = 1.15, height = 5.4) {
  const group = new THREE_NS.Group();
  const strandMatA = new THREE_NS.MeshStandardMaterial({ color: 0x16845b, roughness: 0.25, metalness: 0.15 });
  const strandMatB = new THREE_NS.MeshStandardMaterial({ color: 0x25b77a, roughness: 0.25, metalness: 0.15 });
  const rungMat = new THREE_NS.MeshStandardMaterial({ color: 0xd9f5e8, roughness: 0.4 });
  const goldMat = new THREE_NS.MeshStandardMaterial({ color: 0xf2b544, roughness: 0.2, metalness: 0.35 });

  const sphereGeo = new THREE_NS.SphereGeometry(0.14, 16, 16);
  const smallSphereGeo = new THREE_NS.SphereGeometry(0.09, 12, 12);

  for (let i = 0; i < pairs; i++) {
    const t = i / (pairs - 1);
    const angle = t * Math.PI * 2 * turns;
    const y = (t - 0.5) * height;

    const x1 = Math.cos(angle) * radius;
    const z1 = Math.sin(angle) * radius;
    const x2 = Math.cos(angle + Math.PI) * radius;
    const z2 = Math.sin(angle + Math.PI) * radius;

    const nodeA = new THREE_NS.Mesh(sphereGeo, strandMatA);
    nodeA.position.set(x1, y, z1);
    group.add(nodeA);

    const nodeB = new THREE_NS.Mesh(sphereGeo, strandMatB);
    nodeB.position.set(x2, y, z2);
    group.add(nodeB);

    // Base-pair rung connecting A & B
    const dist = Math.hypot(x2 - x1, z2 - z1);
    const rungGeo = new THREE_NS.CylinderGeometry(0.038, 0.038, dist, 8);
    const rung = new THREE_NS.Mesh(rungGeo, rungMat);
    rung.position.set((x1 + x2) / 2, y, (z1 + z2) / 2);
    rung.lookAt(x2, y, z2);
    rung.rotateX(Math.PI / 2);
    group.add(rung);

    // Center nucleotide marker
    const mid = new THREE_NS.Mesh(smallSphereGeo, i % 2 === 0 ? goldMat : strandMatB);
    mid.position.set((x1 + x2) / 2, y, (z1 + z2) / 2);
    group.add(mid);
  }
  return group;
}

function createCellGroup(THREE_NS, isPlant = false) {
  const group = new THREE_NS.Group();
  const outerGeo = isPlant
    ? new THREE_NS.BoxGeometry(2.3, 1.8, 1.8)
    : new THREE_NS.SphereGeometry(1.35, 28, 28);
  const outerMat = new THREE_NS.MeshStandardMaterial({
    color: isPlant ? 0x16845b : 0x25b77a,
    transparent: true,
    opacity: 0.28,
    roughness: 0.2
  });
  group.add(new THREE_NS.Mesh(outerGeo, outerMat));

  const nucleus = new THREE_NS.Mesh(
    new THREE_NS.SphereGeometry(0.5, 24, 24),
    new THREE_NS.MeshStandardMaterial({ color: 0x123c32, roughness: 0.3 })
  );
  nucleus.position.set(isPlant ? -0.35 : 0, 0.1, 0);
  group.add(nucleus);

  if (isPlant) {
    const vacuole = new THREE_NS.Mesh(
      new THREE_NS.SphereGeometry(0.42, 18, 18),
      new THREE_NS.MeshStandardMaterial({ color: 0xd9f5e8, transparent: true, opacity: 0.75 })
    );
    vacuole.position.set(0.45, -0.1, 0.1);
    group.add(vacuole);
  }

  const orgMat = new THREE_NS.MeshStandardMaterial({ color: 0xf2b544, roughness: 0.3 });
  for (let i = 0; i < 6; i++) {
    const org = new THREE_NS.Mesh(new THREE_NS.CapsuleGeometry(0.08, 0.18, 6, 10), orgMat);
    const a = (i / 6) * Math.PI * 2;
    org.position.set(Math.cos(a) * 0.8, Math.sin(a) * 0.55, Math.sin(a * 2) * 0.4);
    org.rotation.set(a, a * 0.5, 0);
    group.add(org);
  }
  return group;
}

function createMoleculeGroup(THREE_NS) {
  const group = new THREE_NS.Group();
  const atomMat1 = new THREE_NS.MeshStandardMaterial({ color: 0x16845b, roughness: 0.25 });
  const atomMat2 = new THREE_NS.MeshStandardMaterial({ color: 0xf2b544, roughness: 0.25 });
  const bondMat = new THREE_NS.MeshStandardMaterial({ color: 0xd9f5e8, roughness: 0.4 });

  const positions = [
    [0, 0, 0],
    [1.0, 0.6, 0.2],
    [-1.0, 0.5, -0.3],
    [0.2, -1.0, 0.5],
    [1.6, -0.3, -0.4],
    [-1.4, -0.6, 0.4]
  ];
  positions.forEach((p, idx) => {
    const mesh = new THREE_NS.Mesh(new THREE_NS.SphereGeometry(idx === 0 ? 0.36 : 0.24, 20, 20), idx % 2 === 0 ? atomMat1 : atomMat2);
    mesh.position.set(p[0], p[1], p[2]);
    group.add(mesh);

    if (idx > 0) {
      const dist = Math.hypot(p[0], p[1], p[2]);
      const cyl = new THREE_NS.Mesh(new THREE_NS.CylinderGeometry(0.06, 0.06, dist, 10), bondMat);
      cyl.position.set(p[0] / 2, p[1] / 2, p[2] / 2);
      cyl.lookAt(p[0], p[1], p[2]);
      cyl.rotateX(Math.PI / 2);
      group.add(cyl);
    }
  });
  return group;
}

function createAssetMesh(THREE_NS, modelType) {
  switch (modelType) {
    case 'dna':
      return createDnaGroup(THREE_NS, 2.0, 16, 0.9, 3.8);
    case 'human-cell':
      return createCellGroup(THREE_NS, false);
    case 'plant-cell':
      return createCellGroup(THREE_NS, true);
    case 'molecules':
      return createMoleculeGroup(THREE_NS);
    case 'chromosomes': {
      const g = new THREE_NS.Group();
      const mat = new THREE_NS.MeshStandardMaterial({ color: 0x16845b, roughness: 0.3 });
      const c1 = new THREE_NS.Mesh(new THREE_NS.CapsuleGeometry(0.22, 1.8, 10, 16), mat);
      c1.rotation.z = 0.38;
      const c2 = new THREE_NS.Mesh(new THREE_NS.CapsuleGeometry(0.22, 1.8, 10, 16), mat);
      c2.rotation.z = -0.38;
      const centro = new THREE_NS.Mesh(new THREE_NS.SphereGeometry(0.28, 18, 18), new THREE_NS.MeshStandardMaterial({ color: 0xf2b544 }));
      g.add(c1, c2, centro);
      return g;
    }
    case 'microscope': {
      const g = new THREE_NS.Group();
      const bodyMat = new THREE_NS.MeshStandardMaterial({ color: 0x123c32, metalness: 0.35, roughness: 0.3 });
      const lensMat = new THREE_NS.MeshStandardMaterial({ color: 0xf2b544, metalness: 0.5, roughness: 0.2 });
      const base = new THREE_NS.Mesh(new THREE_NS.BoxGeometry(1.6, 0.22, 1.2), bodyMat);
      base.position.y = -1.1;
      const arm = new THREE_NS.Mesh(new THREE_NS.CylinderGeometry(0.14, 0.16, 1.8, 14), bodyMat);
      arm.position.set(-0.45, -0.2, 0);
      const tube = new THREE_NS.Mesh(new THREE_NS.CylinderGeometry(0.18, 0.18, 1.1, 16), lensMat);
      tube.position.set(0.15, 0.55, 0);
      tube.rotation.z = -0.3;
      const stage = new THREE_NS.Mesh(new THREE_NS.BoxGeometry(1.0, 0.1, 0.9), bodyMat);
      stage.position.set(0.15, -0.35, 0);
      g.add(base, arm, tube, stage);
      return g;
    }
    default: {
      // Stylized 3D scientific torus-knot / organ cluster for anatomy concepts
      const g = new THREE_NS.Group();
      const mainMat = new THREE_NS.MeshStandardMaterial({
        color: modelType === 'heart' ? 0xe11d48 : 0x16845b,
        roughness: 0.28,
        metalness: 0.15
      });
      const core = new THREE_NS.Mesh(new THREE_NS.TorusKnotGeometry(0.72, 0.24, 72, 14), mainMat);
      g.add(core);
      const orbit = new THREE_NS.Mesh(
        new THREE_NS.TorusGeometry(1.3, 0.04, 12, 48),
        new THREE_NS.MeshStandardMaterial({ color: 0xf2b544 })
      );
      orbit.rotation.x = Math.PI / 3;
      g.add(orbit);
      return g;
    }
  }
}

export function initHero3DScene(containerId = 'hero3DCanvas') {
  const container = document.getElementById(containerId);
  if (!container) return;

  if (!hasWebGL()) {
    renderFallbackSvg(container, '3D DNA Double Helix');
    return;
  }

  const width = container.clientWidth || 520;
  const height = container.clientHeight || 440;
  const isMobile = window.innerWidth < 768;

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
  camera.position.set(0, 0.2, isMobile ? 7.8 : 6.8);

  const renderer = new THREE.WebGLRenderer({ antialias: !isMobile, alpha: true, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.5 : 2));
  renderer.setSize(width, height);
  container.innerHTML = '';
  container.appendChild(renderer.domElement);

  // Soft Emerald Lighting
  const ambient = new THREE.AmbientLight(0xd9f5e8, 1.3);
  const dir1 = new THREE.DirectionalLight(0xffffff, 1.8);
  dir1.position.set(5, 6, 6);
  const dir2 = new THREE.DirectionalLight(0x25b77a, 1.2);
  dir2.position.set(-5, -4, 3);
  scene.add(ambient, dir1, dir2);

  // Main DNA Double Helix
  const dna = createDnaGroup(THREE, 2.5, isMobile ? 16 : 24, 1.15, 5.6);
  dna.rotation.z = 0.25;
  scene.add(dna);

  // Floating 3D Cell
  const cell = createCellGroup(THREE, false);
  cell.scale.setScalar(0.45);
  cell.position.set(-2.3, 1.35, -0.8);
  scene.add(cell);

  // Floating Molecule
  const mol = createMoleculeGroup(THREE);
  mol.scale.setScalar(0.42);
  mol.position.set(2.2, -1.2, -0.5);
  scene.add(mol);

  // Scientific Particles
  const particleCount = isMobile ? 55 : 140;
  const pGeo = new THREE.BufferGeometry();
  const pPos = new Float32Array(particleCount * 3);
  for (let i = 0; i < particleCount * 3; i++) {
    pPos[i] = (Math.random() - 0.5) * 11;
  }
  pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
  const pMat = new THREE.PointsMaterial({ color: 0x16845b, size: 0.06, transparent: true, opacity: 0.55 });
  const particles = new THREE.Points(pGeo, pMat);
  scene.add(particles);

  let mouseX = 0;
  let mouseY = 0;
  let isVisible = true;
  let rafId = null;

  if (!isMobile) {
    container.addEventListener('mousemove', (e) => {
      const rect = container.getBoundingClientRect();
      mouseX = ((e.clientX - rect.left) / rect.width - 0.5) * 0.7;
      mouseY = ((e.clientY - rect.top) / rect.height - 0.5) * 0.5;
    });
  }

  const observer = new IntersectionObserver((entries) => {
    isVisible = entries[0]?.isIntersecting ?? true;
  }, { threshold: 0.05 });
  observer.observe(container);

  const onResize = () => {
    if (!container.clientWidth || !container.clientHeight) return;
    camera.aspect = container.clientWidth / container.clientHeight;
    camera.updateProjectionMatrix();
    renderer.setSize(container.clientWidth, container.clientHeight);
  };
  window.addEventListener('resize', onResize);

  const animate = () => {
    rafId = requestAnimationFrame(animate);
    if (!isVisible) return;

    const speed = prefersReducedMotion() ? 0.0015 : 0.008;
    dna.rotation.y += speed;
    cell.rotation.y -= speed * 0.8;
    cell.rotation.x += speed * 0.4;
    mol.rotation.y += speed * 1.1;
    particles.rotation.y += speed * 0.25;

    camera.position.x += (mouseX - camera.position.x) * 0.05;
    camera.position.y += (-mouseY + 0.2 - camera.position.y) * 0.05;
    camera.lookAt(0, 0, 0);

    renderer.render(scene, camera);
  };

  animate();

  return () => {
    if (rafId) cancelAnimationFrame(rafId);
    observer.disconnect();
    window.removeEventListener('resize', onResize);
    renderer.dispose();
  };
}

export function initAssetLibraryViewers() {
  const stages = document.querySelectorAll('[data-3d-model]');
  if (stages.length === 0) return;

  if (!hasWebGL()) {
    stages.forEach((el) => renderFallbackSvg(el, el.getAttribute('data-3d-label') || '3D Biology Model'));
    return;
  }

  const isMobile = window.innerWidth < 768;

  stages.forEach((stage) => {
    const modelType = stage.getAttribute('data-3d-model');
    const w = stage.clientWidth || 320;
    const h = stage.clientHeight || 240;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, w / h, 0.1, 50);
    camera.position.set(0, 0.1, 4.6);

    const renderer = new THREE.WebGLRenderer({ antialias: !isMobile, alpha: true });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
    renderer.setSize(w, h);
    stage.innerHTML = '';
    stage.appendChild(renderer.domElement);

    const amb = new THREE.AmbientLight(0xd9f5e8, 1.35);
    const dir = new THREE.DirectionalLight(0xffffff, 1.6);
    dir.position.set(4, 5, 5);
    scene.add(amb, dir);

    const mesh = createAssetMesh(THREE, modelType);
    scene.add(mesh);

    let visible = false;
    const io = new IntersectionObserver((entries) => {
      visible = entries[0]?.isIntersecting ?? false;
    }, { threshold: 0.1 });
    io.observe(stage);

    const loop = () => {
      requestAnimationFrame(loop);
      if (!visible) return;
      mesh.rotation.y += prefersReducedMotion() ? 0.002 : 0.01;
      renderer.render(scene, camera);
    };
    loop();
  });
}
