<?php 
namespace Service\Reservation;

use Service\Client\ClientService;
use Infrastructure\Repository\ReservationRepository;
use Domain\Entity\Reservation;
use Exception;
use App\Jwt\ReservationJwtService;
use App\Pusher\ReservationPusherHelper;
use Domain\Enum\ReservationPayStatus;
use Dotenv\Dotenv;

class ReservationService
{
    private ReservationRepository $reservationRepository;
    private ClientService $clientService;
    private ReservationPusherHelper $reservationPusherHelper;

    public function __construct(ReservationRepository $reservationRepository, ClientService $clientService , ReservationPusherHelper $reservationPusherHelper )
    {
        $this->reservationRepository = $reservationRepository;
        $this->clientService = $clientService;
        $this->reservationPusherHelper = $reservationPusherHelper;
        $dotenv = Dotenv::createImmutable(__DIR__ . '/../../'); 
        $dotenv->load();
    }

    /**
     * Registra o actualiza al cliente y luego registra una nueva reserva.
     * Devuelve un JWT en lugar del ID de la reserva.
     */
    public function registerReservation(ReservationDTO $reservationDTO): array
    {
        try {
            $clientId = $this->handleClient($reservationDTO);
            $reservation = $this->createReservationEntity($clientId, $reservationDTO);
            $this->checkRoomAvailability($reservation);
            $reservationId = $this->saveReservation($reservation);
            $jwtToken = $this->generateReservationJwt($reservationDTO, $reservationId);
            $this->notification_from_pusher($reservationId);
            return [
                'status' => true,
                'msg'    => 'Reserva registrada exitosamente.',
                'data'   => $jwtToken
            ];
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg'    => 'Error al registrar la reserva: ' . $e->getMessage(),
                'data'   => null
            ];
        }
    }
    

    /**
     * Método encargado de enviar la notificación de reserva.
     */
  
    private function notification_from_pusher(int $reservationId): void
    {
        try {
            $this->reservationPusherHelper->sendReservationNotification($reservationId);
        } catch (Exception $e) {
            $ex=$e;
            error_log('Error enviando notificación Pusher: ' . $e->getMessage());
        }
    }
    

    /**
     * Busca o crea un cliente usando el DNI y retorna su ID.
     */
    private function handleClient(ReservationDTO $dto): int
    {
        $clientResult = $this->clientService->findOrCreateClientByDni(
            $dto->client_dni,
            $dto->client_name,
            $dto->client_last_name,
            $dto->client_email,
            $dto->client_phone
        );

        if (!$clientResult['status']) {
            throw new Exception('Error al gestionar el cliente: ' . $clientResult['msg']);
        }

        return $clientResult['data'];
    }

    /**
     * Crea y retorna una entidad Reservation a partir del DTO.
     */
    private function createReservationEntity(int $clientId, ReservationDTO $dto): Reservation
    {
        $reservation = new Reservation();
        $reservation->set_client_id($clientId);
        $reservation->set_start_date($dto->reservation_start_date);
        $reservation->set_end_date($dto->reservation_end_date);
        $reservation->set_room_id($dto->room_id);
        $reservation->set_adult_quantity($dto->adult_quantity);
        $reservation->set_children_quantity($dto->children_quantity);
        $reservation->set_allwas_amount($dto->allwas_amount-$dto->advanced_amount);
        $reservation->set_advance_amount($dto->advanced_amount);
        $reservation->set_payment_method_id($dto->payment_method_id);
        $reservation->set_type($dto->reservation_type);
        $reservation->set_status($dto->reservation_status);
        $reservation->set_pay_status($dto->pay_status);
        $reservation->set_id_services(json_encode($dto->services));
        $reservation->set_origin($dto->origin);

        return $reservation;
    }

    /**
     * Verifica que la habitación esté disponible en las fechas indicadas.
     */
    private function checkRoomAvailability(Reservation $reservation): void
    {
        $numReservations = $this->reservationRepository->isOverlappingReservations(
            $reservation->get_room_id(),
            $reservation->get_start_date(),
            $reservation->get_end_date()
        );

        if ($numReservations > 0) {
            throw new Exception('La habitación está ocupada en las fechas seleccionadas.');
        }
    }

    /**
     * Guarda la reserva en la base de datos y retorna su ID.
     */
    private function saveReservation(Reservation $reservation): int
    {
        $result = $this->reservationRepository->save($reservation);
        if (!$result['status']) {
            throw new Exception("Error al guardar reserva");
        }
        return $result['data'];
    }

    /**
     * Genera y retorna un token JWT usando los datos de la reserva.
     */
    private function generateReservationJwt(ReservationDTO $dto, int $reservationId): string
    {
        $payAmount = $dto->pay_status == ReservationPayStatus::ADVANCED_AMOUNT->value
            ? $dto->advanced_amount
            : $dto->allwas_amount;
        
        $reservationData = [
            'id' => $reservationId,
            'reservation_code' => 'SUGAMA-RC' . $reservationId . 'RU' . $dto->room_id,
            'room' => $dto->room_id,
            'start_date' => $dto->reservation_start_date,
            'end_date' => $dto->reservation_end_date,
            'total_amount' => $dto->allwas_amount,
            'adults_quantity' => $dto->adult_quantity,
            'children_quantity' => $dto->children_quantity,
            'pay_amount' => $payAmount,
        ];
        
        $jwtService = new ReservationJwtService();
        return $jwtService->generateToken($reservationData);
    }
    
   
}
