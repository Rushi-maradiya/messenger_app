<div style="overscroll-behavior: none;">
    <div class="fixed w-full bg-green-400 h-16 pt-2 text-white flex justify-between shadow-md"
        style="top:0px; overscroll-behavior: none;"> <!-- back button --> <a href="/dashboard" class="flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="w-12 h-12 my-1 text-green-100 ml-2">
                <path class="text-green-100 fill-current"
                    d="M9.41 11H17a1 1 0 0 1 0 2H9.41l2.3 2.3a1 1 0 1 1-1.42 1.4l-4-4a1 1 0 0 1 0-1.4l4-4a1 1 0 0 1 1.42 1.4L9.4 11z" />
            </svg> </a>
        <div class="my-3 text-green-100 font-bold text-lg tracking-wide"> {{ $user_id->name }} </div> <!-- 3 dots -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon-dots-vertical w-8 h-8 mt-2 mr-2">
            <path class="text-green-100 fill-current" fill-rule="evenodd"
                d="M12 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4zm0 7a2 2 0 1 1 0-4 2 2 0 0 1 0 4z" />
        </svg>
    </div>
    <div class="mt-20 mb-20">
        <div class="mt-20 mb-20">
            @foreach ($messages as $message)
                @if ($message['sender'] != auth()->user()->name)
                    <div class="w-full flex justify-start">
                        <div class="bg-gray-300 mx-4 my-2 p-2 rounded-lg max-w-[70%]"> <b>{{ $message['sender'] }}:</b>
                            {{ $message['message'] }} </div>
                    </div>
                @else
                    <div class="w-full flex justify-end">
                        <div class="bg-green-300 mx-4 my-2 p-2 rounded-lg max-w-[70%] text-right">
                            {{ $message['message'] }} <b>:You</b> </div>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
    <form wire:submit="sendMessage()">
        <div class="fixed w-full flex items-center bg-[#1F1F1F] p-3 bottom-0 left-0">
            <textarea
                class="flex-grow max-w-[80%] py-2 px-4 rounded-full border border-gray-600 bg-[#2B2B2B] text-white resize-none"
                rows="1" wire:model="message" placeholder="Message..." style="outline: none;"></textarea> <button class="ml-3 flex-shrink-0" type="submit" style="outline: none;"> <svg
                    class="text-green-400 w-10 h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                    <path fill="currentColor"
                        d="M476 3.2L12.5 270.6c-18.1 10.4-15.8 35.6 2.2 43.2L121 358.4l287.3-253.2c5.5-4.9 13.3 2.6 8.6 8.3L176 407v80.5c0 23.6 28.5 32.9 42.5 15.8L282 426l124.6 52.2c14.2 6 30.4-2.9 33-18.2l72-432C515 7.8 493.3-6.8 476 3.2z" />
                </svg> </button>
        </div>
    </form>

</div>
