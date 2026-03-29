<?php

namespace App\Console\Commands;

use App\Models\LNGSupplyProjection;
use Carbon\Carbon;
use Illuminate\Console\Command;

class OperationalStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lngsupplyprojection:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $nominated = LNGSupplyProjection::where('est_departure', Carbon::today())->where('administration_status', 'nominated')->get();
        $sscsProgress = LNGSupplyProjection::where('administration_status', 'sscs_in_progress')->where('est_arrival', Carbon::today())->get();

        foreach ($nominated as $n) {
            $n->operational_status = 'sail_to_terminal';
            $n->save();
        }

        foreach ($sscsProgress as $sscs) {
            $sscs->operational_status = 'unloading_process';
            $sscs->save();
        }
    }
}
