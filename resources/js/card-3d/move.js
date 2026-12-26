import { Quaternion, Vector3 } from 'three';

// Dragging is slow on purpose: from one side of the card to the other is about a quarter turn.
const DRAG = {
    speed: 0.0045, // radians for each pixel
    follow: 4, // how fast it catches up with the pointer
    settle: 1.6, // how fast it goes back
    rest: 3000, // milliseconds of nothing before it goes back
};

// How long the card keeps leaning towards a pointer that stands still, in milliseconds.
const POINTER_REST = 4000;

// The directions to turn around: across the screen, and up and down.
const ACROSS = new Vector3(0, 1, 0);
const UP = new Vector3(1, 0, 0);

// Drag the card to turn it, slowly and in every direction, like something you hold in your hand.
// Left alone it goes back, and then leans a little towards the pointer, or sways by itself on a phone.
export function moveCard({ card, rest, draw, holder }) {
    const drag = followDrag(holder);
    const lean = followPointer();
    // How far the card is turned away from the front.
    const turned = new Quaternion();

    drawWhileVisible(holder, (time, seconds) => {
        const isInUse = drag.isInUse(time);
        // The same speed on a 60 Hz and a 120 Hz screen.
        const ease = 1 - Math.exp(-seconds * (isInUse ? DRAG.follow : DRAG.settle));

        if (isInUse) {
            const { x, y } = drag.take(ease);
            // Always around the directions of the screen, so the card follows the hand, also when it is upside down.
            turned.premultiply(turn(ACROSS, x)).premultiply(turn(UP, y)).normalize();
        } else {
            const { x, y } = lean(time);
            const front = turn(ACROSS, x * 0.16).premultiply(turn(UP, y * 0.09));
            // Takes the short way back, however often the card went around.
            turned.slerp(front, ease);
            drag.forget();
        }

        card.quaternion.multiplyQuaternions(turned, rest);
        draw();
    });
}

const turn = (direction, angle) => new Quaternion().setFromAxisAngle(direction, angle);

// Remembers how far someone dragged, until the card has followed all of it.
function followDrag(holder) {
    const left = { x: 0, y: 0 };
    let grip = null;
    let touchedAt = -Infinity;

    holder.addEventListener('pointerdown', (event) => {
        if (event.button !== 0 || grip) {
            return;
        }

        grip = { id: event.pointerId, x: event.clientX, y: event.clientY };
        holder.setPointerCapture(event.pointerId);
        holder.classList.add('cursor-grabbing');
    });

    holder.addEventListener('pointermove', (event) => {
        if (event.pointerId !== grip?.id) {
            return;
        }

        left.x += (event.clientX - grip.x) * DRAG.speed;
        left.y += (event.clientY - grip.y) * DRAG.speed;
        grip.x = event.clientX;
        grip.y = event.clientY;
        touchedAt = performance.now();
    });

    const letGo = (event) => {
        if (event.pointerId !== grip?.id) {
            return;
        }

        grip = null;
        touchedAt = performance.now();
        holder.classList.remove('cursor-grabbing');
    };

    holder.addEventListener('pointerup', letGo);
    // A finger that scrolls the page ends up here.
    holder.addEventListener('pointercancel', letGo);

    return {
        isInUse: (time) => grip !== null || time - touchedAt < DRAG.rest,

        // The part of the drag to follow now.
        take(share) {
            const part = { x: left.x * share, y: left.y * share };
            left.x -= part.x;
            left.y -= part.y;

            return part;
        },

        forget() {
            left.x = 0;
            left.y = 0;
        },
    };
}

// Where the card leans to: the mouse, or slowly from side to side when there is none.
function followPointer() {
    let pointer = { x: 0, y: 0, at: -Infinity };

    window.addEventListener('pointermove', (event) => {
        if (event.pointerType !== 'touch') {
            pointer = {
                x: (event.clientX / window.innerWidth - 0.5) * 2,
                y: (event.clientY / window.innerHeight - 0.5) * 2,
                at: performance.now(),
            };
        }
    });

    return (time) => {
        const isMoving = time - pointer.at < POINTER_REST;

        return isMoving ? pointer : { x: Math.sin(time / 2600) * 0.55, y: Math.sin(time / 3700) * 0.35 };
    };
}

// Draws only while the card is on screen, so a phone stays cool.
function drawWhileVisible(holder, drawFrame) {
    let isVisible = true;
    let before = performance.now();

    const frame = (time) => {
        if (!isVisible) {
            return;
        }

        const seconds = Math.min((time - before) / 1000, 0.1);
        before = time;
        drawFrame(time, seconds);
        requestAnimationFrame(frame);
    };

    new IntersectionObserver(([entry]) => {
        const wasVisible = isVisible;
        isVisible = entry.isIntersecting;

        if (isVisible && !wasVisible) requestAnimationFrame(frame);
    }).observe(holder);

    requestAnimationFrame(frame);
}
