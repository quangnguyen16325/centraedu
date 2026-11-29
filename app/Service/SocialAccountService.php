<?php

namespace App\Service;

use App\Entity\SocialAccount;
use Laravel\Socialite\Contracts\Provider;

class SocialAccountService
{
    public function createOrGetUser(Provider $provider)
    {
        $providerUser = $provider->user();
        $providerName = class_basename($provider);

        return $providerUser->getId();

        /*
        $account = SocialAccount::whereProvider($providerName)
            ->whereProviderUserId()
            ->first();

            return $user;
        }
        */
    }
}
