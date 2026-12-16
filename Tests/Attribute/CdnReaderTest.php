<?php

namespace Vlabs\MediaBundle\Tests\Attribute;

use PHPUnit\Framework\TestCase;
use Vlabs\MediaBundle\Attribute\CdnReader;
use Vlabs\MediaBundle\Tests\DummyFile;
use Vlabs\MediaBundle\Tests\DummyFileWithoutCdn;

class CdnReaderTest extends TestCase
{
    public function testCdnReaderReturnDummyHost()
    {
        $entity = new DummyFile();
        $cdnReader = new CdnReader($this->getAdapterMock($entity));
        $config = array('dummy_host' => 'http://www.foo.com');
        $cdnReader->setConfig($config);

        $cdnReader->handle($entity);

        $this->assertEquals('http://www.foo.com', $cdnReader->getBaseUrl());
    }

    public function testCdnReaderReturnDefaultHost()
    {
        $entity = new DummyFile();
        $cdnReader = new CdnReader($this->getAdapterMock($entity));
        $config = array('default' => 'http://www.foo.com');
        $cdnReader->setConfig($config);

        $cdnReader->handle($entity);

        $this->assertEquals('http://www.foo.com', $cdnReader->getBaseUrl());
    }

    public function testCdnReaderThrowExceptionWithoutAttribute()
    {
        $entity = new DummyFileWithoutCdn();
        $cdnReader = new CdnReader($this->getAdapterMock($entity));

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Attribute Vlabs\Cdn not found');

        $cdnReader->handle($entity);
    }

    public function getAdapterMock($object)
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Adapter\AdapterInterface')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getClass')
            ->will($this->returnValue(get_class($object)))
        ;

        return $mock;
    }
}
