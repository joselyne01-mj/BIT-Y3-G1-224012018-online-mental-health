<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Models\Counsellor;
use App\Models\Client;
use App\Models\TherapySession;
use App\Support\Flash;
use App\Support\View;

final class HomeController {
    private const BASE = '/online-mental-health/public';

    public function index(): void {
        $counsellors = Counsellor::all();
        $clients     = Client::listForSelect();
        $stats       = TherapySession::counts();
        $counsellorStats = Counsellor::counts();
        $clientStats     = Client::counts();

        $flash  = Flash::get();
        $errors = Flash::errors();
        $old    = Flash::old();

        View::render('home/index', [
            'title'           => 'MindCare — Online Mental Health Support | Talk. Heal. Thrive.',
            'baseUrl'         => self::BASE,
            'flash'           => $flash,
            'errors'          => $errors,
            'old'             => $old,
            'counsellors'     => $counsellors,
            'clients'         => $clients,
            'stats'           => $stats,
            'counsellorTotal' => $counsellorStats['total'],
            'clientTotal'     => $clientStats['total'],
        ]);
    }
}
