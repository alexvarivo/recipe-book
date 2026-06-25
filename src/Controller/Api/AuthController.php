<?php
declare(strict_types=1);

namespace App\Controller\Api;

use Cake\Http\Response;
use Cake\ORM\TableRegistry;
use Firebase\JWT\JWT;

class AuthController extends ApiController
{
    public function register(): Response
    {
        $this->request->allowMethod(['post']);

        $users = TableRegistry::getTableLocator()->get('Users');
        $user = $users->newEntity($this->request->getData());

        if ($users->save($user)) {
            return $this->jsonResponse(['success' => true, 'message' => 'User registered successfully']);
        }

        return $this->jsonResponse(['success' => false, 'errors' => $user->getErrors()], 422);
    }

    public function login(): Response
    {
        $this->request->allowMethod(['post']);

        $users = TableRegistry::getTableLocator()->get('Users');
        $user = $users->findByEmail($this->request->getData('email'))->first();

        if (!$user || !password_verify($this->request->getData('password'), $user->password)) {
            return $this->jsonResponse(['success' => false, 'error' => 'Invalid email or password'], 401);
        }

        $token = JWT::encode([
            'sub' => $user->id,
            'email' => $user->email,
            'iat' => time(),
            'exp' => time() + 60 * 60 * 24,
        ], $_ENV['JWT_SECRET'] ?? 'recipe-book-secret-key-must-be-at-least-32-chars', 'HS256');

        return $this->jsonResponse(['success' => true, 'token' => $token]);
    }
}
