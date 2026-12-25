<?php
declare(strict_types=1);

/**
 * Configuración SMTP para PHPMailer (PHP 8+)
 * Completa los datos de tu correo corporativo de cPanel / hosting.
 */
return [
    'smtp_host'       => 'mail.axsoft.net.pe',       // Servidor SMTP de tu hosting (o smtp.gmail.com)
    'smtp_port'       => 465,                        // 465 ('ssl'), 587 ('tls') o 25 ('none')
    'smtp_encryption' => 'ssl',                      // 'ssl', 'tls' o 'none'
    'smtp_auth'       => true,                       // true para SMTP autenticado, false para relay sin clave (puerto 25)
    'smtp_username'   => 'contacto@axsoft.net.pe',   // Tu cuenta de correo corporativo
    'smtp_password'   => 'TU_CONTRASENA_AQUI',       // Contraseña del correo (o App Password si usas Gmail)

    'from_email'      => 'contacto@axsoft.net.pe',
    'from_name'       => 'AxSoft SYSTEM Web',
    'to_email'        => 'contacto@axsoft.net.pe',   // Correo donde recibirás las consultas
    'to_name'         => 'AxSoft SYSTEM',
];
