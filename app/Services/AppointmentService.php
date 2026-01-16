<?php
class AppointmentService {
    public function agendar($customerId,$customerName, $phone, $barberId, $date) {
        //validar data
        if (strtotime($date) < time()) {
            return [
                'success' => false,
                'message' => 'Data inválida'
            ];
        }

        //criar cliente
        $customer = $this->createCustomer($customerId, $customerName, $phone);

        
        //criar agendamento
        $appointment = $this->createAppointment($customer, $barberId, $date);

        //retornar sucesso
        return json_encode(['status' => 'success', 'message' => 'Agendamento realizado com sucesso', 'appointment' => $appointment]);
    
    }
    
    private function createCustomer($customerId, $customerName, $phone) {
        $db = DB::connection('sqlite')->getPdo();
        $stmt = $db->prepare("INSERT INTO customers (id, customerName, phone) VALUES (:id, :customerName, :phone)");
        $stmt->bindParam(':id', $customerId);
        $stmt->bindParam(':customerName', $customerName);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
    

        return (object)[
            'id' => $customerId,
            'name' => $name,
            'phone' => $phone
        ];
    }

    private function createAppointment($customer, $barberId, $date) {
        $db = DB::connection('sqlite')->getPdo();
        $stmt = $db->prepare("INSERT INTO appointments (customer_id, barber_id, date) VALUES (:customer_id, :barber_id, :date)");
        $stmt->bindParam(':customer_id', $customer->id);
        $stmt->bindParam(':barber_id', $barberId);
        $stmt->bindParam(':date', $date);
        $stmt->execute();

        return (object)[
            'id' => $db->lastInsertId(),
            'customer_id' => $customer->id,
            'barber_id' => $barberId,
            'date' => $date
        ];
    }
}
