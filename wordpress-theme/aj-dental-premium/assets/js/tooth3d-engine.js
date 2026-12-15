import * as THREE from '../vendor/three.module.min.js';

/**
 * Procedural 3D Anatomical Molar Tooth Engine (Three.js)
 * Shared by both the React prototype and the WordPress theme.
 * Supports raycast selection, stepped cutaway anatomy, cursor parallax,
 * scroll-linked progress, drag-to-orbit, reduced-motion, and clean disposal.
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

/**
 * Evaluate anatomically sculpted molar crown surface point at angles (theta, phi).
 * y spans from ~ +0.96 (cusp tips) down to ~ -0.05 (CEJ collar).
 */
function evalCrownPoint(theta, phi, scaleRadius = 1.0, scaleY = 1.0) {
  // phi: 0 (occlusal center) -> PI (cervical base)
  const sinP = Math.sin(phi);
  const cosP = Math.cos(phi);

  // Square-rounded molar footprint (4 lobes)
  const lobe = 1 + 0.085 * Math.cos(4 * (theta - Math.PI / 4)) + 0.03 * Math.cos(2 * theta);
  // Cervical constriction as phi approaches PI
  const neckTaper = phi > Math.PI * 0.62 ? 1 - 0.24 * Math.pow((phi - Math.PI * 0.62) / (Math.PI * 0.38), 1.4) : 1.0;
  // Slightly wider occlusal crown flare around mid-upper crown
  const flare = 0.88 + 0.16 * Math.sin(phi * 0.95);

  const radial = 0.95 * lobe * neckTaper * flare * scaleRadius;
  const x = radial * sinP * Math.cos(theta);
  const z = radial * 0.86 * sinP * Math.sin(theta);

  // Occlusal cusp peaks + central fossa pit around top (phi near 0)
  let y = 0.44 + 0.52 * cosP;
  if (phi < Math.PI * 0.48) {
    const t = 1 - phi / (Math.PI * 0.48);
    // 4 anatomical cusps at diagonal angles + central depression
    const cuspElev = 0.12 * Math.sin(phi * 2.6) * (0.5 + 0.5 * Math.cos(4 * (theta - Math.PI / 4)));
    const centralFossa = -0.13 * Math.pow(t, 2.2);
    y += cuspElev + centralFossa;
  }
  y *= scaleY;
  return new THREE.Vector3(x, y, z);
}

/**
 * Build a solid manifold cutaway crown shell between [thetaStart, thetaEnd]
 * with crisp separate face groups so lighting & cutaway edges render cleanly.
 */
function buildCutawayShellGeometry({
  thetaStart,
  thetaEnd,
  outerScale = 1.0,
  innerScale = 0.82,
  outerYScale = 1.0,
  innerYScale = 0.94,
  uSegs = 46,
  vSegs = 30,
}) {
  const positions = [];
  const indices = [];

  const pushTri = (a, b, c) => {
    const base = positions.length / 3;
    positions.push(a.x, a.y, a.z, b.x, b.y, b.z, c.x, c.y, c.z);
    indices.push(base, base + 1, base + 2);
  };

  const pushQuad = (p00, p10, p11, p01) => {
    pushTri(p00, p10, p11);
    pushTri(p00, p11, p01);
  };

  const gridOuter = [];
  const gridInner = [];

  for (let i = 0; i <= uSegs; i++) {
    const u = i / uSegs;
    const theta = thetaStart + u * (thetaEnd - thetaStart);
    const colOut = [];
    const colIn = [];
    for (let j = 0; j <= vSegs; j++) {
      const v = j / vSegs;
      const phi = 0.03 + v * (Math.PI * 0.88 - 0.03);
      colOut.push(evalCrownPoint(theta, phi, outerScale, outerYScale));
      const pIn = evalCrownPoint(theta, phi, innerScale, innerYScale);
      pIn.y -= 0.025;
      colIn.push(pIn);
    }
    gridOuter.push(colOut);
    gridInner.push(colIn);
  }

  // Outer surface & Inner surface
  for (let i = 0; i < uSegs; i++) {
    for (let j = 0; j < vSegs; j++) {
      pushQuad(gridOuter[i][j], gridOuter[i][j + 1], gridOuter[i + 1][j + 1], gridOuter[i + 1][j]);
      pushQuad(gridInner[i][j], gridInner[i + 1][j], gridInner[i + 1][j + 1], gridInner[i][j + 1]);
    }
  }

  // Cutaway end caps at i = 0 and i = uSegs
  for (let j = 0; j < vSegs; j++) {
    pushQuad(gridOuter[0][j], gridInner[0][j], gridInner[0][j + 1], gridOuter[0][j + 1]);
    pushQuad(gridOuter[uSegs][j], gridOuter[uSegs][j + 1], gridInner[uSegs][j + 1], gridInner[uSegs][j]);
  }

  // Occlusal top lip closure (j = 0) & Cervical base closure (j = vSegs)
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

/**
 * Build a smooth organic tapered dental root along a 3D spline.
 */
function buildTaperedRootGeometry(curve, radialSegs = 22, tubularSegs = 32, baseRadius = 0.29) {
  const frames = curve.computeFrenetFrames(tubularSegs, false);
  const positions = [];
  const indices = [];

  for (let i = 0; i <= tubularSegs; i++) {
    const t = i / tubularSegs;
    const pt = curve.getPointAt(t);
    const N = frames.normals[i];
    const B = frames.binormals[i];
    // Smooth organic root taper ending cleanly in rounded apex
    const r = baseRadius * (1 - 0.78 * Math.pow(t, 0.85)) * Math.sin(Math.min(Math.PI / 2, (1 - t) * 4.2 + 0.14));

    for (let j = 0; j <= radialSegs; j++) {
      const a = (j / radialSegs) * Math.PI * 2;
      const sin = Math.sin(a);
      const cos = Math.cos(a);
      // Slightly oval cross-section like real molar roots
      const rx = r * 1.12 * cos;
      const rz = r * 0.88 * sin;
      const vx = pt.x + rx * N.x + rz * B.x;
      const vy = pt.y + rx * N.y + rz * B.y;
      const vz = pt.z + rx * N.z + rz * B.z;
      positions.push(vx, vy, vz);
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

/**
 * Create a clean studio environment cubemap via PMREMGenerator so enamel speculars gleam offline.
 */
function createStudioEnv(renderer) {
  const pmrem = new THREE.PMREMGenerator(renderer);
  const envScene = new THREE.Scene();
  envScene.background = new THREE.Color(0x162026);

  const panelA = new THREE.Mesh(
    new THREE.PlaneGeometry(12, 12),
    new THREE.MeshBasicMaterial({ color: 0xfff3de, side: THREE.DoubleSide })
  );
  panelA.position.set(6, 7, 5);
  panelA.lookAt(0, 0, 0);
  envScene.add(panelA);

  const panelB = new THREE.Mesh(
    new THREE.PlaneGeometry(10, 10),
    new THREE.MeshBasicMaterial({ color: 0x7bc3d6, side: THREE.DoubleSide })
  );
  panelB.position.set(-7, 2, -4);
  panelB.lookAt(0, 0, 0);
  envScene.add(panelB);

  const panelC = new THREE.Mesh(
    new THREE.PlaneGeometry(12, 8),
    new THREE.MeshBasicMaterial({ color: 0xdfbe8c, side: THREE.DoubleSide })
  );
  panelC.position.set(0, -7, 4);
  panelC.lookAt(0, 0, 0);
  envScene.add(panelC);

  const envRT = pmrem.fromScene(envScene, 0.04);
  pmrem.dispose();
  return envRT;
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
    antialias: true,
    alpha: true,
    powerPreference: 'high-performance',
  });
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, isMobile ? 1.5 : 2));
  renderer.setSize(width, height);
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.12;
  container.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const envRT = createStudioEnv(renderer);
  scene.environment = envRT.texture;

  const camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 40);
  camera.position.set(0, 0.05, 5.2);

  // Studio Three-Point Lighting
  const ambient = new THREE.AmbientLight(0xf6efe4, 0.65);
  scene.add(ambient);

  const keyLight = new THREE.DirectionalLight(0xfff1dc, 2.1);
  keyLight.position.set(3.8, 4.8, 4.4);
  scene.add(keyLight);

  const rimLight = new THREE.DirectionalLight(0x7ac3d8, 1.5);
  rimLight.position.set(-4.2, 2.2, -3.5);
  scene.add(rimLight);

  const warmFill = new THREE.PointLight(0xe5bd82, 1.1, 14);
  warmFill.position.set(1.5, -2.5, 3.2);
  scene.add(warmFill);

  const rootGroup = new THREE.Group();
  rootGroup.position.y = 0.08;
  scene.add(rootGroup);

  const uSegs = isMobile ? 30 : 46;
  const vSegs = isMobile ? 20 : 30;

  // 1. OUTER ENAMEL CROWN (cutaway opening front-right [0.18 .. 1.38 rad])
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
  const enamelMat = new THREE.MeshPhysicalMaterial({
    color: 0xfbf7ef,
    roughness: 0.14,
    metalness: 0.0,
    clearcoat: 1.0,
    clearcoatRoughness: 0.1,
    sheen: 0.35,
    sheenColor: new THREE.Color(0xfff4e0),
    transparent: true,
    opacity: 0.95,
    emissive: new THREE.Color(0xc7a36b),
    emissiveIntensity: 0.04,
  });
  const enamelMesh = new THREE.Mesh(enamelGeo, enamelMat);
  enamelMesh.userData.region = 'enamel';
  rootGroup.add(enamelMesh);

  // 2. DENTIN CORE (stepped cutaway slightly narrower [0.46 .. 1.12 rad] to expose pulp!)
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
    roughness: 0.42,
    metalness: 0.04,
    transparent: true,
    opacity: 0.96,
    emissive: new THREE.Color(0xc99642),
    emissiveIntensity: 0.05,
  });
  const dentinMesh = new THREE.Mesh(dentinGeo, dentinMat);
  dentinMesh.userData.region = 'dentin';
  rootGroup.add(dentinMesh);

  // 3. PULP CHAMBER (organic core + cusp horns)
  const pulpGroup = new THREE.Group();
  const pulpMat = new THREE.MeshPhysicalMaterial({
    color: 0xdf6b67,
    roughness: 0.28,
    metalness: 0.02,
    clearcoat: 0.5,
    emissive: new THREE.Color(0xd94848),
    emissiveIntensity: 0.18,
    transparent: true,
    opacity: 0.96,
  });
  const pulpBodyGeo = new THREE.SphereGeometry(0.32, isMobile ? 18 : 28, isMobile ? 16 : 24);
  pulpBodyGeo.scale(1.08, 1.12, 0.9);
  const pulpBody = new THREE.Mesh(pulpBodyGeo, pulpMat);
  pulpBody.position.set(0, 0.23, 0);
  pulpBody.userData.region = 'pulp';
  pulpGroup.add(pulpBody);

  // Pulp horns reaching toward molar cusps
  const hornPositions = [
    [-0.17, 0.48, 0.14],
    [0.17, 0.48, 0.14],
    [-0.17, 0.47, -0.14],
    [0.17, 0.47, -0.14],
  ];
  const hornGeo = new THREE.ConeGeometry(0.085, 0.28, 16);
  hornPositions.forEach(([hx, hy, hz]) => {
    const horn = new THREE.Mesh(hornGeo, pulpMat);
    horn.position.set(hx, hy, hz);
    horn.rotation.z = hx > 0 ? -0.25 : 0.25;
    horn.rotation.x = hz > 0 ? 0.22 : -0.22;
    horn.userData.region = 'pulp';
    pulpGroup.add(horn);
  });
  rootGroup.add(pulpGroup);

  // 4. BIFURCATED ANATOMICAL ROOTS + CERVICAL TRUNK
  const rootsGroup = new THREE.Group();
  const rootMat = new THREE.MeshPhysicalMaterial({
    color: 0xe6dac4,
    roughness: 0.44,
    metalness: 0.02,
    clearcoat: 0.25,
    transparent: true,
    opacity: 0.92,
    emissive: new THREE.Color(0xc7a36b),
    emissiveIntensity: 0.03,
  });

  // Root trunk connecting CEJ cleanly to bifurcation
  const trunkCurve = new THREE.CatmullRomCurve3([
    new THREE.Vector3(0, 0.14, 0),
    new THREE.Vector3(0, -0.12, 0),
    new THREE.Vector3(0, -0.34, 0),
  ]);
  const trunkGeo = buildTaperedRootGeometry(trunkCurve, isMobile ? 18 : 26, 14, 0.56);
  const trunkMesh = new THREE.Mesh(trunkGeo, rootMat);
  trunkMesh.userData.region = 'roots';
  rootsGroup.add(trunkMesh);

  // Mesial & Distal molar roots (plus subtle lingual/buccal root curvature)
  const mesialCurve = new THREE.CatmullRomCurve3([
    new THREE.Vector3(-0.22, -0.05, 0.02),
    new THREE.Vector3(-0.31, -0.58, 0.08),
    new THREE.Vector3(-0.39, -1.08, 0.03),
    new THREE.Vector3(-0.33, -1.42, -0.04),
  ]);
  const distalCurve = new THREE.CatmullRomCurve3([
    new THREE.Vector3(0.22, -0.05, -0.02),
    new THREE.Vector3(0.32, -0.56, -0.05),
    new THREE.Vector3(0.41, -1.04, 0.02),
    new THREE.Vector3(0.35, -1.39, 0.06),
  ]);
  const lingualCurve = new THREE.CatmullRomCurve3([
    new THREE.Vector3(0.0, -0.06, -0.18),
    new THREE.Vector3(0.02, -0.58, -0.29),
    new THREE.Vector3(-0.02, -1.06, -0.31),
    new THREE.Vector3(-0.04, -1.32, -0.24),
  ]);

  [mesialCurve, distalCurve, lingualCurve].forEach((curve, idx) => {
    const rGeo = buildTaperedRootGeometry(
      curve,
      isMobile ? 16 : 22,
      isMobile ? 22 : 30,
      idx === 2 ? 0.25 : 0.3
    );
    const rMesh = new THREE.Mesh(rGeo, rootMat);
    rMesh.userData.region = 'roots';
    rootsGroup.add(rMesh);
  });
  rootGroup.add(rootsGroup);

  // 5. DENTAL NERVES & VASCULAR FILAMENTS (glowing channels through roots)
  const nervesGroup = new THREE.Group();
  const nerveMat = new THREE.MeshStandardMaterial({
    color: 0xffb36c,
    roughness: 0.25,
    metalness: 0.1,
    emissive: new THREE.Color(0xff774c),
    emissiveIntensity: 0.72,
  });

  const nervePaths = [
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
  ];

  nervePaths.forEach((nCurve) => {
    const tubeGeo = new THREE.TubeGeometry(nCurve, isMobile ? 22 : 34, 0.026, 10, false);
    const tubeMesh = new THREE.Mesh(tubeGeo, nerveMat);
    tubeMesh.userData.region = 'nerves';
    nervesGroup.add(tubeMesh);
  });
  rootGroup.add(nervesGroup);

  // Subtle architectural champagne orbital ring
  const ringGeo = new THREE.TorusGeometry(1.52, 0.009, 12, 96);
  const ringMat = new THREE.MeshStandardMaterial({
    color: 0xdfc394,
    metalness: 0.75,
    roughness: 0.25,
    transparent: true,
    opacity: 0.45,
  });
  const orbitalRing = new THREE.Mesh(ringGeo, ringMat);
  orbitalRing.rotation.x = Math.PI * 0.44;
  orbitalRing.rotation.y = 0.2;
  orbitalRing.position.y = -0.35;
  rootGroup.add(orbitalRing);

  // Soft ambient clinical particles (desktop only when motion active)
  let particles = null;
  if (!isMobile) {
    const pCount = 28;
    const pPos = new Float32Array(pCount * 3);
    for (let i = 0; i < pCount; i++) {
      const angle = (i / pCount) * Math.PI * 2;
      const rad = 1.65 + (i % 5) * 0.25;
      pPos[i * 3] = Math.cos(angle) * rad;
      pPos[i * 3 + 1] = ((i % 7) - 3) * 0.48;
      pPos[i * 3 + 2] = Math.sin(angle) * rad;
    }
    const pGeo = new THREE.BufferGeometry();
    pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
    const pMat = new THREE.PointsMaterial({
      color: 0xe2c799,
      size: 0.032,
      transparent: true,
      opacity: 0.48,
    });
    particles = new THREE.Points(pGeo, pMat);
    scene.add(particles);
  }

  // Interaction & State
  let activeRegion = initialRegion;
  let hoveredRegion = null;
  let targetRotX = 0.16;
  let targetRotY = -0.45;
  let targetZoom = 1.0;
  let dragOffsetRotY = 0;
  let dragOffsetRotX = 0;
  let pointerX = 0;
  let pointerY = 0;
  let scrollProgress = 0;
  let isDragging = false;
  let dragMoved = false;
  let lastPointer = { x: 0, y: 0 };

  const regionMeshes = [enamelMesh, dentinMesh, pulpGroup, nervesGroup, rootsGroup];
  const raycaster = new THREE.Raycaster();
  const pointerNDC = new THREE.Vector2();

  function applyRegionPreset(regionId) {
    activeRegion = regionId;
    const preset = ANATOMY_REGIONS.find((r) => r.id === regionId) || ANATOMY_REGIONS[0];
    targetRotX = preset.targetRot.x;
    targetRotY = preset.targetRot.y;
    targetZoom = preset.targetZoom;
  }
  applyRegionPreset(initialRegion);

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
    pointerX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
    pointerY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;

    if (isDragging) {
      const dx = e.clientX - lastPointer.x;
      const dy = e.clientY - lastPointer.y;
      if (Math.abs(dx) > 2 || Math.abs(dy) > 2) dragMoved = true;
      dragOffsetRotY += dx * 0.008;
      dragOffsetRotX = Math.max(-0.5, Math.min(0.5, dragOffsetRotX + dy * 0.006));
      lastPointer = { x: e.clientX, y: e.clientY };
      return;
    }

    const hit = updateRaycast(e.clientX, e.clientY);
    if (hit !== hoveredRegion) {
      hoveredRegion = hit;
      renderer.domElement.style.cursor = hit ? 'pointer' : 'grab';
      onHoverRegion(hit);
    }
  };

  const onPointerDown = (e) => {
    isDragging = true;
    dragMoved = false;
    lastPointer = { x: e.clientX, y: e.clientY };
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
    pointerX = 0;
    pointerY = 0;
    if (hoveredRegion !== null) {
      hoveredRegion = null;
      onHoverRegion(null);
    }
  };

  renderer.domElement.addEventListener('pointermove', onPointerMove);
  renderer.domElement.addEventListener('pointerdown', onPointerDown);
  window.addEventListener('pointerup', onPointerUp);
  renderer.domElement.addEventListener('pointerleave', onPointerLeave);

  // ResizeObserver for crisp layout transitions
  const resizeObserver = new ResizeObserver(() => {
    const w = container.clientWidth;
    const h = container.clientHeight;
    if (!w || !h) return;
    camera.aspect = w / h;
    camera.updateProjectionMatrix();
    renderer.setSize(w, h);
  });
  resizeObserver.observe(container);

  // Animation loop
  let animId = null;
  let disposed = false;
  const clock = new THREE.Clock();

  function tick() {
    if (disposed) return;
    animId = requestAnimationFrame(tick);

    const t = clock.getElapsedTime();
    const lerpSpeed = reducedMotion ? 0.25 : 0.065;

    // Target opacity & highlight per anatomical layer
    const inspectInterior = activeRegion === 'pulp' || activeRegion === 'nerves';
    const inspectDentin = activeRegion === 'dentin';
    const inspectRoots = activeRegion === 'roots';

    const targetEnamelOp = inspectInterior ? 0.24 : inspectDentin ? 0.56 : inspectRoots ? 0.65 : 0.96;
    const targetDentinOp = activeRegion === 'pulp' ? 0.45 : activeRegion === 'nerves' ? 0.34 : 0.96;
    const targetRootOp = activeRegion === 'nerves' ? 0.36 : 0.94;

    enamelMat.opacity += (targetEnamelOp - enamelMat.opacity) * lerpSpeed;
    dentinMat.opacity += (targetDentinOp - dentinMat.opacity) * lerpSpeed;
    rootMat.opacity += (targetRootOp - rootMat.opacity) * lerpSpeed;

    // Gentle emissive highlights on active / hovered structure
    const activeGlow = (id) => (activeRegion === id ? 0.36 : hoveredRegion === id ? 0.2 : 0.04);
    enamelMat.emissiveIntensity += (activeGlow('enamel') * 0.6 - enamelMat.emissiveIntensity) * lerpSpeed;
    dentinMat.emissiveIntensity += (activeGlow('dentin') - dentinMat.emissiveIntensity) * lerpSpeed;
    pulpMat.emissiveIntensity += ((activeRegion === 'pulp' ? 0.72 : hoveredRegion === 'pulp' ? 0.45 : 0.18) - pulpMat.emissiveIntensity) * lerpSpeed;
    rootMat.emissiveIntensity += (activeGlow('roots') * 0.7 - rootMat.emissiveIntensity) * lerpSpeed;

    const pulse = reducedMotion ? 0.75 : 0.65 + 0.25 * Math.sin(t * 2.4);
    nerveMat.emissiveIntensity = activeRegion === 'nerves' ? 1.25 * pulse : hoveredRegion === 'nerves' ? 0.95 : 0.55;

    // Smooth levitation + gentle rotation + cursor parallax + scroll rotation
    const idleFloat = reducedMotion ? 0 : Math.sin(t * 1.15) * 0.055;
    const idleSpin = reducedMotion ? 0 : Math.sin(t * 0.35) * 0.16;
    const parallaxY = reducedMotion ? 0 : pointerX * 0.22;
    const parallaxX = reducedMotion ? 0 : pointerY * 0.14;
    const scrollRot = scrollProgress * 0.85;

    const goalX = targetRotX + dragOffsetRotX + parallaxX;
    const goalY = targetRotY + dragOffsetRotY + idleSpin + parallaxY + scrollRot;

    rootGroup.rotation.x += (goalX - rootGroup.rotation.x) * lerpSpeed;
    rootGroup.rotation.y += (goalY - rootGroup.rotation.y) * lerpSpeed;
    rootGroup.position.y += (0.08 + idleFloat - rootGroup.position.y) * lerpSpeed;

    const baseCamZ = isMobile ? 5.75 : 5.15;
    const goalCamZ = baseCamZ / targetZoom;
    camera.position.z += (goalCamZ - camera.position.z) * lerpSpeed;

    if (!reducedMotion) {
      orbitalRing.rotation.z = t * 0.14;
      if (particles) particles.rotation.y = t * 0.04;
    }

    renderer.render(scene, camera);
  }

  tick();
  onReady();

  return {
    selectRegion(id) {
      dragOffsetRotX = 0;
      dragOffsetRotY = 0;
      applyRegionPreset(id);
    },
    setReducedMotion(val) {
      reducedMotion = !!val;
    },
    setScrollProgress(p) {
      scrollProgress = Math.max(0, Math.min(1, p));
    },
    dispose() {
      disposed = true;
      if (animId) cancelAnimationFrame(animId);
      resizeObserver.disconnect();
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
      envRT.dispose();
      renderer.dispose();
      if (renderer.domElement.parentNode === container) {
        container.removeChild(renderer.domElement);
      }
    },
  };
}

