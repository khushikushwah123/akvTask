<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{Event,BookEvent};
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function bookings(Request $request){
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'tickets_booked' => 'required|min:1'
        ]);

        $event = Event::find($request->event_id);

        if($request->tickets_booked > $event->available_tickets){
            return response(['status'=>false,'message'=>'Not enough tickets available.']);
        }

        try{
            DB::transaction(function () use ($request,$event) {
                $insert = new BookEvent;
                $insert->user_id = $request->user()->id;
                $insert->event_id = $request->event_id;
                $insert->tickets_booked = $request->tickets_booked;
                $insert->save();

                $event->decrement('available_tickets',$request->tickets_booked);
            });

            return response()->json(['status'=>true,'message'=>'Book event successfully.']);
        }catch(Exception $e){
            return response()->json(['status'=>false,'message'=>'Book event failed.']);
        }
    }
}
