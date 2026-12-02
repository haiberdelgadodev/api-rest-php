<?php



class JwtConfig
{
    private static $key;
    private static $issuer = "http://localhost";
    private static $audience = "http://localhost";
    private static $issueAt = null;
    private static $expirationTime = null;

    public static function getKey(){
        if (self::$key === null) {
            $key = $_ENV['JWT_SECRET'] ?? getenv('JWT_SECRET');

            if (!$key || strlen($key) < 32) {
                throw new RuntimeException(
                    "JWT_SECRET no está configurada o es demasiado corta."
                );
            }

            self::$key = $key;
        }

        return self::$key;
    }
    public static function getIssuer(){
        return self::$issuer;
    }
    public static function getAudience(){
        return self::$audience;
    }
    public static function getIssueAt(){
        self::$issueAt = time();
        return self::$issueAt;
    }
    public static function getExpirationTime(){
        self::$expirationTime = self::$issueAt + 3600;
        return self::$expirationTime;
    }
}