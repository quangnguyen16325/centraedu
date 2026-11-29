<?php

namespace App\Controller;

use App\Handler\Admin\Center\GoogleDriveHandler;
use App\Handler\SocialAccountHandler;
use Exception;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Laravel\Socialite\Facades\Socialite;

class SocialAccountController extends Controller
{
    public function __construct(
        private readonly SocialAccountHandler $handler,
        private readonly GoogleDriveHandler $googleDriveHandler
    ) {
    }

    /**
     * Redirect user to social authentication provider.
     *
     * @param string $provider
     *
     * @return mixed
     */
    public function redirectToProvider($provider)
    {
        try {
            $driver = Socialite::driver($provider);
        } catch (InvalidArgumentException|Exception $e) {
            return redirect()->to('/');
        }

        $previous = url()->previous();
        $root = url('/');

        if (
            $root . '/sv' == $previous ||
            $root . '/gv' == $previous ||
            $root . '/khoa' == $previous ||
            $root . '/dbcl' == $previous ||
            $root . '/admincp' == $previous
        ) {
            session()->put('link_login', url()->previous());

            config(['services.' . $provider . '.redirect' => config('services.google.redirect')]);

            return $driver->stateless()
                ->redirect();
        } elseif (false !== strpos($previous, $root)) {
            session()->put('link_login', url()->previous());

            config(['services.' . $provider . '.redirect' => config('services.google.redirect')]);

            return $driver->stateless()
                ->redirect();
        } else {
            return redirect()->to('/');
        }
    }

    /**
     * Handle provider login callback.
     *
     * @param string $provider
     *
     * @return mixed
     */
    public function handleProviderCallback(Request $request, $provider)
    {
        if ('google' === $provider && $this->googleDriveHandler->matchesOAuthState($request)) {
            return $this->googleDriveHandler->handleCallback($request);
        }

        try {
            config(['services.' . $provider . '.redirect' => config('services.google.redirect')]);
            $driver = Socialite::driver($provider)
                ->stateless();
        } catch (InvalidArgumentException|Exception $e) {
            return redirect()->to('/');
        }

        $driver->setHttpClient($this->handler->createOAuthHttpClient());

        try {
            $user = $driver->user();
        } catch (Exception $e) {
            return response('Login error: ' . $e->getMessage(), 500);
        }

        $previous = session()->get('link_login');
        $redirectUrl = $this->handler->processSocialCallback($provider, $user, $previous);

        return redirect()->to($redirectUrl);
    }
}
