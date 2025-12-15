<?php 


class UsersController extends SystemController{
    private $usermodel;

    public function __construct()
    {
        //connect with User model
        $this->usermodel = $this->model('User');
    }

    public function register(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            //we will secure for script attack
            $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);


            //we get the value of the register here
            $datas = [
                'name' => textfilter($_POST['name'] ?? ''),
                'email' => textfilter($_POST['email'] ?? ''),
                'password' => textfilter($_POST['password'] ?? ''),
                'cfmpassword' => textfilter($_POST['cfmpassword'] ?? ''),
                'nameerr' => '',
                'emailerr' => '',
                'passworderr' => '',
                'cfmpassworderr' => ''
            ];

            //validate name
            if(empty($datas['name'])){
                $datas['nameerr'] = 'Please enter name';
            }

            //validate email
            if(empty($datas['email'])){
                $datas['emailerr'] = "Please enter email";
            }elseif(!filter_var($datas['email'],FILTER_VALIDATE_EMAIL)){ // this validate it is an @gmail.com or not so we changed the register input type => text
                $datas['emailerr'] = "Please provide a valid email";
            }else{
                //check if email already exists or not
                if($this->usermodel->checkemail($datas['email'])){
                    $datas['emailerr'] = "This email is already registered!";
                }
            }

            //validate password
            if(empty($datas['password'])){
                $datas['passworderr'] = "Please enter password";
            }elseif(strlen($datas['password']) < 5){
                $datas['passworderr'] = "Password must be at least 5 characters!";
            }

            //validate confirm password
            if(empty($datas['cfmpassword'])){
                $datas['cfmpassworderr'] = "Please enter confirm password";
            }elseif($datas['cfmpassword'] !== $datas['password']){
                $datas['cfmpassworderr'] = "Password do not match!";
            }

            //will check whether the values are filled and register in Db
            if(
                empty($datas['nameerr']) &&
                empty($datas['emailerr']) &&
                empty($datas['passworderr']) &&
                empty($datas['cfmpassworderr']) 
            ){

                //lets hash the password first
                $datas['password'] = password_hash($datas['password'],PASSWORD_DEFAULT);

                //register into DB
                if($this->usermodel->register($datas)){
                    flash("register_success","You have registered successfully!");
                    redirect("users/login");
                }else{
                    die("Something went wrong with the registration!!");
                }

            }else{ // this will send the nameerr, emailerr, passworderr, cfmpassworderr

                return $this->view("users/register",$datas);
            }


        }else{ // for get, for preventing $variables if not we will get errors

            $datas = [
                'name' => '',
                'email' => '',
                'password' => '',
                'cfmpassword' => '',
                'nameerr' => '',
                'emailerr' => '',
                'passworderr' => '',
                'cfmpassworderr' => ''
            ];

            return $this->view("users/register",$datas);

        }
    }

    public function login(){
        if($_SERVER['REQUEST_METHOD'] === 'POST'){

            $_POST = filter_input_array(INPUT_POST,FILTER_SANITIZE_FULL_SPECIAL_CHARS);

            $datas = [
                'email' => textfilter($_POST['email'] ?? ''),
                'password' => textfilter($_POST['password'] ?? ''),
                'emailerr' => '',
                'passworderr' => ''
            ];
            
            //validate email
            if(empty($datas['email'])){
                $datas['emailerr'] = "Please enter email!";
            }elseif(!filter_var($datas['email'],FILTER_VALIDATE_EMAIL)){
                $datas['emailerr'] = "Please provide a valid email!";
            }elseif(!$this->usermodel->checkemail($datas['email'])){
                $datas['emailerr'] = "There is no such email";
            }

            //validate password
            if(empty($datas['password'])){
                $datas['passworderr'] = "Please enter passowrd!";
            }

            //will check error
            if(empty($datas['emailerr']) && empty($datas['passworderr'])){

                //will verify the password to the model and return the data if OK or not
                $login = $this->usermodel->login($datas['email'],$datas['password']);

                if($login){
                    
                    $this->createusersession($login);
                    
                }else{ // this will send passowrd error
                    
                    $datas['passworderr'] = "Password Incorrect!";
                    return $this->view("users/login",$datas);
                }

            }else{ // this will send errors

                return $this->view("users/login",$datas);
            }

        }else{ // this will prevent varialbe undefined,

            $datas = [
                'email' => '',
                'password' => '',
                'emailerr' => '',
                'passworderr' => ''
            ];

            return $this->view("users/login",$datas);
        }
    }

    //store session
    public function createusersession($user){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];

        redirect("wishes/index");
    }

    public function show($id){
        echo "I am show page and the id is $id<br>";
    }

    //logout
    public function logout(){
        unset($_SESSION['user_id']);
        unset($_SESSION['user_name']);
        unset($_SESSION['user_email']);

        redirect("users/login");
    }

}


?>