<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use App\Models\TixstockEvent;
use App\Models\TixstockEventCatSection;
use Illuminate\Support\Facades\Log;

class TixstockGetCatSection implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    protected $data;
    
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        try{
            $id = trim($this->data['id']);
            $get_event_id = trim($this->data['event_id']);
            
            $power_sell_response = Http::withToken(env('TIXSTOCK_POWER_SELLER_TOKEN'))
            ->get(env('TIXSTOCK_POWER_SELLER_URL').'events/details?event_id[]='.$get_event_id);
        
            $listing = [];
            if($power_sell_response->successful()) {
                $listing =  $power_sell_response->json();
            }
        
            if(count($listing) > 0){
                if(array_key_exists('data',$listing) && count($listing['data']) > 0){
                    if(array_key_exists('0',$listing['data']) && count($listing['data'][0]) > 0){
                        if(array_key_exists('categories',$listing['data'][0]) && count($listing['data'][0]['categories']) > 0){
                            foreach($listing['data'][0]['categories'] as $list){
        
                                $cat_arr = array();
                                $cat_arr['event_id'] = $get_event_id;
                                $cat_arr['category_name'] = '';
                                $cat_arr['category_id'] = '';
                                if(array_key_exists('name',$list)){
                                    $cat_arr['category_name'] = $list['name'];
                                }
                                if(array_key_exists('id',$list)){
                                    $cat_arr['category_id'] = $list['id'];
                                }
                                
                                $dup_category = TixstockEventCatSection::where('event_id',$get_event_id)->where('category_name',$cat_arr['category_name'])->where('category_id',$cat_arr['category_id'])->first();
                                if(is_null($dup_category)){
                                    TixstockEventCatSection::create($cat_arr);
                                }
                                                               
                                if(array_key_exists('sections',$list) && count($list['sections']) > 0){
                                    foreach($list['sections'] as $section){
                                        $section_arr = array();
                                        $section_arr['event_id'] = $get_event_id;
                                        $section_arr['category_id'] = $cat_arr['category_id'];
                                        $section_arr['category_name'] = $cat_arr['category_name'];
                                        $section_arr['section_name'] = '';
                                        $section_arr['section_id'] = '';
                                        if(array_key_exists('name',$section)){
                                            $section_arr['section_name'] = $section['name'];
                                        }
                                        if(array_key_exists('id',$section)){
                                            $section_arr['section_id'] = $section['id'];
                                        }
                                        
                                        $dup_section = TixstockEventCatSection::where('event_id',$get_event_id)->where('category_name',$section_arr['category_name'])->where('category_id',$section_arr['category_id'])->where('section_name',$section_arr['section_name'])->where('section_id',$section_arr['section_id'])->first();
                                        if(is_null($dup_section)){
                                            TixstockEventCatSection::create($section_arr);
                                        }                                
                                    }
                                }
                            }
                        }
                    }
                }
            }            
        }
        catch (\Exception $e) {
            Log::info('tixstock-GetEvent-CatSection exception: '. $e->getMessage());
        }
    }
}