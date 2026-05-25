<?php

namespace App\Course\Factory;

use App\DTO\Author;
use App\DTO\Category;
use App\DTO\Course;

class DefaultCourseFactory extends AbstractCourseFactory
{
    public function create(array $data): Course
    {
        return new Course(
            name: $data['name'],
            price: $data['price'],
            synopsis: $data['synopsis'],
            description: $data['description'],
            image: $data['image'],
            author: new Author($data['author']),
            category: new Category($data['category']),
        );
    }
}
