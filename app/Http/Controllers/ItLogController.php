<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItLogController extends Controller
{
    private const MAX_READ_BYTES = 262144; // 256 KB tail per file agar aman dari OOM

    private const LOGIN_EVENTS = [
        'login_invalid_credentials',
        'login_access_denied',
    ];

    public function index(Request $request)
    {
        $availableFiles = $this->getAvailableLogFiles();
        $selectedFile = (string) $request->query('file', $availableFiles[0] ?? '');

        if ($selectedFile === '' || !in_array($selectedFile, $availableFiles, true)) {
            $selectedFile = $availableFiles[0] ?? '';
        }

        $scopeFilter = (string) $request->query('scope', 'all');
        if (!in_array($scopeFilter, ['all', 'kuisioner', 'login'], true)) {
            $scopeFilter = 'all';
        }

        $statusFilter = (string) $request->query('status', '');
        $keyword = trim((string) $request->query('q', ''));
        $lookupNip = trim((string) $request->query('lookup_nip', ''));
        $limit = (int) $request->query('limit', 100);
        if (!in_array($limit, [100, 250, 500], true)) {
            $limit = 100;
        }

        $allEntries = [];
        $fileSizeKb = 0;

        if ($selectedFile !== '') {
            $fullPath = storage_path('logs' . DIRECTORY_SEPARATOR . $selectedFile);
            if (is_file($fullPath) && is_readable($fullPath)) {
                $fileSizeKb = (int) ceil(filesize($fullPath) / 1024);
                $rawContent = $this->tailFile($fullPath, self::MAX_READ_BYTES);
                $allEntries = $this->parseEntries($rawContent, $selectedFile);
            }
        }

        $summary = [
            'total' => count($allEntries),
            'c0' => count(array_filter($allEntries, fn ($e) => $e['status'] === 0)),
            'c419' => count(array_filter($allEntries, fn ($e) => $e['status'] === 419)),
            'c401' => count(array_filter($allEntries, fn ($e) => $e['status'] === 401)),
            'c403' => count(array_filter($allEntries, fn ($e) => $e['status'] === 403)),
            'c404' => count(array_filter($allEntries, fn ($e) => $e['status'] === 404)),
            'c5xx' => count(array_filter($allEntries, fn ($e) => ($e['status'] ?? 0) >= 500 || $this->isSevereLevel($e['level']))),
        ];

        $filteredEntries = array_values(array_filter($allEntries, function ($entry) use ($scopeFilter, $statusFilter, $keyword) {
            if ($scopeFilter === 'kuisioner') {
                if (in_array($entry['event'], self::LOGIN_EVENTS, true)) {
                    return false;
                }
            } elseif ($scopeFilter === 'login') {
                if (!in_array($entry['event'], self::LOGIN_EVENTS, true)) {
                    return false;
                }
            }

            if ($statusFilter !== '') {
                if ($statusFilter === '5xx') {
                    if (($entry['status'] ?? 0) < 500 && !$this->isSevereLevel($entry['level'])) {
                        return false;
                    }
                } elseif ((string) ($entry['status'] ?? '') !== $statusFilter) {
                    return false;
                }
            }

            if ($keyword !== '') {
                $haystack = implode(' ', [
                    (string) ($entry['nip'] ?? ''),
                    (string) ($entry['nama'] ?? ''),
                    (string) ($entry['event'] ?? ''),
                    (string) ($entry['path'] ?? ''),
                    (string) ($entry['message'] ?? ''),
                    (string) ($entry['ip'] ?? ''),
                    (string) ($entry['kuisioner_id'] ?? ''),
                    (string) ($entry['cabang_nama'] ?? ''),
                    (string) ($entry['step_label'] ?? ''),
                    (string) ($entry['pertanyaan_text'] ?? ''),
                ]);
                if (stripos($haystack, $keyword) === false) {
                    return false;
                }
            }

            return true;
        }));

        $entries = array_slice($filteredEntries, 0, $limit);
        $lookupResult = $lookupNip !== '' ? $this->lookupNipStatus($lookupNip, $allEntries) : null;

        return view('it.logs', [
            'availableFiles' => $availableFiles,
            'selectedFile' => $selectedFile,
            'fileSizeKb' => $fileSizeKb,
            'scopeFilter' => $scopeFilter,
            'statusFilter' => $statusFilter,
            'keyword' => $keyword,
            'lookupNip' => $lookupNip,
            'lookupResult' => $lookupResult,
            'limit' => $limit,
            'summary' => $summary,
            'filteredTotal' => count($filteredEntries),
            'entries' => $entries,
        ]);
    }

    /**
     * Endpoint read-only pencarian user berdasarkan NIP atau Nama untuk autocomplete/Select2.
     */
    public function searchUsers(Request $request)
    {
        $rawTerm = trim((string) ($request->query('q', $request->query('term', ''))));
        $term = mb_substr($rawTerm, 0, 80);

        if ($term === '') {
            $allowedNips = LoginController::allowedRespondentNips();
            $rows = DB::table('users')
                ->select('nip', 'nama', 'role', 'cabang', 'delete_at')
                ->whereNull('delete_at')
                ->whereIn('nip', $allowedNips)
                ->orderBy('nama')
                ->limit(25)
                ->get();

            if ($rows->count() < 25) {
                $existingNips = $rows->pluck('nip')->all();
                $extra = DB::table('users')
                    ->select('nip', 'nama', 'role', 'cabang', 'delete_at')
                    ->whereNull('delete_at')
                    ->when(!empty($existingNips), fn ($q) => $q->whereNotIn('nip', $existingNips))
                    ->orderBy('nama')
                    ->limit(25 - $rows->count())
                    ->get();
                $rows = $rows->concat($extra);
            }
        } else {
            $escaped = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term);
            $rows = DB::table('users')
                ->select('nip', 'nama', 'role', 'cabang', 'delete_at')
                ->where(function ($q) use ($escaped) {
                    $q->where('nip', 'like', "%{$escaped}%")
                      ->orWhere('nama', 'like', "%{$escaped}%");
                })
                ->orderByRaw('delete_at IS NOT NULL ASC')
                ->orderByRaw('CASE WHEN nip LIKE ? OR nama LIKE ? THEN 0 ELSE 1 END ASC', ["{$escaped}%", "{$escaped}%"])
                ->orderBy('nama')
                ->limit(30)
                ->get();
        }

        $results = $rows->map(function ($u) {
            $nip = (string) $u->nip;
            $nama = trim((string) ($u->nama ?? ''));

            return [
                'id' => $nip,
                'text' => $nama !== '' ? "{$nip} — {$nama}" : $nip,
                'nip' => $nip,
                'nama' => $nama,
                'role_label' => $u->role !== null ? $this->mapRoleLabel((int) $u->role) : '-',
                'cabang' => (string) ($u->cabang ?? ''),
                'in_whitelist' => LoginController::isNipAllowed($nip),
                'is_it_admin' => LoginController::isItAdmin($nip),
                'is_deleted' => $u->delete_at !== null,
            ];
        })->values()->all();

        return response()->json(['results' => $results]);
    }

    /**
     * Cek cepat status user, whitelist login, progres DB (read-only), dan log error untuk 1 NIP.
     */
    private function lookupNipStatus(string $nip, array $allEntries): array
    {
        $user = DB::table('users')
            ->select('id', 'nip', 'username', 'nama', 'role', 'dealer', 'cabang', 'posisi', 'department', 'delete_at', 'last_login_at')
            ->where('nip', $nip)
            ->first();

        $inWhitelist = LoginController::isNipAllowed($nip);
        $isItAdmin = LoginController::isItAdmin($nip);

        $kuisioners = DB::table('kuisioner')
            ->select('id', 'date', 'confirm_statement', DB::raw('saran_perbaikan IS NOT NULL as is_selesai'), 'created_at', 'updated_at')
            ->where('nip', $nip)
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        $kIds = $kuisioners->pluck('id')->all();
        $cabangsByKuisioner = collect();

        if (!empty($kIds)) {
            $cabangsByKuisioner = DB::table('kuisioner_cabang as kc')
                ->leftJoin('dealercabang as dc', 'dc.id', '=', 'kc.dealercabang_id')
                ->leftJoin('kuisioner_jawaban as kj', 'kj.kuisioner_cabang_id', '=', 'kc.id')
                ->whereIn('kc.kuisioner_id', $kIds)
                ->orderBy('kc.id')
                ->select(
                    'kc.id',
                    'kc.kuisioner_id',
                    'kc.dealercabang_id',
                    'dc.dealer',
                    'dc.cabang',
                    'kc.start_date',
                    'kc.end_date',
                    'kc.created_at',
                    'kj.id as jawaban_id',
                    'kj.is_melakukan',
                    'kj.is_mengetahui',
                    'kj.is_mengetahui2',
                    'kj.created_at as jawaban_created_at'
                )
                ->get()
                ->groupBy('kuisioner_id');
        }

        $kuisionerSummaries = [];
        foreach ($kuisioners as $k) {
            $cabangs = $cabangsByKuisioner->get($k->id, collect());
            $totalCabang = $cabangs->count();
            $totalJawaban = $cabangs->whereNotNull('jawaban_id')->count();
            $nullEndCount = $cabangs->whereNull('end_date')->count();

            $timestamps = collect([$k->created_at])
                ->merge($cabangs->pluck('created_at'))
                ->merge($cabangs->pluck('jawaban_created_at'))
                ->filter()
                ->sort();
            $lastActivity = $timestamps->last();
            $idleMinutes = $lastActivity ? (int) Carbon::parse($lastActivity)->diffInMinutes(now()) : null;

            $kuisionerSummaries[] = [
                'id' => $k->id,
                'date' => $k->date,
                'created_at' => $k->created_at,
                'is_selesai' => (bool) $k->is_selesai,
                'total_cabang' => $totalCabang,
                'total_jawaban' => $totalJawaban,
                'null_end_count' => $nullEndCount,
                'has_duplicate_current' => $nullEndCount > 1,
                'last_activity' => $lastActivity,
                'idle_minutes' => $idleMinutes,
                'cabangs' => $cabangs->all(),
            ];
        }

        $nipLogs = array_values(array_filter($allEntries, fn ($e) => strcasecmp((string) ($e['nip'] ?? ''), $nip) === 0));

        return [
            'nip' => $nip,
            'user' => $user,
            'role_label' => $user ? $this->mapRoleLabel((int) $user->role) : '-',
            'in_whitelist' => $inWhitelist,
            'is_it_admin' => $isItAdmin,
            'kuisioners' => $kuisionerSummaries,
            'logs' => array_slice($nipLogs, 0, 20),
        ];
    }

    private function mapRoleLabel(int $role): string
    {
        return match ($role) {
            0 => '0 - Mekanik / Default',
            1 => '1 - ATL',
            2 => '2 - SOH',
            3 => '3 - Back Office',
            default => (string) $role,
        };
    }

    private function isSevereLevel(string $level): bool
    {
        return in_array($level, ['ERROR', 'CRITICAL', 'ALERT', 'EMERGENCY'], true);
    }

    /**
     * Ambil daftar file log yang diizinkan (kuisioner-error-*.log & laravel*.log).
     */
    private function getAvailableLogFiles(): array
    {
        $logDir = storage_path('logs');
        if (!is_dir($logDir)) {
            return [];
        }

        $kuisionerFiles = [];
        $laravelFiles = [];

        foreach (scandir($logDir) ?: [] as $item) {
            if (preg_match('/^kuisioner-error-\d{4}-\d{2}-\d{2}\.log$/', $item)) {
                $kuisionerFiles[] = $item;
            } elseif (preg_match('/^laravel(?:-\d{4}-\d{2}-\d{2})?\.log$/', $item)) {
                $laravelFiles[] = $item;
            }
        }

        rsort($kuisionerFiles);
        rsort($laravelFiles);

        return array_merge($kuisionerFiles, $laravelFiles);
    }

    /**
     * Baca maksimal N byte terakhir dari file secara aman.
     */
    private function tailFile(string $path, int $maxBytes): string
    {
        $size = filesize($path);
        if ($size === false || $size === 0) {
            return '';
        }

        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return '';
        }

        try {
            $offset = max(0, $size - $maxBytes);
            if ($offset > 0) {
                fseek($handle, $offset);
                fgets($handle);
            }
            $data = stream_get_contents($handle);
            return $data === false ? '' : $data;
        } finally {
            fclose($handle);
        }
    }

    /**
     * Parse baris log (JSON lines untuk kuisioner-error atau teks Monolog untuk laravel.log).
     */
    private function parseEntries(string $content, string $filename): array
    {
        if (trim($content) === '') {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($content)) ?: [];

        if (str_starts_with($filename, 'kuisioner-error-')) {
            $entries = [];
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }

                $decoded = json_decode($line, true);
                if (!is_array($decoded) || !isset($decoded['message'])) {
                    continue;
                }

                $ctx = is_array($decoded['context'] ?? null) ? $decoded['context'] : [];
                $rawTime = (string) ($decoded['datetime'] ?? '');
                $dt = $this->formatTimestamp($rawTime);
                $level = (string) ($decoded['level_name'] ?? 'INFO');
                $status = isset($ctx['http_status']) ? (int) $ctx['http_status'] : null;
                $event = (string) ($ctx['event'] ?? '-');
                $statusLabel = $this->formatStatusBadge($status, $event, $level);
                $statusLong = $this->formatStatusLong($status, $event, $level);
                $nip = (string) ($ctx['nip'] ?? '-');
                $method = (string) ($ctx['method'] ?? '');
                $path = (string) ($ctx['path'] ?? '');
                $stepLabel = (string) ($ctx['step_label'] ?? '');
                $cabangNama = (string) ($ctx['cabang_nama'] ?? '');
                $qid = $ctx['qid'] ?? null;
                $pertanyaanText = (string) ($ctx['pertanyaan_text'] ?? '');
                $message = (string) $decoded['message'];

                $summaryParts = array_filter([
                    "[{$dt}]",
                    "{$statusLong} ({$event})",
                    "NIP: {$nip}",
                    trim("{$method} {$path}"),
                    $stepLabel !== '' ? ($stepLabel . ($cabangNama !== '' ? " - {$cabangNama}" : '')) : ($cabangNama !== '' ? "Cabang: {$cabangNama}" : ''),
                    $qid ? "Q#{$qid}" : '',
                    $pertanyaanText !== '' ? mb_substr($pertanyaanText, 0, 120) : '',
                    !empty($ctx['kuisioner_id']) ? ('k_id=' . $ctx['kuisioner_id']) : '',
                    !empty($ctx['cid']) ? ('cid=' . $ctx['cid']) : '',
                    $message,
                ]);

                $entries[] = [
                    'datetime' => $dt,
                    'level' => $level,
                    'status' => $status,
                    'status_label' => $statusLabel,
                    'status_long' => $statusLong,
                    'event' => $event,
                    'nip' => $nip,
                    'nama' => (string) ($ctx['nama'] ?? ''),
                    'method' => $method,
                    'path' => $path,
                    'kuisioner_id' => $ctx['kuisioner_id'] ?? null,
                    'cid' => $ctx['cid'] ?? null,
                    'cabang_nama' => $cabangNama,
                    'step_label' => $stepLabel,
                    'step_type' => (string) ($ctx['step_type'] ?? ''),
                    'qid' => $qid,
                    'pertanyaan_text' => $pertanyaanText,
                    'ip' => (string) ($ctx['ip'] ?? '-'),
                    'message' => $message,
                    'summary_text' => implode(' | ', $summaryParts),
                    'detail' => json_encode($ctx, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '',
                ];
            }

            return array_reverse($entries);
        }

        $entries = [];
        $current = null;
        foreach ($lines as $line) {
            if (preg_match('/^\[(\d{4}-\d{2}-\d{2}[T\s]\d{2}:\d{2}:\d{2}[^\]]*)\]\s+[^\.\s]+\.([A-Z]+):\s*(.*)$/', $line, $m)) {
                if ($current !== null) {
                    $entries[] = $current;
                }
                $dt = $this->formatTimestamp($m[1]);
                $msg = mb_substr($m[3], 0, 220);
                $current = [
                    'datetime' => $dt,
                    'level' => $m[2],
                    'status' => null,
                    'status_label' => $m[2],
                    'status_long' => $m[2],
                    'event' => 'laravel_log',
                    'nip' => '-',
                    'nama' => '',
                    'method' => '',
                    'path' => '',
                    'kuisioner_id' => null,
                    'cid' => null,
                    'cabang_nama' => '',
                    'step_label' => '',
                    'step_type' => '',
                    'qid' => null,
                    'pertanyaan_text' => '',
                    'ip' => '-',
                    'message' => $msg,
                    'summary_text' => "[{$dt}] {$m[2]} | {$msg}",
                    'detail' => $line,
                ];
            } elseif ($current !== null) {
                $current['detail'] .= "\n" . $line;
            }
        }
        if ($current !== null) {
            $entries[] = $current;
        }

        return array_reverse($entries);
    }

    private function formatStatusBadge(?int $status, string $event, string $level): string
    {
        if ($status === 0) {
            return $event === 'client_js_error' ? 'JS Error' : 'Jaringan';
        }

        return $status !== null ? (string) $status : $level;
    }

    private function formatStatusLong(?int $status, string $event, string $level): string
    {
        if ($status === 0) {
            return $event === 'client_js_error' ? 'JS Error (Client)' : 'Jaringan (Tanpa HTTP)';
        }

        return $status !== null ? "HTTP {$status}" : $level;
    }

    private function formatTimestamp(string $raw): string
    {
        if ($raw === '') {
            return '-';
        }

        try {
            return Carbon::parse($raw)->timezone('Asia/Jakarta')->format('Y-m-d H:i:s');
        } catch (\Throwable) {
            return $raw;
        }
    }
}
