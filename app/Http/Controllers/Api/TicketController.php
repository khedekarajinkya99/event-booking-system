<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;

class TicketController extends Controller
{
    public function store(Request $request,$event_id)
    {
        return Ticket::create([
            ...$request->all(),
            'event_id'=>$event_id
        ]);
    }

    public function update(Request $r,$id)
    {
        $ticket=Ticket::findOrFail($id);
        $ticket->update($r->all());
        return $ticket;
    }

    public function destroy($id)
    {
        Ticket::destroy($id);
        return ['msg'=>'Deleted'];
    }
}
