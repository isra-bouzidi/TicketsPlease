<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Ticket;


class TicketController extends Controller
{
    public function index() {
        return Ticket::with('user')->paginate(15);
    }

    public function show(Ticket $ticket) {
        return $ticket->load('user');
    }

    public function store(Request $request) {
        // Logique création
    }

    public function update(Request $request, Ticket $ticket) {
        // Logique mise à jour
    }

    public function destroy(Ticket $ticket) {
        // Logique suppression
    }
}