<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AppErrorLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public const IT_ADMIN_NIPS = [
        'AdminIT01',
        '0126071433', // AHMAD DAVI RAMADANI
        '2202350215', // FARHAN HAIDAR ROSADI
        '2302540426', // JUHDI ROSADI
        '2303550431', // ZULFIAN
        '2307640531', // DIMAS TRI SAPUTRA
        '2403780745', // MOCHAMMAD ATHAR RIZALDI
        '2407830881', // ARIS ANGGARA PUTRA
        '2509981167', // DHIAURRAHMAN RAZIQ RAMADHAN
        '0226101538', // DESY NURSALSABILA
        '0226111591', // MUHAMMAD RANGGA PRAMUDYA
        '0226111611', // ELDONI MOSUL
    ];

    public static function isItAdmin(?string $nip): bool
    {
        $normalized = trim((string) $nip);
        return $normalized !== '' && in_array($normalized, self::IT_ADMIN_NIPS, true);
    }

    public static function allowedRespondentNips(): array
    {
        return [
            '2007150059', // ATL
            '1908120037',
            '2112300183',
            '2309680563',
            '2103240111',
            '1908120040',
            '2212140388',
            '2212510396',
            '1908120041',
            '1908120042',
            '2105260122',
            '2011070076',
            '2011170079',
            '2402770728', // Agus Kuncoro
            '2409360922',
            '2402290727',
            '2109280137', // Wahyu SOH
            '2312740666',
            '1710030008',
            '1810090025',
            '2105260126',
            '1910130045',
            '2102210097',
            '1708010004', // Reta SOH
            '1710030007',
            '2202350210',
            '2211490368',
            '2302530418',
            '2203360226',
            '2301150408',
            '2406810840',
            '2008160066',
            '2208450311',
            '1707470337',
            '2305580456',
            '0126101539',
            '2501401004',
            '12345678903', // Tester & Watcher
            '2309680570',
            '0321090006',
            '0323050015',
            '2209450316',
            '2112300164',
            '4122100002',
            '1708000001',
            '2212510398',
            '2407830880',
            '24100300001', // BackofficeDummy
            '24100300002', // BackofficeDummy02
            '24100300003', // BackofficeDummy03
            '24100300004', // BackofficeDummy04
            '2505941076', // mba amdjoti
            '2408850916', // mas rio
            '2502911014',
            '0126061401',
            '2305570448',
            '2402770722',
            '0126061418',
            '2403780741',
            '2408850903',
            '26011011228',
            '2507961117',
            '2306610500',
            '0126021276',
        ];
    }

    public static function isNipAllowed(string $nip): bool
    {
        $normalized = trim($nip);
        return self::isItAdmin($normalized)
            || in_array($normalized, self::allowedRespondentNips(), true);
    }

    public function index()
    {
        return view('layouts.guest');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nip' => 'required|string',
            'password' => 'required|string',
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.string' => 'NIP tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $nip = trim((string) $request->input('nip'));
        $credentials['nip'] = $nip;
        $remember = $request->has('remember');

        // $user = User::where('nip', $request->input('nip'))->first();

        $checkCabang = false;

        // $checkCabang = DB::table('dealercabang')
        //     ->where('dealer', $user->dealer)
        //     ->where('cabang', $user->cabang)
        //     ->whereIn('area', ['Jawa Barat', 'Jawa Timur'])
        //     ->first();

        if (!(self::isNipAllowed($nip) || $checkCabang)) {
            AppErrorLogger::log('login_access_denied', 403, 'Login ditolak: NIP tidak masuk daftar akses.', $request, [
                'nip' => $nip,
            ]);
            return back()->withErrors([
                'nip' => 'Anda tidak memiliki akses.',
            ]);
        }

        if (Auth::attempt($credentials, $remember)) {
            if (Auth::user()?->delete_at !== null) {
                AppErrorLogger::log('login_access_denied', 403, 'Login ditolak: akun sudah dinonaktifkan.', $request, [
                    'nip' => $nip,
                ]);
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'nip' => 'Akun Anda telah dinonaktifkan.',
                ]);
            }

            $request->session()->regenerate();
            if (self::isItAdmin(Auth::user()?->nip)) {
                return redirect()->route('it.logs.index');
            }
            return redirect()->intended(route('rules.index'));
        }

        AppErrorLogger::log('login_invalid_credentials', 401, 'Login gagal: NIP atau password salah.', $request, [
            'nip' => $nip,
        ]);

        return back()->withErrors([
            'nip' => 'NIP atau password salah.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
