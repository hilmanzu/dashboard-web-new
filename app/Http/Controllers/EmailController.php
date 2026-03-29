<?php

namespace App\Http\Controllers;

use App\Events\LngNominationCreated;
use App\Events\LNGNominationNominatedEvent;
use App\Mail\AdministrationContractRemaining;
use App\Mail\CustomerComplainFollowedUp;
use App\Mail\CustomerComplainNotify;
use App\Mail\CustomerComplainSubmit;
use App\Mail\CustomerSatisfactoryFirstSemesterReminder;
use App\Mail\CustomerSatisfactorySecondSemesterReminder;
use App\Mail\CustomerSatisfactorySubmit;
use App\Mail\LNGNominationNominatedMail;
use App\Mail\LngNominationSubmitMail;
use App\Mail\ShipNominationSubmitMail;
use App\Models\LNGNomination;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function index()
    {
        $current_date = now();
        date_add($current_date, date_interval_create_from_date_string("6 Months"));
        $remaining_time = date_format($current_date, 'd F,Y') . " (6 Bulan dari sekarang)";
        $params['remaining_time'] = $remaining_time;
        $params['client_name'] = "PT. XXXX";
        $params['module_link'] = route('forget.password.get');
        $params['send_to'] = "taufiqismail04@gmail.com";
        $params['day'] = 10;
        $params['doc_name'] = "DOCS 1234";
        $params['year'] = "2022";
        $params['team_name'] = "Infrastructure Utilization";
        $params['module'] = "infrastructure";
        $params['system_name'] = "LNG System Management (LSM)";
        $params['user_full_name'] = "Oktavian Nanda S";
        // Mail::to('taufiqismail04@gmail.com')->send(new AdministrationContractRemaining($params));
        // Mail::to('taufiqismail04@gmail.com')->send(new CustomerComplainSubmit($params));
        // Mail::to('taufiqismail04@gmail.com')->send(new CustomerComplainNotify($params));
        // Mail::to('taufiqismail04@gmail.com')->send(new CustomerComplainFollowedUp($params));
        // Mail::to('taufiqismail04@gmail.com')->send(new CustomerSatisfactoryFirstSemesterReminder($params));
        // Mail::to('taufiqismail04@gmail.com')->send(new CustomerSatisfactorySecondSemesterReminder($params));
        //Mail::to('pegawai@gmail.com')->send(new LngNominationSubmitMail($params));
//        $users = User::role('admin')->permission('shipNomination.index')->get();
//        dd($users);
//        $selectedUser = User::with('userinfo.position')
//            ->where(function ($query) {
//                return $query->whereHas('userInfo', function ($query) {
//                    return $query->whereHas('position', function ($query) {
//                        return $query->where('origin_id', '19');
//                    });
//                });
//            })
//            ->get();
//        foreach ($selectedUser as $user) {
//            Mail::send(new ShipNominationSubmitMail($this->shipNomination))
//                ->to($user->email);
//        }

        // $lngNomination = LNGNomination::findOrFail(1);
        // LNGNominationNominatedEvent::dispatch($lngNomination);
        //Mail::to('pegawai@gmail.com')->send(new LNGNominationNominatedMail($lngNomination));
        //return view('email.administration_contract.six_months_remaining');
    }
}
