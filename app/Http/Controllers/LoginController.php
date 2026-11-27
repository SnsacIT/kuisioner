<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoginController extends Controller
{
    public function index()
    {
        return view('layouts.guest');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nip' => 'required|numeric',
            'password' => 'required|string',
        ], [
            'nip.required' => 'NIP wajib diisi.',
            'nip.numeric' => 'NIP harus berupa angka.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->has('remember');

        // $user = User::where('nip', $request->input('nip'))->first();

        $checkCabang = false;

        // $checkCabang = DB::table('dealercabang')
        //     ->where('dealer', $user->dealer)
        //     ->where('cabang', $user->cabang)
        //     ->whereIn('area', ['Jawa Barat', 'Jawa Timur'])
        //     ->first();

        if (!(in_array($request->input('nip'), [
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
            '2402770728',
            '2409360922',
            '2402290727',
            '2109280137',
            '2312740666',
            '1710030008',
            '1810090025',
            '2105260126',
            '1910130045',
            '2102210097',
            '1708010004',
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
            '12345678903', //Tester & Watcher
            '2309680570',
            '2202350215',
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
            '2109280137', //Wahyu SOH
            '2402770728', //Agus Kuncoro,
            '1708010004', // Reta SOH
            '2505941076', // mba amdjoti
            '2408850916', // mas rio,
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
        ]) || $checkCabang)) {
            return back()->withErrors([
                'nip' => 'Anda tidak memiliki akses.',
            ]);
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('rules.index'));
        }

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
