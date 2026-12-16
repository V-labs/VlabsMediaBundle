<?php

namespace Vlabs\MediaBundle\Tests\Functional\Entity;

use Doctrine\ORM\Mapping as ORM;
use Vlabs\MediaBundle\Attribute\Vlabs;

#[ORM\Entity]
class Document
{
    #[ORM\Id]
    #[ORM\Column(type: 'integer')]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    private ?int $id = null;

    #[ORM\OneToOne(targetEntity: DocumentFile::class, cascade: ['persist', 'remove'])]
    #[Vlabs\Media(identifier: 'document_file', upload_dir: __DIR__ . '/../../Fixtures/directory')]
    private ?DocumentFile $file = null;

    public function getFile(): ?DocumentFile
    {
        return $this->file;
    }

    public function setFile(?DocumentFile $file): self
    {
        $this->file = $file;

        return $this;
    }
}
