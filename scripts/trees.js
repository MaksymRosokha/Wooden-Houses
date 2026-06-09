const canvas = document.getElementById("scene");
const ctx = canvas.getContext("2d");

canvas.width = window.innerWidth;
canvas.height = window.innerHeight;

let leaves = [];
const leafCount = 60;

for (let i = 0; i < leafCount; i++) {
  leaves.push({
    x: Math.random() * canvas.width,
    y: Math.random() * canvas.height,
    r: 4 + Math.random() * 6,
    speed: 0.5 + Math.random() * 2,
    drift: Math.random() * 2 - 1
  });
}

function drawForest() {
  ctx.fillStyle = "#14532d";
  ctx.fillRect(0, canvas.height * 0.6, canvas.width, canvas.height);

  for (let i = 0; i < canvas.width; i += 80) {
    ctx.fillStyle = "#0f3d2e";
    ctx.fillRect(i, canvas.height * 0.5, 20, 200);

    ctx.beginPath();
    ctx.fillStyle = "#166534";
    ctx.arc(i + 10, canvas.height * 0.5, 40, 0, Math.PI * 2);
    ctx.fill();
  }
}

function updateLeaves() {
  for (let l of leaves) {
    l.y += l.speed;
    l.x += l.drift;

    if (l.y > canvas.height) {
      l.y = -10;
      l.x = Math.random() * canvas.width;
    }

    ctx.fillStyle = "#1a6d00";
    ctx.beginPath();
    ctx.arc(l.x, l.y, l.r, 0, Math.PI * 2);
    ctx.fill();
  }
}

function animate() {
  ctx.clearRect(0, 0, canvas.width, canvas.height);

  drawForest();
  updateLeaves();

  requestAnimationFrame(animate);
}

animate();

window.addEventListener("resize", () => {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
});