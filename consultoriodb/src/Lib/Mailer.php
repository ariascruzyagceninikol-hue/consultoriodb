<?php
namespace Src\Lib;

class Mailer {
    // Envío simple usando mail(). Retorna true si parece enviado.
    public static function send(string $to, string $subject, string $body): bool {
        // Headers básicos
        $headers = "From: no-reply@consultorio.local\r\n";
        $headers .= "Reply-To: no-reply@consultorio.local\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Intentar mail()
        if (function_exists('mail')) {
            try {
                return (bool) @mail($to, $subject, $body, $headers);
            } catch (\Throwable $e) {
                return false;
            }
        }
        return false;
    }

    // Método placeholder para integración PHPMailer/SMTP en producción
    public static function sendSmtp(string $to, string $subject, string $body, array $smtpConfig = []): bool {
        // Aquí se puede integrar PHPMailer o similar.
        // Ejemplo: require 'vendor/autoload.php'; $mail = new PHPMailer\PHPMailer\PHPMailer(); ...
        return self::send($to, $subject, $body);
    }
}
