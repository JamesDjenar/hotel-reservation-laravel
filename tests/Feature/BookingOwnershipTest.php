<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingOwnershipTest extends TestCase
{
    use RefreshDatabase;
    public function test_buyer_cannot_view_another_buyers_booking(): void
    {
        $owner = User::create(['name'=>'Owner','email'=>'owner@test.local','password'=>'password','role'=>'buyer']);
        $other = User::create(['name'=>'Other','email'=>'other@test.local','password'=>'password','role'=>'buyer']);
        $type = RoomType::create(['name'=>'Test','base_price'=>100000,'capacity'=>2]);
        $room = Room::create(['room_type_id'=>$type->id,'room_number'=>'T01','floor'=>1,'price_per_night'=>100000,'capacity'=>2,'status'=>'available']);
        $booking = Booking::create(['booking_code'=>'TEST-001','user_id'=>$owner->id,'room_id'=>$room->id,'check_in'=>now()->addDays(2)->toDateString(),'check_out'=>now()->addDays(3)->toDateString(),'guests'=>1,'nights'=>1,'total_price'=>100000,'status'=>'pending_payment']);
        $this->actingAs($other)->get(route('buyer.bookings.show',$booking))->assertForbidden();
    }
}
