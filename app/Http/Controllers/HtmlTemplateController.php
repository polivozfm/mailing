<?php

namespace App\Http\Controllers;

use App\Application\Templates\CreateHtmlTemplate;
use App\Application\Templates\UpdateHtmlTemplate;
use App\Http\Requests\TemplateUpsertRequest;
use App\Models\HtmlTemplate;
use Illuminate\Support\Facades\Auth;

final class HtmlTemplateController extends Controller
{
    public function index()
    {
        $templates = HtmlTemplate::query()
            ->where('created_by', Auth::id())
            ->latest()
            ->paginate(20);

        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        return view('templates.create');
    }

    public function store(TemplateUpsertRequest $request, CreateHtmlTemplate $useCase)
    {
        $useCase->execute(
            Auth::id(),
            $request->string('name'),
            $request->string('html_raw')
        );

        return redirect()->route('templates.index')->with('status', 'Template creado.');
    }

    public function edit(HtmlTemplate $template)
    {
        $this->authorizeOwner($template);
        return view('templates.edit', compact('template'));
    }

    public function update(TemplateUpsertRequest $request, HtmlTemplate $template, UpdateHtmlTemplate $useCase)
    {
        $this->authorizeOwner($template);

        $useCase->execute(
            $template,
            $request->string('name'),
            $request->string('html_raw')
        );

        return redirect()->route('templates.index')->with('status', 'Template actualizado.');
    }

    public function destroy(HtmlTemplate $template)
    {
        $this->authorizeOwner($template);

        // Control: no borrar si lo usan newsletters processing/sent
        $inUse = $template->newsletters()
            ->whereIn('status', ['processing','sent'])
            ->exists();

        if ($inUse) {
            return back()->withErrors(['template' => 'No se puede eliminar: template en uso por newsletters enviadas/procesando.']);
        }

        $template->delete();
        return redirect()->route('templates.index')->with('status', 'Template eliminado.');
    }

    private function authorizeOwner(HtmlTemplate $template): void
    {
        abort_unless($template->created_by === Auth::id(), 403);
    }
}


