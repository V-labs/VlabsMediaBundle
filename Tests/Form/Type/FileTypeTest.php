<?php

namespace Vlabs\MediaBundle\Tests\Form\Type;

use Symfony\Component\Form\PreloadedExtension;
use Symfony\Component\Form\Test\TypeTestCase;
use Vlabs\MediaBundle\Form\Type\FileType;

class FileTypeTest extends TypeTestCase
{
    public function testPassPathAsDataToView()
    {
        $form = $this->factory->create(FileType::class);
        $form->setData($this->createBaseFileMock('fichiers/test-file.jpg'));
        $view = $form->createView();

        $this->assertEquals('fichiers/test-file.jpg', $form->getViewData());
        $this->assertEquals('fichiers/test-file.jpg', $view->vars['data']);
    }

    public function testPassNullAsDataToView()
    {
        $form = $this->factory->create(FileType::class);
        $form->setData(null);

        $view = $form->createView();

        $this->assertNull($form->getViewData());
        $this->assertNull($view->vars['data']);
    }

    protected function createBaseFileMock($path)
    {
        $file = $this
            ->getMockBuilder('Vlabs\MediaBundle\Entity\BaseFileInterface')
            ->disableOriginalConstructor()
            ->getMock()
        ;

        $file
            ->expects($this->any())
            ->method('getPath')
            ->will($this->returnValue($path))
        ;

        return $file;
    }

    protected function getExtensions(): array
    {
        return array(new PreloadedExtension(array(new FileType($this->getHandlerManagerMock())), array()));
    }

    protected function getHandlerManagerMock()
    {
        $handlerManager = $this->getMockBuilder('Vlabs\MediaBundle\Handler\HandlerManager')
               ->disableOriginalConstructor()
               ->getMock();

        return $handlerManager;
    }
}
