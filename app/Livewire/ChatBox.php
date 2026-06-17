<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use App\Models\Message;
use App\Events\MessageSent;
use App\Events\UserTyping;

class ChatBox extends Component
{

    public $users = [];

    public $id;

    public $selectedUser = null;

    public $messages = [];

    public $message = '';

    public $typingUser = '';



    public function mount()
    {
        $this->id = auth()->id();

        $this->users = User::where(
            'id',
            '!=',
            auth()->id()
        )->get();
    }





    public function selectUser($id)
    {

        $this->selectedUser = User::find($id);

        $this->loadMessages();

    }





    public function loadMessages()
    {

        if(!$this->selectedUser)
        {
            return;
        }


        $this->messages = Message::where(function($query){

    $query->where('sender_id', auth()->id())
    ->where('receiver_id', $this->selectedUser->id);

})
->orWhere(function($query){

    $query->where('sender_id', $this->selectedUser->id)
    ->where('receiver_id', auth()->id());

})
->orderBy('id')
->get();


    }







    public function sendMessage()
    {


        if(
            !$this->message ||
            !$this->selectedUser
        )
        {
            return;
        }



        $newMessage = Message::create([

            'sender_id'=>auth()->id(),

            'receiver_id'=>$this->selectedUser->id,

            'message'=>$this->message

        ]);





        broadcast(
            new MessageSent($newMessage)
        );





        $this->messages->push($newMessage);



        $this->message = '';

    }









    public function typing()
    {

        if(!$this->selectedUser)
        {
            return;
        }



        broadcast(
            new UserTyping(
                auth()->user()->name,
                $this->selectedUser->id
            )
        );

    }







    public function getListeners()
    {

        return [

            "echo-private:chat.".auth()->id().",.message.sent"
                => 'receiveMessage',


            "echo-private:chat.".auth()->id().",.user.typing"
                => 'showTyping',


        ];

    }








    public function receiveMessage($event)
    {

        $this->loadMessages();

    }







    public function showTyping($event)
    {

        $this->typingUser = $event['username'];

    }







    public function render()
    {

        return view('livewire.chat-box');

    }

}