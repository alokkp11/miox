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
use App\Models\TixstockEventClub;
use App\Models\TixstockEventVenue;
use App\Models\TixstockEventCategory;
use App\Jobs\TixstockGetCatSection;
use Illuminate\Support\Facades\Log;

class TixstockGetEvent implements ShouldQueue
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
            $page = trim($this->data['page_no']);
            
            $param = array();
            $param['category_name'] = 'Football';
            $param['order_by'] = 'event_date';
            $param['sort_order'] = 'asc';
            $param['per_page'] = 50;
            $param['page'] = $page;
            
            $send_param = http_build_query($param);
                
            $response = Http::withToken(env('TIXSTOCK_POWER_SELLER_TOKEN'))->get(env('TIXSTOCK_POWER_SELLER_URL').'events/search?'.$send_param);
                
            $listing = array();
            if($response->successful()) {
                $listing =  $response->json();
            }
            
            // file_put_contents(public_path() . '/scraper/tixstock_event.json', $page.json_encode($listing));
            
            if(count($listing) > 0){
                if(array_key_exists('data',$listing) && count($listing['data']) > 0){
                    foreach($listing['data'] as $data){
                        
                        $events = array();
                        
                        $venue_id = NULL;
                        $club_1_id = NULL;
                        $club_2_id = NULL;
                        $category_id = NULL;
                        
                        if(array_key_exists('venue',$data) && count($data['venue']) > 0){
                            
                            $get_venue = $data['venue'];
                            
                            $venue = array();
                            $venue['name'] = array_key_exists('name',$get_venue) ? $get_venue['name'] : '';
                            $venue['address_line_1'] = array_key_exists('address_line_1',$get_venue) ? $get_venue['address_line_1'] : '';
                            $venue['address_line_2'] = array_key_exists('address_line_2',$get_venue) ? $get_venue['address_line_2'] : '';
                            $venue['city'] = array_key_exists('city',$get_venue) ? $get_venue['city'] : '';
                            $venue['state'] = array_key_exists('state',$get_venue) ? $get_venue['state'] : '';
                            $venue['postcode'] = array_key_exists('postcode',$get_venue) ? $get_venue['postcode'] : '';
                            $venue['country_code'] = array_key_exists('country_code',$get_venue) ? $get_venue['country_code'] : '';
                            $venue['latitude'] = array_key_exists('latitude',$get_venue) ? $get_venue['latitude'] : '';
                            $venue['longitude'] = array_key_exists('longitude',$get_venue) ? $get_venue['longitude'] : '';
    
                            $dup_venue = TixstockEventVenue::where('name',$venue['name'])->first();
                            if(is_null($dup_venue)){
                                $inserted_venue = TixstockEventVenue::create($venue);
                                $venue_id = $inserted_venue->id;
                            }
                            else{
                                $venue_id = $dup_venue->id;
                            }
                        }
                        
                        if(array_key_exists('performers',$data) && count($data['performers']) > 0){
                            
                            foreach($data['performers'] as $key => $get_performers){
                                
                                $club_name = array_key_exists('name',$get_performers) ? $get_performers['name'] : '';
                                
                                $dup_club = TixstockEventClub::where('name',$club_name)->first();
                                if(is_null($dup_club)){
                                    $inserted_club = TixstockEventClub::create(['name'=>$club_name]);
                                    $club_id = $inserted_club->id;
                                }
                                else{
                                    $club_id = $dup_club->id;
                                }
                                
                                if($key == 0){
                                    $club_1_id = $club_id;
                                }
                                if($key == 1){
                                    $club_2_id = $club_id;
                                }
                            }
                        }
                        
                        if(array_key_exists('category',$data) && count($data['category']) > 0){
                            
                            $get_category = $data['category'];
                            
                            $category = array();
                            $category['name'] = array_key_exists('name',$get_category) ? $get_category['name'] : '';
                            $category['parent_1'] = '';
                            $category['parent_2'] = '';
                            $category['parent_3'] = '';
                            $category['parent_4'] = '';

                            if(array_key_exists('parent',$get_category) && count($get_category['parent']) > 0){
                                
                                $category['parent_1'] = array_key_exists('name',$get_category['parent']) ? $get_category['parent']['name'] : '';
                                
                                if(array_key_exists('parent',$get_category['parent']) && count($get_category['parent']['parent']) > 0){
                                    $category['parent_2'] = array_key_exists('name',$get_category['parent']['parent']) ? $get_category['parent']['parent']['name'] : '';
                                }
                                
                                if(array_key_exists('parent',$get_category['parent']['parent']) && count($get_category['parent']['parent']['parent']) > 0){
                                    $category['parent_3'] = array_key_exists('name',$get_category['parent']['parent']['parent']) ? $get_category['parent']['parent']['parent']['name'] : '';
                                }

                                if(array_key_exists('parent',$get_category['parent']['parent']['parent']) && count($get_category['parent']['parent']['parent']['parent']) > 0){
                                    $category['parent_4'] = array_key_exists('name',$get_category['parent']['parent']['parent']['parent']) ? $get_category['parent']['parent']['parent']['parent']['name'] : '';
                                }
                            }
                            
                            $dup_category = TixstockEventCategory::where('name',$category['name'])->where('parent_1',$category['parent_1'])->where('parent_2',$category['parent_2'])->where('parent_3',$category['parent_3'])->where('parent_4',$category['parent_4'])->first();
                            if(is_null($dup_category)){
                                $inserted_category = TixstockEventCategory::create($category);
                                $category_id = $inserted_category->id;
                            }
                            else{
                                $category_id = $dup_category->id;
                            }
                        }
                        
                        $events['event_id'] = array_key_exists('id',$data) ? $data['id'] : '';
                        $events['name'] = array_key_exists('name',$data) ? $data['name'] : '';
                        $events['datetime'] = array_key_exists('datetime',$data) ? $data['datetime'] : '';
                        if(!empty($events['datetime'])){
                            $events['formatted_event_date'] = date('Y-m-d H:i:s',strtotime($events['datetime']));
                        }
                        $events['venue_id'] = $venue_id;
                        $events['club_1_id'] = $club_1_id;
                        $events['club_2_id'] = $club_2_id;
                        $events['category_id'] = $category_id;
                        
                        $dup_event = TixstockEvent::where('event_id',$events['event_id'])->first();
                        if(is_null($dup_event)){
                            $inserted_event = TixstockEvent::create($events);
                            $get_id = $inserted_event->id;
                            $dup_event = TixstockEvent::where('id',$get_id)->first();
                        }
                        else{
                            $get_id = $dup_event->id;
                            $dup_event->update($events);
                        }
                        
                        dispatch(new TixstockGetCatSection($dup_event))->delay(now()->addSecond(10))->onQueue('tixstock_cat');
                    }
                }
            }
        }
        catch (\Exception $e) {
            Log::info('tixstock-GetEvent exception: '. $e->getMessage());
        }
    }
}
