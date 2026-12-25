<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=UTF-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Método no permitido.']);
    exit;
}

require_once __DIR__ . '/libs/phpmailer/Exception.php';
require_once __DIR__ . '/libs/phpmailer/PHPMailer.php';
require_once __DIR__ . '/libs/phpmailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Leer JSON o POST tradicional
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput ?: '', true);
if (!is_array($data)) {
    $data = $_POST;
}

// Honeypot anti-spam (si un bot llena este campo oculto, respondemos ok sin enviar)
if (!empty($data['website'] ?? '')) {
    echo json_encode(['ok' => true, 'message' => '¡Gracias! Tu mensaje fue enviado correctamente.']);
    exit;
}

$nombre   = trim((string) ($data['nombre'] ?? ''));
$empresa  = trim((string) ($data['empresa'] ?? '')) ?: 'Particular';
$telefono = trim((string) ($data['telefono'] ?? ''));
$correo   = trim((string) ($data['correo'] ?? ''));
$servicio = trim((string) ($data['servicio'] ?? '')) ?: 'Consulta General';
$detalles = trim((string) ($data['detalles'] ?? '')) ?: 'Sin detalles adicionales.';

if ($nombre === '' || $telefono === '' || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode([
        'ok' => false,
        'message' => 'Por favor completa tu nombre, teléfono y un correo electrónico válido.',
    ]);
    exit;
}

$configPath = __DIR__ . '/config/mail.php';
if (!file_exists($configPath)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'message' => 'Falta el archivo de configuración SMTP.']);
    exit;
}
$cfg = require $configPath;

$smtpAuth = (bool) ($cfg['smtp_auth'] ?? true);
if ($smtpAuth && (($cfg['smtp_password'] ?? '') === '' || ($cfg['smtp_password'] ?? '') === 'TU_CONTRASENA_AQUI')) {
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'Falta configurar la contraseña SMTP en config/mail.php.',
    ]);
    exit;
}

$esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

$htmlBody = '
<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; background: #06110f; color: #f8fafc; border-radius: 14px; overflow: hidden; border: 1px solid #13312a;">
  <div style="padding: 24px 28px; background: #0b1f1b; border-bottom: 1px solid #13312a;">
    <span style="color: #00e599; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 1.5px;">Nueva Consulta Web</span>
    <h2 style="margin: 6px 0 0; font-size: 20px; color: #ffffff;">AxSoft SYSTEM &mdash; ' . $esc($servicio) . '</h2>
  </div>
  <div style="padding: 24px 28px; font-size: 14px; line-height: 1.6;">
    <table style="width: 100%; border-collapse: collapse;">
      <tr><td style="padding: 8px 0; color: #94a3b8; width: 130px;"><strong>Nombre:</strong></td><td style="padding: 8px 0; color: #ffffff;">' . $esc($nombre) . '</td></tr>
      <tr><td style="padding: 8px 0; color: #94a3b8;"><strong>Empresa:</strong></td><td style="padding: 8px 0; color: #ffffff;">' . $esc($empresa) . '</td></tr>
      <tr><td style="padding: 8px 0; color: #94a3b8;"><strong>Teléfono:</strong></td><td style="padding: 8px 0; color: #00e599;">' . $esc($telefono) . '</td></tr>
      <tr><td style="padding: 8px 0; color: #94a3b8;"><strong>Correo:</strong></td><td style="padding: 8px 0; color: #ffffff;">' . $esc($correo) . '</td></tr>
      <tr><td style="padding: 8px 0; color: #94a3b8;"><strong>Servicio:</strong></td><td style="padding: 8px 0; color: #ffffff;">' . $esc($servicio) . '</td></tr>
    </table>
    <div style="margin-top: 18px; padding: 14px 16px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 10px;">
      <div style="font-size: 12px; color: #94a3b8; margin-bottom: 6px;"><strong>Detalles del requerimiento:</strong></div>
      <div style="color: #e2e8f0; white-space: pre-line;">' . nl2br($esc($detalles)) . '</div>
    </div>
  </div>
</div>';

$plainBody = "Nueva Consulta Web - AxSoft SYSTEM\n"
    . "Servicio: {$servicio}\n"
    . "Nombre: {$nombre}\n"
    . "Empresa: {$empresa}\n"
    . "Teléfono: {$telefono}\n"
    . "Correo: {$correo}\n\n"
    . "Detalles:\n{$detalles}\n";

try {
    $mail = new PHPMailer(true);
    $mail->CharSet  = PHPMailer::CHARSET_UTF8;
    $mail->Encoding = 'base64';
    $mail->isSMTP();
    $mail->Host     = (string) $cfg['smtp_host'];
    $mail->SMTPAuth = $smtpAuth;
    if ($smtpAuth) {
        $mail->Username = (string) $cfg['smtp_username'];
        $mail->Password = (string) $cfg['smtp_password'];
    }
    $mail->Port     = (int) $cfg['smtp_port'];

    $enc = strtolower((string) ($cfg['smtp_encryption'] ?? 'ssl'));
    if ($enc === 'none' || $enc === 'false' || $enc === '') {
        $mail->SMTPAutoTLS = false;
        $mail->SMTPSecure  = false;
    } elseif ($enc === 'tls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    }

    $mail->setFrom((string) $cfg['from_email'], (string) $cfg['from_name']);
    $mail->addAddress((string) $cfg['to_email'], (string) $cfg['to_name']);
    $mail->addReplyTo($correo, $nombre);

    $mail->isHTML(true);
    $mail->Subject = "Nueva consulta ({$servicio}) - {$nombre}";
    $mail->Body    = $htmlBody;
    $mail->AltBody = $plainBody;

    $mail->send();

    echo json_encode([
        'ok' => true,
        'message' => "¡Gracias {$nombre}! Recibimos tu solicitud y te responderemos muy pronto.",
    ]);
} catch (Exception $e) {
    error_log('PHPMailer error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'message' => 'No se pudo enviar el correo en este momento. Inténtalo nuevamente o escríbenos por WhatsApp.',
    ]);
}
