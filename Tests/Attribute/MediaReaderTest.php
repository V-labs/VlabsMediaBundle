<?php

namespace Vlabs\MediaBundle\Tests\Attribute;

use PHPUnit\Framework\TestCase;
use Vlabs\MediaBundle\Attribute\MediaReader;
use Vlabs\MediaBundle\Tests\BadDummyEntity;
use Vlabs\MediaBundle\Tests\DummyEntity;

class MediaReaderTest extends TestCase
{
    public function testMediaReaderReturnIdentifierAndUploadDir()
    {
        $entity = new DummyEntity();
        $mediaReader = new MediaReader();

        $mediaReader->handle(get_class($entity), 'file');

        $this->assertEquals('dummy_identifier', $mediaReader->getIdentifier());
        $this->assertEquals('images', $mediaReader->getUploadDir());
    }

    public function testMediaReaderThrowExceptionWithoutAttribute()
    {
        $entity = new BadDummyEntity();
        $mediaReader = new MediaReader();

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Attribute Vlabs\Media not found');

        $mediaReader->handle(get_class($entity), 'file');
    }
}
