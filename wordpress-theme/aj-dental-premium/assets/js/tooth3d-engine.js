import * as THREE from '../vendor/three.module.min.js';

/**
 * Procedural 3D Anatomical Molar Tooth Engine (Three.js — Optimized Demand-Driven Render)
 * Shared interactive cutaway molar with raycast selection, stepped layers, cursor parallax,
 * scroll-linked rotation, drag-to-orbit, viewport IntersectionObserver pausing, and auto-sleep.
 */

export const ANATOMY_REGIONS = [
  {
    id: 'enamel',
    index: '01',
    name: 'Enamel',
    subtitle: 'Outer Mineralized Shield',
    description:
      'The hardest mineral tissue in the human body, forming a translucent crystalline shell that protects the crown from daily chewing forces, acids, and thermal changes.',
    treatmentLabel: 'Explore Teeth Whitening & Preventive Sealants',
    treatmentSlug: 'cosmetic-dentistry',
    targetRot: { x: 0.16, y: -0.45 },
    targetZoom: 1.0,
  },
  {
    id: 'dentin',
    index: '02',
    name: 'Dentin',
    subtitle: 'Resilient Structural Core',
    description:
      'A dense, living mineralized layer beneath the enamel filled with microscopic tubules that cushion biting impact and transmit gentle thermal sensations.',
    treatmentLabel: 'Explore Crowns, Fillings & Restorations',
    treatmentSlug: 'crowns-bridges',
    targetRot: { x: 0.2, y: -0.78 },
    targetZoom: 1.08,
  },
  {
    id: 'pulp',
    index: '03',
    name: 'Pulp',
    subtitle: 'Living Vital Chamber',
    description:
      'The innermost soft-tissue core housing blood vessels, connective cells, and sensory fibers that nourish the developing tooth and maintain vitality.',
    treatmentLabel: 'Explore Pain-Free Root Canal Therapy',
    treatmentSlug: 'root-canal',
    targetRot: { x: 0.12, y: -0.68 },
    targetZoom: 1.18,
  },
  {
    id: 'nerves',
    index: '04',
    name: 'Nerves',
    subtitle: 'Sensory & Vascular Pathways',
    description:
      'Delicate neural filaments descending from the pulp chamber through each root canal to detect temperature, bite pressure, and protect against trauma.',
    treatmentLabel: 'Learn About Gentle Endodontic Relief',
    treatmentSlug: 'root-canal',
    targetRot: { x: 0.06, y: -0.62 },
    targetZoom: 1.16,
  },
  {
    id: 'roots',
    index: '05',
    name: 'Roots',
    subtitle: 'Alveolar Anchor System',
    description:
      'Bifurcated mineralized anchors embedded beneath the gumline into jawbone ligaments, stabilizing molars against powerful grinding forces.',
    treatmentLabel: 'Explore Dental Implants & Gum Care',
    treatmentSlug: 'dental-implants',
    targetRot: { x: -0.18, y: -0.42 },
    targetZoom: 1.05,
  },
];

export function isWebGLAvailable() {
  try {
    const canvas = document.createElement('canvas');
    return !!(
      window.WebGLRenderingContext &&
      (canvas.getContext('webgl2') || canvas.getContext('webgl') || canvas.getContext('experimental-webgl'))
    );
  } catch {
    return false;
  }
}

function evalCrownPoint(theta, phi, scaleRadius = 1.0, scaleY = 1.0) {
  const sinP = Math.sin(phi);
  const cosP = Math.cos(phi);
  const lobe = 1 + 0.085 * Math.cos(4 * (theta - Math.PI / 4)) + 0.03 * Math.cos(2 * theta);
  const neckTaper = phi > Math.PI * 0.62 ? 1 - 0.24 * Math.pow((phi - Math.PI * 0.62) / (Math.PI * 0.38), 1.4) : 1.0;
  const flare = 0.88 + 0.16 * Math.sin(phi * 0.95);

  const rXZ = 0.84 * scaleRadius * lobe * neckTaper * flare * (0.28 + 0.72 * Math.sin(Math.min(Math.PI, phi * 0.92)));
  const cuspRelief =
    Math.exp(-phi * 1.9) *
    (0.115 * Math.cos(4 * (theta - Math.PI / 4)) + 0.04 * Math.cos(2 * theta) - 0.095);

  const x = rXZ * Math.cos(theta);
  const z = rXZ * Math.sin(theta) * 0.92;
  const y = (0.44 + 0.44 * cosP + cuspRelief) * scaleY;
  return new THREE.Vector3(x, y, z);
}

function buildCutawayShellGeometry({
  thetaStart,
  thetaEnd,
  outerScale = 1.0,
  innerScale = 0.82,
  outerYScale = 1.0,
  innerYScale = 0.92,
  uSegs = 40,
  vSegs = 26,
}) {
  const positions = [];
  const indices = [];

  const addVertex = (v) => {
    const idx = positions.length / 3;
    positions.push(v.x, v.y, v.z);
    return idx;
  };

  const pushQuad = (a, b, c, d) => {
    indices.push(a, b, c, a, c, d);
  };

  const gridOuter = [];
  const gridInner = [];

  for (let i = 0; i <= uSegs; i++) {
    const u = i / uSegs;
    const theta = thetaStart + u * (thetaEnd - thetaStart);
    gridOuter[i] = [];
    gridInner[i] = [];
    for (let j = 0; j <= vSegs; j++) {
      const v = j / vSegs;
      const phi = 0.14 + v * (Math.PI * 0.78);
      gridOuter[i][j] = addVertex(evalCrownPoint(theta, phi, outerScale, outerYScale));
      gridInner[i][j] = addVertex(evalCrownPoint(theta, phi, innerScale, innerYScale));
    }
  }

  for (let i = 0; i < uSegs; i++) {
    for (let j = 0; j < vSegs; j++) {
      pushQuad(gridOuter[i][j], gridOuter[i][j + 1], gridOuter[i + 1][j + 1], gridOuter[i + 1][j]);
      pushQuad(gridInner[i][j], gridInner[i + 1][j], gridInner[i + 1][j + 1], gridInner[i][j + 1]);
    }
  }

  for (let j = 0; j < vSegs; j++) {
    pushQuad(gridOuter[0][j], gridInner[0][j], gridInner[0][j + 1], gridOuter[0][j + 1]);
    pushQuad(gridOuter[uSegs][j], gridOuter[uSegs][j + 1], gridInner[uSegs][j + 1], gridInner[uSegs][j]);
  }

  for (let i = 0; i < uSegs; i++) {
    pushQuad(gridOuter[i][0], gridOuter[i + 1][0], gridInner[i + 1][0], gridInner[i][0]);
    pushQuad(gridOuter[i][vSegs], gridInner[i][vSegs], gridInner[i + 1][vSegs], gridOuter[i + 1][vSegs]);
  }

  const geom = new THREE.BufferGeometry();
  geom.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
  geom.setIndex(indices);
  geom.computeVertexNormals();
  return geom;
}

function buildTaperedRootGeometry(curve, radialSegs = 18, tubularSegs = 26, baseRadius = 0.29) {
  const frames = curve.computeFrenetFrames(tubularSegs, false);
  const positions = [];
  const indices = [];

  for (let i = 0; i <= tubularSegs; i++) {
    const t = i / tubularSegs;
    const pt = curve.getPointAt(t);
    const N = frames.normals[i];
    const B = frames.binormals[i];
    const r = baseRadius * (1 - 0.78 * Math.pow(t, 0.85)) * Math.sin(Math.min(Math.PI / 2, (1 - t) * 4.2 + 0.14));

    for (let j = 0; j <= radialSegs; j++) {
      const a = (j / radialSegs) * Math.PI * 2;
      const rx = r * 1.12 * Math.cos(a);
      const rz = r * 0.88 * Math.sin(a);
      positions.push(pt.x + rx * N.x + rz * B.x, pt.y + rx * N.y + rz * B.y, pt.z + rx * N.z + rz * B.z);
    }
  }

  for (let i = 0; i < tubularSegs; i++) {
    for (let j = 0; j < radialSegs; j++) {
      const a = i * (radialSegs + 1) + j;
      const b = (i + 1) * (radialSegs + 1) + j;
      const c = (i + 1) * (radialSegs + 1) + (j + 1);
      const d = i * (radialSegs + 1) + (j + 1);
      indices.push(a, b, d, b, c, d);
    }
  }

  const geom = new THREE.BufferGeometry();
  geom.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
  geom.setIndex(indices);
  geom.computeVertexNormals();
  return geom;
}

export function createTooth3DScene(container, options = {}) {
  const {
    initialRegion = 'enamel',
    onSelectRegion = () => {},
    onHoverRegion = () => {},
    onReady = () => {},
    isReducedMotion = false,
  } = options;

  let reducedMotion = !!isReducedMotion;
  const isMobile = window.innerWidth < 768;

  const width = container.clientWidth || 480;
  const height = container.clientHeight || 420;

  const renderer = new THREE.WebGLRenderer({
    antialias: !isMobile,
    alpha: true,
    powerPreference: 'default',
  });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.25 : 1.5));
  renderer.setSize(width, height);
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.14;
  container.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 40);
  camera.position.set(0, 0.05, isMobile ? 5.75 : 5.15);

  // Crisp Studio Four-Point Lighting (fast shader compile without PMREM stalls)
  scene.add(new THREE.HemisphereLight(0xfff4e0, 0x16242c, 0.95));

  const keyLight = new THREE.DirectionalLight(0xfff1dc, 2.25);
  keyLight.position.set(3.8, 4.8, 4.4);
  scene.add(keyLight);

  const rimLight = new THREE.DirectionalLight(0x7ac3d8, 1.55);
  rimLight.position.set(-4.2, 2.2, -3.5);
  scene.add(rimLight);

  const warmFill = new THREE.PointLight(0xe5bd82, 1.25, 14);
  warmFill.position.set(1.5, -2.5, 3.2);
  scene.add(warmFill);

  const rootGroup = new THREE.Group();
  rootGroup.position.y = 0.08;
  scene.add(rootGroup);

  const uSegs = isMobile ? 22 : 28;
  const vSegs = isMobile ? 16 : 20;

  // 1. OUTER ENAMEL CROWN
  const enamelGeo = buildCutawayShellGeometry({
    thetaStart: 1.34,
    thetaEnd: Math.PI * 2 + 0.2,
    outerScale: 1.0,
    innerScale: 0.83,
    outerYScale: 1.02,
    innerYScale: 0.94,
    uSegs,
    vSegs,
  });
  const enamelMat = new THREE.MeshStandardMaterial({
    color: 0xfbf7ef,
    roughness: 0.18,
    metalness: 0.06,
    transparent: true,
    opacity: 0.95,
    emissive: new THREE.Color(0xc7a36b),
    emissiveIntensity: 0.05,
  });
  const enamelMesh = new THREE.Mesh(enamelGeo, enamelMat);
  enamelMesh.userData.region = 'enamel';
  rootGroup.add(enamelMesh);

  // 2. DENTIN CORE
  const dentinGeo = buildCutawayShellGeometry({
    thetaStart: 1.14,
    thetaEnd: Math.PI * 2 + 0.44,
    outerScale: 0.82,
    innerScale: 0.44,
    outerYScale: 0.92,
    innerYScale: 0.72,
    uSegs: Math.round(uSegs * 0.85),
    vSegs: Math.round(vSegs * 0.85),
  });
  const dentinMat = new THREE.MeshStandardMaterial({
    color: 0xe6c891,
    roughness: 0.4,
    metalness: 0.05,
    transparent: true,
    opacity: 0.96,
    emissive: new THREE.Color(0xc99642),
    emissiveIntensity: 0.05,
  });
  const dentinMesh = new THREE.Mesh(dentinGeo, dentinMat);
  dentinMesh.userData.region = 'dentin';
  rootGroup.add(dentinMesh);

  // 3. PULP CHAMBER
  const pulpGroup = new THREE.Group();
  const pulpMat = new THREE.MeshStandardMaterial({
    color: 0xdf6b67,
    roughness: 0.3,
    metalness: 0.04,
    emissive: new THREE.Color(0xd94848),
    emissiveIntensity: 0.2,
    transparent: true,
    opacity: 0.96,
  });
  const pulpBodyGeo = new THREE.SphereGeometry(0.32, isMobile ? 16 : 22, isMobile ? 14 : 18);
  pulpBodyGeo.scale(1.08, 1.12, 0.9);
  const pulpBody = new THREE.Mesh(pulpBodyGeo, pulpMat);
  pulpBody.position.set(0, 0.23, 0);
  pulpBody.userData.region = 'pulp';
  pulpGroup.add(pulpBody);

  const hornPositions = [
    [-0.17, 0.48, 0.14],
    [0.17, 0.48, 0.14],
    [-0.17, 0.47, -0.14],
    [0.17, 0.47, -0.14],
  ];
  const hornGeo = new THREE.ConeGeometry(0.085, 0.28, 12);
  hornPositions.forEach(([hx, hy, hz]) => {
    const horn = new THREE.Mesh(hornGeo, pulpMat);
    horn.position.set(hx, hy, hz);
    horn.rotation.z = hx > 0 ? -0.25 : 0.25;
    horn.rotation.x = hz > 0 ? 0.22 : -0.22;
    horn.userData.region = 'pulp';
    pulpGroup.add(horn);
  });
  rootGroup.add(pulpGroup);

  // 4. BIFURCATED ANATOMICAL ROOTS
  const rootsGroup = new THREE.Group();
  const rootMat = new THREE.MeshStandardMaterial({
    color: 0xe6dac4,
    roughness: 0.44,
    metalness: 0.03,
    transparent: true,
    opacity: 0.92,
    emissive: new THREE.Color(0xc7a36b),
    emissiveIntensity: 0.03,
  });

  const trunkCurve = new THREE.CatmullRomCurve3([
    new THREE.Vector3(0, 0.14, 0),
    new THREE.Vector3(0, -0.12, 0),
    new THREE.Vector3(0, -0.34, 0),
  ]);
  const trunkMesh = new THREE.Mesh(buildTaperedRootGeometry(trunkCurve, 14, 20, 0.56), rootMat);
  trunkMesh.userData.region = 'roots';
  rootsGroup.add(trunkMesh);

  const rootCurves = [
    new THREE.CatmullRomCurve3([
      new THREE.Vector3(-0.22, -0.05, 0.02),
      new THREE.Vector3(-0.31, -0.58, 0.08),
      new THREE.Vector3(-0.39, -1.08, 0.03),
      new THREE.Vector3(-0.33, -1.42, -0.04),
    ]),
    new THREE.CatmullRomCurve3([
      new THREE.Vector3(0.22, -0.05, -0.02),
      new THREE.Vector3(0.32, -0.56, -0.05),
      new THREE.Vector3(0.41, -1.04, 0.02),
      new THREE.Vector3(0.35, -1.39, 0.06),
    ]),
    new THREE.CatmullRomCurve3([
      new THREE.Vector3(0.0, -0.06, -0.18),
      new THREE.Vector3(0.02, -0.58, -0.29),
      new THREE.Vector3(-0.02, -1.06, -0.31),
      new THREE.Vector3(-0.04, -1.32, -0.24),
    ]),
  ];
  rootCurves.forEach((curve, idx) => {
    const rMesh = new THREE.Mesh(
      buildTaperedRootGeometry(curve, isMobile ? 12 : 16, isMobile ? 18 : 24, idx === 2 ? 0.25 : 0.3),
      rootMat
    );
    rMesh.userData.region = 'roots';
    rootsGroup.add(rMesh);
  });
  rootGroup.add(rootsGroup);

  // 5. DENTAL NERVES & VASCULAR FILAMENTS
  const nervesGroup = new THREE.Group();
  const nerveMat = new THREE.MeshStandardMaterial({
    color: 0xffb36c,
    roughness: 0.25,
    metalness: 0.1,
    emissive: new THREE.Color(0xff774c),
    emissiveIntensity: 0.72,
  });

  [
    new THREE.CatmullRomCurve3([
      new THREE.Vector3(-0.1, 0.22, 0.02),
      new THREE.Vector3(-0.22, -0.12, 0.04),
      new THREE.Vector3(-0.31, -0.58, 0.08),
      new THREE.Vector3(-0.38, -1.06, 0.03),
      new THREE.Vector3(-0.33, -1.36, -0.03),
    ]),
    new THREE.CatmullRomCurve3([
      new THREE.Vector3(0.1, 0.22, -0.02),
      new THREE.Vector3(0.22, -0.12, -0.02),
      new THREE.Vector3(0.32, -0.56, -0.05),
      new THREE.Vector3(0.4, -1.02, 0.02),
      new THREE.Vector3(0.35, -1.34, 0.05),
    ]),
    new THREE.CatmullRomCurve3([
      new THREE.Vector3(0.0, 0.2, -0.08),
      new THREE.Vector3(0.01, -0.18, -0.2),
      new THREE.Vector3(0.02, -0.62, -0.29),
      new THREE.Vector3(-0.02, -1.05, -0.3),
      new THREE.Vector3(-0.04, -1.27, -0.24),
    ]),
  ].forEach((nCurve) => {
    const tubeMesh = new THREE.Mesh(new THREE.TubeGeometry(nCurve, isMobile ? 16 : 24, 0.026, 8, false), nerveMat);
    tubeMesh.userData.region = 'nerves';
    nervesGroup.add(tubeMesh);
  });
  rootGroup.add(nervesGroup);

  const orbitalRing = new THREE.Mesh(
    new THREE.TorusGeometry(1.52, 0.009, 10, 64),
    new THREE.MeshStandardMaterial({ color: 0xdfc394, metalness: 0.72, roughness: 0.28, transparent: true, opacity: 0.45 })
  );
  orbitalRing.rotation.x = Math.PI * 0.44;
  orbitalRing.rotation.y = 0.2;
  orbitalRing.position.y = -0.35;
  rootGroup.add(orbitalRing);

  // State & Demand-Driven Render Scheduling
  let activeRegion = initialRegion;
  let hoveredRegion = null;
  let targetRotX = 0.16;
  let targetRotY = -0.45;
  let targetZoom = 1.0;
  let dragOffsetRotY = 0;
  let dragOffsetRotX = 0;
  let pointerX = 0;
  let pointerY = 0;
  let pointerInside = false;
  let scrollProgress = 0;
  let isDragging = false;
  let dragMoved = false;
  let lastPointer = { x: 0, y: 0 };
  let isVisible = true;
  let animId = null;
  let disposed = false;
  let lastTickMs = 0;
  let activeUntilMs = performance.now() + 1400;

  const regionMeshes = [enamelMesh, dentinMesh, pulpGroup, nervesGroup, rootsGroup];
  const raycaster = new THREE.Raycaster();
  const pointerNDC = new THREE.Vector2();

  function wake(durationMs = 1300) {
    if (disposed) return;
    activeUntilMs = Math.max(activeUntilMs, performance.now() + durationMs);
    if (!animId && isVisible && !document.hidden) {
      lastTickMs = 0;
      animId = requestAnimationFrame(tick);
    }
  }

  function applyRegionPreset(regionId) {
    activeRegion = regionId;
    const preset = ANATOMY_REGIONS.find((r) => r.id === regionId) || ANATOMY_REGIONS[0];
    targetRotX = preset.targetRot.x;
    targetRotY = preset.targetRot.y;
    targetZoom = preset.targetZoom;
    wake(1400);
  }

  function updateRaycast(clientX, clientY) {
    const rect = renderer.domElement.getBoundingClientRect();
    pointerNDC.x = ((clientX - rect.left) / rect.width) * 2 - 1;
    pointerNDC.y = -((clientY - rect.top) / rect.height) * 2 + 1;
    raycaster.setFromCamera(pointerNDC, camera);
    const hits = raycaster.intersectObjects(regionMeshes, true);
    if (hits.length > 0) {
      let obj = hits[0].object;
      while (obj && !obj.userData.region) obj = obj.parent;
      return obj?.userData?.region || null;
    }
    return null;
  }

  const onPointerMove = (e) => {
    const rect = renderer.domElement.getBoundingClientRect();
    pointerInside = true;
    pointerX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
    pointerY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;

    if (isDragging) {
      const dx = e.clientX - lastPointer.x;
      const dy = e.clientY - lastPointer.y;
      if (Math.abs(dx) > 2 || Math.abs(dy) > 2) dragMoved = true;
      dragOffsetRotY += dx * 0.008;
      dragOffsetRotX = Math.max(-0.5, Math.min(0.5, dragOffsetRotX + dy * 0.006));
      lastPointer = { x: e.clientX, y: e.clientY };
      wake(900);
      return;
    }

    const hit = updateRaycast(e.clientX, e.clientY);
    if (hit !== hoveredRegion) {
      hoveredRegion = hit;
      renderer.domElement.style.cursor = hit ? 'pointer' : 'grab';
      onHoverRegion(hit);
    }
    wake(900);
  };

  const onPointerDown = (e) => {
    isDragging = true;
    dragMoved = false;
    lastPointer = { x: e.clientX, y: e.clientY };
    wake(900);
  };

  const onPointerUp = (e) => {
    if (isDragging && !dragMoved) {
      const hit = updateRaycast(e.clientX, e.clientY);
      if (hit) {
        dragOffsetRotX = 0;
        dragOffsetRotY = 0;
        applyRegionPreset(hit);
        onSelectRegion(hit);
      }
    }
    isDragging = false;
  };

  const onPointerLeave = () => {
    isDragging = false;
    pointerInside = false;
    pointerX = 0;
    pointerY = 0;
    if (hoveredRegion !== null) {
      hoveredRegion = null;
      onHoverRegion(null);
    }
    wake(900);
  };

  renderer.domElement.addEventListener('pointermove', onPointerMove);
  renderer.domElement.addEventListener('pointerdown', onPointerDown);
  window.addEventListener('pointerup', onPointerUp);
  renderer.domElement.addEventListener('pointerleave', onPointerLeave);

  const resizeObserver = new ResizeObserver(() => {
    const w = container.clientWidth;
    const h = container.clientHeight;
    if (!w || !h) return;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h);
    wake(600);
  });
  resizeObserver.observe(container);

  const io = new IntersectionObserver(
    (entries) => {
      isVisible = !!entries[0]?.isIntersecting;
      if (isVisible) wake(900);
    },
    { threshold: 0.05 }
  );
  io.observe(container);

  const onVisChange = () => {
    if (!document.hidden && isVisible) wake(800);
  };
  document.addEventListener('visibilitychange', onVisChange);

  // Set initial posed frame synchronously so first paint matches active layer cleanly
  rootGroup.rotation.x = targetRotX;
  rootGroup.rotation.y = targetRotY;

  function stepState() {
    const lerpSpeed = reducedMotion ? 0.4 : 0.14;
    const inspectInterior = activeRegion === 'pulp' || activeRegion === 'nerves';
    const inspectDentin = activeRegion === 'dentin';
    const inspectRoots = activeRegion === 'roots';

    const targetEnamelOp = inspectInterior ? 0.24 : inspectDentin ? 0.56 : inspectRoots ? 0.65 : 0.96;
    const targetDentinOp = activeRegion === 'pulp' ? 0.45 : activeRegion === 'nerves' ? 0.34 : 0.96;
    const targetRootOp = activeRegion === 'nerves' ? 0.36 : 0.94;

    enamelMat.opacity += (targetEnamelOp - enamelMat.opacity) * lerpSpeed;
    dentinMat.opacity += (targetDentinOp - dentinMat.opacity) * lerpSpeed;
    rootMat.opacity += (targetRootOp - rootMat.opacity) * lerpSpeed;

    const activeGlow = (id) => (activeRegion === id ? 0.36 : hoveredRegion === id ? 0.2 : 0.05);
    enamelMat.emissiveIntensity += (activeGlow('enamel') * 0.6 - enamelMat.emissiveIntensity) * lerpSpeed;
    dentinMat.emissiveIntensity += (activeGlow('dentin') - dentinMat.emissiveIntensity) * lerpSpeed;
    pulpMat.emissiveIntensity += ((activeRegion === 'pulp' ? 0.72 : hoveredRegion === 'pulp' ? 0.45 : 0.2) - pulpMat.emissiveIntensity) * lerpSpeed;
    rootMat.emissiveIntensity += (activeGlow('roots') * 0.7 - rootMat.emissiveIntensity) * lerpSpeed;
    nerveMat.emissiveIntensity = activeRegion === 'nerves' ? 1.1 : hoveredRegion === 'nerves' ? 0.9 : 0.6;

    const parallaxY = reducedMotion ? 0 : pointerX * 0.22;
    const parallaxX = reducedMotion ? 0 : pointerY * 0.14;
    const scrollRot = scrollProgress * 0.85;

    const goalX = targetRotX + dragOffsetRotX + parallaxX;
    const goalY = targetRotY + dragOffsetRotY + parallaxY + scrollRot;

    rootGroup.rotation.x += (goalX - rootGroup.rotation.x) * lerpSpeed;
    rootGroup.rotation.y += (goalY - rootGroup.rotation.y) * lerpSpeed;
    rootGroup.position.y += (0.08 - rootGroup.position.y) * lerpSpeed;

    const baseCamZ = isMobile ? 5.75 : 5.15;
    const goalCamZ = baseCamZ / targetZoom;
    camera.position.z += (goalCamZ - camera.position.z) * lerpSpeed;

    if (!reducedMotion && pointerInside) {
      orbitalRing.rotation.z += 0.004;
    }

    const delta =
      Math.abs(goalX - rootGroup.rotation.x) +
      Math.abs(goalY - rootGroup.rotation.y) +
      Math.abs(goalCamZ - camera.position.z) +
      Math.abs(targetEnamelOp - enamelMat.opacity);

    return delta;
  }

  function tick(now) {
    animId = null;
    if (disposed || !isVisible || document.hidden) return;

    // Throttle to ~30fps on mobile or during transitions to keep CPU cool and TBT near 0
    if (lastTickMs && now - lastTickMs < (isMobile ? 33 : 20)) {
      animId = requestAnimationFrame(tick);
      return;
    }
    lastTickMs = now;

    const delta = stepState();
    renderer.render(scene, camera);

    if (isDragging || pointerInside || (!reducedMotion && delta > 0.0012 && now < activeUntilMs)) {
      animId = requestAnimationFrame(tick);
    }
  }

  applyRegionPreset(initialRegion);
  stepState();
  // Defer first WebGL shader compile + draw by one frame so geometry init & draw stay under 50ms
  requestAnimationFrame(() => {
    if (disposed) return;
    renderer.render(scene, camera);
    onReady();
  });

  return {
    selectRegion(id) {
      dragOffsetRotX = 0;
      dragOffsetRotY = 0;
      applyRegionPreset(id);
    },
    setReducedMotion(val) {
      reducedMotion = !!val;
      wake(500);
    },
    setScrollProgress(p) {
      scrollProgress = Math.max(0, Math.min(1, p));
      wake(600);
    },
    dispose() {
      disposed = true;
      if (animId) cancelAnimationFrame(animId);
      resizeObserver.disconnect();
      io.disconnect();
      document.removeEventListener('visibilitychange', onVisChange);
      renderer.domElement.removeEventListener('pointermove', onPointerMove);
      renderer.domElement.removeEventListener('pointerdown', onPointerDown);
      window.removeEventListener('pointerup', onPointerUp);
      renderer.domElement.removeEventListener('pointerleave', onPointerLeave);
      scene.traverse((obj) => {
        if (obj.geometry) obj.geometry.dispose();
        if (obj.material) {
          if (Array.isArray(obj.material)) obj.material.forEach((m) => m.dispose());
          else obj.material.dispose();
        }
      });
      renderer.dispose();
      if (renderer.domElement.parentNode === container) {
        container.removeChild(renderer.domElement);
      }
    },
  };
}
