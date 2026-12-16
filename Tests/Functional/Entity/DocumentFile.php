<?php

namespace Vlabs\MediaBundle\Tests\Functional\Entity;

use Doctrine\ORM\Mapping as ORM;
use Vlabs\MediaBundle\Entity\BaseFile;

#[ORM\Entity]
class DocumentFile extends BaseFile
{
    #[ORM\Column(type: 'string')]
    private ?string $path = null;

    public function getPath()
    {
        return $this->path;
    }

    public function setPath($path)
    {
        $this->path = $path;

        return $this;
    }
}
