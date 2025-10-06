<?php

namespace Service\Client;

use Domain\Entity\Client;
use Exception;
use Infrastructure\Repository\ClientRepository;

class ClientService
{
    private ClientRepository $clientRepository;

    public function __construct(ClientRepository $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    /**
     * Obtiene un cliente por ID o lanza una excepción si no existe.
     */
    public function getClientById(int $id): Client
    {
        $client = $this->clientRepository->findById($id);

        if (!$client) {
            throw new \Exception("Cliente no encontrado.");
        }
        return $client;
    }
    public function getClientByDni(string $dni): Client
    {
        $client = $this->clientRepository->findClientByDni($dni);

        if (!$client) {
            throw new \Exception("Cliente no encontrado con el DNI: $dni");
        }

        return $client;
    }
    public function saveClient(Client $client): array
    {
        try {
            // Aquí llamamos al repositorio para guardar el cliente
            $result = $this->clientRepository->save($client);
             
            if (!$result['status']) {
                throw new \Exception("Error al guardar cliente");
            }

            return [
                'status' => true,
                'msg' => 'Cliente guardado exitosamente.',
                'data' => $result['data']
            ];
        } catch (\Exception $e) {
            return [
                'status' => false,
                'msg' => 'Error al guardar el cliente: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }
    public function findOrCreateClientByDni(string $dni, string $name, string $lastName, string $email, string $phone): array
    {
        try {
            // Buscar el cliente por DNI
            $client = $this->clientRepository->findClientByDni($dni);

            if ($client) {
                return ['status' => true, 'data' => $client->get_id()];
            }

            $client = new Client();
            $client->set_dni($dni);
            $client->set_name($name);
            $client->set_last_name($lastName);
            $client->set_email($email);
            $client->set_phone($phone);
            $client->set_origin('WEB');
            $client->set_status(1);
            $client->set_code('');
             $result= $this->clientRepository->save($client);
            if (!$result['status']) {
                throw new \Exception("Error al guardar cliente");
            }

            return ['status' => true, 'data' =>$result['data']];
        } catch (Exception $e) {
            return [
                'status' => false,
                'msg' => 'Error al gestionar el cliente: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }

}
