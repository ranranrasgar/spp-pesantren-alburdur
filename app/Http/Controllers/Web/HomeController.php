<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Models\InMail;
use App\Models\Santri;
use App\Models\OutMail;
use App\Models\CashBook;
use App\Models\Syahriah;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @param  App\Models\Santri    $santri
     * @param  App\Models\User      $user
     * @param  App\Models\InMail    $inMail
     * @param  App\Models\OutMail   $outMail
     * @param  App\Models\CashBook  $cashBook
     * @return Illuminate\Contracts\Support\Renderable
     */

    public function index(Santri $santri, User $user, InMail $inMail, OutMail $outMail, CashBook $cashBook)
    {
        $auth = Auth::user();

        if ($auth->role === 'Santri') {
            // Ambil santri milik user ini
            $santri = $auth->santris;

            // Contoh: hitung total pembayaran syahriah santri ini
            $totalBayar = Syahriah::where('santri_id', $santri->id)->sum('spp');

            // Bisa juga kasih saldo kas pribadi kalau ada relasi
            $saldo = Syahriah::where('santri_id', $santri->id)
                ->select(DB::raw('SUM(spp) as total'))
                ->value('total');

            return view('home_santri', compact('santri', 'totalBayar', 'saldo'));
        }

        // Kalau Admin / Operator
        $santri   = $santri->count();
        $users    = $user->count();
        $in_mail  = $inMail->count();
        $out_mail = $outMail->count();
        $debit    = $cashBook->sum('debit');
        $credit   = $cashBook->sum('credit');
        $balance  = $cashBook->sum(DB::raw('debit - credit'));

        return view('home', compact(
            'santri',
            'users',
            'debit',
            'credit',
            'balance',
            'in_mail',
            'out_mail'
        ));
    }

    // public function index(Santri $santri, User $user, InMail $inMail, OutMail $outMail, CashBook $cashBook)
    // {
    //     $santri   = $santri->count();
    //     $users    = $user->count();
    //     $in_mail  = $inMail->count();
    //     $out_mail = $outMail->count();
    //     $debit    = $cashBook->sum('debit');
    //     $credit   = $cashBook->sum('credit');
    //     $balance  = $cashBook->sum(DB::raw('debit - credit'));

    //     return view('home', compact(
    //         'santri',
    //         'users',
    //         'debit',
    //         'credit',
    //         'balance',
    //         'in_mail',
    //         'out_mail'
    //     ));
    // }
}
