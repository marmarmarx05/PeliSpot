<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Editar Perfil</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --rosa: rgb(227, 29, 210);
      --morado: rgb(138, 43, 226);
      --azul: rgb(87, 53, 227);
      --fondo: rgb(0, 0, 0);
    }
    .overlay-gradient {
      background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.55) 0%,
        rgba(0,0,0,0.65) 25%,
        rgba(0,0,0,0.70) 50%,
        rgba(0,0,0,0.65) 75%,
        rgba(0,0,0,0.55) 100%
      );
    }
    @keyframes slide-gradient {
      0%   { background-position: 100% 0%; }
      25%  { background-position: 100% 100%; }
      50%  { background-position: 0% 100%; }
      75%  { background-position: 0% 0%; }
      100% { background-position: 100% 0%; }
    }
  </style>
</head>
<body class="overflow-hidden">
  <!-- Cabecera más compacta en móvil -->
  <!-- <header class="w-full bg-black/80 flex items-center justify-between px-4 sm:px-6 py-2 sm:py-4 sticky top-0 z-20">
    <button class="p-1 sm:p-2 rounded-full hover:bg-[var(--azul)]/10 transition duration-200">
      <svg class="w-6 h-6 sm:w-7 sm:h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
      </svg>
    </button>
    <h1 class="text-lg sm:text-xl md:text-2xl font-bold flex-1 text-center text-white truncate px-2">Perfil de Primer usuario</h1>
    <button class="bg-red-600 px-3 sm:px-5 py-1.5 sm:py-2 h-8 sm:h-10 flex items-center justify-center rounded-lg text-xs sm:text-sm text-white whitespace-nowrap">Cerrar sesión</button>
  </header> -->

  <!-- Contenedor central con padding superior reducido -->
  <div class="relative inset-0 bg-[url('../../public/imgs/tesserae/tesela.jpg')] bg-repeat bg-fixed bg-[length:5rem_5rem] flex items-start justify-center z-10 min-h-screen pt-8 sm:pt-12 md:pt-16">
    <div class="absolute inset-0 pointer-events-none overlay-gradient z-11"></div>

    <!-- Borde animado más fino (padding reducido a p-1) -->
    <div class="relative w-full max-w-3xl bg-black/80 backdrop-blur-md rounded-2xl shadow-2xl p-1 overflow-visible"
         style="background: radial-gradient(circle at var(--pos), var(--azul), var(--rosa), var(--morado));
                background-size: 200% 200%;
                animation: slide-gradient 6s linear infinite;
                --pos: 100% 0%;">
      <!-- Formulario con padding interior reducido y menos espaciado -->
      <form class="relative bg-[var(--fondo)] bg-opacity-100 p-4 sm:p-6 text-white w-full rounded-lg space-y-4">
        <!-- Sección superior: foto y campos más pequeños -->
        <div class="flex flex-col md:flex-row md:items-start md:space-x-6">
          <!-- Foto de perfil más pequeña -->
          <div class="flex-shrink-0 flex flex-col items-center">
            <label for="input_img" class="cursor-pointer">
              <img id="foto_perfil" src="../../public/imgs/avatars/avatar_0.png" alt="Foto de perfil"
                   class="w-28 sm:w-36 md:w-44 h-28 sm:h-36 md:h-44 rounded-full border-4 border-[var(--azul)] object-cover transition-all" />
              <input id="input_img" type="file" accept="image/*" class="hidden" />
            </label>
          </div>
          <!-- Campos a la derecha con espaciado reducido -->
          <div class="mt-4 md:mt-0 flex-1 flex flex-col gap-3">
            <!-- Nombre de usuario -->
            <div class="relative">
              <input id="username" type="text"  placeholder=" " required
                     class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--rosa)] focus:outline-none focus:ring-0 focus:border-[var(--rosa)] peer text-white" />
              <label for="username"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--rosa)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--rosa)]">
                Nombre de usuario
              </label>
            </div>
            <!-- Contraseña -->
            <div class="relative">
              <input id="password" type="password"  placeholder=" " required
                     class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--rosa)] focus:outline-none focus:ring-0 focus:border-[var(--rosa)] peer text-white" />
              <label for="password"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--rosa)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--rosa)]">
                Contraseña
              </label>
            </div>
            <!-- Nombre -->
            <div class="relative">
              <input id="nombre" type="text"  placeholder=" " required
                     class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--rosa)] focus:outline-none focus:ring-0 focus:border-[var(--rosa)] peer text-white" />
              <label for="nombre"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--rosa)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--rosa)]">
                Nombre
              </label>
            </div>
            <!-- Apellidos -->
            <div class="relative">
              <input id="apellidos" type="text"  placeholder=" " required
                     class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--rosa)] focus:outline-none focus:ring-0 focus:border-[var(--rosa)] peer text-white" />
              <label for="apellidos"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--rosa)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--rosa)]">
                Apellidos
              </label>
            </div>
          </div>
        </div>

        <!-- Resto de campos con grid más compacto -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Sexo -->
          <div class="relative">
            <select id="sexo" required
                    class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--morado)] focus:outline-none focus:ring-0 focus:border-[var(--morado)] peer text-white">
              <option></option>
              <option>Hombre</option>
              <option>Mujer</option>
              <option>Prefiero no decirlo</option>
            </select>
            <label value ="" for="sexo"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--morado)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--morado)]">
              Sexo
            </label>
          </div>
          <!-- Teléfono -->
          <div class="relative">
            <input id="telefono" type="tel"  placeholder=" "
                   class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--morado)] focus:outline-none focus:ring-0 focus:border-[var(--morado)] peer text-white" />
            <label for="telefono"
                      class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--morado)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--morado)]">
              Teléfono
            </label>
          </div>
          <!-- Domicilio (ocupa dos columnas en escritorio) -->
          <div class="relative md:col-span-2">
            <input id="domicilio" type="text" placeholder=" "
                   class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--morado)] focus:outline-none focus:ring-0 focus:border-[var(--morado)] peer text-white" />
            <label for="domicilio"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--morado)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--morado)]">
              Domicilio
            </label>
          </div>

          <div class="relative md:col-span-2">
            <input id="fecha_nacimiento" type="text" placeholder=" "
                   class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--azul)] focus:outline-none focus:ring-0 focus:border-[var(--azul)] peer text-white" />
            <label for="fecha_nacimiento"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--azul)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--azul)]">
              Fecha de nacimiento
            </label>
          </div>



          <div class="relative md:col-span-2">
            <input id="correo" type="text"  placeholder=" "
                   class="block px-3 pb-1.5 pt-5 w-full text-sm bg-black/80 rounded-lg border border-[var(--azul)] focus:outline-none focus:ring-0 focus:border-[var(--azul)] peer text-white" />
            <label for="correo"
                     class="absolute ml-3 text-base sm:text-lg duration-300 transform -translate-y-5 scale-90 top-2 z-10 origin-[0] bg-[var(--fondo)] text-[var(--azul)] px-1
                            peer-placeholder-shown:text-base peer-placeholder-shown:scale-100 peer-placeholder-shown:top-1/2 peer-placeholder-shown:-translate-y-1/2
                            peer-focus:top-1 peer-focus:scale-100 peer-focus:-translate-y-5 peer-focus:text-[var(--azul)]">
              Correo electrónico
            </label>
          </div>
        </div>

          <!-- Sección solo lectura más compacta y con wrap -->
          <!-- <div class="md:col-span-2 mt-4">
            <div class="flex flex-wrap gap-2 text-sm sm:text-base">
              <p><span class="font-semibold text-[var(--rosa)]">Creación:</span> 01/05/2020</p>
              <p class="ml-0 sm:ml-4"><span class="font-semibold text-[var(--rosa)]">Estado:</span> Activo</p>
              <p class="ml-0 sm:ml-4"><span class="font-semibold text-[var(--rosa)]">Rol:</span> Usuario</p>
              <p class="ml-0 sm:ml-4"><span class="font-semibold text-[var(--rosa)]">Seguidores:</span> 250</p>
              <p class="ml-0 sm:ml-4"><span class="font-semibold text-[var(--rosa)]">Seguidos:</span> 180</p>
            </div>
          </div> -->



                  <!-- Botón guardar  -->
        <div class="pt-2 text-center">
          <button type="submit"
                  class="px-5 py-2 sm:px-6 sm:py-3 rounded-lg bg-[var(--azul)] hover:bg-[var(--rosa)] transition font-medium text-sm">
            Guardar cambios
          </button>
        </div>

        </div>



      </form>
    </div>
  </div>
<script src="../../public/js/app/profile.js"></script>
</body>
</html>