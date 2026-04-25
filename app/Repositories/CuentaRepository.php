<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Http;

class CuentaRepository
{
    protected $url;
    protected $key;

    public function __construct()
    {
        $this->url = env('SUPABASE_URL') . '/rest/v1/cuentas';
        $this->key = env('SUPABASE_KEY');
    }

    private function headers()
    {
        return [
            'apikey' => $this->key,
            'Authorization' => 'Bearer ' . $this->key,
            'Content-Type' => 'application/json',
            'Prefer' => 'return=representation'
        ];
    }

    public function obtenerTodas()
    {
        $response = Http::withHeaders($this->headers())->get($this->url);
        return $response->json();
    }

    public function obtenerPorUsuario(string $userId)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->url . '?user_id=eq.' . $userId . '&order=tipo.asc');
        return $response->json();
    }

    public function obtenerPorId(string $id)
    {
        $response = Http::withHeaders($this->headers())
            ->get($this->url . '?id=eq.' . $id);
        $data = $response->json();
        return !empty($data) ? $data[0] : null;
    }

    public function crear(array $datos)
    {
        $response = Http::withHeaders($this->headers())
            ->post($this->url, $datos);
        $data = $response->json();
        if (empty($data)) {
            return $datos;
        }
        return is_array($data) && isset($data[0]) ? $data[0] : $data;
    }   

    public function actualizar(string $id, array $datos)
    {
        $response = Http::withHeaders($this->headers())
            ->patch($this->url . '?id=eq.' . $id, $datos);
        $data = $response->json();
        return !empty($data) ? $data[0] : null;
    }

    public function eliminar(string $id)
    {
        $response = Http::withHeaders($this->headers())
            ->delete($this->url . '?id=eq.' . $id);
        return $response->successful();
    }

    public function obtenerSaldoTotal(string $userId)
    {
        $cuentas = $this->obtenerPorUsuario($userId);
        return array_sum(array_column($cuentas, 'saldo'));
    }
}