<?php 
namespace Service\Reservation;

class ReservationDTO
{
    // Datos del cliente
    public string $client_dni;              // DNI del cliente
    public int $client_id;                  // ID del cliente
    public string $client_name;            // Nombre del cliente
    public string $client_last_name;       // Apellido del cliente
    public string $client_email;           // Correo electrónico del cliente
    public string $client_phone;           // Teléfono del cliente

    // Datos de la reserva
    public string $reservation_start_date; // Fecha de inicio de la reserva
    public string $reservation_end_date;   // Fecha de fin de la reserva
    public int $room_id;               // Número de habitación
    public int $adult_quantity;               // Cantidad de adultos
    public int $children_quantity;            // Cantidad de niños
    public float $allwas_amount;              // Precio de la habitación
    public float $advanced_amount;  // Monto de adelanto
    public int   $pay_status;

    // Datos adicionales
    public ?array $services = [];          // Servicios adicionales
    public int $payment_method_id;         // Método de pago
    public int $reservation_type;          // Tipo de reserva
    public int $reservation_status;        // Estado de la reserva
    public int $origin;                   // Origen de la reserva

}
