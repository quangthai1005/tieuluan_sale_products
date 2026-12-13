<?php

namespace App\Services;

interface ProductServiceInterface extends BaseServiceInterface
{
    public function getFeatured(int $limit = 8);

    public function getNewest(int $limit = 8);

    public function filter(array $filters = [], int $limit = 12);

    public function findBySlug(string $slug);
}
