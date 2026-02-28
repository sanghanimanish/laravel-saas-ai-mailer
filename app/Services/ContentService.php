<?php

namespace App\Services;

use App\Models\Content;
use App\Repositories\Interfaces\ContentRepositoryInterface;
use App\Services\AI\OpenAIService;
use Illuminate\Support\Collection;

class ContentService
{
    public function __construct(
        protected ContentRepositoryInterface $contentRepository,
        protected OpenAIService $openAIService
    ) {
    }

    /**
     * Get user contents.
     */
    public function getUserContents(int $userId): Collection
    {
        return $this->contentRepository->getByUserId($userId);
    }

    /**
     * Create completely new generated content.
     */
    public function constructAndGenerate(int $userId, array $data): Content
    {
        $generatedText = $this->openAIService->generateContent(
            title: $data['title'],
            keywords: $data['keywords'] ?? null,
            tone: $data['tone'] ?? null,
            length: $data['length'] ?? null
        );

        $data['user_id'] = $userId;
        $data['generated_content'] = $generatedText;

        return $this->contentRepository->create($data);
    }

    /**
     * Update existing content parameters.
     */
    public function updateContent(Content $content, array $data): bool
    {
        // Notice we do NOT regenerate automatically on save. Regeneration is deliberate.
        if (isset($data['generated_content'])) {
            return $this->contentRepository->update($content, $data);
        }

        return $this->contentRepository->update($content, [
            'title' => $data['title'],
            'keywords' => $data['keywords'] ?? null,
            'tone' => $data['tone'] ?? null,
            'length' => $data['length'] ?? null
        ]);
    }
    
    /**
     * Force regenerate AI content based on current model attributes.
     */
    public function regenerateContent(Content $content): Content
    {
        $generatedText = $this->openAIService->generateContent(
            title: $content->title,
            keywords: $content->keywords,
            tone: $content->tone,
            length: $content->length
        );

        $this->contentRepository->update($content, ['generated_content' => $generatedText]);

        return $content;
    }

    /**
     * Delete content.
     */
    public function deleteContent(Content $content): bool
    {
        return $this->contentRepository->delete($content);
    }
}