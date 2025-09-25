<?php


namespace App\Livewire;

use App\Events\NewMessage;
use App\Models\User;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Chat extends Component
{
    public $users;
    public $selectedUser = null;
    public $messages = [];
    public $newMessage = '';
    public $logginID;

    public function mount()
    {
        $this->users = User::whereNot('id', Auth::id())->get();
        $this->logginID = Auth::id();
    }

    // Select a user to chat with
    public function selectUser($userId)
    {
        $this->selectedUser = User::find($userId);

        $this->messages = Message::where(function($q) use ($userId) {
            $q->where('sender_id', Auth::id())
              ->where('receiver_id', $userId);
        })->orWhere(function($q) use ($userId) {
            $q->where('sender_id', $userId)
              ->where('receiver_id', Auth::id());
        })->get();
    }

    // Send message
    public function sendMessage()
    {
        if (!$this->selectedUser) return;

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $this->selectedUser->id,
            'message' => $this->newMessage,
        ]);

        $this->messages->push($message);
        $this->newMessage = '';

        broadcast(new NewMessage($message))->toOthers();
    }



    public function updatedNewMessage($value)
    {
        $this->dispatch('userTyping', [
                'userId' => $this->logginID,
                'userName' => Auth::user()->name,
                'selectedUserID' => $this->selectedUser->id,
            ]);


    }



    public function getListeners()
    {
        return [
            "echo-private:chat.{$this->logginID},NewMessage" => "newChatMessageNotification"
        ];
    }



    public function newChatMessageNotification($message)
    {
        if ($message['sender_id'] == $this->selectedUser->id) {

            $messageObj = Message::find($message['id']);
            $this->messages->push($messageObj);

        }
    }

    public function render()
    {
        return view('livewire.chat');
    }
}
