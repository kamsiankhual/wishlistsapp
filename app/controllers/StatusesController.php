<?php 

class StatusesController extends SystemController{

    private $statusmodel;
    private $usermodel;

    //will check if user is login or not and decide to let him get the model
    public function __construct()
    {
        if(!authcheck()){
            redirect("users/login");
        }else{
            $this->statusmodel = $this->model("Status");
            $this->usermodel = $this->model("User");
        }
    }

    //index
    public function index(){
        $statuses = $this->statusmodel->allstatuses();

        $datas = [
            'statuses' => $statuses
        ];

        return $this->view("statuses/index",$datas);
    }

    //create
    public function create(){
        if($_SERVER['REQUEST_METHOD'] === "POST"){

            $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $datas = [
                'name' => textfilter($_POST['name'] ?? ''),
                'user_id'=>$_SESSION['user_id'],
                'nameerr'=>''
            ];

            //validate name
            if(empty($datas['name'])){
                $datas['nameerr'] = "Please enter status name";
            }

            if(empty($datas['nameerr'])){
                if($this->statusmodel->createstatus($datas)){
                    flash("status_success","New Status Created Successfully!");
                    redirect("statuses");
                }else{
                    die("Error with Status Create");
                }
            }else{
                return $this->view("statuses/create",$datas);
            }

        }else{
            $datas = [
                'name'=>'',
                'user_id'=>'',
                'nameerr'=>''
            ];

            return $this->view('statuses/create',$datas);;
        }
    }


    //edit
    public function edit($id){ // this id is get from the route , send by the status index, edit button, and the systemcore will control
        if($_SERVER['REQUEST_METHOD'] === "POST"){

            $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $datas = [
                'id'=>$id,
                'name'=> textfilter($_POST['name'] ?? ''),
                'user_id'=>$_SESSION['user_id'], // this is for validate in the index page
                'nameerr'=>''
            ];

            //validate name
            if(empty($datas['name'])){
                $datas['nameerr'] = "Please enter status name";
            }

            //update
            if(empty($datas['nameerr'])){
                if($this->statusmodel->updatestatus($datas)){
                    flash("status_success","Status Updated Successfully");
                    redirect("statuses");
                }else{
                    die("Error with Status Update");
                }
            }else{
                return $this->view("statuses/edit",$datas);
            }


        }else{

            $status = $this->statusmodel->getstatusbyid($id); //this id will come from the route

            //check the owner, so other user cannot access others assets
            if($status['user_id'] != $_SESSION['user_id']){
                redirect("statuses");
            }

            $datas = [
                'id'=>$id,
                'name'=>$status['name'],
                'nameerr'=>''
            ];

            return $this->view("statuses/edit",$datas);
        }
    }

    //delete
    public function delete($id){
        if($_SERVER['REQUEST_METHOD'] === "POST"){

            $status = $this->statusmodel->getstatusbyid($id); // this will get the a row that match the id

            //check the ownder first
            if($status['user_id'] !== $_SESSION['user_id']){
                redirect("statuses");
            }

            if($this->statusmodel->deletestatus($id)){ // will return true 
                flash('status_success',"Status Deleted Successfully");
                redirect("statuses");
            }else{  //or false

                die("Error while status delete");
            }
                

        }else{
            redirect("statuses");
        }
    }
}

?>