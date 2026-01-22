<?php

namespace App\Services;
class AppointmentService {

    public function agendar($customerName, $customerPhone, $data_hora_inicio, $data_hora_fim){
        $data_hora_inicio = date('d-m-Y H:i:s', strtotime($data_hora_inicio));
        $data_hora_fim = date('d-m-Y H:i:s', strtotime($data_hora_fim));
        

        //criar cliente
        $customer = $this->createCustomer($customerName, $customerPhone);
        #dd($customer);

        
        //criar agendamento
        $appointment = $this->createAppointment($customerName, $customerPhone, $data_hora_inicio, $data_hora_fim);
        #dd($appointment);

        if (strtotime($data_hora_inicio) < time()) {
            return [
                'success' => false,
                'message' => 'Data inválida'
            ];
        }

        //retornar sucesso
        return json_encode(['status' => 'success', 'message' => 'Agendamento realizado com sucesso', 'appointment' => $appointment]);
    
    }
    
    private function createCustomer($customerName, $customerPhone) {
        $customerId=$customer->id;
        $customerName = $customerName;
        $customerPhone = $customerPhone;


        return (object)[
            'customerId' => $customerId,
            'customerName' => $customerName,
            'customerPhone' => $customerPhone
        ];
    }

    private function createAppointment($customer, $data_hora_inicio, $data_hora_fim, $date) {
        $customer = $customer;
        $data_hora_inicio = $data_hora_inicio;
        $data_hora_fim = $data_hora_fim;

        return (object)[
            'customer' => $customer,
            'data_hora_inicio' => $data_hora_inicio,
            'data_hora_fim' => $data_hora_fim,
        ];
    }
}
