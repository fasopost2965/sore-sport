<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — Sore Sport</title>
    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins:300,400,600,700&display=swap');

        :root {
            --primary: #1a6fc4;
            --accent: #e07c00;
            --primary-gradient: linear-gradient(135deg, #1a6fc4 0%, #0c4ea3 100%);
            --accent-gradient: linear-gradient(135deg, #e07c00 0%, #c26a00 100%);
            --glass-bg: rgba(255, 255, 255, 0.95);
            --glass-border: 1px solid rgba(255, 255, 255, 0.2);
            --glass-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        * { box-sizing: border-box; }

        body {
            display: flex; justify-content: center; align-items: center;
            flex-direction: column; font-family: 'Poppins', sans-serif;
            height: 100vh; margin: 0; overflow: hidden;
            background: #ece9e6;
        }

        .container {
            background: var(--glass-bg); box-shadow: var(--glass-shadow);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: var(--glass-border); border-radius: 20px; position: relative;
            width: 450px; max-width: 90%; padding: 40px; z-index: 10;
            text-align: center;
        }

        h1 { font-weight: 700; margin: 0 0 10px; color: #333; font-size: 24px; }
        
        p { font-size: 13px; font-weight: 400; line-height: 20px; margin-bottom: 25px; color: #666; }
        
        a { color: #666; font-size: 13px; text-decoration: none; display: inline-block; margin-top: 20px; transition: color 0.3s; }
        a:hover { color: var(--primary); }

        button {
            border-radius: 50px; border: none; background: var(--accent-gradient);
            color: #FFFFFF; font-size: 13px; font-weight: 700; padding: 12px 30px;
            letter-spacing: 1px; text-transform: uppercase; transition: transform 0.1s ease-in, box-shadow 0.3s;
            cursor: pointer; box-shadow: 0 4px 15px rgba(224, 124, 0, 0.3); width: 100%; margin-top: 10px;
        }
        button:hover { box-shadow: 0 6px 20px rgba(224, 124, 0, 0.4); transform: translateY(-1px); }
        button:active { transform: scale(0.97); }

        input {
            background-color: transparent; border: none; border-bottom: 2px solid #ddd;
            padding: 10px 15px; margin: 10px 0; width: 100%; font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s; font-size: 14px;
        }
        input:focus { outline: none; border-bottom-color: var(--primary); }
        
        .error-message { color: #e3342f; font-size: 11px; margin-top: -5px; margin-bottom: 5px; text-align: left; display: block; }
        .success-message { background: rgba(22, 163, 74, 0.1); color: #16a34a; padding: 10px; border-radius: 8px; font-size: 13px; margin-bottom: 20px; font-weight: 600; }

        .logo-img { width: 120px; margin-bottom: 20px; }
        #canvas1 { position: absolute; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; background: linear-gradient(to right, #ece9e6, #ffffff); }
    </style>
</head>
<body>

    <div class="container">
        <img src="{{ asset('images/logo-new-SSM.png') }}" alt="Sore Sport Logo" class="logo-img">
        <h1>Mot de passe oublié ?</h1>
        <p>Pas de panique. Indiquez-nous simplement votre adresse e-mail et nous vous enverrons un lien de réinitialisation.</p>

        @if (session('status'))
            <div class="success-message">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <input type="email" name="email" placeholder="Votre E-mail" value="{{ old('email') }}" required autofocus />
            @error('email') <span class="error-message">{{ $message }}</span> @enderror
            
            <button type="submit">Envoyer le lien</button>
        </form>

        <a href="{{ route('login') }}">← Retour à la connexion</a>
    </div>

    <canvas id="canvas1"></canvas>

    <script>
        // Background Particle Effect Logic
        const canvas = document.getElementById("canvas1");
        const ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        let particlesArray;
        let mouse = { x: null, y: null, radius: (canvas.height/80)*(canvas.width/80) };

        window.addEventListener('mousemove', function (event) { mouse.x = event.x; mouse.y = event.y; });
        window.addEventListener('resize', function () {
            canvas.width = innerWidth; canvas.height = innerHeight;
            mouse.radius = ((canvas.height/80)*(canvas.height/80)); init();
        });
        window.addEventListener('mouseout', function () { mouse.x = undefined; mouse.y = undefined; });

        class Particle {
            constructor(x, y, directionX, directionY, size, color) {
                this.x = x; this.y = y; this.directionX = directionX; this.directionY = directionY;
                this.size = size; this.color = color;
            }
            draw() {
                ctx.beginPath(); ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2, false);
                ctx.fillStyle = '#8E9EAB'; ctx.fill();
            }
            update() {
                if (this.x > canvas.width || this.x < 0) this.directionX = -this.directionX;
                if (this.y > canvas.height || this.y < 0) this.directionY = -this.directionY;

                let dx = mouse.x - this.x; let dy = mouse.y - this.y;
                let distance = Math.sqrt(dx*dx + dy*dy);
                if (distance < mouse.radius + this.size) {
                    if (mouse.x < this.x && this.x < canvas.width - this.size*10) this.x += 3;
                    if (mouse.x > this.x && this.x > this.size*10) this.x -= 3;
                    if (mouse.y < this.y && this.y < canvas.height - this.size*10) this.y += 3;
                    if (mouse.y > this.y && this.y > this.size*10) this.y -= 3;
                }
                this.x += this.directionX; this.y += this.directionY;
                this.draw();
            }
        }

        function init() {
            particlesArray = [];
            let numberOfParticles = (canvas.height * canvas.width) / 9000;
            for (let i = 0; i < numberOfParticles * 2; i++) {
                let size = (Math.random() * 3) + 1;
                let x = (Math.random() * ((innerWidth - size*2) - (size*2)) + size*2);
                let y = (Math.random() * ((innerHeight - size*2) - (size*2)) + size*2);
                let directionX = (Math.random() * 2) - 1; let directionY = (Math.random() * 2) - 1;
                particlesArray.push(new Particle(x, y, directionX, directionY, size, '#8E9EAB'));
            }
        }

        function connect() {
            let opacityValue = 1;
            for (let a = 0; a < particlesArray.length; a++) {
                for (let b = a; b < particlesArray.length; b++) {
                    let distance = ((particlesArray[a].x - particlesArray[b].x)*(particlesArray[a].x - particlesArray[b].x)) + 
                                   ((particlesArray[a].y - particlesArray[b].y)*(particlesArray[a].y - particlesArray[b].y));
                    if (distance < (canvas.width/7) * (canvas.height/7)) {
                        opacityValue = 1 - (distance/20000);
                        ctx.strokeStyle = 'rgba(142, 158, 171,' + opacityValue + ')';
                        ctx.lineWidth = 1; ctx.beginPath();
                        ctx.moveTo(particlesArray[a].x, particlesArray[a].y);
                        ctx.lineTo(particlesArray[b].x, particlesArray[b].y); ctx.stroke();
                    }
                }
            }
        }

        function animate() {
            requestAnimationFrame(animate); ctx.clearRect(0,0,innerWidth,innerHeight);
            for (let i = 0; i < particlesArray.length; i++) { particlesArray[i].update(); }
            connect();
        }

        init(); animate();
    </script>
</body>
</html>
