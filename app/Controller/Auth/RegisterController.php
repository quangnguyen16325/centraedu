<?php

namespace App\Controller\Auth;

use App\Controller\Controller;
use App\Entity\User;
use App\Handler\Auth\RegisterHandler;
use Illuminate\Contracts\Validation\Validator as ValidatorContract;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    protected string $redirectTo = '/home';

    public function __construct(
        private readonly RegisterHandler $handler
    ) {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param array $data
     *
     * @return ValidatorContract
     */
    protected function validator(array $data): ValidatorContract
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param array $data
     *
     * @return User
     */
    protected function create(array $data): User
    {
        return $this->handler->createUser($data);
    }
}
