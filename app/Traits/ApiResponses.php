<?php 
namespace App\Traits;
use Illuminate\Http\JsonResponse; 

trait ApiResponses
{
    protected function success(string $message, mixed $data = [], int $status = 200): JsonResponse {
        return response()->json([
            'message' => $message,
            'data' => $data,
            'status' => $status,
        ], $status);
    }

    protected function ok(string $message, mixed $data = []): JsonResponse {
        return $this->success($message, $data, 200);
    }

    protected function error(string $message, int $status = 400, mixed $errors = null): JsonResponse {
        $response = [
            'message' => $message,
            'status' => $status,
        ];
        if ($errors !== null) $response['errors'] = $errors;
        return response()->json($response, $status);
    }

    protected function unauthorized(string $message = 'Non autorisé'): JsonResponse {
        return $this->error($message, 401);
    }

    protected function forbidden(string $message = 'Accès interdit'): JsonResponse {
        return $this->error($message, 403);
    }

    protected function notFound(string $message = 'Ressource non trouvée'): JsonResponse {
        return $this->error($message, 404);
    }
}
