<?php
namespace StaticSiteExport\MediaRenderer;

use ArrayObject;
use Omeka\Api\Representation\MediaRepresentation;
use Omeka\Job\JobInterface;

class Youtube implements MediaRendererInterface
{
    public function getMarkdown(
        JobInterface $job,
        MediaRepresentation $media,
        ArrayObject $frontMatterPage,
        ArrayObject $frontMatterBlock
    ): string {
        $data = $media->mediaData();
        // A video ID is letters, digits, underscores, and hyphens.
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $data['id']);
        return sprintf('{{< youtube id="%s" >}}', $id);
    }
}
