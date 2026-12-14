<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="{{ asset('img/logo/favicon.ico') }}" />
    <script src="https://cdn.tailwindcss.com"></script>


    {{-- TOKEN DE SEGURIDAD --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!--Spinners-->
    <link rel="stylesheet" href="{{ asset('css/SpinnerLogin.css')}}">


        <!--RECAPTCHA-->
        <script type="text/javascript">


            function callbackThen(response){
            // read HTTP status
            console.log(response.status);
            // read Promise object
            response.json().then(function(data){
            console.log(data);
            });
            }

            function callbackCatch(error){
            console.error('Error:', error)

            }

        </script>

            {!! htmlScriptTagJsApi([
            'callback_then' => 'callbackThen',
            'callback_catch' => 'callbackCatch'
            ]) !!}

        </head>

    <title>Login</title>
</head>
<body>

    @include('Spinner.SpinnerLogin_2')

    <div class="relative">
        <img style="margin-top: -2px" src="{{ $imgLogin }}" class="absolute inset-0 object-center object-cover w-full h-[700px]   md:h-[950px]  lg:h-full" alt="" />
        <div class="relative bg-opacity-30 bg-black h-[700px]  md:h-[950px] lg:h-full">
          <svg class="absolute inset-x-0 bottom-0 text-white mb-[-2px] md:mb-[-2px] lg:mb-[0px]" viewBox="0 0 1160 163">
            <path
              fill="currentColor"
              d="M-164 13L-104 39.7C-44 66 76 120 196 141C316 162 436 152 556 119.7C676 88 796 34 916 13C1036 -8 1156 2 1216 7.7L1276 13V162.5H1216C1156 162.5 1036 162.5 916 162.5C796 162.5 676 162.5 556 162.5C436 162.5 316 162.5 196 162.5C76 162.5 -44 162.5 -104 162.5H-164V13Z">
            </path>
          </svg>
          <div class="relative px-4 py-16 mx-auto overflow-hidden sm:max-w-xl md:max-w-full lg:max-w-screen-xl md:px-24 lg:px-8 lg:py-20 h-screen">
            <div class="flex flex-col items-center justify-between lg:flex-row">

              <div class="w-full max-w-xl mb-12 xl:mb-0 lg:pr-16 xl:w-7/12 hidden md:block">
                <h2 class="max-w-lg mb-2 font-sans text-3xl font-bold tracking-tight text-white sm:text-4xl sm:leading-none mt-[-50px] md:mt-[-30px] lg:mt-10">
                    <span class="text-[#ffa700]">QC</span> MANAGER
                </h2>
                <p class="max-w-xl mb-4 text-base text-gray-200 lg:text-lg">
                    by QC AGREZ Quality Control & Digital Development
                </p>
              </div>

              <div class="w-full max-w-xl xl:px-8 lg:w-5/12">

                <div class="bg-white/80 rounded shadow-2xl p-7 mt-[-30px] md:mt-[-20px] sm:p-10 lg:mt-3 xl:mt-10">

                    <div class="text-center mb-5">
                        <div class="flex justify-center"><img src="{{ asset('img/logo/logoSF.png') }}" class="w-[130px] sm:w-[150px] md:w-[170px] sm:h-[90px]" alt=""></div>
                        <div class="text-slate-400 font-semibold text-xs mt-5">PLATAFORMA MONFRUT</div>

                        <div class="font-medium  text-black mt-3">Bienvenido/a</div>
                    </div>

                  <form method="POST" action="{{ route('login') }}" id="yourFormId">
                    @csrf

                    <div class="mb-10">
                      <label for="email" class="inline-block mb-1 font-medium">Email</label>
                      <input type="email" id="email" name="email" class="w-full bg-transparent rounded border-b border-b-black
                      focus:border-b-violet-900  focus:ring-violet-900 text-base outline-none text-gray-700 py-1 px-3 leading-8
                      transition-colors duration-200 ease-in-out"  @error('email') is-invalid @enderror" value="{{ old('email') }}"
                      required="">
                      @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong class="text-sm text-red-600">{{ $message }}</strong>
                        </span>
                      @enderror
                    </div>

                    <div class="mb-1 mb-15 relative">
                      <label for="lastName" class="inline-block mb-1 font-medium">Password</label>
                      <input type="password" id="password" name="password" class="w-full bg-transparent rounded border-b border-b-black
                      focus:border-b-violet-900  focus:ring-violet-900 text-base outline-none text-gray-700 py-1 px-3 leading-8
                      transition-colors duration-200 ease-in-out" @error('password') is-invalid @enderror
                      required="">

                      <button type="button" id="togglePassword"
                        class="absolute right-3 mt-[20px]  transform -translate-y-1/2 text-gray-500 hover:text-gray-900">
                        <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                            class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />
                        </svg>
                    </button>

                    </div>
                    @error('password')
                    <span class="invalid-feedback" role="alert">
                        <strong class="text-sm text-red-600">{{ $message }}</strong>
                    </span>
                   @enderror


                   <div class="flex justify-center mt-[60px] mb-5">
                        <button type="submit" id="submitBtn"
                            class="flex items-center justify-center gap-2 border border-2 border-black px-20 py-2 rounded-full font-semibold
                            hover:bg-violet-900 hover:text-white hover:border-violet-900 transition duration-300">
                            <span id="btnText">Sign In</span>
                            <svg id="spinner" class="hidden w-5 h-5 animate-spin text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                        </button>
                    </div>

                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>




      <script src="{{ asset('js/spinner.js') }}"></script>


      <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12s3.75-7.5 9.75-7.5S22.5 12 22.5 12s-3.75 7.5-9.75 7.5S3 12 3 12zM9 12a3 3 0 016 0 3 3 0 01-6 0z"/>`;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M2.25 12s3.75-7.5 9.75-7.5 9.75 7.5 9.75 7.5-3.75 7.5-9.75 7.5S2.25 12 2.25 12z" />`;
            }
        });
    </script>




    <script>
        document.getElementById("submitBtn").addEventListener("click", function (event) {
            event.preventDefault(); // Evita el envío inmediato del formulario (elimina esta línea si es necesario)

            const btn = document.getElementById("submitBtn");
            const btnText = document.getElementById("btnText");
            const spinner = document.getElementById("spinner");

            // Deshabilitar el botón y mostrar el spinner
            btn.disabled = true;
            btn.classList.add("opacity-50", "cursor-not-allowed");
            btnText.textContent = "Loading...";
            spinner.classList.remove("hidden");

              // Aquí puedes enviar el formulario realmente si lo necesitas
              document.getElementById("yourFormId").submit();

            // Simular una espera (por ejemplo, un request al servidor)
            setTimeout(() => {
                btn.disabled = false;
                btn.classList.remove("opacity-50", "cursor-not-allowed");
                btnText.textContent = "Sign In";
                spinner.classList.add("hidden");


            }, 6000); // Cambia el tiempo según sea necesario
        });
    </script>
</body>



</html>






















