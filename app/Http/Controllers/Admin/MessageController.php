<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\ContactReply;
use App\Models\Contact;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class MessageController extends Controller
{
    /** Inbox: every message sent from the contact section. */
    public function index(Request $request): View
    {
        $filter = in_array($request->query('filter'), ['unread', 'replied'], true)
            ? $request->query('filter')
            : 'all';

        $search = mb_substr(trim((string) $request->query('q', '')), 0, 100);

        $messages = Contact::query()
            ->withCount('replies')
            ->when($search !== '', function ($query) use ($search) {
                $like = '%'.$search.'%';

                $query->where(fn ($q) => $q
                    ->where('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('organization', 'like', $like)
                    ->orWhere('message', 'like', $like));
            })
            ->when($filter === 'unread', fn ($query) => $query->whereNull('read_at'))
            ->when($filter === 'replied', fn ($query) => $query->has('replies'))
            ->latest()
            ->latest('id') // same-second messages stay in a stable order
            ->paginate(10)
            ->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'filter' => $filter,
            'search' => $search,
            'stats' => [
                'total' => Contact::count(),
                'unread' => Contact::whereNull('read_at')->count(),
                'replied' => Contact::has('replies')->count(),
            ],
        ]);
    }

    /** One message, its reply history and the reply form. */
    public function show(Contact $contact): View
    {
        if ($contact->read_at === null) {
            $contact->forceFill(['read_at' => now()])->save();
        }

        $contact->load(['replies' => fn ($query) => $query->with('user')->latest()]);

        return view('admin.messages.show', ['contact' => $contact]);
    }

    /** Email a reply to the person who sent the message. */
    public function reply(Request $request, Contact $contact): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        try {
            Mail::to($contact->email)->send(
                new ContactReply($contact, $data['subject'], $data['body'])
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'The email could not be sent. Please check the mail settings in .env and try again.');
        }

        $contact->replies()->create([
            'user_id' => $request->user()->id,
            'subject' => $data['subject'],
            'body' => $data['body'],
        ]);

        if ($contact->read_at === null) {
            $contact->forceFill(['read_at' => now()])->save();
        }

        return redirect()
            ->route('dashboard.messages.show', $contact)
            ->with('success', 'Your reply was emailed to '.$contact->email.'.');
    }

    public function destroy(Contact $contact): RedirectResponse
    {
        $contact->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'The message was deleted.');
    }
}
