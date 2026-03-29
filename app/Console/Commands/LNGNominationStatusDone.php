<?php

namespace App\Console\Commands;
use App\Models\LNGNominationDay;
use App\Models\LNGNomination;
use Illuminate\Console\Command;

class LNGNominationStatusDone extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'lngnomination:done';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update LNG Nomination to done';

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
        $lngday = LNGNominationDay::where('operation_date', date('Y-m-d H:i', strtotime('-1 day')))->whereHas('nomination', function($item){
          return $item->where('status', 'progress');
        })->get();

        foreach($lngday as $lng){
          LNGNomination::find($lng->lng_nomination_id)->update(["status" => "done"]);
        }

        return $this->info(count($lngday).' nomination updated to done.');
    }
}
