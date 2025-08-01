<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;

class MarketplaceUrl extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function scopesave_scraping_data($query,$id,$data){
        
        $events = $query->where('id',$id)->first();
        
        $data['last_run_time'] = date('Y-m-d H:i:s');
        $data['has_fail'] = 0;
        $data['has_run'] = 1;
        $data['fail_count'] = 0;
        $data['failed_http_code'] = NULL;
        
        $new_data_flag=0;
        $old_data_flag=0;
        if(!is_null($events->tickets)){
            // check new tickets has 0 listings
            if(array_key_exists('tickets',$data)){
                $ticket_json = json_decode($data['tickets'],true);
                if(array_key_exists('tickets',$ticket_json)){
                    if(array_key_exists('listing',$ticket_json['tickets'])){
                        if(count($ticket_json['tickets']['listing']) == 0){
                            $new_data_flag = 1;
                    	}
                    }
                }
            }
            
            // check old data has > 0 listing
            $old_ticket_json = json_decode($events->tickets,true);
            if(array_key_exists('tickets',$old_ticket_json)){
                if(array_key_exists('listing',$old_ticket_json['tickets'])){
                    if(count($old_ticket_json['tickets']['listing']) > 0){
                        $old_data_flag = 1;
                	}
                }
            }
                
            if($new_data_flag == 1 && $old_data_flag == 1){
                unset($data['tickets']);
            }
        }
        
        if(array_key_exists('event_title',$data)){
            if(empty($data['event_title'])){
		        unset($data['event_title']);
            }
    	}
    	if(array_key_exists('event_place',$data)){
            if(empty($data['event_place'])){
		        unset($data['event_place']);
            }
    	}    	
        
        $query->where('id',$id)->update($data);
    }

    public function scopefailed_save_data($query,$id,$curl_info){
        $events = $query->where('id',$id)->first();
                
        $data = array();
        if(in_array($curl_info['http_code'], [404])){
            $data['has_fail'] = 0;
        }
        else{
            $data['has_fail'] = 1;
            $data['fail_count'] = intval($events->fail_count)+1;
            $data['failed_http_code'] = $curl_info['http_code'];
        }
        if(array_key_exists('fail_count',$data) && $data['fail_count'] >= 3){
            // Execute next url if fails three times
            $data['has_fail'] = 0;
        }
        $data['last_run_time'] = date('Y-m-d H:i:s');
        $data['has_run'] = 1;
        
        $query->where('id',$id)->update($data);
    }

    public static function FetchTickets($options = null)
    {
        $query = MarketplaceUrl::where('url', 'like', '%'.$options['domain'].'%');
        if (array_key_exists('has_run',$options)) {
            $query->where('has_fail',0);   
            $query->where('has_run',0);            
        }
        $query->where('event_date','>=',DB::raw('curdate()'));
        if (array_key_exists('order',$options)) {
            $query->orderBy('created_at',$options['order']); 
        }
        else{
            $query->orderBy('created_at','desc'); 
        }

        if (!empty($options['limit']) && $options['limit'] > 0) {
            $query->limit($options['limit']);       
        }   
        else{
            $query->limit(1);       
        }   
        $events = $query->get();

        if(count($events) == 0){
            // all urls executed... now execute failed urls
            $query = MarketplaceUrl::where('url', 'like', '%'.$options['domain'].'%');
            $query->where('event_date','>=',DB::raw('curdate()'));
            if (array_key_exists('has_run',$options)) {
                $query->where('has_fail',1);
            }
            if (array_key_exists('order',$options)) {
                $query->orderBy('created_at',$options['order']); 
            }
            else{
                $query->orderBy('created_at','desc'); 
            }

            if (!empty($options['limit']) && $options['limit'] > 0) {
                $query->limit($options['limit']);       
            }   
            else{
                $query->limit(1);       
            }   
            $events = $query->get();
            if(count($events) == 0){
                // If all urls have been executed today and are complete then we will stop the execution else start the cycle again.
                $today_execute_data_query = MarketplaceUrl::where('url', 'like', '%'.$options['domain'].'%')
                ->where('last_run_time','like',DB::raw('curdate()'))->where('event_date','>=',DB::raw('curdate()'));
                $today_execute_data = $today_execute_data_query->count();
                
                $total_data_query = MarketplaceUrl::where('url', 'like', '%'.$options['domain'].'%')->where('event_date','>=',DB::raw('curdate()'));
                $total_data = $total_data_query->count();
                
                if(intval($today_execute_data) !== intval($total_data)){           
                    
                    // restart cycle at next execution
                    $update_data = array();     
                    $update_data['has_run'] = 0;
                    
                    MarketplaceUrl::where('url', 'like', '%'.$options['domain'].'%')->where('event_date','>=',DB::raw('curdate()'))->update($update_data);
                    
                    $events = array();
                }
                else{
                    $events = array();
                }
            }            
        }
        return $events;
    }

}
