<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LNGNominationDay;
use App\Models\LNGNomination;

class LNGNominationStatusProgress extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lngnomination:progress';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update LNG Nomination to in progress';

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
        $lngday = LNGNominationDay::where('operation_date', "<", date('Y-m-d H:i'))->whereHas('nomination', function($item){
          return $item->where('status', 'nominated');
        })->get();

        foreach($lngday as $lng){
          LNGNomination::find($lng->lng_nomination_id)->update(["status" => "progress"]);
        }

        return $this->info(count($lngday).' nomination updated to progress.');
    }
}
