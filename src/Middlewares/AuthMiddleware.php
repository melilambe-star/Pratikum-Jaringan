<?php
namespace Src\Middlewares; use Src\Helpers\Response; use Src\Helpers\jwt;
class AuthMiddleware
{
    public static function user(array $cfg): mixed
    {
        $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if (!preg_match('/Bearer\s+(.+)/', $hdr, $matches)) {
            Response::jsonError(code: 401, message: 'Missing token');
        }
        $pl = jwt::verify(jwt: $matches[1], secret: $cfg['app']['jwt_secret']);
        if (!$pl) {
            Response::jsonError(code: 401, message: 'Invalid token');
        }
        return $pl;
    }
    public static function admin(array $cfg): mixed
    {
        $pl = self::user($cfg);
        if ($pl['role'] != 'admin') {
            Response::jsonError(code: 403, message: 'Forbidden');
        }
        return $pl;
    }
}