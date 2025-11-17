<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\Customer;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
    public function index()
    {
        $customers = Customer::all(); // Assuming users are customers
        $agents = Employee::all();    // Users who can be assigned tickets

        return view('admin.tickets', compact('customers', 'agents'));
    }

    // Fetch tickets for AJAX
    public function formData()
    {
        try {
            $tickets = Ticket::with(['customer', 'assignee'])->orderBy('created_at','desc')->get();
            return response()->json(['success' => true, 'data' => $tickets]);
        } catch(Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Store or Update Ticket
    public function store(Request $request)
    {
        $request->validate([
            'ticket_id' => 'nullable|exists:tickets,id',
            'customer_id' => 'required|exists:customer,id',
            'subject' => 'required|string',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high',
            'assigned_to' => 'nullable|exists:employees,id'
        ]);

        try {
            if($request->ticket_id) {
                $ticket = Ticket::findOrFail($request->ticket_id);
                $ticket->update($request->only('customer_id','subject','description','priority','assigned_to'));
                $message = "Ticket updated successfully";
            } else {
                $ticket = Ticket::create([
                    'ticket_number' => 'TKT-'.Str::upper(Str::random(6)),
                    'customer_id' => $request->customer_id,
                    'subject' => $request->subject,
                    'description' => $request->description,
                    'priority' => $request->priority,
                    'assigned_to' => $request->assigned_to,
                ]);
                $message = "Ticket created successfully";
            }
            return response()->json(['success' => true, 'message' => $message]);
        } catch(Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Delete ticket
    public function destroy($id)
    {
        try {
            $ticket = Ticket::findOrFail($id);
            $ticket->delete();
            return response()->json(['success' => true, 'message' => 'Ticket deleted successfully']);
        } catch(Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Add Comment
    public function addComment(Request $request)
    {
        $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'comment' => 'required|string'
        ]);

        try {
            $comment = TicketComment::create([
                'ticket_id' => $request->ticket_id,
                'customer_id' => Auth::id(),
                'comment' => $request->comment,
            ]);
            return response()->json(['success' => true, 'message' => 'Comment added', 'data' => $comment]);
        } catch(Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    // Get comments for a ticket
    public function getComments($ticket_id)
    {
        $comments = TicketComment::with('user')->where('ticket_id', $ticket_id)->orderBy('created_at','desc')->get();
        return response()->json(['success' => true, 'data' => $comments]);
    }
}
