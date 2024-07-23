<?php

namespace App\ErrorHandler;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;
use Symfony\Component\Security\Core\Exception;

class AuthFailureHandler implements AuthenticationFailureHandlerInterface
{
    public function onAuthenticationFailure($request, $exception): JsonResponse
    {
        $message = 'Something went wrong';

        if ($exception instanceof Exception\UserNotFoundException) {
            $message = 'User not found';
        }
        elseif ($exception instanceof Exception\BadCredentialsException) {
            $message = 'Invalid credentials';
        }

        return new JsonResponse(
            [
                'status' => 'error',
                'message' => $message
            ],
            200
        );
//        return new JsonResponse(
//            [
//                'status' => 'error',
//                'message' => $message
//            ],
//            401
//        );
    }
}
