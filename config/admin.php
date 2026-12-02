<?php

return [
    /*
     * Kata sandi untuk area /admin (HTTP Basic Auth).
     *
     * - Diisi    : area admin meminta nama pengguna dan kata sandi ini.
     * - Kosong   : area admin terbuka bebas saat APP_ENV=local atau testing (praktis untuk
     *              pengembangan dan demo), tetapi DITOLAK (403) di lingkungan lain.
     */
    'username' => env('ADMIN_USERNAME', 'admin'),
    'password' => env('ADMIN_PASSWORD'),
];
