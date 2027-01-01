<?php

use PHPMailer\PHPMailer\PHPMailer;

/**
 * Email notifications (FR11, S1-BE-11, D-Q4) and the password recovery email
 * (S1-BE-14): the one place that sends mail.
 *
 * Every email holds both languages, English first and Arabic below a
 * separator, with a two-language subject (D-Q26), as HTML with a plain-text
 * copy. While sending is off, and whenever it fails, the plain-text copy is
 * written to storage/logs/mail.log instead (Mail settings). A mail failure
 * never breaks or rolls back the action that sent it (Section 8): the public
 * methods never throw. Callers send after their model has returned, outside
 * any transaction (Section 16).
 *
 * app/bootstrap.php calls configure() once per request.
 */
final class Mailer
{
    /** English first (D-Q26). */
    private const LANGUAGES = ['en', 'ar'];

    /**
     * STARTTLS or SMTPS only: the password is never sent in the clear. The
     * values of PHPMailer::ENCRYPTION_STARTTLS and ENCRYPTION_SMTPS, written
     * out: PHPMailer is loaded only when mail is really sent, and configure()
     * runs on every request.
     */
    private const ENCRYPTIONS = ['tls', 'ssl'];

    /** Seconds an unreachable server may hold up the page. */
    private const TIMEOUT = 10;

    /** Replaces the SMTP password wherever an error text might contain it. */
    private const REDACTED = '[redacted]';

    /**
     * The SMTP settings while sending is on; null means log only.
     *
     * @var array{host: string, port: int, encryption: string, username: string, password: string, from_email: string, from_name: string}|null
     */
    private static ?array $smtp = null;

    /** The server didn't answer or refused the login, in this request. */
    private static bool $isUnreachable = false;

    /** Static only: there is never a Mailer object. */
    private function __construct()
    {
    }

    /**
     * Takes the "mail" settings of config/config.php. A missing section, a
     * missing "enabled" or enabled => false mean log only, so an install
     * without mail settings keeps working. With enabled => true every SMTP
     * setting is required. Errors name the setting, never its value.
     *
     * @param array<string, mixed> $settings
     * @throws RuntimeException for invalid settings while sending is on
     */
    public static function configure(array $settings): void
    {
        self::$smtp = null;
        self::$isUnreachable = false;
        $enabled = $settings['enabled'] ?? false;

        if ($enabled === false) {
            return;
        }

        if ($enabled !== true) {
            throw new RuntimeException('config/config.php: "mail.enabled" must be true or false.');
        }

        $filled = static fn (string $name): bool => is_string($settings[$name] ?? null) && trim($settings[$name]) !== '';

        $checks = [
            'host'       => [$filled('host') && preg_match('/\s/', $settings['host']) !== 1, 'a host name'],
            'port'       => [is_int($settings['port'] ?? null) && $settings['port'] >= 1 && $settings['port'] <= 65535, 'a number from 1 to 65535'],
            'encryption' => [in_array($settings['encryption'] ?? null, self::ENCRYPTIONS, true), '"tls" or "ssl"'],
            'username'   => [$filled('username'), 'the SMTP user name'],
            'password'   => [$filled('password'), 'the SMTP password'],
            'from_email' => [$filled('from_email') && filter_var($settings['from_email'], FILTER_VALIDATE_EMAIL) !== false, 'a valid email address'],
            'from_name'  => [$filled('from_name'), 'the sender name'],
        ];

        foreach ($checks as $name => [$valid, $expected]) {
            if (!$valid) {
                // The name and what is expected, never the value.
                throw new RuntimeException(
                    "config/config.php: \"mail.$name\" must be $expected while mail.enabled is true."
                );
            }
        }

        self::$smtp = array_intersect_key($settings, $checks);
    }

    /**
     * The welcome email (D-Q25): after registration (FR1) or when the admin
     * creates the account (Admin welcome, #22). It never contains the
     * password (Section 9.2); an admin-created user is told to ask the admin.
     */
    public static function welcome(string $email, string $fullName, bool $createdByAdmin = false): void
    {
        self::send(static fn (): array => [$email, 'welcome', ['email.welcome.subject', []], [
            'fullName'       => $fullName,
            'createdByAdmin' => $createdByAdmin,
            'link'           => url('/login'),
        ]]);
    }

    /**
     * The link of a password recovery (S1-BE-14). Like every email it goes to
     * the log while sending is off or fails, link included.
     *
     * @param string $email the address stored for the account, never the one
     *                      typed into the form
     * @param string $token as PasswordRecovery::request() returned it
     */
    public static function passwordRecovery(string $email, string $fullName, string $token): void
    {
        self::send(static fn (): array => [$email, 'password-recovery', ['email.password_recovery.subject', []], [
            'fullName' => $fullName,
            'minutes'  => PasswordRecovery::LINK_MINUTES,
            'link'     => url('/new-password', ['token' => $token]),
        ]]);
    }

    /**
     * A new application, to the company (FR8, #14).
     *
     * @param array<string, mixed> $application a row of Application::findById()
     */
    public static function newApplication(array $application): void
    {
        self::send(static fn (): array => [
            $application['company_email'],
            'new-application',
            ['email.new_application.subject', ['title' => $application['title']]],
            [
                'companyName' => $application['company_name'],
                'studentName' => $application['full_name'],
                'title'       => $application['title'],
                'appliedAt'   => formatDate($application['applied_at'], true),
                'link'        => url("/company/applicants/{$application['application_id']}"),
            ],
        ]);
    }

    /**
     * A new application, to the student as a confirmation (FR8, S1-BE-11).
     *
     * @param array<string, mixed> $application a row of Application::findById()
     */
    public static function applicationSubmitted(array $application): void
    {
        self::send(static fn (): array => [
            $application['email'],
            'application-submitted',
            ['email.application_submitted.subject', ['title' => $application['title']]],
            [
                'studentName' => $application['full_name'],
                'title'       => $application['title'],
                'companyName' => $application['company_name'],
                'appliedAt'   => formatDate($application['applied_at'], true),
                'link'        => url("/student/applications/{$application['application_id']}"),
            ],
        ]);
    }

    /**
     * A status change, to the student (FR9, D-Q6, #19). Only for a real
     * change: Application::changeStatus() returned the old status.
     *
     * @param array<string, mixed> $application a row of Application::findById()
     * @param string               $newStatus   one of Application::STATUSES
     */
    public static function statusChanged(array $application, string $newStatus): void
    {
        self::send(static fn (): array => [
            $application['email'],
            'status-changed',
            ['email.status_changed.subject', []],
            [
                'studentName' => $application['full_name'],
                'title'       => $application['title'],
                'companyName' => $application['company_name'],
                'newStatus'   => $newStatus,
                'link'        => url("/student/applications/{$application['application_id']}"),
            ],
        ]);
    }

    /**
     * Builds the email and sends it, or logs it. Never throws: the message is
     * built inside the guard too, so an incomplete row from a caller is
     * logged to app.log instead of failing the action that sent it.
     *
     * @param callable(): array{mixed, string, array{string, array<string, scalar>}, array<string, mixed>} $message
     *     returns the recipient, the template, the subject (translation key and
     *     its values) and the template data
     */
    private static function send(callable $message): void
    {
        try {
            [$to, $template, $subject, $data] = $message();

            if (!is_string($to) || $to === '') {
                throw new UnexpectedValueException('The email has no recipient address.');
            }

            [$subjectText, $html, $text] = self::compose($template, $subject, $data);
        } catch (Throwable $error) {
            error_log('Mailer: the email could not be built: ' . self::redact((string) $error));
            return;
        }

        if (self::$smtp === null) {
            self::log('not sent (sending off)', $to, $subjectText, $text);
            return;
        }

        // An application sends two emails; the visitor waits for a server that
        // is down only once.
        if (self::$isUnreachable) {
            self::log('not sent: no connection to the mail server, see the email before', $to, $subjectText, $text);
            return;
        }

        try {
            $mail = self::smtpMailer();
            $mail->addAddress($to);
            $mail->Subject = $subjectText;
            $mail->Body = $html;
            $mail->AltBody = $text;
            self::connect($mail);
            $mail->send();
        } catch (Throwable $error) {
            // PHPMailer's own message, without a stack trace; the password
            // is removed in case a server ever echoed it back.
            self::log('not sent: ' . $error->getMessage(), $to, $subjectText, $text);
        }
    }

    /**
     * The subject, the HTML and the plain text of an email, in both
     * languages, from the same translated content (Email format).
     *
     * @param array{string, array<string, scalar>} $subject
     * @param array<string, mixed>                  $data
     * @return array{string, string, string}
     */
    private static function compose(string $template, array $subject, array $data): array
    {
        [$subjectKey, $subjectValues] = $subject;

        $subjects = [];
        $sections = ['html' => [], 'text' => []];

        foreach (self::LANGUAGES as $language) {
            $subjects[] = Lang::get($subjectKey, $subjectValues, $language);
            $translate = static fn (string $key, array $values = []): string => Lang::get($key, $values, $language);

            foreach (array_keys($sections) as $format) {
                $sections[$format][$language] = View::partial("emails/$template", $data + [
                    'format' => $format,
                    't'      => $translate,
                ]);
            }
        }

        $subjectText = implode(' | ', $subjects);
        $html = View::partial('emails/layout', ['format' => 'html', 'subject' => $subjectText, 'sections' => $sections['html']]);
        $text = View::partial('emails/layout', ['format' => 'text', 'subject' => $subjectText, 'sections' => $sections['text']]);

        return [$subjectText, $html, $text];
    }

    /** A PHPMailer object with the SMTP settings; throws on its errors. */
    private static function smtpMailer(): PHPMailer
    {
        // Loaded only when mail is really sent; the autoloader knows app/ only.
        $folder = dirname(__DIR__, 2) . '/lib/PHPMailer';
        require_once "$folder/Exception.php";
        require_once "$folder/PHPMailer.php";
        require_once "$folder/SMTP.php";

        $smtp = self::$smtp;
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host = $smtp['host'];
        $mail->Port = $smtp['port'];
        $mail->SMTPSecure = $smtp['encryption'];
        $mail->SMTPAuth = true;
        $mail->Username = $smtp['username'];
        $mail->Password = $smtp['password'];
        $mail->Timeout = self::TIMEOUT;
        $mail->getSMTPInstance()->Timelimit = self::TIMEOUT;
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->Encoding = PHPMailer::ENCODING_BASE64;
        $mail->isHTML(true);
        // No X-Mailer header: it would name the library and its version.
        $mail->XMailer = null;
        $mail->setFrom($smtp['from_email'], $smtp['from_name']);

        return $mail;
    }

    /**
     * Connects and logs in before send(), which would do the same: so a server
     * that is down is told apart from one refused email.
     */
    private static function connect(PHPMailer $mail): void
    {
        try {
            $mail->smtpConnect();
        } catch (Throwable $error) {
            self::$isUnreachable = true;
            throw $error;
        }
    }

    /**
     * Writes the plain-text copy to storage/logs/mail.log, which is never
     * reachable by URL (Section 7). If even that fails, app.log says so.
     */
    private static function log(string $result, string $to, string $subject, string $text): void
    {
        $entry = '===== ' . date('Y-m-d H:i:s') . " | $result\n"
            . "To: $to\n"
            . "Subject: $subject\n\n"
            . "$text\n\n";

        $file = dirname(__DIR__, 2) . '/storage/logs/mail.log';

        if (file_put_contents($file, self::redact($entry), FILE_APPEND | LOCK_EX) === false) {
            error_log("Mailer: storage/logs/mail.log could not be written; email to $to not logged.");
        }
    }

    /** The text without the SMTP password (Section 9.9, Mail settings). */
    private static function redact(string $text): string
    {
        $password = self::$smtp['password'] ?? '';

        return $password === '' ? $text : str_replace($password, self::REDACTED, $text);
    }
}
