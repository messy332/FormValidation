<?php

class AccountEmail {
    public static function sendHtml(string $to, string $name, string $subject, string $html, string $altBody): bool {
        require_once __DIR__ . '/PHPMailer/PHPMailer.php';
        require_once __DIR__ . '/PHPMailer/SMTP.php';
        require_once __DIR__ . '/PHPMailer/Exception.php';

        $configPath = __DIR__ . '/../config/account_mail.php';
        if (!is_file($configPath)) {
            error_log('Account notification email failed: local PHPMailer configuration is missing.');
            return false;
        }
        $config = require $configPath;
        $smtpUsername = trim((string)($config['username'] ?? ''));
        $smtpPassword = str_replace(' ', '', (string)($config['password'] ?? ''));
        if ($smtpUsername === '' || $smtpPassword === '') {
            error_log('Account notification email failed: local PHPMailer credentials are incomplete.');
            return false;
        }

        $gymName = 'Prem Fitness Gym';
        $port = (int)($config['port'] ?? 587);
        if ($port < 1 || $port > 65535) {
            error_log('Account notification email failed: local PHPMailer port configuration is invalid.');
            return false;
        }
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = trim((string)($config['host'] ?? 'smtp.gmail.com'));
            $mail->SMTPAuth = true;
            $mail->Username = $smtpUsername;
            $mail->Password = $smtpPassword;
            $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = $port;
            $mail->Timeout = 10;
            $mail->setFrom($smtpUsername, $gymName);
            $mail->addAddress($to, $name);
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $html;
            $mail->AltBody = $altBody;
            return $mail->send();
        } catch (Throwable $e) {
            error_log('Account notification email failed for ' . $to . ': ' . ($mail->ErrorInfo ?: $e->getMessage()));
            return false;
        }
    }

    public static function sendEvent(array $recipients, string $name, string $subject, string $message, string $reason = ''): bool {
        $recipients = array_unique(array_filter(array_map(
            static function ($recipient) {
                return trim((string)$recipient);
            },
            $recipients
        )));
        if (!$recipients) {
            error_log('Account notification email skipped: no recipient address.');
            return false;
        }

        $safeName = htmlspecialchars(html_entity_decode($name, ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8');
        $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
        $safeReason = htmlspecialchars($reason, ENT_QUOTES, 'UTF-8');
        $reasonBlock = $safeReason === ''
            ? ''
            : '<p style="margin:12px 0 0;color:#374151;line-height:1.6;"><strong>Reason:</strong> ' . $safeReason . '</p>';
        $html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"></head>'
            . '<body style="margin:0;padding:24px;background:#f3f4f6;font-family:Arial,sans-serif;">'
            . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td align="center">'
            . '<table role="presentation" width="560" cellpadding="0" cellspacing="0" style="max-width:100%;background:#fff;border-radius:12px;">'
            . '<tr><td style="background:#7f1d1d;padding:24px;text-align:center;color:#fff;font-size:20px;font-weight:700;">Prem Fitness Gym</td></tr>'
            . '<tr><td style="padding:28px;color:#374151;"><p>Hello <strong>' . $safeName . '</strong>,</p>'
            . '<p style="line-height:1.6;">' . $safeMessage . '</p>' . $reasonBlock
            . '<p style="margin-top:24px;color:#6b7280;font-size:13px;">If you have questions, please contact the gym administration.</p>'
            . '</td></tr></table></td></tr></table></body></html>';

        $sent = true;
        foreach ($recipients as $recipient) {
            if (!filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                error_log('Account notification email skipped: invalid recipient address.');
                $sent = false;
                continue;
            }
            if (!self::sendHtml($recipient, $name, $subject, $html, strip_tags($message) . ($reason === '' ? '' : ' Reason: ' . $reason))) {
                $sent = false;
            }
        }
        return $sent;
    }
}
?>
