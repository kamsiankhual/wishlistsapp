<?php 

// require_once "../app/libraries/SystemController.php";

class ArticlesController extends SystemController{
    private $articlemodel;

    public function __construct()
    {
        //connect with Article model
        $this->articlemodel = $this->model('Article');
    }

    public function index(){

        $articles = $this->articlemodel->getallarticles();

        $articleone = $this->articlemodel->getsinglearticle(1);

        $datas = [
            "articles" => $articles,
            "greeting" => "hello sir",
            "articleone" => $articleone
        ];

        //connect with views
        return $this->view("articles/index",$datas);
    }

    public function show($id){
        echo "I am show page and the id is $id<br>";
    }
}


?>