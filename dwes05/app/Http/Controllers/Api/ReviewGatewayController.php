<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ReviewGatewayController extends Controller
{
    private function baseUrl(): string
    {
        return rtrim(config('services.reviews.url', env('REVIEWS_SERVICE_URL', 'http://localhost:8081')), '/') . '/api/reviews';
    }

    public function index()
    {
        return $this->send('get', $this->baseUrl());
    }

    public function show(int $id)
    {
        return $this->send('get', $this->baseUrl() . '/' . $id);
    }

    public function byProduct(int $productId)
    {
        return $this->send('get', $this->baseUrl() . '/product/' . $productId);
    }

    public function store(Request $request)
    {
        return $this->send('post', $this->baseUrl(), $request->all());
    }

    public function update(Request $request, int $id)
    {
        return $this->send('put', $this->baseUrl() . '/' . $id, $request->all());
    }

    public function destroy(int $id)
    {
        return $this->send('delete', $this->baseUrl() . '/' . $id);
    }

    private function send(string $method, string $url, array $payload = [])
    {
        try {
            $response = Http::timeout(5)
                ->acceptJson()
                ->asJson()
                ->{$method}($url, $payload);

            return response()->json($response->json(), $response->status());

        } catch (ConnectionException $exception) {
            return response()->json([
                'success' => false,
                'message' => 'No se pudo conectar con el microservicio de valoraciones',
                'data' => null,
                'errors' => [
                    'connection' => $exception->getMessage(),
                ],
            ], 503);
        }
    }
}
