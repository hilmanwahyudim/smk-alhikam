<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $filter = (string) $request->query('filter', '');
        $activeFilter = in_array($filter, ['unread', 'read'], true) ? $filter : '';

        $query = ContactMessage::query()->latest('id');

        if ($activeFilter === 'unread') {
            $query->unread();
        } elseif ($activeFilter === 'read') {
            $query->where('is_read', true);
        }

        $messages = $query->paginate(15)->withQueryString();
        $unreadCount = ContactMessage::unread()->count();
        $totalCount = ContactMessage::count();
        $readCount = $totalCount - $unreadCount;

        return view('admin.messages.index', [
            'messages' => $messages,
            'filter' => $activeFilter,
            'unreadCount' => $unreadCount,
            'readCount' => $readCount,
            'totalCount' => $totalCount,
        ]);
    }

    public function toggleRead(ContactMessage $contactMessage): RedirectResponse
    {
        $newState = ! $contactMessage->is_read;

        $contactMessage->update([
            'is_read' => $newState,
            'read_at' => $newState ? now() : null,
        ]);

        $statusMessage = $newState
            ? "Pesan dari {$contactMessage->name} ditandai sudah dibaca."
            : "Pesan dari {$contactMessage->name} ditandai belum dibaca.";

        return back()->with('status', $statusMessage);
    }

    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $senderName = $contactMessage->name;
        $contactMessage->delete();

        return back()->with('status', "Pesan dari {$senderName} berhasil dihapus.");
    }
}
