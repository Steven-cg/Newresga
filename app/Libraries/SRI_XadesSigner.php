<?php

namespace App\Libraries;
use RobRichards\XMLSecLibs\XMLSecurityDSig;
use RobRichards\XMLSecLibs\XMLSecurityKey;
class SRI_XadesSigner
{
    private $privateKey;
    private $publicCert;

    public function __construct($p12Path, $password)
    {
        $p12 = file_get_contents($p12Path);
        if (!openssl_pkcs12_read($p12, $certs, $password)) {
            throw new \Exception("No se pudo leer el certificado o la clave es incorrecta.");
        }
        $this->privateKey = $certs['pkey'];
        $this->publicCert = $certs['cert'];
    }

    public function loadXML($xmlPath)
    {
        $xml = new \DOMDocument();
        $xml->preserveWhiteSpace = false;
        $xml->formatOutput = true;
        if (!$xml->load($xmlPath)) {
            throw new \Exception("No se pudo cargar el XML.");
        }
        return $xml;
    }
    public function signXML($xml)
    {
        $objDSig = new XMLSecurityDSig();
        $objDSig->setCanonicalMethod(XMLSecurityDSig::EXC_C14N);

         $objDSig->addReference(
            $xml,
            XMLSecurityDSig::SHA1,
            ['http://www.w3.org/2000/09/xmldsig#enveloped-signature'],
            ['uri' => '#comprobante']
        );

        $objKey = new XMLSecurityKey(XMLSecurityKey::RSA_SHA1, ['type' => 'private']);
        $objKey->loadKey($this->privateKey, false);

        $objDSig->sign($objKey);
        $objDSig->add509Cert($this->publicCert, true, false, ['subjectName' => true]);


        $objDSig->appendSignature($xml->documentElement);

        return $xml;


    }
}