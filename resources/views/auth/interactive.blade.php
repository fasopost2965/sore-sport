<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace de Connexion — Sore Sport</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css?family=Poppins:300,400,600,700&display=swap');

        :root {
            /* Couleurs exactes du Logo Sore Sport */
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
            background: #ece9e6; /* Fallback */
        }

        h1 { font-weight: 700; margin: 0; color: #333; font-size: 28px; }
        h1.white-text { color: #fff; }
        
        p { font-size: 14px; font-weight: 300; line-height: 20px; letter-spacing: 0.5px; margin: 20px 0 30px; color: #eee; }
        span { font-size: 12px; color: #666; margin-bottom: 10px; }
        a { color: #333; font-size: 14px; text-decoration: none; margin: 15px 0; transition: color 0.3s; }
        a:hover { color: #0a6fc2; }

        button {
            border-radius: 50px; border: none; background: var(--accent-gradient);
            color: #FFFFFF; font-size: 13px; font-weight: 700; padding: 12px 45px;
            letter-spacing: 1px; text-transform: uppercase; transition: transform 0.1s ease-in, box-shadow 0.3s;
            cursor: pointer; box-shadow: 0 4px 15px rgba(224, 124, 0, 0.3);
        }
        button:hover { box-shadow: 0 6px 20px rgba(224, 124, 0, 0.4); transform: translateY(-1px); }
        button:active { transform: scale(0.97); }
        button:focus { outline: none; }
        button.ghost { background: transparent; border: 2px solid #FFFFFF; box-shadow: none; }

        form {
            background-color: transparent; display: flex; align-items: center;
            justify-content: center; flex-direction: column; padding: 0 50px;
            height: 100%; text-align: center;
        }

        input {
            background-color: transparent; border: none; border-bottom: 2px solid #ddd;
            padding: 10px 15px; margin: 6px 0; width: 100%; font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }
        input:focus { outline: none; border-bottom-color: #0a6fc2; }
        
        .error-message { color: #e3342f; font-size: 11px; margin-top: -5px; margin-bottom: 5px; text-align: left; width: 100%; }

        .container {
            background: var(--glass-bg); box-shadow: var(--glass-shadow);
            backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: var(--glass-border); border-radius: 20px; position: relative;
            overflow: hidden; width: 850px; max-width: 100%; min-height: 740px; z-index: 10;
        }

        .form-container { position: absolute; top: 0; height: 100%; transition: all 0.6s ease-in-out; }
        .sign-in-container { left: 0; width: 50%; z-index: 2; }
        .container.right-panel-active .sign-in-container { transform: translateX(100%); }
        
        .sign-up-container { left: 0; width: 50%; opacity: 0; z-index: 1; }
        .container.right-panel-active .sign-up-container {
            transform: translateX(100%); opacity: 1; z-index: 5; animation: show 0.6s;
        }

        @keyframes show {
            0%, 49.99% { opacity: 0; z-index: 1; }
            50%, 100% { opacity: 1; z-index: 5; }
        }

        .overlay-container {
            position: absolute; top: 0; left: 50%; width: 50%; height: 100%;
            overflow: hidden; transition: transform 0.6s ease-in-out; z-index: 100;
        }
        .container.right-panel-active .overlay-container { transform: translateX(-100%); }

        .overlay {
            background: var(--primary-gradient); color: #FFFFFF; position: relative;
            left: -100%; height: 100%; width: 200%; transform: translateX(0);
            transition: transform 0.6s ease-in-out;
        }
        .container.right-panel-active .overlay { transform: translateX(50%); }

        .overlay-panel {
            position: absolute; display: flex; align-items: center; justify-content: center;
            flex-direction: column; padding: 0 40px; text-align: center; top: 0; height: 100%;
            width: 50%; transform: translateX(0); transition: transform 0.6s ease-in-out;
        }
        .overlay-left { transform: translateX(-20%); }
        .container.right-panel-active .overlay-left { transform: translateX(0); }
        .overlay-right { right: 0; transform: translateX(0); }
        .container.right-panel-active .overlay-right { transform: translateX(20%); }

        .social-container { margin: 20px 0; }
        .social-container a {
            border: 1px solid #DDDDDD; border-radius: 50%; display: inline-flex;
            justify-content: center; align-items: center; margin: 0 5px; height: 40px; width: 40px;
            transition: 0.3s; color: #333;
        }
        .social-container a:hover { background-color: #0a6fc2; color: white; border-color: #0a6fc2; transform: translateY(-3px); }

        #canvas1 { position: absolute; top: 0; left: 0; width: 100%; height: 100vh; z-index: -1; background: linear-gradient(to right, #ece9e6, #ffffff); }
        .logo-img { width: 140px; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="container {{ isset($isRegister) && $isRegister ? 'right-panel-active' : '' }}" id="container">
        
        <!-- SIGN UP (Inscription) -->
        <div class="form-container sign-up-container">
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <img src="{{ asset('images/logo-new-SSM.png') }}" alt="Sore Sport Logo" class="logo-img">
                <h1 style="font-size:20px; margin-bottom:10px;">Créer un compte</h1>
                
                <input type="text" name="name" placeholder="Nom complet" value="{{ old('name') }}" required autofocus />
                @error('name') <span class="error-message">{{ $message }}</span> @enderror
                
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
                @error('email') <span class="error-message">{{ $message }}</span> @enderror
                
                <input type="password" name="password" placeholder="Mot de passe" required />
                @error('password') <span class="error-message">{{ $message }}</span> @enderror
                
                <input type="password" name="password_confirmation" placeholder="Confirmer mot de passe" required />
                
                <button type="submit" style="margin-top: 12px;">S'inscrire</button>
            </form>
        </div>

        <!-- SIGN IN (Connexion) -->
        <div class="form-container sign-in-container">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <img src="{{ asset('images/logo-new-SSM.png') }}" alt="Sore Sport Logo" class="logo-img">
                <h1 style="font-size:22px; margin-bottom:10px;">Connexion</h1>
                
                <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus />
                @error('email') <span class="error-message">{{ $message }}</span> @enderror
                
                <input type="password" name="password" placeholder="Mot de passe" required />
                @error('password') <span class="error-message">{{ $message }}</span> @enderror
                
                <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                <button type="submit" style="margin-top: 5px;">Se connecter</button>
            </form>
        </div>

        <!-- OVERLAYS -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1 class="white-text">Content de vous revoir !</h1>
                    <p>Pour rester connecté avec nous et suivre vos dossiers, connectez-vous.</p>
                    <button class="ghost" id="signIn">Se Connecter</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1 class="white-text">Bonjour !</h1>
                    <p>Entrez vos coordonnées personnelles et commencez votre aventure avec Sore Sport.</p>
                    <button class="ghost" id="signUp">S'inscrire</button>
                </div>
            </div>
        </div>
    </div>

    <canvas id="canvas1"></canvas>

    <script>
        // Form Toggle Logic
        const signUpButton = document.getElementById('signUp');
        const signInButton = document.getElementById('signIn');
        const mainContainer = document.getElementById('container');

        signUpButton.addEventListener('click', () => {
            mainContainer.classList.add("right-panel-active");
        });

        signInButton.addEventListener('click', () => {
            mainContainer.classList.remove("right-panel-active");
        });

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
