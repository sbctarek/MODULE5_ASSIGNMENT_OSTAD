<?php
class Movie
{

    private $title = NULL;
    private $availableCopies = NULL;

    public function __construct($title, $availableCopies)
    {

        $this->title = $title;
        $this->availableCopies = $availableCopies;
    }
    public function getTitle(){
        return $this->title;
    }
    public function getAvaiableCopies(){
        return $this->availableCopies;
    }
    public function rentMovie(){
        if($this->availableCopies > 0){
            $this->availableCopies--;
            return true;
        }
        else{
            echo "No copies of  $this->title are available \n";
        }
    }
    public function returnMovie(){
        $this->availableCopies++;
    }
}

class Customer
{

    private $name = NULL;

    public function __construct($name)
    {

        $this->name = $name;
    }
    public function getName(){
        return $this->name;
    }
    public function rentMovie(Movie $movie){
        if($movie->rentMovie()){
            return "{$this->name} rented '{$movie->getTitle()}'";
        }
    }
    public function returnMovie(Movie $movie){
        $movie->returnMovie();
        return "{$this->name} returned '{$movie->getTitle()}'";
    }
}
$Movie1=new Movie("Inception", 4);
$Movie2=new Movie("Interstellar", 2);


$Customer1=new Customer("Alice");
$Customer2=new Customer("Bob");

echo $Customer1->rentMovie($Movie1)."\n";
echo $Customer2->rentMovie($Movie2)."\n";;

echo "Available copies of '{$Movie1->getTitle()}':".$Movie1->getAvaiableCopies()."\n";
echo "Available copies of '{$Movie2->getTitle()}':".$Movie2->getAvaiableCopies()."\n";
?>