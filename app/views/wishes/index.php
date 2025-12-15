<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APPNAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="w-full h-screen flex">

        <!-- will show flash -->
        <?php flash($sessionname="wish_success"); ?>

        <!-- for activelink -->
        <?php 
            $url = (empty($_SERVER['HTTPS']) ? 'http' : 'https')."://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        ?>

        <!-- Left Side -->
        <aside class="w-1/6 h-screen flex items-center justify-center sm:block hidden">
            <ul class="flex flex-col space-y-5 w-full h-full items-start justify-start px-4 pt-20">
                <li class="list-none w-full bg-slate-200 font-semibold px-1 py-3 rounded-lg <?php if($url == ROOTURL.'/wishes/index'): ?> bg-violet-600 text-white <?php endif; ?> hover:bg-violet-600 hover:text-white transition-all duration-300 navlinks"><a href="<?php echo ROOTURL; ?>/wishes/index"><i class="fa-solid fa-border-all me-1"></i>Dashboards</a></li>
                <li class="list-none w-full bg-slate-200 font-semibold px-1 py-3 rounded-lg <?php if($url == ROOTURL.'/wishes/filter/1'): ?> bg-violet-600 text-white <?php endif; ?> hover:bg-violet-600 hover:text-white transition-all duration-300 navlinks"><a href="<?php echo ROOTURL; ?>/wishes/filter/1"><i class="fa-regular fa-clock me-1"></i>Pending Wishes</a></li>
                <li class="list-none w-full bg-slate-200 font-semibold px-1 py-3 rounded-lg <?php if($url == ROOTURL.'/wishes/filter/2'): ?> bg-violet-600 text-white <?php endif; ?> hover:bg-violet-600 hover:text-white transition-all duration-300 navlinks"><a href="<?php echo ROOTURL; ?>/wishes/filter/2"><i class="fa-solid fa-check me-1"></i>Completed</a></li>
            </ul>
        </aside>


        <!-- Start Main Section -->
        <div class="flex-auto bg-gray-300 h-screen py-5 px-5 overflow-y-scroll">

            <!-- Start title -->
            <h1 class="font-bold text-2xl text-white text-center bg-violet-600 py-5 rounded-xl mb-5">My 2025 Wishes</h1>

            <!-- Top navbar -->
            <nav class="w-full sm:hidden block">
                <ul class="flex items-center justify-between  w-full mb-5">
                    <li class="list-none bg-slate-200 font-semibold p-3 rounded-lg <?php if($url == ROOTURL.'/wishes/index'): ?> bg-violet-600 text-white <?php endif; ?> hover:bg-violet-600 hover:text-white transition-all duration-300 navlinks"><a href="<?php echo ROOTURL; ?>/wishes/index">Dashboards</a></li>
                    <li class="list-none bg-slate-200 font-semibold p-3 rounded-lg <?php if($url == ROOTURL.'/wishes/filter/1'): ?> bg-violet-600 text-white <?php endif; ?> hover:bg-violet-600 hover:text-white transition-all duration-300 navlinks"><a href="<?php echo ROOTURL; ?>/wishes/filter/1">Pending</a></li>
                    <li class="list-none bg-slate-200 font-semibold p-3 rounded-lg <?php if($url == ROOTURL.'/wishes/filter/2'): ?> bg-violet-600 text-white <?php endif; ?> hover:bg-violet-600 hover:text-white transition-all duration-300 navlinks"><a href="<?php echo ROOTURL; ?>/wishes/filter/2">Completed</a></li>
                </ul>
            </nav>

            <!-- Start Progress -->
            <!-- <div class="w-full h-20 flex flex-col justify-between bg-violet-600 rounded-lg p-3 mb-10">
                <span class="text-white font-light text-lg">75% of the year has passed </span>
                <div class="w-full h-2 bg-gray-100/20 rounded-full overflow-hidden">
                    <div class="w-[50%] h-full bg-white"></div>
                </div>
            </div> -->

            <!-- Start large screen Wishes -->
            <div class="grid grid-cols-3 gap-5 hidden sm:grid">

                <?php foreach($datas['wishes'] as $wish): ?>
                    <?php if($wish['user_id'] === $_SESSION['user_id']): ?>
                        <div class="flex flex-col space-y-3 bg-white rounded-lg px-3 py-3 shadow-[5px_5px_1px_rgba(0,0,0,0.2)]">
                            <!-- title and icons -->
                            <div class="w-full flex items-center justify-between">
                                <h1 class="text-xl font-bold capitalize <?php if($wish['statusname'] === 'Completed'): ?> line-through <?php endif; ?>"><?php echo $wish['title']; ?></h1>
                                <div class="flex items-center justify-center space-x-2">
                                    
                                    <input type="checkbox" class="w-4 h-4 cursor-pointer accent-green-600 text-white rounded-full change-btn" <?php if($wish['status_id'] === 2): ?>checked<?php endif; ?> data-id="<?php echo $wish['id']; ?>">

                                    <a href="<?php echo ROOTURL;?>/wishes/edit/<?php echo $wish['id'] ?>" class="hover:text-blue-500 transition-colors duration-300"><i class="fa-regular fa-edit text-lg"></i></a>
                                    
                                    <div>
                                        <form action="<?php echo ROOTURL; ?>/wishes/delete/<?php echo $wish['id']; ?>" method="POST" class="m-0 p-0">
                                            <button type="submit" name="submit" class="hover:text-red-500 transition-colors duration-300"><i class="fa-regular fa-trash-can text-lg"></i></button>
                                        </form>
                                    </div>
                                    
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="w-full max-h-20 px-3 py-3 shadow-[inset_0_0_3px_rgba(0,0,0,0.2)] rounded-xl overflow-y-scroll">
                                <p class="text-justify text-xs font-thin min-h-20"><?php echo $wish['details']; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

            </div>

            <!-- Start Small screen Wishes -->
            <div class="grid grid-cols-1 gap-5 sm:hidden">

                <?php foreach($datas['wishes'] as $wish): ?>
                    <?php if($wish['user_id'] === $_SESSION['user_id']): ?>
                        <div class="flex flex-col space-y-3 bg-white rounded-lg px-3 py-3 shadow-[5px_5px_1px_rgba(0,0,0,0.2)]">
                            <!-- title and icons -->
                            <div class="w-full flex items-center justify-between">
                                <h1 class="text-xl font-bold capitalize <?php if($wish['statusname'] === 'Completed'): ?> line-through <?php endif; ?>"><?php echo $wish['title']; ?></h1>
                                <div class="flex items-center justify-center space-x-2">
                                    
                                    <input type="checkbox" class="w-4 h-4 cursor-pointer accent-green-600 text-white rounded-full change-btn" <?php if($wish['status_id'] === 2): ?>checked<?php endif; ?> data-id="<?php echo $wish['id']; ?>">

                                    <a href="<?php echo ROOTURL;?>/wishes/edit/<?php echo $wish['id'] ?>" class="hover:text-blue-500 transition-colors duration-300"><i class="fa-regular fa-edit text-lg"></i></a>
                                    
                                    <div>
                                        <form action="<?php echo ROOTURL; ?>/wishes/delete/<?php echo $wish['id']; ?>" method="POST" class="m-0 p-0">
                                            <button type="submit" name="submit" class="hover:text-red-500 transition-colors duration-300"><i class="fa-regular fa-trash-can text-lg"></i></button>
                                        </form>
                                    </div>
                                    
                                </div>
                            </div>

                            <!-- Details -->
                            <div class="w-full max-h-20 px-3 py-3 shadow-[inset_0_0_3px_rgba(0,0,0,0.2)] rounded-xl overflow-y-scroll">
                                <p class="text-justify text-xs font-thin min-h-20"><?php echo $wish['details']; ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>

            </div>

        </div>
        <!-- End Main Section -->
        
        <!-- Logout -->
        <a href="<?php echo ROOTURL; ?>/users/logout" class="w-16 h-16 rounded-full absolute bottom-28 right-10 bg-red-600 text-white flex items-center justify-center hover:bg-red-500 transition-colors duration-300 ease-in-out">
            <i class="fa-solid fa-arrow-right-from-bracket text-2xl font-bold"></i>
        </a>

        <!-- Add new Wish -->
        <a href="<?php echo ROOTURL; ?>/wishes/create" class="w-16 h-16 rounded-full absolute bottom-10 right-10 bg-violet-600 text-white flex items-center justify-center hover:bg-violet-500 transition-colors duration-300 ease-in-out">
            <i class="fa-regular fa-plus text-2xl font-bold"></i>
        </a>

        

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script>
            $(document).ready(function(){
                $('.change-btn').change(function(){
                    // console.log('hi');

                    const getid = $(this).data('id');
                    // console.log(getid);// 6

                    let setstatus = $(this).prop('checked') === true ? 2 : 1;
                    // console.log(setstatus); // will change 1(pending) or 2(completed)

                    $.ajax({
                        url:`<?php echo ROOTURL; ?>/wishes/togglestatus/${getid}`, // this will send to the route, and the systemcore will do as well
                        type:'POST',
                        dataType:'json',
                        data:{"status_id":setstatus},
                        success:function(response){
                            if(response.success){
                                
                                window.location.href="<?php echo ROOTURL; ?>/wishes/index";
                            }
                        },
                        error:function(err){
                            console.log(err);
                        }
                    });
                });

                //Flash Timeout
                setTimeout(function(){
                    $('.settimeout').remove();
                },3000);


                
            });
        </script>

        <!-- //this will not work since the nthe link is click, the page is reload and the dashboard is always active -->
        <!-- <script>
            //navlinks active
            let getnavlinks = document.querySelectorAll('.navlinks');
            // console.log(getnavlinks); nodelist 6

            getnavlinks.forEach(function(link){

                link.addEventListener('click',function(){
                    getnavlinks.forEach((eachlink)=>{
                        eachlink.classList.remove('bg-violet-600','text-white');
                    });

                    link.classList.add('bg-violet-600','text-white');
                });
            });
        </script> -->
</body>
</html>

<!-- 

-->