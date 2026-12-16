<?php

namespace Vlabs\MediaBundle\Tests\EventListener;

use PHPUnit\Framework\TestCase;
use Vlabs\MediaBundle\EventListener\UploaderListener;

class UploaderListenerTest extends TestCase
{
    protected $adapter;
    protected $handler;
    protected $handlerManager;
    protected $filterChain;

    public function setUp(): void
    {
        $this->adapter = $this->getAdapterMock();
        $this->handler = $this->getHandlerMock();
        $this->handlerManager = $this->getHandlerManagerMock();
        $this->filterChain = $this->getFilterChainMock();
    }

    protected function getAdapterMock()
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Adapter\AdapterInterface')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getObject')
            ->will($this->returnValue($this->getBaseFileMock()))
        ;

        $mock
            ->expects($this->any())
            ->method('getLoadedMetaDatas')
            ->will($this->returnValue(array()))
        ;

        return $mock;
    }

    protected function getHandlerManagerMock()
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Handler\HandlerManager')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getHandlerForClass')
            ->will($this->returnValue($this->handler))
        ;

        $mock
            ->expects($this->any())
            ->method('getHandlerForDelete')
            ->will($this->returnValue($this->handler))
        ;

        $mock
            ->expects($this->any())
            ->method('getHandlerForObject')
            ->will($this->returnValue($this->handler))
        ;

        $mock
            ->expects($this->any())
            ->method('getAdapter')
            ->will($this->returnValue($this->adapter))
        ;

        return $mock;
    }

    public function getHandlerMock()
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Handler\MediaHandlerInterface')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getUri')
            ->will($this->returnValue(__DIR__.'/../Fixtures/test.gif'))
        ;

        return $mock;
    }

    public function getBaseFileMock()
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Entity\BaseFileInterface')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getPath')
            ->will($this->returnValue(__DIR__.'/../Fixtures/test.gif'))
        ;

        return $mock;
    }

    public function getFilterChainMock()
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Filter\FilterChain')
               ->disableOriginalConstructor()
               ->getMock();

        $mock
            ->expects($this->any())
            ->method('getFilter')
            ->will($this->returnValue($this->getFilterMock()))
        ;

        return $mock;
    }

    public function getFilterMock()
    {
        $mock = $this->getMockBuilder('Vlabs\MediaBundle\Filter\FilterInterface')
            ->disableOriginalConstructor()
            ->getMock();

        $mock
            ->expects($this->any())
            ->method('getAllCachedPaths')
            ->will($this->returnValue(array()))
        ;

        return $mock;
    }

    public function tearDown(): void
    {
        $this->handler = null;
        $this->handlerManager = null;
        $this->filterChain = null;
        $this->adapter = null;
    }

    public function testPrePersist()
    {
        $args = $this->getMockBuilder('Doctrine\Common\EventArgs')
                ->disableOriginalConstructor()
                ->getMock();

        $this->handler->expects($this->once())->method('move');

        $listener = new UploaderListener($this->handlerManager, $this->filterChain);
        $listener->prePersist($args);
    }

    public function testPreRemove()
    {
        $args = $this->getMockBuilder('Doctrine\Common\EventArgs')
                ->disableOriginalConstructor()
                ->getMock();

        $this->handler->expects($this->once())->method('getUri');

        $listener = new UploaderListener($this->handlerManager, $this->filterChain);
        $listener->preRemove($args);
    }

    public function testPostRemove()
    {
        $args = $this->getMockBuilder('Doctrine\Common\EventArgs')
                ->disableOriginalConstructor()
                ->getMock();

        $this->handler->expects($this->once())->method('remove')->with(__DIR__.'/../Fixtures/test.gif');

        $listener = new UploaderListener($this->handlerManager, $this->filterChain);
        $listener->preRemove($args);
        $listener->postRemove($args);
    }
}
