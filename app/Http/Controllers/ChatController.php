<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use App\Models\Group;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
//    public function index() {
//     // All other users
//     $users = User::where('id', '!=', Auth::id())->get();

//     // Fetch unread message counts per user
//     $unreadCounts = Message::where('to_user_id', Auth::id())
//         ->where('is_read', 0)
//         ->selectRaw('from_user_id, COUNT(*) as unread_count')
//         ->groupBy('from_user_id')
//         ->pluck('unread_count', 'from_user_id');

//     $groups = Group::all();

//     return view('chat.index', compact('users', 'groups', 'unreadCounts'));
// }

public function index() {
    $users = User::where('id', '!=', Auth::id())->get();

    // Private chat unread counts
    $unreadCounts = Message::where('to_user_id', Auth::id())
        ->where('is_read', 0)
        ->whereNull('group_id')
        ->selectRaw('from_user_id, COUNT(*) as unread_count')
        ->groupBy('from_user_id')
        ->pluck('unread_count', 'from_user_id');

    // Groups current user is part of
    $groups = Group::whereHas('users', function($q){
        $q->where('user_id', Auth::id());
    })->get();

    // Group unread counts
    $groupUnreadCounts = Message::where('is_read', 0)
        ->whereNotNull('group_id')
        ->whereHas('group.users', function($q){
            $q->where('user_id', Auth::id());
        })
        ->selectRaw('group_id, COUNT(*) as unread_count')
        ->groupBy('group_id')
        ->pluck('unread_count', 'group_id');

    return view('chat.index', compact('users', 'groups', 'unreadCounts', 'groupUnreadCounts'));
}

// public function sendMessage(Request $request) {
//     $request->validate([
//         'to_user_id' => 'required|exists:users,id',
//         'message'    => 'nullable|string',
//         'file'       => 'nullable|file|max:10240', // max 10MB
//     ]);

//     $message = new Message();
//     $message->from_user_id = Auth::id();
//     $message->to_user_id   = $request->to_user_id;
//     $message->group_id     = $request->group_id ?? null;

//     // Always save text if provided
//     if ($request->filled('message')) {
//         $message->message = $request->message;
//     }

//     // Handle file
//     if ($request->hasFile('file')) {
//         $file = $request->file('file');
//         $filePath = $file->store('chat_files', 'public');
//         $originalName = $file->getClientOriginalName();

//         $message->file_path = $filePath;
//         $message->original_filename = $originalName;
//     }

//     $message->save();

//     return response()->json(['status' => 'success']);
// }
public function sendMessage(Request $request) {
    $request->validate([
        'message'    => 'nullable|string',
        'to_user_id' => 'nullable|exists:users,id',
        'group_id'   => 'nullable|exists:groups,id',
        'file'       => 'nullable|file|max:10240',
    ]);

    // Must have either to_user_id or group_id
    if (!$request->to_user_id && !$request->group_id) {
        return response()->json(['status'=>'error','msg'=>'Select a user or group'], 422);
    }

    $message = new Message();
    $message->from_user_id = Auth::id();
    $message->to_user_id   = $request->to_user_id ?? null;
    $message->group_id     = $request->group_id ?? null;
    $message->message      = $request->message ?? null;

    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $message->original_filename = $file->getClientOriginalName();
        $message->file_path = $file->store('chat_files','public');
    }

    $message->save();

    return response()->json(['status'=>'success']);
}

// public function fetchMessages($userId) {
//     $otherUser = User::findOrFail($userId);

//   $messages = Message::with('fromUser')   
//     ->where(function ($q) use ($userId)  {
//             $q->where('from_user_id', Auth::id())
//               ->where('to_user_id', $userId);
//         })
//         ->orWhere(function ($q) use ($userId) {
//             $q->where('from_user_id', $userId)
//               ->where('to_user_id', Auth::id());
//         })
//         ->orderBy('created_at', 'asc')
//         ->get();

//     // Mark read
//     Message::where('from_user_id', $userId)
//         ->where('to_user_id', Auth::id())
//         ->where('is_read', 0)
//         ->update(['is_read' => 1]);

//     // Return only partial view (not full layout)
//     return view('chat.messages', compact('messages'));
// }
// public function fetchMessages($id, $type = 'private') {
//     if ($type === 'group') {
//         $group = Group::findOrFail($id);

//         // Only fetch messages for groups where user belongs
//         if (!$group->users->contains(Auth::id())) {
//             abort(403, 'Access denied');
//         }

//         $messages = Message::with('fromUser')
//             ->where('group_id', $id)
//             ->orderBy('created_at', 'asc')
//             ->get();

//         // Mark group messages as read for current user
//         Message::where('group_id', $id)
//             ->where('is_read', 0)
//             ->where('from_user_id', '!=', Auth::id()) // exclude own messages
//             ->update(['is_read' => 1]);

//     } else {
//         // Private messages
//         $messages = Message::with('fromUser')
//             ->where(function ($q) use ($id)  {
//                 $q->where('from_user_id', Auth::id())
//                   ->where('to_user_id', $id);
//             })
//             ->orWhere(function ($q) use ($id) {
//                 $q->where('from_user_id', $id)
//                   ->where('to_user_id', Auth::id());
//             })
//             ->orderBy('created_at', 'asc')
//             ->get();

//         // Mark private messages read
//         Message::where('from_user_id', $id)
//             ->where('to_user_id', Auth::id())
//             ->where('is_read', 0)
//             ->update(['is_read' => 1]);
//     }

//     return view('chat.messages', compact('messages'));
// }

public function fetchMessages($id, $type = 'private') {
    if ($type === 'group') {
        $group = Group::findOrFail($id);

        // Only fetch messages for groups where user belongs
        if (!$group->users->contains(Auth::id())) {
            abort(403, 'Access denied');
        }

        $messages = Message::with('fromUser')
            ->where('group_id', $id)
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark group messages as read for current user
        Message::where('group_id', $id)
            ->where('is_read', 0)
            ->where('from_user_id', '!=', Auth::id())
            ->update(['is_read' => 1]);

        $isGroupChat = true; // ✅ Pass flag to Blade
    } else {
        // Private messages
        $messages = Message::with('fromUser')
            ->where(function ($q) use ($id)  {
                $q->where('from_user_id', Auth::id())
                  ->where('to_user_id', $id);
            })
            ->orWhere(function ($q) use ($id) {
                $q->where('from_user_id', $id)
                  ->where('to_user_id', Auth::id());
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark private messages read
        Message::where('from_user_id', $id)
            ->where('to_user_id', Auth::id())
            ->where('is_read', 0)
            ->update(['is_read' => 1]);

        $isGroupChat = false; // ✅ Explicitly pass
    }

    return view('chat.messages', compact('messages', 'isGroupChat'));
}


// public function unreadCounts()
// {
//     $userId = auth()->id();

//     $counts = \App\Models\Message::selectRaw('from_user_id, COUNT(*) as unread_count')
//         ->where('to_user_id', $userId)
//         ->where('is_read', false)
//         ->groupBy('from_user_id')
//         ->pluck('unread_count', 'from_user_id');

//     return response()->json($counts);
// }
public function unreadCounts() {
    $userId = auth()->id();

    // Private chat unread
    $privateCounts = Message::where('to_user_id', $userId)
        ->where('is_read', 0)
        ->whereNull('group_id')
        ->selectRaw('from_user_id, COUNT(*) as unread_count')
        ->groupBy('from_user_id')
        ->pluck('unread_count', 'from_user_id');

    // Group chat unread
    $groupCounts = Message::where('is_read', 0)
        ->whereNotNull('group_id')
        ->whereHas('group.users', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->selectRaw('group_id, COUNT(*) as unread_count')
        ->groupBy('group_id')
        ->pluck('unread_count', 'group_id');

    // Merge into single response with "u_" prefix for users and "g_" prefix for groups
    $counts = [];

    foreach ($privateCounts as $userIdKey => $count) {
        $counts['u_'.$userIdKey] = $count;
    }

    foreach ($groupCounts as $groupIdKey => $count) {
        $counts['g_'.$groupIdKey] = $count;
    }

    return response()->json($counts);
}

// public function unreadCounts() {
//     $userId = auth()->id();

//     // Private chat unread
//     $privateCounts = Message::where('to_user_id', $userId)
//         ->where('is_read', 0)
//         ->whereNull('group_id')
//         ->selectRaw('from_user_id, COUNT(*) as unread_count')
//         ->groupBy('from_user_id')
//         ->pluck('unread_count', 'from_user_id');

//     // Group chat unread
//     $groupCounts = Message::where('is_read', 0)
//         ->whereNotNull('group_id')
//         ->whereHas('group.users', function($q) use($userId){
//             $q->where('user_id', $userId);
//         })
//         ->selectRaw('group_id, COUNT(*) as unread_count')
//         ->groupBy('group_id')
//         ->pluck('unread_count', 'group_id');

//     return response()->json([
//         'private' => $privateCounts,
//         'groups'  => $groupCounts,
//     ]);
// }

public function markRead($fromUserId)
{
    \App\Models\Message::where('from_user_id', $fromUserId)
        ->where('to_user_id', auth()->id())
        ->where('is_read', false)
        ->update(['is_read' => true]);

    return response()->json(['status' => 'ok']);
}
public function usersStatus()
{
    $users = User::all()->map(function($user){
        return [
            'id' => $user->id,
            'online' => $user->isOnline(),
            'last_seen' => $user->last_seen ? $user->last_seen->format('d M Y, h:i A') : null,
        ];
    });

    return response()->json($users);
}


public function createGroup(Request $request)
{
    try {
        $request->validate([
            'name' => 'required|string|max:100',
            'users' => 'required|array',
            'users.*' => 'exists:users,id'
        ]);

        // Create group
        $group = Group::create([
            'name' => $request->name,
            'created_by' => Auth::id()
        ]);

        // Attach selected users + creator
        $group->users()->attach(array_merge($request->users, [Auth::id()]));

        return response()->json([
            'status' => 'success',
            'group_id' => $group->id,
            'group_name' => $group->name
        ]);
    } catch (\Throwable $e) {
        // Log full error
        Log::error('CreateGroup failed: '.$e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'input' => $request->all(),
            'user_id' => Auth::id()
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong, check laravel.log'
        ], 500);
    }
}


 public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'users' => 'required|array|min:1',
        ]);

        // Create group
        $group = Group::create([
            'name' => $request->name,
            'created_by' => auth()->id(),
        ]);

        // Attach users
        $group->users()->attach($request->users);

        return response()->json(['status' => 'success', 'group_id' => $group->id]);
    }

    // GroupController.php
public function destroy($id)
{
    $group = Group::findOrFail($id);

    // Optional: check if current user is the group creator
    if ($group->created_by !== auth()->id()) {
        return response()->json(['status' => 'error', 'message' => 'Not authorized'], 403);
    }

    $group->users()->detach();
    $group->delete();
    return response()->json(['status' => 'success']);
}
public function editGroup($id)
{
    $group = Group::with('users')->findOrFail($id);

    if (!$group->users->contains(Auth::id())) {
        return response()->json(['status'=>'error','message'=>'Not authorized'], 403);
    }

    return response()->json([
        'id' => $group->id,
        'name' => $group->name,
        'users' => $group->users->map(fn($u)=>['id'=>$u->id,'name'=>$u->name])
    ]);
}

// public function updateGroup(Request $request, $id)
// {
//     $group = Group::findOrFail($id);

//     if ($group->created_by !== Auth::id()) {
//         return response()->json(['status'=>'error','message'=>'Not authorized'], 403);
//     }

//     $request->validate([
//         'name' => 'required|string|max:100',
//         'users' => 'required|array',
//         'users.*' => 'exists:users,id'
//     ]);

//     $group->update(['name' => $request->name]);
//     $group->users()->sync(array_merge($request->users, [Auth::id()]));

//     return response()->json([
//         'status'=>'success',
//         'group_name'=>$group->name
//     ]);
// }
public function updateGroup(Request $request, Group $group)
{
    if (!$group->users->contains(Auth::id())) {
        return response()->json(['status' => 'error', 'message' => 'Not authorized'], 403);
    }

    // Validate input
    $request->validate([
        'name' => 'required|string|max:255',
        'users' => 'nullable|array',
        'users.*' => 'exists:users,id',
    ]);

    // Update group name
    $group->update(['name' => $request->name]);

    // Ensure creator always stays in the group
    $userIds = $request->input('users', []);
    if ($group->created_by) {
        $userIds[] = $group->created_by;
    }
    $userIds = array_unique($userIds);

    $group->users()->sync($userIds);

    return response()->json([
        'status'  => 'success',
        'message' => 'Group updated successfully',
        'group'   => $group->load('users'),
    ]);
}



// public function updateGroup(Request $request, $id)
// {
//     $group = Group::with('users')->findOrFail($id);

//     // ✅ Allow if the user is in the group
//     if (!$group->users->contains(Auth::id())) {
//         return response()->json(['status'=>'error','message'=>'Not authorized'], 403);
//     }

//     $group->update(['name' => $request->name]);

//     $group->users()->sync(array_merge($request->users, [$group->created_by]));

//     return response()->json([
//         'status' => 'success',
//         'group_name' => $group->name,
//     ]);
// }

}
