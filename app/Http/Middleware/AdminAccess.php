<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Melindungi area /admin.
 *
 * Tugas AFL-2 tidak mewajibkan login, tetapi halaman yang bisa menambah dan menghapus data
 * tidak boleh terbuka bebas di internet. Aturannya (lihat config/admin.php):
 * - ADMIN_PASSWORD diisi  -> browser meminta nama pengguna dan kata sandi (HTTP Basic).
 * - ADMIN_PASSWORD kosong -> terbuka hanya di APP_ENV=local atau testing, selain itu 403.
 */
class AdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $password = (string) config('admin.password');

        if ($password === '') {
            abort_unless(
                app()->environment(['local', 'testing']),
                403,
                'Area admin belum dikonfigurasi. Isi ADMIN_PASSWORD di file .env.'
            );

            return $next($request);
        }

        $validUser = hash_equals((string) config('admin.username'), (string) $request->getUser());
        $validPassword = hash_equals($password, (string) $request->getPassword());

        if (! ($validUser && $validPassword)) {
            return response('Login admin diperlukan.', 401, [
                'WWW-Authenticate' => 'Basic realm="Admin", charset="UTF-8"',
            ]);
        }

        return $next($request);
    }
}
