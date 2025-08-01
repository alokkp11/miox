<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\TixstockEvent;
use App\Models\TixstockEventClub;
use App\Models\TixstockEventVenue;
use App\Models\TixstockEventCategory;
use App\Models\TixstockEventCatSection;

class TestController extends Controller
{
    public function test(Request $request)
    {
        echo '<pre>';
        
        // $power_sell_response = Http::withToken(env('TIXSTOCK_POWER_SELLER_TOKEN'))
        // ->post(env('TIXSTOCK_POWER_SELLER_URL').'inventory/counts');
        $event = TixstockEvent::where('id',2)->first();
        $get_event_id = $event->event_id;
        $power_sell_response = Http::withToken(env('TIXSTOCK_POWER_SELLER_TOKEN'))
        ->get(env('TIXSTOCK_POWER_SELLER_URL').'events/details?event_id[]='.$get_event_id);
        
        $listing = [];
        if($power_sell_response->successful()) {
            $listing =  $power_sell_response->json();
        }
        print_r($listing);
        
        if(count($listing) > 0){
            if(array_key_exists('data',$listing) && count($listing['data']) > 0){
                if(array_key_exists('0',$listing['data']) && count($listing['data'][0]) > 0){
                    if(array_key_exists('categories',$listing['data'][0]) && count($listing['data'][0]['categories']) > 0){
                        foreach($listing['data'][0]['categories'] as $list){
                            $cat_arr = array();
                            $cat_arr['event_id'] = $get_event_id;
                            $cat_arr['category_name'] = '';
                            if(array_key_exists('name',$list)){
                                $cat_arr['category_name'] = $list['name'];
                            }
                            if(array_key_exists('type',$list)){
                                $cat_arr['category_type'] = $list['type'];
                            }
                            
                            $dup_category = TixstockEventCatSection::where('event_id',$get_event_id)->where('category_name',$cat_arr['category_name'])->first();
                            if(is_null($dup_category)){
                                $inserted_category = TixstockEventCatSection::create($cat_arr);
                                $category_id = $inserted_category->id;
                            }
                            else{
                                $category_id = $dup_category->id;
                            }
                            
                            if(array_key_exists('sections',$list) && count($list['sections']) > 0){
                                foreach($list['sections'] as $section){
                                    $section_arr = array();
                                    $section_arr['event_id'] = $get_event_id;
                                    $section_arr['parent_id'] = $category_id;
                                    $section_arr['section_name'] = '';
                                    if(array_key_exists('name',$section)){
                                        $section_arr['section_name'] = $section['name'];
                                    }
                                    
                                    $dup_section = TixstockEventCatSection::where('event_id',$get_event_id)->where('section_name',$section_arr['section_name'])->first();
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
        exit;
        $param = array();
        $param['order_by'] = 'event_date';
        $param['sort_order'] = 'asc';
        $param['per_page'] = 50;
        $param['page'] = 286;
        
        $send_param = http_build_query($param);
        
        $power_sell_response = Http::withToken(env('TIXSTOCK_POWER_SELLER_TOKEN'))
        ->get(env('TIXSTOCK_POWER_SELLER_URL').'events/search?'.$send_param);
        
        $listing = [];
        if($power_sell_response->successful()) {
            $listing =  $power_sell_response->json();
        }
        
        print_r($listing);
        exit;
        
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
                        if(array_key_exists('parent',$get_category) && count($get_category['parent']) > 0){
                            
                            $category['parent_1'] = array_key_exists('name',$get_category['parent']) ? $get_category['parent']['name'] : '';
                            
                            if(array_key_exists('parent',$get_category['parent']) && count($get_category['parent']['parent']) > 0){
                                $category['parent_2'] = array_key_exists('name',$get_category['parent']['parent']) ? $get_category['parent']['parent']['name'] : '';
                            }
                            
                            if(array_key_exists('parent',$get_category['parent']['parent']) && count($get_category['parent']['parent']['parent']) > 0){
                                $category['parent_3'] = array_key_exists('name',$get_category['parent']['parent']['parent']) ? $get_category['parent']['parent']['parent']['name'] : '';
                            }
                        }
                        
                        $dup_category = TixstockEventCategory::where('name',$category['name'])->first();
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
                    }
                    else{
                        $get_id = $dup_event->id;
                        $dup_event->update($events);
                    }
                    // echo $get_id;
                    // exit;
                }
            }
        }
        
        print_r($listing);
    }
    
}