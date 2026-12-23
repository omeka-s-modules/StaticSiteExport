<?php
namespace StaticSiteExport\DataType;

use ArrayObject;
use Omeka\Api\Representation\ValueRepresentation;
use Omeka\Job\JobInterface;

class Literal implements DataTypeInterface
{
    public function getMarkdown(
        JobInterface $job,
        ValueRepresentation $value,
        ArrayObject $frontMatterPage,
        ArrayObject $frontMatterBlock
    ): string {
        // A language tag is letters, digits, and hyphens (or underscores).
        $lang = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $value->lang());
        return sprintf('{{< omeka-literal lang="%s" >}}%s{{< /omeka-literal >}}', $lang, $job->escapeShortcodes((string) $value->value()));
    }
}
