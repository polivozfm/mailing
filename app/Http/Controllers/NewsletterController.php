<?php

namespace App\Http\Controllers;

use App\Application\Newsletters\CreateNewsletter;
use App\Http\Requests\NewsletterUpsertRequest;
use App\Models\HtmlTemplate;
use App\Models\Newsletter;
use App\Domain\Newsletters\NewsletterStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

final class NewsletterController extends Controller
{
    public function index()
    {
        $newsletters = Newsletter::query()
            ->where('created_by', Auth::id())
            ->latest()
            ->paginate(20);

        return view('newsletters.index', compact('newsletters'));
    }

    public function create()
    {
        $templates = HtmlTemplate::query()
            ->where('created_by', Auth::id())
            ->latest()
            ->get();

        return view('newsletters.create', compact('templates'));
    }

    public function store(NewsletterUpsertRequest $request, CreateNewsletter $useCase)
    {
        $recipients = $this->parseRecipients($request->string('recipients_json'));

        $useCase->execute(
            Auth::id(),
            (int) $request->input('template_id'),
            $request->string('subject'),
            Carbon::parse($request->input('date_send')),
            $recipients
        );

        return redirect()->route('newsletters.index')->with('status', 'Newsletter creada.');
    }

    public function edit(Newsletter $newsletter)
    {
        $this->authorizeOwner($newsletter);
        abort_unless($newsletter->status === NewsletterStatus::Pending->value, 403);

        $templates = HtmlTemplate::query()
            ->where('created_by', Auth::id())
            ->latest()
            ->get();

        return view('newsletters.edit', compact('newsletter','templates'));
    }

    public function update(NewsletterUpsertRequest $request, Newsletter $newsletter)
    {
        $this->authorizeOwner($newsletter);
        abort_unless($newsletter->status === NewsletterStatus::Pending->value, 403);

        $recipients = $this->parseRecipients($request->string('recipients_json'));

        $newsletter->template_id = (int) $request->input('template_id');
        $newsletter->subject = $request->string('subject');
        $newsletter->date_send = Carbon::parse($request->input('date_send'));
        $newsletter->recipients = $recipients;
        $newsletter->total_recipients = count($recipients);
        $newsletter->save();

        return redirect()->route('newsletters.index')->with('status', 'Newsletter actualizada.');
    }

    public function destroy(Newsletter $newsletter)
    {
        $this->authorizeOwner($newsletter);

        if ($newsletter->status !== NewsletterStatus::Pending->value) {
            return back()->withErrors(['newsletter' => 'Solo se permite eliminar newsletters en estado pending.']);
        }

        $newsletter->delete();
        return redirect()->route('newsletters.index')->with('status', 'Newsletter eliminada.');
    }

    private function authorizeOwner(Newsletter $newsletter): void
    {
        abort_unless($newsletter->created_by === Auth::id(), 403);
    }

    /**
     * @return array<int, array{email:string,name?:string|null}>
     */
    private function parseRecipients(string $json): array
    {
        $data = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        if (!is_array($data)) {
            abort(422, 'recipients_json must be an array');
        }

        $out = [];
        foreach ($data as $row) {
            if (!is_array($row) || empty($row['email'])) continue;
            $email = mb_strtolower(trim((string) $row['email']));
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) continue;

            $name = isset($row['name']) ? trim((string) $row['name']) : null;
            $out[] = ['email' => $email, 'name' => $name ?: null];
        }

        if (count($out) === 0) {
            abort(422, 'No valid recipients');
        }

        return $out;
    }
}


