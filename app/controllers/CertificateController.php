<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/CertificateModel.php';
class CertificateController extends Controller {
    private CertificateModel $certs;
    public function __construct() { $this->certs = new CertificateModel(); }
    public function verify(string $code): void {
        $cert = $this->certs->findByCode($code);
        $this->view('certificate/verify', [
            'cert'  => $cert,
            'code'  => $code,
            'certs' => $this->certs,
        ], 'minimal');
    }
}
