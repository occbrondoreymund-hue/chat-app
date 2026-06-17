<div class="flex h-screen bg-gray-100">


    <!-- USERS -->

    <div class="w-1/3 bg-white border-r">


        <div class="p-4 font-bold text-xl">

            Users

        </div>



        @foreach($users as $user)


        <div
        wire:click="selectUser({{$user->id}})"
        class="p-4 cursor-pointer hover:bg-gray-100">


            <div class="font-semibold">

                {{$user->name}}

            </div>


            <div class="text-sm text-gray-500">

                {{$user->email}}

            </div>


        </div>


        @endforeach


    </div>






    <!-- CHAT AREA -->


    <div class="flex-1 flex flex-col">



        @if($selectedUser)


        <!-- HEADER -->


        <div class="p-4 bg-white border-b">


            Chat with:

            <b>
                {{$selectedUser->name}}
            </b>


        </div>





        <!-- MESSAGES -->


        <div class="flex-1 overflow-y-auto p-5 space-y-3">



            @foreach($messages as $msg)



            @if($msg->sender_id == auth()->id())



            <div class="text-right">


                <div class="inline-block bg-blue-500 text-white px-4 py-2 rounded-lg">


                    {{$msg->message}}


                </div>


            </div>



            @else



            <div>


                <div class="inline-block bg-gray-300 px-4 py-2 rounded-lg">


                    {{$msg->message}}


                </div>


            </div>



            @endif



            @endforeach




            @if($typingUser)


            <div class="text-sm text-gray-500">


                {{$typingUser}}
                is typing...


            </div>


            @endif




        </div>






        <!-- INPUT -->


        <div class="p-4 bg-white border-t flex">



            <input

            wire:model.live="message"

            wire:keydown="typing"

            wire:keydown.enter="sendMessage"


            class="flex-1 border rounded px-3 py-2"


            placeholder="Type message..."

            >





            <button

            wire:click="sendMessage"

            class="ml-2 bg-blue-500 text-white px-5 rounded">


                Send


            </button>



        </div>





        @else



        <div class="flex items-center justify-center h-full">


            Select a user to start chatting


        </div>


        @endif



    </div>



</div>