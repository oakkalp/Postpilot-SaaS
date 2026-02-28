<?php

namespace App\Services\AI;

interface AiProviderInterface
{
    /**
     * Generate an image based on a prompt.
     *
     * @param string $prompt
     * @param array $options
     * @return string URL of the generated image
     * @throws \Exception
     */
    public function generateImage(string $prompt, array $options = []): string;

    /**
     * Generate text/caption based on a prompt.
     *
     * @param string $prompt
     * @param array $options
     * @param string|null $imagePath Optional local path to an image for multimodal analysis
     * @return string Generated text
     * @throws \Exception
     */
    public function generateText(string $prompt, array $options = [], ?string $imagePath = null): string;

    /**
     * Edit an existing image based on a prompt and operation.
     *
     * @param string $imagePath Local path or URL of the source image
     * @param string $prompt Description of the edit
     * @param array $options Additional options (e.g., mask, strength)
     * @return string URL or path of the edited image
     */
    public function editImage(string $imagePath, string $prompt, array $options = []): string;
}
