<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LoginLockoutService;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | Maneja la autenticación y control de acceso con bloqueo persistente en
    | base de datos (5 intentos / 5 minutos), límite complementario por IP
    | para redes NAT compartidas y redirección según rol de usuario.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/admin';

    /**
     * Número máximo de intentos permitidos antes de activar el bloqueo.
     *
     * @var int
     */
    protected $maxAttempts = 5;

    /**
     * Duración en minutos del bloqueo temporal tras exceder los intentos (5 minutos).
     *
     * @var int
     */
    protected $decayMinutes = 5;

    /**
     * Create a new controller instance.
     */
    public function __construct(protected LoginLockoutService $lockoutService)
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Obtener el número máximo de intentos fallidos permitidos.
     */
    public function maxAttempts(): int
    {
        return $this->lockoutService->maxAttempts();
    }

    /**
     * Obtener la duración en minutos del bloqueo por exceso de intentos.
     */
    public function decayMinutes(): int
    {
        return $this->lockoutService->lockoutMinutes();
    }

    /**
     * Handle a login request with persistent account lockout and complementary IP throttling.
     *
     * @return RedirectResponse|Response|JsonResponse
     *
     * @throws ValidationException
     */
    public function login(Request $request)
    {
        $this->validateLogin($request);

        $email = (string) $request->input($this->username(), '');
        $ip = $request->ip() ?? '127.0.0.1';

        if ($this->lockoutService->isIpRateLimited($ip)) {
            $this->fireLockoutEvent($request);

            return $this->sendAccountLockoutResponse(
                $request,
                $this->lockoutService->ipAvailableIn($ip)
            );
        }

        $lockoutState = $this->lockoutService->evaluateLockoutBeforeAttempt($email);

        if ($lockoutState['locked']) {
            $this->fireLockoutEvent($request);

            return $this->sendAccountLockoutResponse(
                $request,
                $lockoutState['remaining_seconds']
            );
        }

        if ($this->attemptLogin($request)) {
            if ($request->hasSession()) {
                $request->session()->put('auth.password_confirmed_at', time());
            }

            /** @var User|null $authenticatedUser */
            $authenticatedUser = $this->guard()->user();
            if ($authenticatedUser instanceof User) {
                $this->lockoutService->recordSuccessfulLogin($authenticatedUser);
            }

            return $this->sendLoginResponse($request);
        }

        $failureState = $this->lockoutService->recordFailedAttempt($email, $ip);

        if ($failureState['locked']) {
            $this->fireLockoutEvent($request);

            return $this->sendAccountLockoutResponse(
                $request,
                $failureState['remaining_seconds']
            );
        }

        return $this->sendFailedLoginResponse($request);
    }

    /**
     * Validate the user login request including Google reCAPTCHA v3 when enabled.
     *
     * @throws ValidationException
     */
    protected function validateLogin(Request $request): void
    {
        $rules = [
            $this->username() => ['required', 'string'],
            'password' => ['required', 'string'],
        ];

        $recaptchaEnabled = (bool) config('services.recaptcha.enabled', false);
        $secretKey = (string) config('services.recaptcha.secret_key', '');

        if ($recaptchaEnabled && $secretKey !== '') {
            $rules['g-recaptcha-response'] = ['required', 'string'];
        }

        $request->validate($rules, [
            'g-recaptcha-response.required' => 'No se pudo completar la verificación de seguridad reCAPTCHA. Inténtalo nuevamente.',
        ]);

        if ($recaptchaEnabled && $secretKey !== '') {
            $verify = Http::asForm()->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $secretKey,
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);

            $scoreThreshold = (float) config('services.recaptcha.score_threshold', 0.5);
            $score = (float) ($verify->json('score') ?? 0.0);
            $action = $verify->json('action');

            if (
                ! $verify->successful()
                || $verify->json('success') !== true
                || ($action !== null && $action !== 'login')
                || $score < $scoreThreshold
            ) {
                throw ValidationException::withMessages([
                    'g-recaptcha-response' => ['La verificación de Google reCAPTCHA v3 falló o tuvo un puntaje insuficiente. Inténtalo nuevamente.'],
                ]);
            }
        }
    }

    /**
     * Hook ejecutado inmediatamente después de que el usuario se autentica con éxito.
     *
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        // Registrar el instante de inicio de sesión para el límite de 1 hora
        $request->session()->put('auth_login_time', now()->timestamp);

        $routeName = $user->role?->dashboardRoute() ?? 'admin.dashboard';

        return redirect()->intended(route($routeName));
    }

    /**
     * Redirige al usuario tras exceder los intentos con respuesta 429 y mensaje descriptivo.
     *
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws ValidationException
     */
    protected function sendLockoutResponse(Request $request)
    {
        $seconds = $this->limiter()->availableIn(
            $this->throttleKey($request)
        );

        return $this->sendAccountLockoutResponse($request, $seconds);
    }

    /**
     * Throw a 429 lockout validation response with standardized Spanish security message.
     *
     * @throws ValidationException
     */
    protected function sendAccountLockoutResponse(Request $request, int $remainingSeconds): never
    {
        $message = $this->lockoutService->formatLockoutMessage($remainingSeconds);

        // Flash adicional para que SweetAlert2 lo capture inmediatamente
        session()->flash('error', $message);

        throw ValidationException::withMessages([
            $this->username() => [$message],
        ])->status(Response::HTTP_TOO_MANY_REQUESTS);
    }
}
