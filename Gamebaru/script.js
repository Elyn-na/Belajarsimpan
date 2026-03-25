const gameContainer = document.getElementById("gameContainer");
const bird = document.getElementById("bird");
const startScreen = document.getElementById("startScreen");
const scoreEl = document.getElementById("score");
const jumpSound = document.getElementById("jumpSound");
const hitSound = document.getElementById("hitSound");

let birdY = 300;
let birdVelocity = 0;
let gravity = 0.6;
let jumpStrength = -10;
let pipes = [];
let pipeSpeed = 3;
let pipeGap = 150;
let gameInterval;
let pipeInterval;
let score = 0;
let isGameOver = false;

function startGame(){
    startScreen.style.display="none";
    birdY = 300;
    bird.style.top = birdY + "px";
    pipes.forEach(pipe=>pipe.remove());
    pipes=[];
    score=0;
    scoreEl.textContent = score;
    isGameOver=false;

    gameInterval = requestAnimationFrame(updateGame);
    pipeInterval = setInterval(createPipe, 2000);
}

function updateGame(){
    birdVelocity += gravity;
    birdY += birdVelocity;
    bird.style.top = birdY + "px";

    // tabrakan atas/bawah
    if(birdY<=0 || birdY + bird.offsetHeight >= gameContainer.offsetHeight){
        endGame();
    }

    // update pipes
    pipes.forEach(pipe=>{
        pipe.x -= pipeSpeed;
        pipe.el.style.left = pipe.x + "px";

        // cek tabrakan
        let pipeRect = pipe.el.getBoundingClientRect();
        let birdRect = bird.getBoundingClientRect();
        if(birdRect.right > pipeRect.left && birdRect.left < pipeRect.right &&
           birdRect.bottom > pipeRect.top && birdRect.top < pipeRect.bottom){
            endGame();
        }

        // skor
        if(!pipe.passed && pipe.x + pipe.el.offsetWidth < 100){
            pipe.passed=true;
            score++;
            scoreEl.textContent=score;
        }
    });

    // hapus pipes yang keluar
    pipes = pipes.filter(pipe=>pipe.x + pipe.el.offsetWidth>0);

    if(!isGameOver) requestAnimationFrame(updateGame);
}

function createPipe(){
    let pipeTopHeight = Math.floor(Math.random()*(gameContainer.offsetHeight - pipeGap -100)) +50;
    let pipeBottomHeight = gameContainer.offsetHeight - pipeTopHeight - pipeGap;

    let pipeTop = document.createElement("div");
    pipeTop.classList.add("pipe");
    pipeTop.style.height = pipeTopHeight + "px";
    pipeTop.style.top = "0px";
    pipeTop.style.left = gameContainer.offsetWidth + "px";

    let pipeBottom = document.createElement("div");
    pipeBottom.classList.add("pipe","pipe-bottom");
    pipeBottom.style.height = pipeBottomHeight + "px";
    pipeBottom.style.left = gameContainer.offsetWidth + "px";

    gameContainer.appendChild(pipeTop);
    gameContainer.appendChild(pipeBottom);

    pipes.push({el: pipeTop, x: gameContainer.offsetWidth, passed:false});
    pipes.push({el: pipeBottom, x: gameContainer.offsetWidth, passed:false});
}

function jump(){
    if(isGameOver) return;
    birdVelocity = jumpStrength;
    jumpSound.play();
}

function endGame(){
    isGameOver = true;
    hitSound.play();
    cancelAnimationFrame(gameInterval);
    clearInterval(pipeInterval);
    alert("Game Over! Skormu: " + score);
    startScreen.style.display="flex";
}

// kontrol keyboard & klik
document.addEventListener("keydown", e=>{
    if(e.code==="Space") jump();
});

gameContainer.addEventListener("click", jump);

startScreen.addEventListener("click", startGame);
