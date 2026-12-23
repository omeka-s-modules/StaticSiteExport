<?php
namespace StaticSiteExport\DataType;

use ArrayObject;
use Omeka\Api\Representation\ValueRepresentation;
use Omeka\Job\JobInterface;

class Uri implements DataTypeInterface
{
    public function getMarkdown(
        JobInterface $job,
        ValueRepresentation $value,
        ArrayObject $frontMatterPage,
        ArrayObject $frontMatterBlock
    ): string {
        $uri = $job->escapeShortcodes((string) $value->uri());
        $label = $job->escapeShortcodes((string) $value->value());
        return sprintf("[%s](%s)", $label ? $label : $uri, $uri);
    }
}
