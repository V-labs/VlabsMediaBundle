<?php

/*
 * This file is part of the VlabsMediaBundle package.
 *
 * (c) Valentin Ferriere <http://www.v-labs.fr>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Vlabs\MediaBundle\Form\DataTransformer;

use Symfony\Component\Form\DataTransformerInterface;
use Vlabs\MediaBundle\Entity\BaseFileInterface;
use Symfony\Component\HttpFoundation\File\File;

/**
 * Return the path in the form view data.
 * Needed to get a scalar return.
 *
 * @author Valentin Ferriere <valentin.ferriere@gmail.com>
 */
class BaseFileToStringTransformer implements DataTransformerInterface
{
    /**
     * {@inheritdoc}
     */
    public function transform(mixed $data): mixed
    {
        return ($data instanceof BaseFileInterface) ? new File($data->getPath(), false) : null;
    }

    /**
     * {@inheritdoc}
     *
     * Handled by BaseFileListener on bind event
     */
    public function reverseTransform(mixed $data): mixed
    {
        return $data;
    }
}
