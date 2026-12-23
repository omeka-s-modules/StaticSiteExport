<?php
namespace StaticSiteExport\MediaRenderer;

use ArrayObject;
use Omeka\Api\Representation\MediaRepresentation;
use Omeka\Job\JobInterface;

class IiifPresentation implements MediaRendererInterface
{
    public function getMarkdown(
        JobInterface $job,
        MediaRepresentation $media,
        ArrayObject $frontMatterPage,
        ArrayObject $frontMatterBlock
    ): string {
        $frontMatterPage['js'][] = 'vendor/mirador/mirador.min.js';
        $frontMatterPage['js'][] = 'js/iiif-viewer.js';
        // A double quote or a backslash would end or extend the quoted parameter.
        $source = str_replace(['"', '\\'], ['%22', '%5C'], (string) $media->source());
        return sprintf('{{< omeka-iiif-viewer manifestId="%s" >}}', $source);
    }
}
