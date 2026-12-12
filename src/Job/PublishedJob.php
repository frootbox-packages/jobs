<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Jobs\Job;

use DateTimeImmutable;

/**
 * A job online on the website; in the editing mode also one with a
 * draft, the draft in front (decision 0412).
 */
final readonly class PublishedJob
{
    /**
     * @param DateTimeImmutable      $posted The day it was first published
     * @param DateTimeImmutable|null $until  When it goes offline by itself, e.g. the end of applications
     * @param bool                   $draft  Whether the data is a draft, new or with changes to the published version
     * @param bool                   $online Whether visitors see a version of it
     */
    public function __construct(
        public string $id,
        public JobData $data,
        public DateTimeImmutable $posted,
        public ?DateTimeImmutable $until = null,
        public bool $draft = false,
        public bool $online = true,
    ) {}
}
