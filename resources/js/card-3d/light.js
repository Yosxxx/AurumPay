import {
    CanvasTexture,
    Color,
    Mesh,
    MeshBasicMaterial,
    PlaneGeometry,
    PMREMGenerator,
    Scene,
    ShaderChunk,
    SRGBColorSpace,
    Vector3,
} from 'three';

// How far the panels of light stand from the card. The card is 3.44 high.
const ROOM = 9;

// The panels of light from the Blender scene, seen only as reflections.
export function lightRoom(renderer, front) {
    const room = new Scene();
    // Some warm light from everywhere, or the gold turns black when the card faces a side without a panel.
    room.background = new Color('#d9a04a').multiplyScalar(0.55);

    const mirrored = front.clone().multiplyScalar(2 * front.z).sub(new Vector3(0, 0, 1)).multiplyScalar(ROOM);

    // A bright band across the logo, with darker gold on both sides. That makes it look like metal.
    room.add(
        panel(mirrored, [14, 14], [-0.7, 1], [
            [-5.5, 0.9, '#ffd79a'], [-1.7, 0.9, '#ffd79a'], [-0.75, 0.12, '#d98f3c'], [0, 0.5, '#ffd79a'],
            [0.6, 4, '#fff3df'], [1.3, 0.5, '#ffd79a'], [2.2, 0.4, '#d98f3c'], [5.5, 2.6, '#fff9f2'],
        ]),
        panel(new Vector3(6, 0, 2.5), [3, 12], [0, 1], [
            [-6, 1.6, '#ffd79a'], [-1, 1.3, '#ffd79a'], [1.5, 2.6, '#fff3df'], [6, 1.4, '#ffd79a'],
        ]),
        panel(new Vector3(-7, 1, 3), [4, 12], [0.3, 1], [
            [-6, 0.5, '#d98f3c'], [-1, 0.8, '#ffd79a'], [1, 3, '#fff3df'], [3, 0.7, '#ffd79a'], [6, 0.5, '#d98f3c'],
        ]),
        panel(new Vector3(-1, -6, 5), [8, 3], [1, 0], [[-4, 1.4, '#ffd79a'], [4, 0.8, '#e0bc5e']]),
    );

    const generator = new PMREMGenerator(renderer);
    const { texture } = generator.fromScene(room, 0.012, 0.5, 40);
    generator.dispose();

    return texture;
}

// Stops are [place, brightness, colour], measured from the middle of the panel.
function panel(place, [width, height], direction, stops) {
    const size = 256;
    const canvas = Object.assign(document.createElement('canvas'), { width: size, height: size });
    const context = canvas.getContext('2d');
    const brightest = Math.max(...stops.map(([, brightness]) => brightness));
    const reach = Math.max(...stops.map(([at]) => Math.abs(at)));
    const length = Math.hypot(...direction);
    // A panel faces the card, so its left is our right.
    const x = (-direction[0] / length) * reach * (size / width);
    const y = (-direction[1] / length) * reach * (size / height);
    const gradient = context.createLinearGradient(size / 2 - x, size / 2 - y, size / 2 + x, size / 2 + y);

    for (const [at, brightness, colour] of stops) {
        const shade = new Color(colour).multiplyScalar(brightness / brightest);
        gradient.addColorStop((at + reach) / (2 * reach), `#${shade.getHexString()}`);
    }

    context.fillStyle = gradient;
    context.fillRect(0, 0, size, size);

    const map = new CanvasTexture(canvas);
    map.colorSpace = SRGBColorSpace;
    const material = new MeshBasicMaterial({ map });
    material.color.setScalar(brightest);

    const mesh = new Mesh(new PlaneGeometry(width, height), material);
    mesh.position.copy(place);
    mesh.lookAt(0, 0, 0);

    return mesh;
}

// three.js treats reflected light as infinitely far away, and then flat metal has one flat colour.
// This moves every reflection with its place on the card, as if the light stands ROOM away.
export function reflectNearby(material) {
    const chunk = '#include <envmap_physical_pars_fragment>';
    const direction = 'reflectVec = transformDirectionByInverseViewMatrix( reflectVec, viewMatrix );';
    // The camera looks straight ahead, so this is the place on the card without turning anything.
    const nearby = `${direction}\nreflectVec = normalize( reflectVec * ${ROOM.toFixed(1)} + cameraPosition - vViewPosition );`;

    material.onBeforeCompile = (shader) => {
        shader.fragmentShader = shader.fragmentShader.replace(
            chunk,
            ShaderChunk.envmap_physical_pars_fragment.replace(direction, nearby),
        );
    };
}
