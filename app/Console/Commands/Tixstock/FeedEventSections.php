<?php

namespace App\Console\Commands\Tixstock;

use App\Models\Tixstock\TixstockEventSection;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FeedEventSections extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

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
        $apiToken = '9f7a5f8eaa542e752e4deb00d6';
        $viagogo_event_id = '';
        

        $response = Http::withToken($apiToken)
            ->get('https://pf.tixstock.com/v1/venues/feed', [
                'event_id' => '01jaffztdgyms49kv5a9rm1bjy'
            ]);

        if ($response->failed()) {
            $this->error('Failed to fetch data from API.');
            return Command::FAILURE;
        }

        $data = $response->json()['data'][0];
        $venue = $data['name'];
        $city = $data['city'];
        $events = $data['events'][0];
        $event_name = $events['name'];
        $venue_details = $events['venue_details'];

        foreach ($venue_details as $category) {
            $category_name = $category['name'];
            $sections = $category['sections'];

            foreach ($sections as $key => $section) {
                $this->info("Inserting data: $section | $category_name | $event_name | $city | $venue");

                TixstockEventSection::create([
                    'event_name' => $event_name,
                    'venue' => $venue,
                    'city' => $city,
                    'category' => $category_name,
                    'section' => $section,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'status' => 0, 
                ]);
            }
        }

        $this->info('Data inserted successfully.');
        return Command::SUCCESS;
    }
}
