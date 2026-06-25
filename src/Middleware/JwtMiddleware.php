<?php
declare(strict_types=1);

namespace App\Middleware;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class JwtMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $path = $request->getUri()->getPath();

        if (str_starts_with($path, '/api/auth')) {
            return $handler->handle($request);
        }

        $authHeader = $request->getHeaderLine('Authorization');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            $response = new \Laminas\Diactoros\Response\JsonResponse(
                ['error' => 'No token provided'],
                401
            );
            return $response;
        }

        $token = substr($authHeader, 7);
        try {
            $decoded = JWT::decode($token, new Key($_ENV['JWT_SECRET'] ?? 'recipe-book-secret-key-must-be-at-least-32-chars', 'HS256'));
            $request = $request->withAttribute('jwt', $decoded);
            $request = $request->withAttribute('user_id', $decoded->sub);
        } catch (\Exception $e) {
            $response = new \Laminas\Diactoros\Response\JsonResponse(
                ['error' => 'Invalid token'],
                401
            );
            return $response;
        }

        return $handler->handle($request);
    }
}
