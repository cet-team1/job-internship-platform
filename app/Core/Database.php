<?php
/**
 * The one shared PDO connection (D-Q3, S1-DB-5, S1-SEC-2).
 *
 * Singleton: the connection is opened on the first call to getConnection()
 * and the same PDO object is returned for the rest of the request.
 * app/bootstrap.php calls configure() with the settings from
 * config/config.php before anything asks for the connection.
 */
final class Database
{
    private const CHARSET = 'utf8mb4';

    private const REQUIRED_KEYS = ['host', 'port', 'name', 'user', 'password'];

    private static ?PDO $connection = null;

    private static ?array $settings = null;

    private static ?string $timezone = null;

    /** Static only: there is never a Database object. */
    private function __construct()
    {
    }

    /**
     * Stores the connection settings. Called once, by app/bootstrap.php.
     *
     * @param array  $settings host, port, name, user, password
     * @param string $timezone named timezone, e.g. Africa/Tripoli (Section 5)
     */
    public static function configure(array $settings, string $timezone): void
    {
        foreach (self::REQUIRED_KEYS as $key) {
            if (!array_key_exists($key, $settings)) {
                throw new RuntimeException("config/config.php: db.$key is missing.");
            }
        }

        self::$settings = $settings;
        self::$timezone = $timezone;
    }

    /**
     * Returns the shared connection, opening it on the first call.
     */
    public static function getConnection(): PDO
    {
        if (self::$connection === null) {
            if (self::$settings === null) {
                throw new LogicException('Database is not configured. Require app/bootstrap.php first.');
            }

            self::$connection = self::connect(self::$settings, self::$timezone);
        }

        return self::$connection;
    }

    private static function connect(array $settings, string $timezone): PDO
    {
        // charset in the DSN sets the client, connection and result
        // character sets to utf8mb4 for the whole session.
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $settings['host'],
            (int) $settings['port'],
            $settings['name'],
            self::CHARSET
        );

        $pdo = new PDO($dsn, $settings['user'], $settings['password'], [
            // Errors become PDOExceptions instead of silent false returns.
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Real server-side prepared statements (S1-SEC-2).
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        // Section 5: the named zone, so CURDATE() and NOW() match PHP's date().
        // It needs the server's time zone tables; without them the server
        // rejects the name and this throws instead of guessing an offset.
        $statement = $pdo->prepare('SET time_zone = ?');
        $statement->execute([$timezone]);

        return $pdo;
    }
}
