<?php
namespace StaticSiteExport\NavigationLink;

use ArrayObject;
use Omeka\Job\JobInterface;

class Url implements NavigationLinkInterface
{
    public function setMenuEntry(
        JobInterface $job,
        ArrayObject $menu,
        array $navLink,
        string $id,
        ?string $parentId,
        ?int $weight
    ): void {
        $menu->append([
            'name' => $navLink['data']['label'] ?: $job->translate('URL'),
            'identifier' => $id,
            'parent' => $parentId,
            // The theme prints the URL inside double quotes without escaping it.
            'url' => str_replace('"', '%22', $navLink['data']['url']),
            'weight' => $weight,
        ]);
    }
}
