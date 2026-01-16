<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(AppointmentService $service) {
        $this->service = $service;
    }
    
    public function agendar(Request $request) {
        $resultado = $this->service->agendar(
            $request->customer_name,
            $request->phone,
            $request->barber_id,
            $request->date
        );
        return response()->json($resultado);
    }
}
