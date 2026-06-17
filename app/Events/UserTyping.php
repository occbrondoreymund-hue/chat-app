<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class UserTyping implements ShouldBroadcastNow
{

    public function __construct(
        public $username,
        public $receiverId
    ){}



    public function broadcastOn()
    {
        return [

            new PrivateChannel(
                'chat.'.$this->receiverId
            )

        ];
    }



    public function broadcastAs()
    {
        return 'user.typing';
    }



    public function broadcastWith()
    {

        return [

            'username'=>$this->username

        ];

    }

}