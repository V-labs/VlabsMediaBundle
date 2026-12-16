<?php

namespace Vlabs\MediaBundle\Tests\Functional;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Form\Extension\Core\Type\FormType;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Vlabs\MediaBundle\Form\Type\FileType;
use Vlabs\MediaBundle\Tests\Functional\Entity\Document;

class UploadTest extends KernelTestCase
{
    private const UPLOAD_DIR = __DIR__ . '/../Fixtures/directory';

    private ?EntityManagerInterface $em = null;
    private ?string $source_path = null;

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    protected function setUp(): void
    {
        self::bootKernel();
        $this->em = static::getContainer()->get('doctrine.orm.entity_manager');
        (new SchemaTool($this->em))->createSchema($this->em->getMetadataFactory()->getAllMetadata());

        $this->source_path = sprintf('%s/%s.jpg', sys_get_temp_dir(), uniqid('vlabs_media_'));
        copy(__DIR__ . '/../Fixtures/image.jpg', $this->source_path);
    }

    protected function tearDown(): void
    {
        foreach (array_merge([$this->source_path], glob(self::UPLOAD_DIR . '/*.jpg')) as $path)
        {
            @unlink($path);
        }
        $this->source_path = null;
        $this->em->close();
        $this->em = null;

        parent::tearDown();
    }

    public function testUploadedFileIsMovedOnPersistAndDeletedOnRemove(): void
    {
        $document = new Document();
        $form = static::getContainer()->get('form.factory')
            ->createBuilder(FormType::class, $document)
            ->add('file', FileType::class)
            ->getForm();
        $form->submit(['file' => new UploadedFile($this->source_path, 'image.jpg', 'image/jpeg', null, true)]);

        $this->em->persist($document);
        $this->em->flush();

        $path = $document->getFile()->getPath();
        $this->assertSame(realpath(self::UPLOAD_DIR), realpath(dirname($path)));
        $this->assertFileExists($path);
        $this->assertFileDoesNotExist($this->source_path);

        $this->em->remove($document);
        $this->em->flush();

        $this->assertFileDoesNotExist($path);
    }

    public function testTwigFiltersAreRegistered(): void
    {
        $twig = static::getContainer()->get('twig');

        $this->assertNotNull($twig->getFilter('vlabs_media'));
        $this->assertNotNull($twig->getFilter('vlabs_filter'));
    }
}
