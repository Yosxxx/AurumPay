import {
    DirectionalLight,
    Group,
    NeutralToneMapping,
    PerspectiveCamera,
    Scene,
    Vector3,
    WebGLRenderer,
} from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import modelUrl from '../../models/black-card.glb?url';
import { lightRoom, reflectNearby } from './light';
import { moveCard } from './move';

const CARD_THICKNESS = 0.05;

// The camera of the rendered picture, so nothing jumps when the model replaces it.
// It sees 70% more than the picture, because a card that turns every way needs room.
const CAMERA = { fov: 33.28, place: [0.016, -0.086, 10.65] };
const CANVAS_CLASSES = [
    'pointer-events-none absolute -left-[35%] -top-[35%] size-[170%] max-w-none',
    'opacity-0 transition-opacity duration-500',
].join(' ');

// Replaces the picture of the card on the first page with the real 3D model, which people can turn by dragging it.
// The picture stays when a browser has no WebGL, or when someone asked for less movement or less data.
export async function startCard3d(holder) {
    if (wantsLess()) {
        return;
    }

    const renderer = new WebGLRenderer({ alpha: true, antialias: true });
    renderer.toneMapping = NeutralToneMapping;

    const { scene: model } = await new GLTFLoader().loadAsync(modelUrl);
    const card = model.getObjectByName('Card');
    const rest = card.quaternion.clone();
    prepareModel(model, card);

    const camera = new PerspectiveCamera(CAMERA.fov, 1, 1, 50);
    camera.position.set(...CAMERA.place);

    const lamp = new DirectionalLight('#faf4f2', 0.5);
    lamp.position.set(-5.5, 6, 5.5);

    const scene = new Scene();
    scene.environment = lightRoom(renderer, new Vector3(0, 0, 1).applyQuaternion(rest));
    scene.add(new Group().add(model), lamp);

    addCanvas(holder, renderer.domElement);
    keepSize(holder, renderer, camera);
    moveCard({ card, rest, holder, draw: () => renderer.render(scene, camera) });
    requestAnimationFrame(() => swapPicture(holder, renderer.domElement));
}

function wantsLess() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches || navigator.connection?.saveData;
}

function prepareModel(model, card) {
    addLogoToBack(card);

    model.traverse((part) => {
        if (part.isMesh) reflectNearby(part.material);
    });

    // The black front should stay black, with only a hint of the light in it.
    card.traverse((part) => {
        if (part.material?.name === 'Black') part.material.envMapIntensity = 0.3;
    });
}

// The model has a plain back, because the rendered picture never shows it.
function addLogoToBack(card) {
    const logo = card.getObjectByName('Logo').clone();
    logo.rotation.y = Math.PI;
    logo.position.z = CARD_THICKNESS;
    card.add(logo);
}

function addCanvas(holder, canvas) {
    canvas.className = CANVAS_CLASSES;
    canvas.setAttribute('aria-hidden', 'true');
    holder.classList.add('cursor-grab', 'select-none');
    holder.querySelector('img').draggable = false;
    holder.append(canvas);
}

function keepSize(holder, renderer, camera) {
    const resize = () => {
        const { clientWidth: width, clientHeight: height } = renderer.domElement;

        // Twice the pixels on every screen, or the edges of the logo look jagged.
        renderer.setPixelRatio(2);
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();

        // On a page that has to scroll, a finger that starts up or down scrolls.
        // Otherwise every direction turns the card.
        const canScroll = document.documentElement.scrollHeight > window.innerHeight + 1;
        holder.style.touchAction = canScroll ? 'pan-y' : 'none';
    };

    new ResizeObserver(resize).observe(holder);
    window.addEventListener('resize', resize);
    resize();
}

function swapPicture(holder, canvas) {
    canvas.classList.remove('opacity-0');
    holder.querySelector('img').classList.add('opacity-0', 'transition-opacity', 'duration-500');
}
