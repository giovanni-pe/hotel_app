<?php
require_once __DIR__.'../../../vendor/autoload.php';
use \Firebase\JWT\JWT;
use \Firebase\JWT\ExpiredException;
use Firebase\JWT\SignatureInvalidException;
use Firebase\JWT\BeforeValidException;
use Firebase\JWT\Key;

class JwtManager {
    private $key;
    private $algorithm;
    private $expirationTime;

    public function __construct($key = 'tailandia!', $algorithm = 'HS256', $expirationTime = 3600) {
        if (!is_string($key)) {
            throw new InvalidArgumentException('La clave debe ser una cadena.');
        }
        $this->key = $key;
        $this->algorithm = $algorithm;
        $this->expirationTime = $expirationTime;
    }

    // Método para generar un token
    public function generateToken($userId) {
        $time = time();
        $payload = [
            'iat' => $time,
            'exp' => $time + 3600,
            'data' => ['id' => $userId]
        ];
        return JWT::encode($payload, $this->key, 'HS256');
    }
    
    // Validar token
    public function validateToken($token) {
        try {
            $decoded = JWT::decode($token, new Key($this->key, 'HS256'));
            return (array) $decoded;
        } catch (ExpiredException $e) {
            return ['error' => 'Token expirado.'];
        } catch (SignatureInvalidException $e) {
            return ['error' => 'Token inválida.'];
        } catch (BeforeValidException $e) {
            return ['error' => 'Token no válido aún.'];
        } catch (Exception $e) {
            return ['error' => 'Token inválido: ' . $e->getMessage()];
        }
    }
 

    // Método para decodificar un token (sin validar)
    public function decodeToken($token) {
        try {
            return (array) JWT::decode($token, $this->key);
        } catch (Exception $e) {
            return null; // Retorna null si el token es inválido
        }
    }
}
?>
