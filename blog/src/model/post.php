<?php
require_once('src/lib/database.php');

class Post 
{
    public string $title;
    public string $content;
    public string $french_creation_date;
    public string $identifier;
}
class PostRepository 
{
    public DatabaseConnection $connection;
     // recuperer un post spécifique, sa returne un seul post
    public function getPost(string $identifier): Post 
    {
        $statement = $this->connection->getConnection()->prepare(
            "SELECT id, title, content, DATE_FORMAT(creation_date, '%d/%m/%Y à %Hh%imin%ss') AS french_creation_date FROM posts WHERE id = ?"
        );
        $statement->execute([$identifier]);
        
        $row = $statement->fetch();
        $post = new Post();
        $post->title = $row['title'];
        $post->french_creation_date = $row['french_creation_date'];
        $post->content = $row['content'];
        $post->identifier = $row['id'];

        return $post;
    }


    // La function getPosts sert a recuperer tout les post et les stock dans un tableau
    public function getPosts(): array
    {
        $statement = $this->connection->getConnection()->query(
            "SELECT id, title, content, DATE_FORMAT(creation_date, '%d/%m/%Y à %Hh%imin%ss') AS french_creation_date FROM posts ORDER BY creation_date DESC"
        );

        $posts = [];

        while ($row = $statement->fetch()) {
            $post = new Post();
            $post->title = $row['title'];
            $post->french_creation_date = $row['french_creation_date'];
            $post->content = $row['content'];
            $post->identifier = $row['id'];
            
            $posts[] = $post;
        }
        
        return $posts;
    }
}   