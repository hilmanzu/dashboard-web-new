<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Mail\ShipNominationReminderMail;
use App\Models\LNGSupplyProjection;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class LNGSupplyProjectionReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminder:lng-supply-projection-fill-ship-nomination';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'LNG Supply Projection for h-31 days for lng supply projection users to fill ship nomination';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        \Log::info("Firing reminder to send email h-31 before est_departure date");
        $today = Carbon::now();
        $reminderDate = $today->addDays(31)->toDateString();
        
        $lngSupplyProjections = LNGSupplyProjection::where('est_departure', '=', $reminderDate)->get();

        foreach ($lngSupplyProjections as $supplyProjection) {
            $companyMail = $supplyProjection->users->company->email;
            $payload = [
                'companyName' => $supplyProjection->users->company->name,
                'terminal' => $supplyProjection->terminal,
                'cargoOwner' => $supplyProjection->cargo_owner,
                'etd' => $supplyProjection->est_departure
            ];

            Mail::to($companyMail)->send(new ShipNominationReminderMail($payload))
                                  ->cc(['komersial@pgnlng.co.id', 'commercial@pgnlng.co.id']);
        }
    }
}
