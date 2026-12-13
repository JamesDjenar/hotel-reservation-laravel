<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email'=>'admin@hotel.test'], ['name'=>'Administrator Hotel','password'=>Hash::make('password'),'role'=>'admin','phone'=>'081200000001']);
        User::updateOrCreate(['email'=>'staff@hotel.test'], ['name'=>'Staff Hotel','password'=>Hash::make('password'),'role'=>'staff','phone'=>'081200000002']);
        User::updateOrCreate(['email'=>'buyer@hotel.test'], ['name'=>'Pembeli Demo','password'=>Hash::make('password'),'role'=>'buyer','phone'=>'081200000003']);

        $standard = RoomType::firstOrCreate(['name'=>'Standard'], ['description'=>'Kamar nyaman untuk perjalanan singkat.','base_price'=>350000,'capacity'=>2]);
        $deluxe = RoomType::firstOrCreate(['name'=>'Deluxe'], ['description'=>'Kamar lebih luas dengan fasilitas premium.','base_price'=>550000,'capacity'=>2]);
        $family = RoomType::firstOrCreate(['name'=>'Family'], ['description'=>'Kamar luas untuk keluarga.','base_price'=>850000,'capacity'=>4]);
        $amenityNames = ['Wi-Fi','AC','TV','Air Hangat','Sarapan','Pemandangan Kota'];
        $amenities = collect($amenityNames)->mapWithKeys(fn ($name) => [$name => Amenity::firstOrCreate(['name'=>$name])]);
        $rooms = [
            ['type'=>$standard,'number'=>'101','floor'=>1,'price'=>350000,'capacity'=>2,'amenities'=>['Wi-Fi','AC','TV','Air Hangat']],
            ['type'=>$standard,'number'=>'102','floor'=>1,'price'=>375000,'capacity'=>2,'amenities'=>['Wi-Fi','AC','TV']],
            ['type'=>$deluxe,'number'=>'201','floor'=>2,'price'=>550000,'capacity'=>2,'amenities'=>['Wi-Fi','AC','TV','Air Hangat','Sarapan']],
            ['type'=>$deluxe,'number'=>'202','floor'=>2,'price'=>600000,'capacity'=>2,'amenities'=>['Wi-Fi','AC','TV','Air Hangat','Pemandangan Kota']],
            ['type'=>$family,'number'=>'301','floor'=>3,'price'=>850000,'capacity'=>4,'amenities'=>['Wi-Fi','AC','TV','Air Hangat','Sarapan','Pemandangan Kota']],
        ];
        foreach ($rooms as $item) {
            $room = Room::firstOrCreate(['room_number'=>$item['number']], ['room_type_id'=>$item['type']->id,'floor'=>$item['floor'],'price_per_night'=>$item['price'],'capacity'=>$item['capacity'],'description'=>'Kamar '.$item['type']->name.' yang bersih dan nyaman.','status'=>'available']);
            $room->amenities()->syncWithoutDetaching(collect($item['amenities'])->map(fn ($name) => $amenities[$name]->id)->all());
        }
    }
}
