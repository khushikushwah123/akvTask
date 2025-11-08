<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function add_event(Request $request){
        $user = $request->user();
        if($user->role != 'admin'){
            return response()->json(['status'=>false,'message'=>'Access Denied']);
        }
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'total_tickets' => 'required|min:1|integer',
        ]);

        $insert = new Event;
        $insert->user_id = $request->user()->id;
        $insert->title = $request->title;
        $insert->description = $request->description;
        $insert->total_tickets = $request->total_tickets;
        $insert->available_tickets = $request->total_tickets;
        $insert->save();

        return response()->json(['status'=>true,'message'=>'Event Created Succcessfully.']);
    }

    public function events(Request $request){
        // $user = $request->user();
        // if($user->role != 'admin'){
        //     return response()->json(['status'=>false,'message'=>'Access Denied']);
        // }
        $events = Event::paginate(10);

        return response()->json(['status'=>true,'message'=>'Event List','data'=>['events'=>$events->items(),'total'=>$events->total(),'lastPage'=>$events->lastPage()]]);
    }

    public function edit_event(Request $request){
        $user = $request->user();
        if($user->role != 'admin'){
            return response()->json(['status'=>false,'message'=>'Access Denied']);
        }
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'title' => 'required',
            'description' => 'required',
            'total_tickets' => 'required|min:1|integer',
        ]);

        $insert = Event::find($request->event_id);
        $insert->title = $request->title;
        $insert->description = $request->description;
        $insert->total_tickets = $request->total_tickets;
        $insert->available_tickets = $request->total_tickets;
        $insert->save();

        return response()->json(['status'=>true,'message'=>'Event updated Succcessfully.']);
    }

    public function event_detail(Request $request){
        // $user = $request->user();
        // if($user->role != 'admin'){
        //     return response()->json(['status'=>false,'message'=>'Access Denied']);
        // }

        $request->validate([
            'event_id' => 'required|exists:events,id',
        ]);

        $insert = Event::find($request->event_id);

        return response()->json(['status'=>true,'message'=>'Event Detail.','data'=>$insert]);
    }

    public function delete_event(Request $request)
    {
        $user = $request->user();
        if($user->role != 'admin'){
            return response()->json(['status'=>false,'message'=>'Access Denied']);
        }

         $request->validate([
            'event_id' => 'required|exists:events,id',
        ]);

        $data = Event::where('id',$request->event_id)->delete();
        return response()->json(['status'=>true,'message'=>'Event Deleted Successfully.']);
    }
}
