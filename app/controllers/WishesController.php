<?php 

class WishesController extends SystemController{
    private $statusmodel;
    private $usermodel;
    private $wishmodel;

    public function __construct()
    {
        //will check first
        if(!authcheck()){
            redirect("users/login");
        }else{// connect with each model for DB Query
            $this->wishmodel = $this->model("Wish");
            $this->statusmodel = $this->model("Status");
            $this->usermodel = $this->model("User");
        }
    }

    //index
    public function index(){
        $wishes = $this->wishmodel->allwishes();

        $datas = [
            'wishes'=>$wishes
        ];

        return $this->view("wishes/index",$datas);
    }

    //completed
    public function filter($id){
        $wishes = $this->wishmodel->getwishbystatusid($id);

        $datas = [
            'wishes'=>$wishes
        ];

        return $this->view("wishes/index",$datas);
    }

    //togglestatus
    public function togglestatus($id){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            //get from the ajax post
            $status_id = $_POST['status_id'] ?? ''; //we get this from data:{"status_id",setstatus}

            if($this->wishmodel->updatestatus($id,$status_id)){
                
                flash("wish_success","Status Updated Successfully");
                // redirect("wishes");// we will not do the redirect here, we will send in the ajax successs function

                // 1. CLEAR THE BUFFER (Delete accidental spaces)
                ob_clean();

                echo json_encode(['success'=>true]);

            }else{
                // die("Error with Status Change");

                // 1. CLEAR THE BUFFER (Delete accidental spaces)
                ob_clean();

                echo json_encode(['success'=>false]);
            }
        }else{
            redirect("wishes");
        }
    }

    //create
    public function create(){

        if($_SERVER['REQUEST_METHOD'] === "POST"){

            $statuses = $this->statusmodel->allstatuses();

            $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $datas = [
                'title'=>textfilter($_POST['title']  ?? ''),
                'details'=>textfilter($_POST['details'] ?? ''),
                'status_id'=>textfilter($_POST['status_id'] ?? ''),
                'user_id'=>$_SESSION['user_id'],
                'titleerr'=>'',
                'detailserr'=>'',
                'status_iderr'=>'',
                'statuses'=>$statuses
            ];

            //validate title
            if(empty($datas['title'])){
                $datas['titleerr'] = "Please enter title";
            }

            //will not validate details 

            //validate status_id
            if(empty($datas['status_id'])){
                $datas['status_iderr'] = "Please choose status";
            }   


            if(empty($datas['titleerr']) && empty($datas['status_iderr'])){
                if($this->wishmodel->createwish($datas)){//will go to createwish method in model
                    flash("wish_success","New Wish Created Successfully");
                    redirect("wishes");
                }else{
                    die("Error with Wish Create");
                }
            }else{// return the error
                return $this->view("wishes/create",$datas);
            }

        }else{
            //we need this to send for letting able  to choose even in the GET method
            $statuses = $this->statusmodel->allstatuses();

            $datas = [
                'title'=>'',
                'details'=>'',
                'status_id'=>'',
                'user_id'=>'',
                'titleerr'=>'',
                'detailserr'=>'',
                'status_iderr'=>'',
                'statuses'=>$statuses
            ];


            return $this->view("wishes/create",$datas);
        }
    }

    //edit = for post we will updatestatus, for get we will show the the match id's data
    public function edit($id){

        //get status for able to show
        $statuses = $this->statusmodel->allstatuses();
        //get wish for old value
        $wish = $this->wishmodel->getwishbyid($id);

        //check ownership for both post and get
        if($wish['user_id'] !== $_SESSION['user_id']){
            redirect("wishes");
        }

        if($_SERVER['REQUEST_METHOD'] === "POST"){

            $_POST= filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $datas = [
                'id'=>$id,
                'title'=>textfilter($_POST['title'] ?? ''), // the right side ($wish['title']) is useless for text inputs. But keep it there! It costs nothing and protects your site from crashing if the input field ever disappears.
                'status_id'=>textfilter($_POST['status_id'] ?? ''), // this was just the only value we choose from $statuses
                'details'=>textfilter($_POST['details'] ?? ''),
                'user_id'=>$_SESSION['user_id'],
                'titleerr'=>'',
                'status_iderr'=>'',
                'detailserr'=>'',
                'statuses'=>$statuses,
                // 'wish'=>$wish
            ];

            //validate title
            if(empty($datas['title'])){
                $datas['titleerr'] = "Please enter title";
            }

            //validate title
            if(empty($datas['status_id'])){
                $datas['status_iderr'] = "Please choose any status";
            }

            if(empty($datas['titleerr']) && empty($datas['status_iderr'])){
                if($this->wishmodel->updatewish($datas)){
                    flash("wish_success","Wish Updated Successfully");
                    redirect("wishes");
                }else{
                    die("Error with wish editing");
                }
            }else{
                return $this->view("wishes/edit",$datas);
            }

        }else{

            $datas = [
                'id'=>$id,
                'title'=>$wish['title'],
                'status_id'=>$wish['status_id'],
                'details'=>$wish['details'],
                'user_id'=>$_SESSION['user_id'],
                'titleerr'=>'',
                'status_iderr'=>'',
                'detailserr'=>'',
                'statuses'=>$statuses,
                // 'wish'=>$wish
            ];

            return $this->view("wishes/edit",$datas);
        }
    }

    //delete
    public function delete($id){

        //get single id data for wish
        $wish = $this->wishmodel->getwishbyid($id);

        //check owner ship
        if($_SESSION['user_id'] !== $wish['user_id']){
            redirect("wishes");
        }

        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            if($this->wishmodel->deletewish($id)){
                flash("wish_success","Wish Deleted Successfully");
                redirect("wishes");
            }else{
                die("Error with Wish Delete");
            }
        }else{
            redirect("wishes");
        }
    }

}

?>