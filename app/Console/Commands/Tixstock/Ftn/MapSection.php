<?php

namespace App\Console\Commands\Tixstock\Ftn;

use App\Models\Tixstock\Ftn\FtnEventSection;
use App\Models\Tixstock\Ftn\FtnTixstockSectionPivot;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MapSection extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'map:ftn_section_to_tixstock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        foreach(DB::table('tixstock_event_sections')->where('home_club','Fulham')->cursor() as $tixstock) {
            
            $tixstock_section = trim(str_replace($tixstock->category, '',$tixstock->section));
            
            $ftn_section = FtnEventSection::where('event_id', '103509')
                ->where('block', 'like', '%'.$tixstock_section.'%')
                ->first();
            
            if($tixstock_section != '' && $ftn_section != NULL) {
                FtnTixstockSectionPivot::insert([
                    'tixstock_section_id' => $tixstock->id,
                    'ftn_section_id' => $ftn_section->id
                    
                ]);
            } else {
                FtnTixstockSectionPivot::insert([
                    'tixstock_section_id' => $tixstock->id,
                    'ftn_section_id' => NULL
                ]);
            }
        }
        return Command::SUCCESS;
    }
}
