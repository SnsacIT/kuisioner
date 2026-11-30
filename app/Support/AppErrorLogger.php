<?php

namespace App\Support;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;
use WeakMap;

class AppErrorLogger
{
    /** @var WeakMap<Throwable, true>|null */
    private static ?WeakMap $loggedExceptions = null;

    /**
     * Catat event error ke channel khusus kuisioner_error secara fail-safe tanpa data sensitif.
     */
    public static function log(
        string $event,
        int $status,
        string $message,
        ?Request $request = null,
        array $extra = [],
        ?Throwable $exception = null,
    ): void {
        try {
            if ($exception !== null) {
                self::$loggedExceptions ??= new WeakMap();
                if (isset(self::$loggedExceptions[$exception])) {
                    return;
                }
                self::$loggedExceptions[$exception] = true;
            }

            $req = $request ?? (app()->bound('request') ? request() : null);

            $user = self::safeCurrentUser();

            $nip = $user?->nip;
            if ($nip === null && isset($extra['nip'])) {
                $nip = (string) $extra['nip'];
                unset($extra['nip']);
            }
            if ($nip === null && $req && $req->isMethod('POST') && ($req->routeIs('login.post') || $req->is('login'))) {
                $nip = self::clip($req->input('nip'), 50);
            }

            $kuisionerId = null;
            try {
                $kuisionerId = $req && $req->hasSession() ? $req->session()->get('current_kuisioner_id') : null;
            } catch (Throwable) {
                $kuisionerId = null;
            }

            $context = array_merge([
                'event' => $event,
                'http_status' => $status,
                'nip' => $nip,
                'nama' => $user?->nama,
                'role' => $user?->role,
                'method' => $req?->method(),
                'path' => $req ? '/' . ltrim($req->path(), '/') : null,
                'route_name' => $req?->route()?->getName(),
                'kuisioner_id' => $kuisionerId,
                'cid' => $req?->input('cid'),
                'cabang_nama' => self::clip($req?->input('diag_cabang_nama'), 150),
                'step_label' => self::clip($req?->input('diag_step_label'), 80),
                'step_id' => self::clip($req?->input('diag_step_id'), 100),
                'step_type' => self::clip($req?->input('diag_step_type'), 50),
                'qid' => $req?->input('diag_qid'),
                'pertanyaan_text' => self::clip($req?->input('diag_pertanyaan_text'), 500),
                'ip' => $req?->ip(),
                'user_agent' => $req ? mb_substr((string) $req->userAgent(), 0, 200) : null,
            ], self::sanitizeExtra($extra));

            if ($exception !== null) {
                $context['exception'] = $exception::class;
                $context['file'] = $exception->getFile();
                $context['line'] = $exception->getLine();
            }

            $level = $status >= 500 ? 'error' : 'warning';
            Log::channel('kuisioner_error')->{$level}($message, $context);
        } catch (Throwable) {
            // Jangan biarkan kegagalan pencatatan log memutus alur request utama
        }
    }

    /**
     * Tentukan apakah exception HTTP non-5xx relevan untuk dicatat (hindari noise bot 404).
     */
    public static function shouldLogExceptionResponse(int $status, Request $request, ?Throwable $exception = null): bool
    {
        if (
            $exception instanceof AuthenticationException
            || $exception instanceof ValidationException
        ) {
            return true;
        }

        if ($status >= 500 || $status === 419 || $status === 401 || $status === 403) {
            return true;
        }

        if ($status < 400) {
            return false;
        }

        if (self::safeCurrentUser() !== null || $request->expectsJson()) {
            return true;
        }

        return $request->is('kuisioner', 'kuisioner/*', 'login', 'logout', 'rules', 'rekap', 'rekap/*', 'it', 'it/*');
    }

    /**
     * Hitung HTTP status yang sesuai untuk Throwable saat dipanggil dari reportable().
     */
    public static function resolveStatusFromThrowable(Throwable $exception): int
    {
        if ($exception instanceof AuthenticationException) {
            return 401;
        }
        if ($exception instanceof ValidationException) {
            return 422;
        }
        if ($exception instanceof HttpExceptionInterface) {
            return $exception->getStatusCode();
        }

        return 500;
    }

    /**
     * Ambil user aktif secara fail-safe agar DB/Auth error tidak menggagalkan pencatatan log.
     */
    private static function safeCurrentUser(): mixed
    {
        try {
            if (Auth::hasUser()) {
                return Auth::user();
            }
            if (app()->bound('auth')) {
                return Auth::user();
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }

    /**
     * Pastikan field sensitif (password, token, isi jawaban) tidak pernah ikut tercatat ke log.
     */
    private static function sanitizeExtra(array $extra): array
    {
        $blockedKeys = ['password', '_token', 'token', 'remember_token', 'jawaban', 'deskripsi', 'saran_perbaikan', 'signature'];
        foreach ($blockedKeys as $key) {
            unset($extra[$key]);
        }

        return $extra;
    }

    private static function clip(mixed $value, int $maxLen): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return mb_substr(trim((string) $value), 0, $maxLen);
    }
}
