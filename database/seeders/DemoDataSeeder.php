<?php
namespace Database\Seeders;
use App\Models\{Buyer, Vehicle, Container};
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder {
    public function run(): void {
        $buyers = [
            ['company_name'=>'Gulf Motors LLC','contact_name'=>'Ahmed Al-Rashid','email'=>'ahmed@gulfmotors.test','country'=>'ARE','city'=>'Dubai'],
            ['company_name'=>'West Africa Auto Ltd','contact_name'=>'Kwame Asante','email'=>'kwame@waauto.test','country'=>'GHA','city'=>'Accra'],
            ['company_name'=>'Euro Trade Motors','contact_name'=>'Ivan Petrov','email'=>'ivan@eurotrade.test','country'=>'BGR','city'=>'Sofia'],
        ];
        $makes    = ['Toyota','Honda','Ford','Chevrolet','BMW','Hyundai','Kia'];
        $models   = ['Camry','Accord','F-150','Silverado','3 Series','Sonata','Sportage'];
        $statuses = ['pending','in_yard','inspected','in_transit','delivered'];
        $auctions = ['IAAI','Copart','Manheim'];
        $origins  = ['Houston, TX','Los Angeles, CA','Newark, NJ','Savannah, GA'];
        foreach ($buyers as $bd) {
            $buyer = Buyer::firstOrCreate(['email'=>$bd['email']], array_merge($bd,['status'=>'active']));
            for ($i=0;$i<rand(3,6);$i++) {
                $idx = rand(0,count($makes)-1);
                Vehicle::create([
                    'vin'            => strtoupper(substr(md5(uniqid()),0,17)),
                    'stock_number'   => 'AS-'.str_pad(rand(1,99999),5,'0',STR_PAD_LEFT),
                    'buyer_id'       => $buyer->id,
                    'year'           => rand(2018,2023),
                    'make'           => $makes[$idx],
                    'model'          => $models[$idx],
                    'color'          => ['White','Black','Silver','Blue','Red'][rand(0,4)],
                    'mileage'        => rand(5000,150000),
                    'auction_name'   => $auctions[array_rand($auctions)],
                    'purchase_price' => rand(2000,25000),
                    'purchase_date'  => now()->subDays(rand(5,90))->format('Y-m-d'),
                    'origin_location'=> $origins[array_rand($origins)],
                    'destination_port'=> $bd['city'],
                    'has_keys'       => rand(0,1),
                    'has_title'      => rand(0,1),
                    'is_running'     => rand(0,10)>2,
                    'status'         => $statuses[array_rand($statuses)],
                ]);
            }
        }
        foreach ([
            ['Houston, TX','Dubai, UAE','ARE'],
            ['Los Angeles, CA','Accra, Ghana','GHA'],
        ] as $r) {
            Container::firstOrCreate(['container_number'=>'MSCU'.rand(1000000,9999999)],[
                'container_type'      => '40ft',
                'shipping_line'       => ['MSC','Maersk','Hapag-Lloyd'][rand(0,2)],
                'vessel_name'         => ['Atlantic Star','Pacific Eagle'][rand(0,1)],
                'origin_port'         => $r[0],
                'destination_port'    => $r[1],
                'destination_country' => $r[2],
                'etd'                 => now()->addDays(rand(5,30))->format('Y-m-d'),
                'eta'                 => now()->addDays(rand(35,60))->format('Y-m-d'),
                'gate_cutoff'         => now()->addDays(rand(2,10))->format('Y-m-d'),
                'status'              => ['open','loading','in_transit'][rand(0,2)],
                'max_capacity'        => 4,
            ]);
        }
    }
}
