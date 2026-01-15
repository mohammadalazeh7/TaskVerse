<?php

namespace App\Http\Controllers\Chat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    /**
     * Display the chat list.
     */
    public function index(): View
    {
        return view('chat.index');
    }

    /**
     * Display the chat interface for a specific group.
     *
     * @param  mixed  $group
     * @return \Illuminate\View\View
     */
    public function group($group): View
    {
        return view('chat.group', ['groupId' => $group]);
    }

    /**
     * Send a message to a group.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $group
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendMessage(Request $request, $group)
    {
        // TODO: Implement message sending logic
        
        return back()->with('success', 'Message sent successfully!');
    }
}
