<div id="messages">
    @foreach($messages as $msg)
        @php
            $fileName = $msg->original_filename ?? ($msg->file_path ? basename($msg->file_path) : null);
            $fileExt  = $fileName ? strtoupper(pathinfo($fileName, PATHINFO_EXTENSION)) : null;
            $isMe     = $msg->from_user_id == auth()->id();
            $isGroup  = isset($isGroupChat) && $isGroupChat;
        @endphp

        <div class="{{ $isMe ? 'text-end' : 'text-start' }} mb-2">
            @if($msg->fromUser && $msg->fromUser->profile_photo)
                <img src="{{ asset('uploads/profiles/'.$msg->fromUser->profile_photo) }}"
                     class="rounded-circle"
                     style="width:30px; height:30px; object-fit:cover;"
                     alt="{{ $msg->fromUser->name }}">
            @else
                <div class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center"
                     style="width:30px; height:30px; font-weight:bold; font-size:12px;">
                    {{ $isMe ? 'U' : strtoupper(substr($msg->fromUser->name ?? '', 0, 1)) }}
                </div>
            @endif

            <div class="chat-bubble {{ $isMe ? 'chat-bubble-me' : 'chat-bubble-other' }}">
                @if($isGroup && !$isMe && $msg->fromUser)
                    <div class="sender-name">{{ $msg->fromUser->name }}</div>
                @endif

                @if($msg->message)
                    <div class="message-text">{{ $msg->message }}</div>
                @endif

                @if($fileName)
                    <div class="file-attachment">
                        <a href="{{ asset('storage/'.$msg->file_path) }}" target="_blank"
                           class="{{ $isMe ? 'text-white' : '' }}">
                            📎 {{ $fileName }} ({{ $fileExt }})
                        </a>
                    </div>
                @endif

                <span class="timestamp">
                    {{ $msg->created_at->timezone(config('app.timezone'))->format('d M Y, h:i A') }}
                </span>
            </div>
        </div>
    @endforeach
</div>




<style>
#messages {
    padding: 10px;
    background: #edf3fcff; /* WhatsApp-style chat background */
    border-radius: 0 0 8px 8px;
}

/* Common bubble styling */
.chat-bubble {
    display: inline-block;
    max-width: 70%; /* slightly larger for long messages */
    padding: 10px 14px;
    font-size: 14px;
    border-radius: 20px;
    word-wrap: break-word;
    white-space: pre-wrap;
    line-height: 0.1;
    margin-top: 4px;
    position: relative;
    box-shadow: 0 1px 1px rgba(0,0,0,0.1);
}

/* Sent message (right side) */
.chat-bubble-me {
    background-color: #36c069ff; /* WhatsApp green */
    color: #fff;
    border-radius: 20px 20px 0 20px;
    text-align: left;
}

/* Received message (left side) */
.chat-bubble-other {
    background-color: #ffffff;
    color: #000;
    border-radius: 20px 20px 20px 0;
    text-align: left;
    border: 1px solid #ddd;
}

/* Sender name in group chats */
.sender-name {
    font-weight: bold;
    font-size: 12px;
    color: #075E54; /* WhatsApp dark green for names */
    margin-bottom: 4px;
}

/* Message text */
.message-text {
    margin: 0;
    line-height: 1.5;
    word-wrap: break-word;
    font-size: 14px;
}

/* File attachment */
.file-attachment {
    margin-top: 6px;
    font-size: 13px;
    display: block;
    word-break: break-word;
    color: #065f46; /* teal-ish link */
}

.file-attachment a {
    text-decoration: none;
}

.file-attachment a:hover {
    text-decoration: underline;
}

/* Timestamp styling */
.timestamp {
    display: block;
    font-size: 10px;
    color: rgba(0,0,0,0.45);
    margin-top: 4px;
    text-align: right;
}

.chat-bubble-me .timestamp {
    color: rgba(255,255,255,0.7);
}

/* Profile pics or initials */
.text-start img,
.text-end img,
.text-start .rounded-circle,
.text-end .rounded-circle {
    margin-bottom: 2px;
}

.text-end .chat-bubble {
    margin-left: auto; /* align to right */
}

.text-start .chat-bubble {
    margin-right: auto; /* align to left */
}




</style>


