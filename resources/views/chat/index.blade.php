@extends('layout')

@section('content')
<!-- Create Group Modal -->
<div class="modal fade" id="createGroupModal" tabindex="-1" aria-labelledby="createGroupLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="createGroupForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="createGroupLabel">Create New Group</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select Users</label>
                        <div class="border rounded p-2" style="max-height:200px; overflow-y:auto;">
                            @foreach($users as $user)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="users[]" value="{{ $user->id }}" id="user{{ $user->id }}">
                                    <label class="form-check-label" for="user{{ $user->id }}">{{ $user->name }}</label>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="groupName" class="form-label fw-bold">Group Name</label>
                        <input type="text" class="form-control" id="groupName" name="name" placeholder="Enter group name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Create Group</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Group Modal -->
<div class="modal fade" id="editGroupModal" tabindex="-1" aria-labelledby="editGroupLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form id="editGroupForm">
            @csrf
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="editGroupLabel">Edit Group</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Group Name</label>
                        <input type="text" class="form-control" name="name" id="editGroupName" required>
                    </div>
                    <div class="row">
                        <!-- Current Members -->
                        <div class="col-md-6">
                            <h6 class="fw-bold">Current Members</h6>
                            <div id="currentMembers" class="border rounded p-2" style="max-height:200px; overflow-y:auto;"></div>
                        </div>
                        <!-- Available Users -->
                        <div class="col-md-6">
                            <h6 class="fw-bold">Available Users</h6>
                            <div id="availableUsers" class="border rounded p-2" style="max-height:200px; overflow-y:auto;">
                                @foreach($users as $user)
                                    <div class="form-check">
                                        <input class="form-check-input edit-user-checkbox" type="checkbox" name="users[]" value="{{ $user->id }}" id="editUser{{ $user->id }}">
                                        <label class="form-check-label" for="editUser{{ $user->id }}">{{ $user->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Chat Container -->
<div class="chat-container row g-0 shadow-lg rounded-3 overflow-hidden" style="height:80vh;">
    <!-- Sidebar -->
    <div class="col-md-4 d-flex flex-column border-end">
        <div class="p-3 bg-success text-white fw-bold d-flex justify-content-between align-items-center">
            Users
            <button class="btn btn-sm btn-light text-success fw-bold" data-bs-toggle="modal" data-bs-target="#createGroupModal">+ Group</button>
        </div>
        <ul class="list-group list-group-flush flex-grow-1 overflow-auto">
            @foreach($users as $user)
                <li class="list-group-item user-chat d-flex justify-content-between align-items-center" data-id="{{ $user->id }}" style="cursor:pointer;">
                    <div class="d-flex align-items-center">
                        <div class="position-relative me-2" style="width:40px; height:40px;">
                            @if($user->profile_photo)
                                <img src="{{ asset('uploads/profiles/'.$user->profile_photo) }}" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;" alt="{{ $user->name }}">
                            @else
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width:40px; height:40px; font-weight:bold;">
                                    {{ strtoupper(substr($user->name,0,1)) }}
                                </div>
                            @endif
                            <span class="status-dot {{ $user->isOnline() ? 'online' : 'offline' }}" data-id="{{ $user->id }}"></span>
                        </div>
                        <div>
                            <strong>{{ $user->name }}</strong><br>
                            <small class="text-muted user-status-text" data-id="{{ $user->id }}">
                                @if($user->isOnline()) Online @else Last seen {{ optional($user->last_seen)->format('d M Y, h:i A') }} @endif
                            </small>
                        </div>
                    </div>
                    <span class="badge bg-success rounded-pill unread-badge d-none" data-id="{{ $user->id }}">0</span>
                </li>
            @endforeach

            <!-- Groups Section -->
            <li class="list-group-item bg-light fw-bold text-secondary mt-2">Groups</li>
            @foreach($groups as $group)
                <li class="list-group-item group-chat d-flex justify-content-between align-items-center" data-id="{{ $group->id }}" style="cursor:pointer;">
                    <div>
                        <strong>{{ $group->name }}</strong><br>
                        <small class="text-muted">{{ $group->users->count() }} members</small>
                    </div>
                    <span class="badge bg-success rounded-pill group-unread-badge d-none" data-id="{{ $group->id }}">0</span>
                </li>
            @endforeach
        </ul>
    </div>

   <!-- Chat Window -->
<!-- Chat Window -->
<div class="col-md-8 d-flex flex-column chat-container position-relative">

    <!-- Chat Header -->
    <div class="p-3 bg-success text-white fw-bold" id="chatHeader">
        Select a user or group to start chatting...
    </div>

    <!-- Messages container -->
    <div id="messages" class="flex-grow-1 overflow-auto p-3" style="background:#f0f2f5;">
        <em class="text-muted">No conversation selected.</em>
    </div>

    <!-- Scroll to bottom button -->
    <button id="scrollBottomBtn">⇩</button>

    <!-- File preview -->
    <div id="filePreview" class="p-2 border-top bg-light text-muted small d-none"></div>

    <!-- Chat input fixed at bottom -->
    <form id="chatForm" action="/send" method="POST" enctype="multipart/form-data" class="d-flex p-2 border-top bg-white align-items-center">
        @csrf
        <input type="hidden" name="to_user_id" id="to_user_id">
        <input type="hidden" name="group_id" id="group_id">
        <div class="input-group flex-grow-1">
            <input type="file" name="file" id="fileInput" class="d-none">
            <textarea name="message" class="form-control" rows="1" placeholder="Type a message..." style="resize:none; border-radius:20px;"></textarea>
            <span class="input-group-text bg-white border-0" style="cursor:pointer;" id="attachIcon">📎</span>
            <button class="btn btn-success rounded-circle ms-2" style="width:45px; height:45px;">➤</button>
        </div>
    </form>
</div>


</div>
@endsection

@push('scripts') 
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    let currentUserId = null;
    let currentGroupId = null;
    let refreshInterval = null;

    const $messages = $("#messages");
    const $scrollBtn = $("#scrollBottomBtn");

    // Scroll to bottom function
    function scrollToBottom() {
        $messages.scrollTop($messages[0].scrollHeight);
    }

    // Show/hide scroll button depending on position
    function updateScrollButton() {
        const nearBottom = ($messages[0].scrollHeight - $messages.scrollTop() - $messages.innerHeight()) < 120;
        $scrollBtn.toggle(!nearBottom);
    }

    // Load messages dynamically
    function loadMessages(scrollToEnd = false) {
        if (!currentUserId && !currentGroupId) return;

        const url = currentUserId ? `/messages/${currentUserId}` : `/messages/${currentGroupId}/group`;

        $.get(url, function(data) {
            const wasNearBottom = ($messages[0].scrollHeight - $messages.scrollTop() - $messages.innerHeight()) < 120;

            $messages.html(data);

            if (scrollToEnd || wasNearBottom) {
                scrollToBottom();
            }

            updateScrollButton();
        });
    }

    // Scroll button click handler
    $scrollBtn.on("click", function() {
        scrollToBottom();
        $(this).hide();
    });

    // User manually scrolling
    $messages.on("scroll", function() {
        updateScrollButton();
    });

    // Auto-refresh messages every 3 seconds
    refreshInterval = setInterval(loadMessages, 3000);

    // ---- Select user chat ----
    $(document).on("click", ".user-chat", function() {
        currentUserId = $(this).data("id");
        currentGroupId = null;

        $("#to_user_id").val(currentUserId);
        $("#group_id").val("");
        $("#chatHeader").text("Chat with " + $(this).find("strong").text());

        loadMessages(true);

        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(loadMessages, 3000);
    });

    // ---- Select group chat ----
    $(document).on("click", ".group-chat", function() {
        currentGroupId = $(this).data("id");
        currentUserId = null;

        $("#group_id").val(currentGroupId);
        $("#to_user_id").val("");
        let groupName = $(this).find("strong").text();
        $("#chatHeader").html(`
            Group: ${groupName}
            <div class="float-end">
                <button class="btn btn-sm btn-warning me-1" id="editGroupBtn" data-id="${currentGroupId}">✎ Edit</button>
            </div>
        `);

        loadMessages(true);

        if (refreshInterval) clearInterval(refreshInterval);
        refreshInterval = setInterval(loadMessages, 3000);
    });

    // ---- File attachment ----
    $(document).on("click", "#attachIcon", function() {
        $("#fileInput").click();
    });

    $("#fileInput").on("change", function() {
        let file = this.files[0];
        if (file) {
            let ext = file.name.split('.').pop().toUpperCase();
            $("#filePreview").text(`📎 ${file.name} (${ext})`).removeClass("d-none");
        } else {
            $("#filePreview").addClass("d-none").text("");
        }
    });

    // ---- Send message ----
    // $("#chatForm").on("submit", function(e) {
    //     e.preventDefault();

    //     if (!currentUserId && !currentGroupId) {
    //         alert("Select a user or group first.");
    //         return;
    //     }

    //     let formData = new FormData(this);

    //     $.ajax({
    //         url: "/send",
    //         method: "POST",
    //         data: formData,
    //         processData: false,
    //         contentType: false,
    //         success: function(res) {
    //             if (res.status === "success") {
    //                 $("textarea[name=message]").val("");
    //                 $("#fileInput").val("");
    //                 $("#filePreview").addClass("d-none").text("");
    //                 loadMessages(true);
    //             }
    //         },
    //         error: function(xhr) {
    //             alert("Error sending message: " + xhr.responseText);
    //         }
    //     });
    // });

    // ---- Send message on form submit ----
$("#chatForm").on("submit", function(e) {
    e.preventDefault();
    sendMessage();
});

// ---- Send message on Enter key ----
$("textarea[name=message]").on("keydown", function(e) {
    if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault(); // prevent new line
        sendMessage();
    }
});

// ---- Function to send message ----
function sendMessage() {
    if (!currentUserId && !currentGroupId) {
        alert("Select a user or group first.");
        return;
    }

    let formData = new FormData($("#chatForm")[0]);

    $.ajax({
        url: "/send",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            if (res.status === "success") {
                $("textarea[name=message]").val("");
                $("#fileInput").val("");
                $("#filePreview").addClass("d-none").text("");
                loadMessages(true);
            }
        },
        error: function(xhr) {
            alert("Error sending message: " + xhr.responseText);
        }
    });
}


    // ---- Update user status ----
    function updateUserStatus() {
        $.get("{{ route('users.status') }}", function(data) {
            data.forEach(user => {
                const dot = $(`.status-dot[data-id='${user.id}']`);
                const text = $(`.user-status-text[data-id='${user.id}']`);
                if (dot.length) dot.removeClass("online offline").addClass(user.online ? "online" : "offline");
                if (text.length) text.text(user.online ? "Online" : (user.last_seen ? "Last seen " + user.last_seen : "Offline"));
            });
        });
    }
    setInterval(updateUserStatus, 5000);

    // ---- Load unread counts ----
    function loadUnreadCounts() {
        $.get("/unread-counts", function(counts) {
            $(".unread-badge").each(function() {
                let id = $(this).data("id");
                let count = counts[id] || 0;
                $(this).toggleClass("d-none", count === 0).text(count);
            });

            $(".group-unread-badge").each(function() {
                let id = $(this).data("id");
                let count = counts[id] || 0;
                $(this).toggleClass("d-none", count === 0).text(count);
            });
        });
    }
    setInterval(loadUnreadCounts, 5000);
    loadUnreadCounts();

    // ---- Create group ----
    $("#createGroupForm").on("submit", function(e) {
        e.preventDefault();

        if ($("input[name='users[]']:checked").length === 0) {
            alert("Please select at least one user.");
            return;
        }

        $.post("{{ route('groups.create') }}", $(this).serialize())
            .done(function(res) {
                if (res.status === "success") {
                    $("#createGroupModal").modal('hide');
                    $(".list-group").append(`
                        <li class="list-group-item group-chat d-flex justify-content-between align-items-center" data-id="${res.group_id}">
                            <strong>${res.group_name}</strong>
                            <span class="badge bg-success rounded-pill group-unread-badge d-none" data-id="${res.group_id}">0</span>
                        </li>
                    `);
                    $("#createGroupForm")[0].reset();
                    alert("Group created successfully!");
                }
            }).fail(function(xhr) {
                alert("Error creating group: " + xhr.responseText);
            });
    });

    // ---- Edit group ----
    $(document).on("click", "#editGroupBtn", function() {
        let groupId = $(this).data("id");

        $.get(`/groups/${groupId}/edit`, function(res) {
            if (res.status === "error") {
                alert(res.message);
                return;
            }

            $("#editGroupForm").data("id", res.id);
            $("#editGroupName").val(res.name);
            $(".edit-user-checkbox").prop("checked", false);
            $("#currentMembers").empty();

            res.users.forEach(u => {
                $(`#editUser${u.id}`).prop("checked", true);
                $("#currentMembers").append(`
                    <div class="d-flex justify-content-between align-items-center mb-1 member-row" data-id="${u.id}">
                        <span>${u.name}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-user-btn" data-id="${u.id}">🗑 Remove</button>
                    </div>
                `);
            });

            $("#editGroupModal").modal("show");
        });
    });

    // ---- Remove user from group ----
    $(document).on("click", ".remove-user-btn", function() {
        let id = $(this).data("id");
        $(`#editUser${id}`).prop("checked", false);
        $(this).closest(".member-row").remove();
    });

    // ---- Save group changes ----
    $("#editGroupForm").on("submit", function(e) {
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: `/groups/${id}`,
            method: "PUT",
            data: $(this).serialize(),
            success: function(res) {
                if (res.status === "success") {
                    alert(res.message);
                    $("#editGroupModal").modal("hide");
                    location.reload();
                }
            },
            error: function(xhr) {
                alert("Error: " + xhr.responseText);
            }
        });
    });

    // ---- Delete group ----
    $(document).on("click", "#deleteGroupBtn", function() {
        if (!confirm("Are you sure you want to delete this group?")) return;

        let id = $(this).data("id");

        $.ajax({
            url: `/groups/${id}`,
            type: "DELETE",
            data: { _token: "{{ csrf_token() }}" },
            success: function(res) {
                if (res.status === "success") {
                    $(`.group-chat[data-id='${id}']`).remove();
                    $("#chatHeader").text("Select a user or group to start chatting...");
                    $messages.html("<em class='text-muted'>No conversation selected.</em>");
                }
            }
        });
    });
});
</script>
@endpush

 
 <style>
.chat-container {
    height: 80vh;
    display: flex;
    flex-direction: column;
    border: 1px solid #ddd;
    border-radius: 8px;
    position: relative;
}

#messages {
    flex: 1 1 auto;
    overflow-y: auto;
    padding: 10px;
    background: #f5f5f5;
    border-radius: 0 0 0 0;
    scroll-behavior: smooth;
}

/* Chat input fixed */
#chatForm {
    flex-shrink: 0;
    background: #fff;
    padding: 10px;
    border-top: 1px solid #ccc;
    display: flex;
    align-items: center;
    position: sticky;
    bottom: 0;
    z-index: 5;
}

/* Scroll button */
#scrollBottomBtn {
    position: absolute;
    bottom: 70px;
    right: 20px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: #25D366;
    color: #fff;
    font-size: 18px;
    display: none;
    z-index: 10;
}
#scrollBottomBtn:hover {
    background: #128C7E;
}
/* Status dot */
.status-dot {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid #fff;
}

.status-dot.online { background: #28a745; }
.status-dot.offline { background: #dc3545; }
</style>