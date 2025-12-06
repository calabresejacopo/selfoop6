<?php

require_once 'class.php';

class Post{
    public $title;
    public $category;
    public $tag;

    public function __construct($title, Category $category, $tag){
        $this->title = $title;
        $this->category = $category;
        $this->tag = $tag;
    }

    public function getTitle(){
        return $this->title;
    }

    public function getCategory(){
        return $this->category->getMyCategory();
    }

    public function getTag(){
        return $this->tag;
    }
} 

$post = new Post("Titolo1\n", new Sport(), "tag1\n");
$post2 = new Post("Titolo2\n", new Gossip(), "tag2\n");

echo $post-> getCategory();
echo $post2 -> getTitle();