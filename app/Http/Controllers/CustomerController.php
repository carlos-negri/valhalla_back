<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;


class CustomerController extends Controller
{
    public function index(){

        $customers = Customer::orderBy('id','DESC')->get();

        return response()->json([
            'status' => true,
            'customers' => $customers,
        ],200);
    }

    public function store(Request $request) {

        DB::beginTransaction();

        try{
            $customer = Customer::create([
                'customerName' => $request->customerName,
                'customerPhone' => $request->customerPhone,
            ]);
            
            DB::commit();
                return response()->json([
                    'status' => true,
                    'customer'=> $customer,
                    'message' => 'Cliente criado com sucesso',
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
        //encontra o cliente pelo id fornecido na rota
        $customer = Customer::find($id);

        //verifica se o cliente foi encontrado
        if (!$customer) {
            return response()->json([
                'status' => false,
                'message' => 'Cliente não encontrado',
            ], 422);
        }else{
            $customer->delete();

            return response()->json([
                'status' => true,
                'message' => 'Cliente '.$customer->customerName.' deletado com sucesso',
            ], 200); 
        }

        
    }
}
