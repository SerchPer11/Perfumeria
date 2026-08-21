<!-- Modal de Login - Diseño minimalista -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-3 border-0 shadow-lg">
        <div class="modal-header bg-white border-0">
          <h4 class="modal-title text-dark text-center w-100 fw-bold" id="loginModalLabel">{{ __('Iniciar sersión') }}</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body bg-white">
          <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-2">
              <label for="email" class="text-label text-dark small">{{ __('Coreo electronico') }}</label>
              <input id="email" type="email" 
                     class="form-control form-control-sm @error('email') is-invalid @enderror" 
                     name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
              @error('email')
                <span class="invalid-feedback" role="alert">
                  <small><strong>{{ $message }}</strong></small>
                </span>
              @enderror
            </div>
  
            <div class="mb-2">
              <label for="password" class="text-label text-dark small">{{ __('Contraseña') }}</label>
              <input id="password" type="password" 
                     class="form-control form-control-sm @error('password') is-invalid @enderror" 
                     name="password" required autocomplete="current-password">
              @error('password')
                <span class="invalid-feedback" role="alert">
                  <small><strong>{{ $message }}</strong></small>
                </span>
              @enderror
            </div>
  
            <div class="mb-2 form-check">
              <input class="form-check-input" type="checkbox" name="remember" id="remember"
                     {{ old('remember') ? 'checked' : '' }}>
              <label class="form-check-label small text-dark" for="remember">
                {{ __('Recuerdame') }}
              </label>
            </div>
  
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-dark shadow-sm btn-lg">
                {{ __('Validar') }}
              </button>
            </div>
            <div class="d-grid gap-2 mt-2">
              <a href="{{ route('login.google') }}" class="btn btn-dark btn-lg">
                <i class="bi bi-google"></i> Iniciar sesión con Google
            </a>
            </div>
  
            @if (Route::has('password.request'))
              <div class="mt-2 text-center">
                <a class="btn btn-link small" href="{{ route('password.request') }}">
                  {{ __('¿Olvidaste tu contraseña?') }}
                </a>
              </div>
            @endif
            <div class="mt-2 text-center">
              <a class="btn btn-link small" href="{{ route('register') }}">
                {{ __('¿No tienes cuenta? Registrate') }}
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
  