<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Exception;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Filament\Notifications\Notification;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => config('services.google.redirect'),
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request)
    {
        try {
            if ($request->has('error')) {
                throw new Exception($request->error);
            }

            $code = $request->code;

            // Exchange code for access token
            $tokenResponse = Http::asForm()->post('https://oauth2.googleapis.com/token', [
                'client_id' => config('services.google.client_id'),
                'client_secret' => config('services.google.client_secret'),
                'redirect_uri' => config('services.google.redirect'),
                'grant_type' => 'authorization_code',
                'code' => $code,
            ]);

            if ($tokenResponse->failed()) {
                throw new Exception('Fallo al obtener el token de Google: ' . $tokenResponse->body());
            }

            $accessToken = $tokenResponse->json()['access_token'];

            // Get user info
            $userResponse = Http::withToken($accessToken)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if ($userResponse->failed()) {
                throw new Exception('Fallo al obtener el perfil de Google.');
            }

            $googleUser = $userResponse->json();
            $email = $googleUser['email'] ?? null;
            $googleId = $googleUser['sub'] ?? null;
            $name = $googleUser['name'] ?? null;
            $avatar = $googleUser['picture'] ?? null;

            if (!$email) {
                throw new Exception('No se pudo obtener el correo de Google.');
            }

            $user = User::where('email', $email)->first();

            if ($user) {
                // Link Google ID if the user exists but hasn't linked it yet
                if (!$user->google_id) {
                    $user->update([
                        'google_id' => $googleId,
                        'avatar' => $avatar
                    ]);
                }
                
                Auth::login($user);
            } else {
                // Create user if not exists
                $user = User::create([
                    'name' => $name,
                    'email' => $email,
                    'google_id' => $googleId,
                    'avatar' => $avatar,
                    'password' => Hash::make(Str::random(16)), // Required field, random password
                    'role' => 'investigador', // Default role
                    'tipo_usuario' => 'Externo', // Default based on previous logic
                    'institucion' => 'No especificada', // Default since UI required it
                ]);

                // Also assign the Filament Shield role if it's strictly required
                if (method_exists($user, 'assignRole')) {
                    $user->assignRole('investigador');
                }

                Auth::login($user);
            }

            return redirect()->to('/admin'); // Redirect to filament dashboard
        } catch (Exception $e) {
            Notification::make()
                ->title('Error de autenticación')
                ->body('Ocurrió un problema al intentar iniciar sesión con Google: ' . $e->getMessage())
                ->danger()
                ->send();

            return redirect('/admin/login');
        }
    }
}
