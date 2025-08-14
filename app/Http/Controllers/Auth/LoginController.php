<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Redirige l'utilisateur après connexion selon son rôle
     */
    protected function authenticated($request, $user)
    {
        if ($user->role === 'organisateur') {
            return redirect()->route('organisateur.template');
        }
        // Redirection par défaut (admin, arbitre, etc.)
        return redirect()->intended($this->redirectTo);
    }

    /**
     * Get the post-login redirect path based on user role.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $user = auth()->user();

        if ($user) {
            switch ($user->role) {
                case 'organisateur':
                    return '/organisateur/template';
                case 'admin':
                    return '/admin/home';
                case 'arbitre':
                    return '/arbitre/home';
                default:
                    return '/home';
            }
        }

        return '/home';
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Where to redirect users after logout.
     *
     * @return string
     */
    protected function loggedOut()
    {
        return redirect('/login')->with('status', 'Vous avez été déconnecté avec succès.');
    }
}
