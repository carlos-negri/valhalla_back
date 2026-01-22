<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
#use App\Services\AppointmentService;
use Exception;

class AppointmentController extends Controller
{
    // public function __construct(AppointmentService $service) {
    //     $this->service = $service;
    // }

    public function index() {
        $appointments = DB::connection('sqlite')->table('appointments')->get();
        return response()->json([
            'status' => true,
            'appointments' => 'Seus agendamentos são: '.$appointments
        ], 200);
    }

    public function store(Request $request) {

        DB::beginTransaction();

        try{
            $request->validate([
            'data_hora_inicio' => 'required|string',
            'data_hora_fim' => 'required|string',
            ]);

            $inicio = Carbon::createFromFormat(
                'd/m/Y H:i:s', $request->data_hora_inicio);
                

            $fim = Carbon::createFromFormat(
                'd/m/Y H:i:s', $request->data_hora_fim);
                
            //confere se o usuario ja existe no banco, se nao existir cria um novo
            $customer = Customer::firstOrCreate(
            ['customerPhone' => $request->telefone],
            ['customerName' => $request->nome]
            );
            
            //confere se ja existe um agendamento naquele horario
            $interseccaoExiste = Appointment::where(function ($query) use ($inicio, $fim) {
                $query->where('data_hora_inicio', '<', $fim)
                      ->where('data_hora_fim', '>', $inicio);
            })->exists();
            
            if ($interseccaoExiste) {
                return response()->json([
                    'status' => false,
                    'message' => 'Já existe um agendamento nesse horário',
                ], 422);
            }

            //se o cliente foi criado com sucesso, cria o agendamento
            if ($customer) {
                //se a data for valida, cria o agendamento
                if ($request->data_hora_inicio !== null) {
                    $appointment = Appointment::create([
                        'customerId' => $customer->id,
                        'data_hora_inicio' => $inicio,
                        'data_hora_fim' => $fim,
                    ]);
                }
                else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Erro ao criar agendamento: Data inválida',
                    ], 422);
                }
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Erro ao criar cliente',
                ], 422);
            }

            
            DB::commit();
            return response()->json([
                'status' => true,
                'customer' => $appointment->customer,
                'appointment'=> $appointment,
                'message' => 'Agendamento criado com sucesso',
            ], 201);
            
        }catch(Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Erro ao agendar: '.$e->getMessage(),
            ], 422);
        }

        dd($request);
    }

    public function destroy ($id) {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'status' => false,
                'message' => 'Agendamento não encontrado',
            ], 422);
        }

        $appointment->delete();

        return response()->json([
            'status' => true,
            'message' => 'Agendamento do dia '.$appointment->data_hora_inicio.' deletado com sucesso',
        ], 200); 
    }

}
    

