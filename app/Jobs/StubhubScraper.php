<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use App\Models\MarketplaceUrl;

class StubhubScraper implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    protected $name = 'stubhub';
    protected $proxy_list;
    protected $proxy_type;
    protected $user_agent;
    protected $dom = null;
    protected $curl = null;
    protected $curl_headers = array();

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data,$proxy_list,$proxy_type,$user_agent)
    {
        $this->data = $data;
        $this->proxy_list = $proxy_list;
        $this->proxy_type = $proxy_type;
        $this->user_agent = $user_agent;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function init_curl() {
        
        $ua = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36';
        
        if(!empty($this->user_agent)){
            $ua = $this->user_agent;
        }
        
        $curl = curl_init();
        $curl_headers = array(
                        'accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
                        'accept-language: en-US,en;q=0.9',
                        'cache-control: no-cache',
                        'pragma: no-cache',
                        'priority: u=0, i',
                        'sec-ch-ua: "Not/A)Brand";v="8", "Chromium";v="126", "Google Chrome";v="126"',
                        'sec-ch-ua-mobile: ?0',
                        'sec-ch-ua-platform: "Windows"',
                        'sec-fetch-dest: document',
                        'sec-fetch-mode: navigate',
                        'sec-fetch-site: none',
                        'sec-fetch-user: ?1',
                        'upgrade-insecure-requests: 1',
                        'user-agent: '.$ua
                     );
        
        if(!empty($this->user_agent)){
            curl_setopt($curl, CURLOPT_USERAGENT,$ua);
        }
       
        curl_setopt($curl, CURLOPT_HTTPHEADER, $curl_headers);
        $this->curl_headers = $curl_headers;
        curl_setopt($curl, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($curl, CURLOPT_ENCODING , '');
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST , false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER , false);
        curl_setopt($curl, CURLOPT_TIMEOUT , 0 );
        curl_setopt($curl, CURLOPT_FOLLOWLOCATION, true);
        
        $get_proxy = $this->proxy_list;
        $get_proxy_type = $this->proxy_type;
        
        if(!empty($get_proxy)){
            $use_proxy =  $this->pick_a_proxy($get_proxy);
            $proxyIP = 'http://'.$use_proxy[0];
            $proxy_user = $use_proxy[1];
            
            if(!empty($get_proxy_type)){
                curl_setopt($curl, CURLOPT_PROXYTYPE, $get_proxy_type);
            }
            curl_setopt($curl, CURLOPT_PROXY, $proxyIP);       
            curl_setopt($curl, CURLOPT_PROXYUSERPWD, "$proxy_user");
        }
        
        $this->curl = $curl;
        return $this->curl;
    }        
    
    public function pick_a_proxy($proxyies) {
        
          $proxy = explode(":", $proxyies);
          $proxy = array( $proxy[0] . ":" . $proxy[1],  $proxy[2] . ":" . $proxy[3], isset($proxy[4]) ?  (int) $proxy[4] : 0 );
          return $proxy;
    }
    
    public function close_curl() {
        
        if ($this->curl)
        {
            curl_close($this->curl);
            $this->curl = null;
        }

    }

    public function get_cookie_from_header($header){
        $header = str_replace("'self'",'',$header);
        $headers = array();
        $cookie = array();
        $headersTmpArray = explode( "\r\n" , $header );
        
        $j=0;
        for ($i=0; $i<count($headersTmpArray); ++$i )
        {        
            if ( strlen( $headersTmpArray[$i] ) > 0 )
            {           
                if ( strpos( $headersTmpArray[$i] , ":" ) )
                {
                        $headerName = substr( $headersTmpArray[$i] , 0 , strpos( $headersTmpArray[$i] , ":" ) );
                        $headerValue = substr( $headersTmpArray[$i] , strpos( $headersTmpArray[$i] , ":" )+1 );
                    
                        $headers[$headerName] = $headerValue;
                        if (stripos($headerName, 'Set-Cookie') !== false) {
                            $pos = stripos($headerValue, 'Path=/');
                            if ($pos !== false) {  
                                $headerValue = substr($headerValue, 0, $pos);
                                $pos = stripos($headerValue, 'Max-Age=');
                                if ($pos !== false) {  
                                    $headerValue = substr($headerValue, 0, $pos);
                                }
                            }
                            $cookie[$headerName][$j] = trim($headerValue);
                        }                
                }
            }
            $j++;
        }

        $send_cookie= '';
        
        if(!empty($cookie)){
            $cookie = array_change_key_case($cookie);
            $send_cookie = $cookie[strtolower('Set-Cookie')];
        }
        return $send_cookie;
    }

    public function get_hawk_credentials_guzzle($header,$old_cookie=NULL,$old_hawk_details=NULL){

            $original_page_cookie = $header;
            
            // get hawk details
            $find_cookie = '';
            $hawk_details = array();

            $find_cookies = array_filter($original_page_cookie, function($value) {
                return stripos($value, 'SH_BAU=') !== false;
            });
            if(!empty($find_cookies)){
                foreach($find_cookies as $find_cookie){
                    $find_cookie = str_replace('SH_BAU=','',$find_cookie);
                    if(stripos($find_cookie,';') !== false){
                        $find_cookie = substr($find_cookie, 0, strpos($find_cookie, ";"));
                    }
                }
                $get_hawk_details= (urldecode($find_cookie));
                $hawk_details= json_decode($get_hawk_details,true);
            } 
            else{
                $original_page_cookie = $old_cookie;
                $hawk_details = $old_hawk_details;
            }

            return array('original_page_cookie'=>$original_page_cookie,'hawk_details'=>$hawk_details);     
    }
    
    public function get_hawk_credentials_curl($header,$old_cookie=NULL,$old_hawk_details=NULL){

            $original_page_cookie = $this->get_cookie_from_header($header);
            
            // get hawk details
            $find_cookie = '';
            $hawk_details = array();

            $find_cookies = array_filter($original_page_cookie, function($value) {
                return stripos($value, 'SH_BAU=') !== false;
            });
            if(!empty($find_cookies)){
                foreach($find_cookies as $find_cookie){
                    $find_cookie = str_replace('SH_BAU=','',$find_cookie);
                    $find_cookie = str_replace(';','',$find_cookie);
                }
                $get_hawk_details= (urldecode($find_cookie));
                $hawk_details= json_decode($get_hawk_details,true);
            } 
            else{
                $original_page_cookie = $old_cookie;
                $hawk_details = $old_hawk_details;
            }

            return array('original_page_cookie'=>$original_page_cookie,'hawk_details'=>$hawk_details);     
    }
    
    public function handle()
    {
        ini_set('memory_limit', '-1');
        
        $url = trim($this->data['url']);
        $id = $this->data['id'];
        
        $eid = array();
        $event_id = '';
        if (!preg_match('/event\/(\d+)\/?/i', $url, $eid)) {}          
        $event_id = array_key_exists(1,$eid) ? $eid[1] : '';
        
        if(empty($event_id)){
            $curl_getinfo = array();
            $curl_getinfo['http_code'] = 0;
            MarketplaceUrl::failed_save_data($id,$curl_getinfo);

            return false;
        }
                    
        $http_code = 0;
        $header = array();
        $html = '';
        
        try{
            $client = new Client(array('verify' => false,'timeout' => 15));
            $res = $client->get($url);
            $http_code =  $res->getStatusCode();
            $header = $res->getHeaders();
            $header = $header['Set-Cookie'];
            $html = $res->getBody();
        }        
        catch (RequestException $e) {
            if ($e->hasResponse()) {
                $header = $e->getResponse()->getheaders();
                $header = $header['Set-Cookie'];
                $http_code = $e->getCode();
                
                if(!in_array($http_code,[200,404])){
                    $curl_getinfo = array();
                    $curl_getinfo['http_code'] = $http_code;
                    MarketplaceUrl::failed_save_data($id,$curl_getinfo);
                    
                    return false;
                }
                $html = $e->getResponse();
            }            
        }      
                
        $get_hawk_details = $this->get_hawk_credentials_guzzle($header);
        $original_page_cookie = $get_hawk_details['original_page_cookie'];
        $hawk_details = $get_hawk_details['hawk_details'];
        
        $main_page_cookie = $original_page_cookie;
        $main_page_hawk = $hawk_details;
        
        $title='';  
        $place='';  
        $time=''; 
        
        $results =  array(
            'listing'=>array(),
            'totalListings' => 0,
            'totalTickets' => 0,
            'start'=> 0,
            "rows"=> 0,
        );       
       
        $currency = '';
        $currency_amount = 0;

        if(!empty($hawk_details)){
            $dom = new \DomDocument();
            @$dom->loadHTML($html);
            $xpath = new \DOMXPath($dom);            
    
            $script_nodes = $xpath->query("//script[contains(.,'window.__INITIAL_STATE__')]");
            $script_text = '';
            $script_text_arr = [];
            if ($script_nodes->length){
                $script_text = $script_nodes->item(0)->textContent;
                $script_text = str_replace('window.__INITIAL_STATE__=','',$script_text);
                $script_text_arr = json_decode($script_text,true);
            }

            if(isset($script_text_arr['event'])){
                $title = array_key_exists('name',$script_text_arr['event']) ? $script_text_arr['event']['name'] : '';
                $currency = array_key_exists('currencyCode',$script_text_arr['event']) ? $script_text_arr['event']['currencyCode'] : '';
                $time = array_key_exists('eventDateUTC',$script_text_arr['event']) ? $script_text_arr['event']['eventDateUTC'] : '';
                $time = date('Y-m-d H:i:s',strtotime($time));
                
                if(isset($script_text_arr['event']['venue'])){
                    $place = $script_text_arr['event']['venue']['name'].', '.$script_text_arr['event']['venue']['locality'].', '.$script_text_arr['event']['venue']['state'];
                }
            }
            
            $no_ticket_nodes = $xpath->query("//h1[contains(@class,'NoTicketsAvailable__header')]");
            if($no_ticket_nodes->length == 0){

                if(!empty($title) && $currency != 'GBP' && $http_code != 404){
                    $currency_url = 'https://www.stubhub.ie/bfx/api/fx/exchange/v2/daily?from='.$currency.'&to=GBP';
                    $res = $client->get($currency_url);
                    $currency_html = $res->getBody();
                    $currency_json = $currency_html->getContents();
                    
                    $currency_json = json_decode($currency_json,true);
                    $currency_amount = $currency_json[0]['amount'];
                }
                
                $start = 0;
                $_req =  0;
                $_totalListings = 0;
                $ticktes_json = array();
        
                $parse_url= parse_url($url);                   
                $host=$parse_url['scheme'].'://'.$parse_url['host'];
            
                if(!empty($title) && $http_code != 404){
                    $curl = curl_init();
                    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST , false);
                    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER , false);
                    curl_setopt($curl, CURLOPT_RETURNTRANSFER , true);
                    curl_setopt($curl, CURLOPT_FOLLOWLOCATION , true);
                    while(1) {
                    
                        $request_url = $host."/bfx/api/search/inventory/v2/listings?additionalPricingInfo=true&allSectionZoneStats=true&edgeControlEnabled=true&eventLevelStats=true&eventPricingSummary=true&listingAttributeCategorySummary=true&pricingSummary=true&quantitySummary=true&sectionStats=true&shstore=14&start=".$start."&valuePercentage=false&zoneStats=true&scoreVersion=v2&eventId=".$event_id."&quantity=&sort=price%20asc%2C%20value%20desc&priceType=nonBundledPrice&listingAttributeCategoryList=&excludeListingAttributeCategoryList=&deliveryTypeList=&sectionIdList=&zoneIdList=&pricemin=&pricemax=&listingRows=&rows=500"; 
                        
                        // Create a set of Hawk credentials
                        $credentials = new \Dflydev\Hawk\Credentials\Credentials(
                            $hawk_details['key'],  // shared key
                            $hawk_details['algorithm'],    // default: sha256
                            $hawk_details['id']      // identifier, default: null
                        );
        
                        // Create a Hawk client
                        $client = \Dflydev\Hawk\Client\ClientBuilder::create()->build();

                        // Create a Hawk request based on making a POST request to a specific URL
                        // using a specific user's credentials. Also, we're expecting that we'll
                        // be sending a payload of 'hello world!' with a content-type of 'text/plain'.
                        $request = $client->createRequest(
                            $credentials,
                            $request_url,
                            'GET',
                            []
                        );
                        
                        curl_setopt($curl, CURLOPT_URL, $request_url);        
                        curl_setopt($curl, CURLOPT_HEADER, 1);
            
                        curl_setopt($curl, CURLOPT_HTTPHEADER, array(
                          strtolower($request->header()->fieldName()) . ': ' . $request->header()->fieldValue(),
                          'accept: application/json',
                          'cookie: '.implode('; ',$original_page_cookie),
                        ));
                    
                        $str_json=curl_exec($curl);                
                        $curl_getinfo = curl_getinfo($curl);
                        $errno  = curl_errno($curl);
                        $curl_error = curl_error($curl);       
                        
                        $header_size = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
                        $header = substr($str_json, 0, $header_size);
                        $str_json = substr($str_json, $header_size);  
                        
                        if($errno ||  !isset($curl_getinfo['http_code']) || !in_array($curl_getinfo['http_code'],[200,404])){
                            break;
                        }
        
                        $arr_json = @json_decode($str_json, true);
                        if ( !$arr_json) {
                            break;
                        }

                        if ( $start == 0 ){
                            $ticktes_json=  $arr_json;
                        }
                        else{
                            if ($arr_json['rows'] > 0){
                                if(array_key_exists('listing',$arr_json)){
                                    $ticktes_json['listing'] = array_merge($ticktes_json['listing'], $arr_json['listing']);
                                }
                            }
                        }
                        
                        if ($arr_json['rows'] == 0){
                            break;                
                        }
                        
                        $totalListings = $arr_json['totalListings'];
                        if(array_key_exists('listing',$ticktes_json) && count($ticktes_json['listing']) == $totalListings){
                            break;
                        }

                        // get hawk details
                        $get_hawk_details = $this->get_hawk_credentials_curl($header,$main_page_cookie,$main_page_hawk);
                        $original_page_cookie = $get_hawk_details['original_page_cookie'];
                        $hawk_details = $get_hawk_details['hawk_details'];
        
                        $start = $start+500;
                        $_req++;
                    }
                }

                $results =  array(
                            'listing'=>array(),
                            'totalListings' => array_key_exists('totalListings',$ticktes_json) ? $ticktes_json['totalListings'] : 0,
                            'totalTickets' => array_key_exists('totalTickets',$ticktes_json) ? $ticktes_json['totalTickets'] : 0,
                            'start'=> array_key_exists('start',$ticktes_json) ? $ticktes_json['start'] : 0,
                            "rows"=> array_key_exists('totalListings',$ticktes_json) ? $ticktes_json['totalListings'] : 0,
                        );
                        
                if(array_key_exists('listing',$ticktes_json) && !empty($ticktes_json['listing'])){
            
                    foreach ($ticktes_json['listing'] as $key => $value) {         
                          $listing = array();
                          
                          if($currency != 'GBP' && $currency_amount > 0){
                              $amount=0;
                              if(array_key_exists('price',$value)){
                                  $amount = round($value['price']['amount']*$currency_amount);  
                              }
                              $price = array("amount"=>$amount,"currency"=>'GBP');
                          }
                          else{
                              $price = array_key_exists('price',$value) ? $value['price'] : array("amount"=>0,"currency"=>'');   
                          }
                      
                          $listing['price'] = $price;
                          $listing['sectionId'] = array_key_exists('sectionId',$value) ? $value['sectionId'] : '';
                          $sectionName = '';
                          if(array_key_exists('sectionName',$value)){
                            $sectionName = str_replace("'", "", $value['sectionName']);
                            $sectionName = str_replace('"', "", $sectionName);
                          }
                          $listing['sectionName'] = trim($sectionName);
                          $listing['splitVector'] = array_key_exists('splitVector',$value) ? $value['splitVector'] : array();
                          $listing['deliveryTypeList'] = array_key_exists('deliveryTypeList',$value) ? $value['deliveryTypeList'] : array(1);
                          
                          $results['listing'][]  = $listing;          
                    }
                }
            }
        }
        
        if(!empty($title)){
            $title=str_replace("'", "", $title);
        }
        if(!empty($place)){
            $place=str_replace("'", "", $place);
        }
        if(!empty($time)){
            $time=str_replace("'", "", $time);
        }

        $avail = array();       
        $avail['title']   = trim($title);
        $avail['place']   = trim($place);
        $avail['time']    = trim($time);
        $avail['_time']   = time() - date("Z");
        $avail['tickets'] =  array();
        $avail['tickets'] = $results;
        
        $update_data = array();
        $update_data['tickets']=json_encode($avail);
        $update_data['event_id'] = $event_id;
        $update_data['event_title']=$avail['title'];
        $update_data['event_place']=$avail['place'];
        
        if(stripos($time,'1970-01-01') === false){
            $update_data['scrap_event_date'] = $time;
        }   
        
        MarketplaceUrl::save_scraping_data($id,$update_data);

    }    
}            
