    
<div class="container mt-4">
  <div class="row">

    <!-- Users Sidebar -->
    <div class="col-md-4">
      <div class="list-group shadow-sm" style="max-height: 600px; overflow-y: auto;">
        @foreach($users as $user)
          <a href="#" 
             class="list-group-item list-group-item-action d-flex align-items-center {{ isset($selectedUser) && $selectedUser->id == $user->id ? 'active' : '' }}"
             wire:click.prevent="selectUser({{ $user->id }})">
            <img src="{{ auth()->user()->hasRole('instructor') ? $user->getFirstMediaUrl('instructor-image') :  $user->getFirstMediaUrl('student-image')}}" 
                 class="rounded-circle me-2" width="40" height="40">
            <div>
              <strong>{{ $user->full_name }}</strong>
              <div class="small text-muted">
                {{ optional($user->messages()->latest()->first())->message ?? 'No messages yet' }}
              </div>
            </div>
          </a>
        @endforeach
      </div>
    </div>

    <!-- Chat Window -->
    <div class="col-md-8">
      <div class="card shadow-sm" style="height: 600px; display: flex; flex-direction: column;">
        <!-- Header -->
        <div class="card-header bg-primary text-white">
          @if(isset($selectedUser))
            Chat with {{ $selectedUser->full_name }}
          @else
            Select a user to start chatting
          @endif
        </div>

        <!-- Messages -->
        <div class="card-body flex-grow-1" style="overflow-y: auto;">
          @if(isset($selectedUser))
            @foreach($messages as $msg)
              <div class="d-flex mb-2 {{ $msg->sender_id == auth()->id() ? 'justify-content-end' : 'justify-content-start' }}">
                <div class="p-2 rounded {{ $msg->sender_id == auth()->id() ? 'bg-primary text-white' : 'bg-light' }}">
                  {{ $msg->message }}
                  <div class="small text-muted text-center">{{ $msg->created_at->format('H:i') }}</div>
                </div>
              </div>
            @endforeach
          @endif
        </div>

        <div id="typing-indicator" class="px-4 pb-1 text-secondary text-italic">
          
        </div>

        
        <!-- Footer -->
        @if(isset($selectedUser))
          <div class="card-footer">
            <form wire:submit.prevent="sendMessage" class="d-flex">
              <input type="text" wire:model="newMessage" 
                     class="form-control me-2" placeholder="Type your message..." required>
              <button class="btn btn-primary">Send</button>
            </form>
          </div>
        @endif
      </div>
    </div>

  </div>
</div>



    
<script>

  document.addEventListener('livewire:initialized', () => {
    Livewire.on('userTyping', (event) => {
      window.Echo.private(`chat.${event.selectedUserID}`).whisper("typing", {
        userID: event.userID,
        userName: event.userName
      })
    });

    window.Echo.private(`chat.{{ $logginID }}`).listenForWhisper('typing', (event) => {
      var t = document.getElementById("typing-indicator");

      t.innerText = `${event.userName} is Typing...`;

      setTimeout(() => {
        t.innerText = '';
      }, 2000);
    })
  });

</script>

