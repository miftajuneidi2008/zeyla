const BRAND = [
    [21, 62, 117], // navy      #153E75
    [37, 99, 235], // blue      #2563EB
    [96, 165, 250], // light blue #60A5FA
    [215, 38, 61], // red       #D7263D
];

// Cyclic palette (navy > blue > light blue > red > back to navy), 256 steps
const PALETTE = (() => {
    const out = [];
    const n = BRAND.length;
    for (let i = 0; i < 256; i++) {
        const p = (i / 256) * n;
        const a = BRAND[Math.floor(p) % n];
        const b = BRAND[(Math.floor(p) + 1) % n];
        const f = p - Math.floor(p);
        const s = f * f * (3 - 2 * f);
        out.push(
            `${Math.round(a[0] + (b[0] - a[0]) * s)},${Math.round(a[1] + (b[1] - a[1]) * s)},${Math.round(a[2] + (b[2] - a[2]) * s)}`,
        );
    }
    return out;
})();

/*
 * Two ribbons that follow a parabola around the animation:
 * they start at the bottom left, rise over the top and come down at the
 * bottom right, so the pixels and circuit lines stay in the open middle.
 * `arc` scales the parabola (the second ribbon is a larger outer arc).
 */
const RIBBONS = [
    {
        cols: 150,
        rows: 30,
        width: 0.16,
        twist: 2.4,
        phase: 0,
        speed: 0.45,
        shift: 0,
        size: 1,
        alpha: 1,
        arc: 1,
    },
    {
        cols: 120,
        rows: 14,
        width: 0.09,
        twist: 3.1,
        phase: 2.1,
        speed: 0.6,
        shift: 0.5,
        size: 0.8,
        alpha: 0.8,
        arc: 1.22,
    },
];

// Set to -1 to flip the parabola into a bowl (top left > bottom > top right)
const ARCH = 1;

export function initHeroRibbon() {
    const canvas = document.getElementById("hero-ribbon");
    if (!canvas) return;
    const ctx = canvas.getContext("2d");
    if (!ctx) return;

    const fade =
        "radial-gradient(ellipse 50% 50% at 50% 50%, #000 72%, transparent 100%)";
    canvas.style.webkitMaskImage = fade;
    canvas.style.maskImage = fade;

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let w = 0,
        h = 0,
        dpr = 1,
        raf = 0,
        visible = true;

    function resize() {
        const r = canvas.getBoundingClientRect();
        dpr = Math.min(window.devicePixelRatio || 1, 2);
        w = r.width;
        h = r.height;
        canvas.width = Math.max(1, Math.round(w * dpr));
        canvas.height = Math.max(1, Math.round(h * dpr));
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        draw(performance.now() / 1000);
    }

    // Centre line in "scene" units: a parabola with a gentle living wave
    function centre(u, t, arc = 1) {
        const k = (u - 0.5) * 2; // -1 (bottom left) .. 0 (top) .. 1 (bottom right)
        const para = k * k; // 0 at the top of the arch, 1 at both ends
        return {
            x: k * 0.4 * arc + Math.sin(u * 5.2 + t * 0.5) * 0.02,
            y:
                ARCH * (-0.3 * arc + para * 0.62 * arc) +
                Math.sin(u * 6.6 - t * 0.6) * 0.03,
            z: Math.cos(u * 5.6 + t * 0.4) * 0.28,
        };
    }

    function draw(now) {
        ctx.clearRect(0, 0, w, h);
        if (!w || !h) return;
        const t = now;
        const cx = w * 0.5,
            cy = h * 0.5;
        const scale = Math.min(w, h * 1.15) * 1.12;

        // Fewer dots on small screens (lighter on phones)
        const lite = w < 520 ? 0.6 : 1;

        // Soft colour glow under the dots, following the parabola
        ctx.globalCompositeOperation = "source-over";
        for (let i = 0; i < 6; i++) {
            const u = 0.08 + i * 0.17;
            const c = centre(u, t);
            const gx = cx + c.x * scale * 1.05;
            const gy = cy + c.y * scale * 1.05;
            const col = PALETTE[Math.floor(((u + t * 0.03) % 1) * 255)];
            const rad = scale * 0.3;
            const g = ctx.createRadialGradient(gx, gy, 0, gx, gy, rad);
            g.addColorStop(0, `rgba(${col},0.16)`);
            g.addColorStop(1, `rgba(${col},0)`);
            ctx.fillStyle = g;
            ctx.fillRect(gx - rad, gy - rad, rad * 2, rad * 2);
        }

        // Dots
        for (const R of RIBBONS) {
            const tt = t * R.speed + R.phase;
            const cols = Math.round(R.cols * lite);
            const rows = Math.round(R.rows * lite);

            for (let i = 0; i < cols; i++) {
                const u = i / (cols - 1);
                const c = centre(u, tt, R.arc);
                const e = 0.002;
                const c2 = centre(Math.min(1, u + e), tt, R.arc);
                let tx = c2.x - c.x,
                    ty = c2.y - c.y;
                const tl = Math.hypot(tx, ty) || 1;
                tx /= tl;
                ty /= tl;
                const nx = -ty,
                    ny = tx; // screen-plane normal of the centre line

                const theta = u * Math.PI * R.twist + tt * 0.7;
                const cosT = Math.cos(theta),
                    sinT = Math.sin(theta);
                const taper = 0.45 + 0.55 * Math.sin(u * Math.PI);
                const hw = R.width * taper;
                const face = Math.abs(cosT);
                const hue = (u * 0.9 + R.shift + t * 0.03) % 1;

                for (let j = 0; j < rows; j++) {
                    const v = (j / (rows - 1)) * 2 - 1;
                    const x = c.x + nx * cosT * v * hw;
                    const y = c.y + ny * cosT * v * hw;
                    const z = c.z + sinT * v * hw * 1.4;

                    const persp = 1 / (1 - z * 0.9);
                    const sx = cx + x * scale * persp;
                    const sy = cy + y * scale * persp;

                    const depth = Math.min(1, Math.max(0, (z + 0.5) / 1));
                    // Brighter where the ribbon faces us and along its edges
                    const edge = Math.abs(v);
                    const a =
                        (0.18 +
                            0.55 * face +
                            0.3 * depth +
                            0.25 * edge * edge) *
                        R.alpha;
                    const r = (0.7 + 1.1 * depth + 0.4 * face) * R.size * persp;

                    // Fade out near the canvas edges: no hard rectangle
                    const m = 0.16;
                    const edgeFade = Math.max(
                        0,
                        Math.min(
                            1,
                            sx / (w * m),
                            (w - sx) / (w * m),
                            sy / (h * m),
                            (h - sy) / (h * m),
                        ),
                    );

                    const alpha = a * edgeFade;
                    if (alpha < 0.02) continue; // skip invisible dots

                    const idx = Math.floor(((hue + v * 0.06 + 1) % 1) * 255);
                    ctx.fillStyle = `rgba(${PALETTE[idx]},${Math.min(alpha, 0.95).toFixed(2)})`;
                    ctx.beginPath();
                    ctx.arc(sx, sy, r, 0, 6.2832);
                    ctx.fill();
                }
            }
        }
    }

    function loop(ms) {
        if (visible) draw(ms / 1000);
        raf = requestAnimationFrame(loop);
    }

    function start() {
        cancelAnimationFrame(raf);
        if (reduceMotion.matches) {
            draw(1.5); // single still frame
        } else {
            raf = requestAnimationFrame(loop);
        }
    }

    new ResizeObserver(resize).observe(canvas);
    new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
    }).observe(canvas);
    reduceMotion.addEventListener("change", start);

    resize();
    start();
}

// const BRAND = [
//     [21, 62, 117], // navy      #153E75
//     [37, 99, 235], // blue      #2563EB
//     [96, 165, 250], // light blue #60A5FA
//     [215, 38, 61], // red       #D7263D
// ];

// // Cyclic palette (navy > blue > light blue > red > back to navy), 256 steps
// const PALETTE = (() => {
//     const out = [];
//     const n = BRAND.length;
//     for (let i = 0; i < 256; i++) {
//         const p = (i / 256) * n;
//         const a = BRAND[Math.floor(p) % n];
//         const b = BRAND[(Math.floor(p) + 1) % n];
//         const f = p - Math.floor(p);
//         const s = f * f * (3 - 2 * f);
//         out.push(
//             `${Math.round(a[0] + (b[0] - a[0]) * s)},${Math.round(a[1] + (b[1] - a[1]) * s)},${Math.round(a[2] + (b[2] - a[2]) * s)}`,
//         );
//     }
//     return out;
// })();

// /*
//  * Two thin rotating tubes that follow a parabola around the animation:
//  * they start at the bottom left, rise over the top and come down at the
//  * bottom right, so the pixels and circuit lines stay in the open middle.
//  *   radius : thickness of the tube (scene units, smaller = thinner)
//  *   turns  : how many times the dot pattern spirals along the tube
//  *   spin   : how fast the tube rotates around its own axis
//  *   arc    : scales the parabola (the second tube is a larger outer arc)
//  */
// const RIBBONS = [
//     {
//         cols: 260,
//         rows: 16,
//         radius: 0.05,
//         turns: 3,
//         spin: 1.1,
//         phase: 0,
//         speed: 0.45,
//         shift: 0,
//         size: 1,
//         alpha: 1,
//         arc: 1,
//     },
//     {
//         cols: 200,
//         rows: 12,
//         radius: 0.032,
//         turns: 4.5,
//         spin: -1.5,
//         phase: 2.1,
//         speed: 0.6,
//         shift: 0.5,
//         size: 0.8,
//         alpha: 0.85,
//         arc: 1.22,
//     },
// ];

// // // Set to -1 to flip the parabola into a bowl (top left > bottom > top right)
// const ARCH = 1;

// export function initHeroRibbon() {
//     const canvas = document.getElementById("hero-ribbon");
//     if (!canvas) return;
//     const ctx = canvas.getContext("2d");
//     if (!ctx) return;

//     const fade =
//         "radial-gradient(ellipse 50% 50% at 50% 50%, #000 72%, transparent 100%)";
//     canvas.style.webkitMaskImage = fade;
//     canvas.style.maskImage = fade;

//     const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
//     let w = 0,
//         h = 0,
//         dpr = 1,
//         raf = 0,
//         visible = true;

//     function resize() {
//         const r = canvas.getBoundingClientRect();
//         dpr = Math.min(window.devicePixelRatio || 1, 2);
//         w = r.width;
//         h = r.height;
//         canvas.width = Math.max(1, Math.round(w * dpr));
//         canvas.height = Math.max(1, Math.round(h * dpr));
//         ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
//         draw(performance.now() / 1000);
//     }

//     // Centre line in "scene" units: a parabola with a gentle living wave
//     function centre(u, t, arc = 1) {
//         const k = (u - 0.5) * 2; // -1 (bottom left) .. 0 (top) .. 1 (bottom right)
//         const para = k * k; // 0 at the top of the arch, 1 at both ends
//         return {
//             x: k * 0.4 * arc + Math.sin(u * 5.2 + t * 0.5) * 0.02,
//             y:
//                 ARCH * (-0.3 * arc + para * 0.62 * arc) +
//                 Math.sin(u * 6.6 - t * 0.6) * 0.03,
//             z: Math.cos(u * 5.6 + t * 0.4) * 0.28,
//         };
//     }

//     function draw(now) {
//         ctx.clearRect(0, 0, w, h);
//         if (!w || !h) return;
//         const t = now;
//         const cx = w * 0.5,
//             cy = h * 0.5;
//         const scale = Math.min(w, h * 1.15) * 1.12;

//         // Fewer dots on small screens (lighter on phones)
//         const lite = w < 520 ? 0.6 : 1;

//         // Soft colour glow under the dots, following the parabola
//         ctx.globalCompositeOperation = "source-over";
//         for (let i = 0; i < 6; i++) {
//             const u = 0.08 + i * 0.17;
//             const c = centre(u, t);
//             const gx = cx + c.x * scale * 1.05;
//             const gy = cy + c.y * scale * 1.05;
//             const col = PALETTE[Math.floor(((u + t * 0.03) % 1) * 255)];
//             const rad = scale * 0.3;
//             const g = ctx.createRadialGradient(gx, gy, 0, gx, gy, rad);
//             g.addColorStop(0, `rgba(${col},0.16)`);
//             g.addColorStop(1, `rgba(${col},0)`);
//             ctx.fillStyle = g;
//             ctx.fillRect(gx - rad, gy - rad, rad * 2, rad * 2);
//         }

//         //         // Dots
//         for (const R of RIBBONS) {
//             const tt = t * R.speed + R.phase;
//             const cols = Math.round(R.cols * lite);
//             const rows = Math.round(R.rows * lite);

//             for (let i = 0; i < cols; i++) {
//                 const u = i / (cols - 1);
//                 const c = centre(u, tt, R.arc);
//                 const e = 0.002;
//                 const c2 = centre(Math.min(1, u + e), tt, R.arc);
//                 let tx = c2.x - c.x,
//                     ty = c2.y - c.y;
//                 const tl = Math.hypot(tx, ty) || 1;
//                 tx /= tl;
//                 ty /= tl;
//                 const nx = -ty,
//                     ny = tx; // screen-plane normal of the centre line

//                 // Thinner at both ends so the tube tapers away
//                 const taper = 0.5 + 0.5 * Math.sin(u * Math.PI);
//                 const rad = R.radius * taper;
//                 // Angle of the dot pattern: spirals along the tube and rotates
//                 const spin = u * R.turns * 6.2832 + t * R.spin;
//                 const hue = (u * 0.9 + R.shift + t * 0.03) % 1;

//                 for (let j = 0; j < rows; j++) {
//                     const phi = spin + (j / rows) * 6.2832;
//                     const cosP = Math.cos(phi),
//                         sinP = Math.sin(phi);
//                     const x = c.x + nx * cosP * rad;
//                     const y = c.y + ny * cosP * rad;
//                     const z = c.z + sinP * rad;

//                     const persp = 1 / (1 - z * 0.9);
//                     const sx = cx + x * scale * persp;
//                     const sy = cy + y * scale * persp;

//                     const depth = Math.min(1, Math.max(0, (z + 0.5) / 1));
//                     // Dots on the side facing us are bright, the far side is dim
//                     const face = (sinP + 1) / 2;
//                     const a = (0.14 + 0.6 * face + 0.3 * depth) * R.alpha;
//                     const r =
//                         (0.55 + 0.9 * face + 0.4 * depth) * R.size * persp;

//                     // Fade out near the canvas edges: no hard rectangle
//                     const m = 0.16;
//                     const edgeFade = Math.max(
//                         0,
//                         Math.min(
//                             1,
//                             sx / (w * m),
//                             (w - sx) / (w * m),
//                             sy / (h * m),
//                             (h - sy) / (h * m),
//                         ),
//                     );

//                     const alpha = a * edgeFade;
//                     if (alpha < 0.02) continue; // skip invisible dots

//                     const idx = Math.floor(
//                         ((hue + (j / rows) * 0.06) % 1) * 255,
//                     );
//                     ctx.fillStyle = `rgba(${PALETTE[idx]},${Math.min(alpha, 0.95).toFixed(2)})`;
//                     ctx.beginPath();
//                     ctx.arc(sx, sy, r, 0, 6.2832);
//                     ctx.fill();
//                 }
//             }
//         }
//     }

//     function loop(ms) {
//         if (visible) draw(ms / 1000);
//         raf = requestAnimationFrame(loop);
//     }

//     function start() {
//         cancelAnimationFrame(raf);
//         if (reduceMotion.matches) {
//             draw(1.5); // single still frame
//         } else {
//             raf = requestAnimationFrame(loop);
//         }
//     }

//     new ResizeObserver(resize).observe(canvas);
//     new IntersectionObserver(([entry]) => {
//         visible = entry.isIntersecting;
//     }).observe(canvas);
//     reduceMotion.addEventListener("change", start);

//     resize();
//     start();
// }
