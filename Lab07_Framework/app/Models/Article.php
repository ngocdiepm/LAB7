<?php
namespace App\Models;

use Illuminate\Database\Eloquent\ModelNotFoundException;

class Article
{
    public $id;
    public $title;
    public $body;

    protected static $articles = [
        1 => ['id' => 1, 'title' => 'Giới thiệu Laravel 12', 'body' => 'Nội dung A'],
        2 => ['id' => 2, 'title' => 'Blade Components', 'body' => 'Nội dung B'],
    ];

    
    public function resolveRouteBinding($value, $field = null)
    {
        if (isset(self::$articles[$value])) {
            $data = self::$articles[$value];
            $article = new self();
            $article->id = $data['id'];
            $article->title = $data['title'];
            $article->body = $data['body'];
            return $article;
        }

        throw (new ModelNotFoundException)->setModel(self::class, $value);
    }
}

