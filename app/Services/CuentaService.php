<?php

namespace App\Services;

use App\Repositories\CuentaRepository;

class CuentaService
{
    protected $cuentaRepo;

    public function __construct(CuentaRepository $cuentaRepo)
    {
        $this->cuentaRepo = $cuentaRepo;
    }

    public function listarCuentas(?string $userId)
    {
        if ($userId) {
            return $this->cuentaRepo->obtenerPorUsuario($userId);
        }
        return $this->cuentaRepo->obtenerTodas();
    }

    public function obtenerCuenta(string $id)
    {
        return $this->cuentaRepo->obtenerPorId($id);
    }

    public function crearCuenta(array $datos, string $userId)
    {
        $cuentasActuales = $this->cuentaRepo->obtenerPorUsuario($userId);
        if (count($cuentasActuales) >= 5) {
            throw new \Exception('No puedes tener mas de 5 cuentas.');
        }
        if ($datos['saldo'] < 50) {
            throw new \Exception('El saldo inicial minimo es S/ 50.00.');
        }
        $datos['user_id'] = $userId;
        return $this->cuentaRepo->crear($datos);
    }

    public function actualizarCuenta(string $id, array $datos)
    {
        return $this->cuentaRepo->actualizar($id, $datos);
    }

    public function eliminarCuenta(string $id)
    {
        $cuenta = $this->cuentaRepo->obtenerPorId($id);
        if (!$cuenta) {
            throw new \Exception('Cuenta no encontrada.');
        }
        if ($cuenta['saldo'] > 0) {
            throw new \Exception('No puedes eliminar una cuenta con saldo.');
        }
        return $this->cuentaRepo->eliminar($id);
    }

    public function obtenerResumen(string $userId)
    {
        $cuentas = $this->cuentaRepo->obtenerPorUsuario($userId);
        $saldoTotal = $this->cuentaRepo->obtenerSaldoTotal($userId);
        return [
            'total_cuentas' => count($cuentas),
            'saldo_total' => $saldoTotal,
            'cuentas' => $cuentas,
        ];
    }
}