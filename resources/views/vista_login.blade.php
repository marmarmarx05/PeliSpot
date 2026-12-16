<!DOCTYPE html>
<html lang='es'>
<head>
  <meta charset='UTF-8' />
  <meta name='viewport' content='width=device-width, initial-scale=1.0' />
  <title>Task Talk Login</title>
  <!-- Google Fonts: Bebas Neue y Rubik -->
  <link href='https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Rubik:wght@300;400;500;700&display=swap' rel='stylesheet'>
  <script src='https://cdn.tailwindcss.com'></script>
  <style>
    :root {
      --purple: rgb(138, 43, 226);
      --pink:   #e31dd2;
      --blue:   rgb( 87, 53, 227);
    }
    body { font-family: 'Rubik', sans-serif; user-select: none; }
    .font-display { font-family: 'Bebas Neue', cursive; }
    .text-shadow { text-shadow: 2px 2px 4px rgba(0,0,0,0.6); }
    .overlay-gradient {
      background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.35) 0%,
        rgba(0,0,0,0.50) 25%,
        rgba(0,0,0,0.55) 50%,
        rgba(0,0,0,0.50) 75%,
        rgba(0,0,0,0.35) 100%
      );
    }

    @keyframes slide-gradient {
      0%   { background-position: 100% 0%; }
      25%  { background-position: 100% 100%; }
      50%  { background-position: 0% 100%; }
      75%  { background-position: 0% 0%; }
      100% { background-position: 100% 0%; }
    }
    
    input, textarea { user-select: text; }

    #toast-container { position: fixed; top: 1rem; left: 50%; transform: translateX(-50%); display: flex; flex-direction: column; gap: 0.5rem; z-index: 99; pointer-events: none; }

    .toast { display: flex; align-items: center; width: 100%; max-width: 20rem; padding: 1rem; background-color: #DC2626; color: #FEE2E2; border-radius: 0.5rem; box-shadow: 0 2px 4px rgba(0,0,0,0.3); pointer-events: auto; }

    .toast svg { flex-shrink: 0; width: 1.5rem; height: 1.5rem; }
    .toast .ml-3 { margin-left: 0.75rem; font-size: 0.875rem; }
    .toast button { margin-left: auto; }
  </style>

</head>
<body class='antialiased overflow-hidden select-none'>

  <div id='toast-container' class='toast-container'></div>

  <div class='fixed inset-0 bg-[url(../../public/imgs/tesserae/tesela2.jpg)] bg-repeat bg-fixed bg-[length:5rem_5rem]'>
    <div class='absolute inset-0 pointer-events-none overlay-gradient'></div>
  </div>

  <div class='relative z-10 flex items-center justify-center w-screen h-screen px-4'>
    <div class='relative max-w-md w-full'>

      <div
        class='absolute -inset-3 rounded-2xl opacity-90'
        style='background: radial-gradient(circle, var(--blue), var(--pink), var(--purple));
          background-size: 400% 400%;
          animation: slide-gradient 10s linear infinite; 
          filter: blur(7px);  
        '>
      </div>

      <div class='relative bg-black/80 backdrop-blur-md rounded-2xl shadow-2xl p-10 overflow-hidden'>

        <div class='flex justify-center mb-6'>
          <img src='../../public/imgs/logos/logo_grande.png' alt='Logo PeliSpot' class='w-24 h-24 object-contain' />

        </div>

        <h1 class='text-center text-white text-7xl font-display mb-2 text-shadow'>PeliSpot</h1>
        <div class='w-64 h-2 mx-auto mb-8 bg-gradient-to-r from-[var(--purple)] to-[var(--pink)] rounded-full'></div>

        <form id='formLogin' class='space-y-6'>
          <div class='relative'>
            <input
              id='nombre_usuario'
              type='text'
              placeholder=' '
              class='block px-2.5 pb-2.5 pt-4 w-full text-sm text-white bg-black/80 rounded-lg border border-purple-500 appearance-none focus:outline-none focus:ring-0 focus:border-[var(--purple)] peer select-text'
            />
            <label
              for='nombre_usuario'
              class='absolute ml-2 text-sm text-[var(--purple)] duration-300 transform -translate-y-4 scale-80 pl-1 pr-1 top-2 z-10 origin-[0] bg-black peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-80 peer-focus:-translate-y-4 peer-focus:text-[var(--purple)] peer-focus:opacity-100 peer-focus:translate-x-2'
            >Usuario</label>
          </div>

          <div class='relative'>
            <input
              id='contrasena'
              type='password'
              placeholder=' '
              class='block px-2.5 pb-2.5 pt-4 w-full text-sm text-white bg-black/80 rounded-lg border border-pink-500 appearance-none focus:outline-none focus:ring-0 focus:border-pink-500 peer select-text'
            />
            <label
              for='contrasena'
              class='absolute ml-2 text-sm text-[var(--pink)] duration-300 transform -translate-y-4 scale-80 pl-1 pr-1 top-2 z-10 origin-[0] bg-black/80 peer-placeholder-shown:scale-100 peer-placeholder-shown:-translate-y-1/2 peer-placeholder-shown:top-1/2 peer-focus:top-2 peer-focus:scale-80 peer-focus:-translate-y-4 peer-focus:text-[var(--pink)] peer-focus:opacity-100 peer-focus:translate-x-2'
            >Contraseña</label>
            <button type='button' id='togglePassword' class='absolute right-4 top-1/2 -translate-y-1/2 text-white/60 hover:text-white'>
              <svg id='eyeIcon' xmlns='http://www.w3.org/2000/svg' class='h-6 w-6' fill='none' viewBox='0 0 24 24' stroke='currentColor'>
                <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M15 12a3 3 0 11-6 0 3 3 0 016 0z' />
                <path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z' />
              </svg>
            </button>
          </div>

          <div class='space-y-4 mt-8'>
            <button type='submit' id='btnLogin' class='w-full py-3 rounded-xl bg-gradient-to-r from-[var(--purple)] to-[var(--blue)] hover:scale-105 transform transition font-semibold text-white shadow-md select-none'>Iniciar sesión</button>
            <button type='button' id='btnRegister' class='w-full py-3 rounded-xl bg-gradient-to-r from-[var(--pink)] to-[var(--purple)] hover:scale-105 transform transition font-semibold text-white shadow-md select-none'>Registrarse</button>
          </div>
        </form>

      </div>
    </div>
  </div>
<script src='../../public/js/app/login.js'></script>
</body>
</html>