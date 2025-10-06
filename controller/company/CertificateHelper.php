<?php
class CertificateHelper {
    const BASE_DIR = '../../storage/certificates/';
    
    public static function getCertificateDirectory($companyId) {
        return self::BASE_DIR . 'company_' . $companyId . '/';
    }
    
    public static function getPemContent($companyId, $password) {
        $dir = self::getCertificateDirectory($companyId);
        $pfxPath = $dir . 'current.pfx';
        $pemPath = $dir . 'current.pem';
        
        if (!file_exists($pfxPath)) {
            throw new Exception("Certificado PFX no encontrado para la empresa");
        }
        
        // Si el PEM no existe o el PFX es más reciente, generarlo
        if (!file_exists($pemPath) || filemtime($pfxPath) > filemtime($pemPath)) {
            self::generatePem($companyId, $password);
        }
        
        return file_get_contents($pemPath);
    }
    
    public static function generatePem($companyId, $password) {
        require 'vendor/autoload.php';
        
        $dir = self::getCertificateDirectory($companyId);
        $pfxPath = $dir . 'current.pfx';
        $pemPath = $dir . 'current.pem';
        
        if (!file_exists($pfxPath)) {
            throw new Exception("Certificado PFX no encontrado");
        }
        
        $pfxContent = file_get_contents($pfxPath);
        $x509 = new Greenter\XMLSecLibs\Certificate\X509Certificate($pfxContent, $password);
        $pemContent = $x509->export(Greenter\XMLSecLibs\Certificate\X509ContentType::PEM);
        
        if (!file_put_contents($pemPath, $pemContent)) {
            throw new Exception("No se pudo guardar el certificado PEM");
        }
        
        return $pemPath;
    }
    
    public static function getPfxPath($companyId) {
        $dir = self::getCertificateDirectory($companyId);
        return $dir . 'current.pfx';
    }
}