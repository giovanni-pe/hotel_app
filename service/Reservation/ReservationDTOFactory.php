<?php

namespace Service\Reservation;

use Domain\Enum\ReservationOrigin;
use Domain\Enum\ReservationPayStatus;
use Infrastructure\Repository\RoomRepository;
use Service\Room\RoomService;

class ReservationDTOFactory
{
    /**
     * Crea y retorna un objeto ReservationDTO a partir de un array de datos sin procesar.
     * Lanza una excepción si hay errores de validación.
     *
     * @param array $data Datos sin procesar.
     * @return ReservationDTO
     * @throws \Exception
     */
    public static function createFromArray(array $data): ReservationDTO
    {
        $errors = [];

        self::validateRequiredFields($data, $errors);
        if (!empty($errors)) throw new \Exception("Errores de validación: " . json_encode($errors));
        $sanitizedData = self::sanitizeData($data);
        self::validateDates($sanitizedData, $errors);
        self::validateRoomAndCalculatePrices($sanitizedData, $errors);
        if (!empty($errors)) throw new \Exception("Errores de validación: " . json_encode($errors));
        
        return self::createDTO($sanitizedData);
    }

    /**
     * Verifica que los campos requeridos estén presentes en los datos.
     */
    private static function validateRequiredFields(array $data, array &$errors)
    {
        $requiredFields = [
            'dni',
            'name',
            'last_name',
            'start_date',
            'end_date',
            'room',
            'adult',
            'advanced_amount'
        ];

        foreach ($requiredFields as $field) {
            if (empty($data[$field]) || trim($data[$field]) === '') {
                $errors[$field] = "El campo {$field} es obligatorio.";
            }
        }
    }

    /**
     * Sanitiza los datos de entrada.
     */
    private static function sanitizeData(array $data): array
    {
        return [
            'dni'      => trim($data['dni']),
            'name'     => trim($data['name']),
            'last_name' => trim($data['last_name']),
            'email'    => isset($data['email']) ? filter_var($data['email'], FILTER_VALIDATE_EMAIL) : '',
            'phone'    => isset($data['phone']) ? trim($data['phone']) : '',
            'start_date' => $data['start_date'],
            'end_date'   => $data['end_date'],
            'room'       => (int)$data['room'],
            'adult'      => (int)$data['adult'],
            'children'   => isset($data['children']) ? (int)$data['children'] : 0,
            'advanced_amount' => round((float)$data['advanced_amount'], 2),
            'allwas_amount'   => isset($data['allwas_amount']) ? round((float)$data['allwas_amount'], 2) : 0.0,
            'services'        => isset($data['services']) && is_array($data['services']) ? $data['services'] : [],
            'payment_method_id' => isset($data['payment_method_id']) ? (int)$data['payment_method_id'] : 1,
            'reservation_type'  => isset($data['reservation_type']) ? (int)$data['reservation_type'] : 1,
            'reservation_status' => 4,
        ];
    }

    /**
     * Valida las fechas de inicio y fin.
     */
    private static function validateDates(array &$sanitizedData, array &$errors)
    {

        $startDate = \DateTime::createFromFormat('d/m/Y', $sanitizedData['start_date']);
        $endDate   = \DateTime::createFromFormat('d/m/Y', $sanitizedData['end_date']);
        if (!$startDate) $errors['start_date'] = "La fecha de inicio no es válida.";
        
        if (!$endDate) $errors['end_date'] = "La fecha de fin no es válida.";
        
        if ($startDate && $endDate && $endDate <= $startDate) {
            $errors['end_date'] = "La fecha fin debe ser mayor que la fecha de inicio.";
        }
        $today = new \DateTime('today');  // fecha actual a las 00:00:00
        if ($startDate && $startDate->setTime(0,0,0) < $today) {
            $errors['start_date'] = "Seleccione una fecha mayor o igual a hoy.";
        }
        
        if ($startDate) $sanitizedData['start_date'] = $startDate->format('Y-m-d');
    
        if ($endDate) $sanitizedData['end_date'] = $endDate->format('Y-m-d');
        
    }

    /**
     * Valida la habitación y calcula los precios correspondientes.
     */

    private static function validateRoomAndCalculatePrices(array &$sanitizedData, array &$errors)
    {
        $roomService = new RoomService(new RoomRepository());
        $room = $roomService->getRoomById($sanitizedData['room']);

        if (!$room) {
            $errors['room'] = "La habitación con ID {$sanitizedData['room']} no existe.";
        } else {
            $dailyPrice = round($room->get_price(), 2);
            $startDateObj = new \DateTime($sanitizedData['start_date']);
            $endDateObj   = new \DateTime($sanitizedData['end_date']);
            $interval     = $startDateObj->diff($endDateObj);
            $days         = $interval->days;
            $totalExpectedPrice = round($dailyPrice * $days, 2);
            $calculatedAdvanced = round($totalExpectedPrice * 0.5, 2);
            $calculatedAllwas   = round($totalExpectedPrice, 2);  
            $tolerance = 0.01;
            if (abs($sanitizedData['advanced_amount'] - $calculatedAdvanced) > $tolerance && abs($sanitizedData['advanced_amount'] - $calculatedAllwas) > $tolerance) {
                $errors['advanced_amount'] = "El monto adelantado debe ser 50% del precio total ({$totalExpectedPrice}). Se esperaba: {$calculatedAdvanced}, o igual al monto total: {$calculatedAllwas}.";
            }
            if (abs($sanitizedData['allwas_amount'] - $calculatedAllwas) > $tolerance) {
                $errors['allwas_amount'] = "El monto restante debe ser igual al monto total de la reserva ({$totalExpectedPrice}). Se esperaba: {$calculatedAllwas}.";
            }
        }
    }


    /**
     * Crea un objeto ReservationDTO con los datos validados y sanitizados.
     */
    private static function createDTO(array $sanitizedData): ReservationDTO
    {
        $dto = new ReservationDTO();
        $dto->client_dni             = $sanitizedData['dni'];
        $dto->client_name            = $sanitizedData['name'];
        $dto->client_last_name       = $sanitizedData['last_name'];
        $dto->client_email           = $sanitizedData['email'];
        $dto->client_phone           = $sanitizedData['phone'];
        $dto->reservation_start_date = $sanitizedData['start_date'];
        $dto->reservation_end_date   = $sanitizedData['end_date'];
        $dto->room_id                = $sanitizedData['room'];
        $dto->adult_quantity         = $sanitizedData['adult'];
        $dto->children_quantity      = $sanitizedData['children'];
        $dto->advanced_amount        = $sanitizedData['advanced_amount'];
        $dto->allwas_amount          = $sanitizedData['allwas_amount'];
        $dto->services               = $sanitizedData['services'];
        $dto->payment_method_id      = $sanitizedData['payment_method_id'];
        $dto->reservation_type       = $sanitizedData['reservation_type'];
        $dto->reservation_status     = $sanitizedData['reservation_status'];
        $dto->services               =[];
        $dto->origin                = ReservationOrigin::WEB->value;
        $dto->pay_status = self::validatePayStatus($sanitizedData['advanced_amount'], $sanitizedData['allwas_amount']);
        return $dto;
    }
    private static function validatePayStatus(float $advancedAmount, float $allwasAmount): int
    {
        if ($allwasAmount == $advancedAmount) {
            return ReservationPayStatus::COMPLETE->value; 
        } else {
            return ReservationPayStatus::ADVANCED_AMOUNT->value; 
        }
    }
    
}
