<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContentRequest;
use App\Http\Requests\UpdateContentRequest;
use App\Models\Content;
use App\Services\ContentService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function __construct(
        protected ContentService $contentService
        )
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $contents = $this->contentService->getUserContents($request->user()->id);

        return view('contents.index', compact('contents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('contents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreContentRequest $request): RedirectResponse
    {
        try {
            $content = $this->contentService->constructAndGenerate(
                $request->user()->id,
                $request->validated()
            );

            return redirect()->route('contents.show', $content)
                ->with('success', 'Content generated successfully!');
        }
        catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Content $content): View
    {
        // Policy handled via route middleware or authorize
        return view('contents.show', compact('content'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Content $content): View
    {
        return view('contents.edit', compact('content'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateContentRequest $request, Content $content): RedirectResponse
    {
        $this->contentService->updateContent($content, $request->validated());

        return redirect()->route('contents.show', $content)
            ->with('success', 'Content updated successfully!');
    }

    /**
     * Force regenerate AI content for existing model
     */
    public function regenerate(Content $content): RedirectResponse
    {
        try {
            $this->contentService->regenerateContent($content);
            return back()->with('success', 'Content regenerated based on updated parameters!');
        }
        catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Content $content): RedirectResponse
    {
        $this->contentService->deleteContent($content);

        return redirect()->route('contents.index')
            ->with('success', 'Content deleted successfully.');
    }
}