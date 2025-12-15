<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo APPNAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    
    <section class="w-full h-full flex flex-col items-center justify-center space-y-5 px-5">

        <!-- show flash message -->
        <?php flash($sessionname="status_success"); ?>

        <div class="md:w-1/2 w-full flex items-center justify-between">
            <h1 class="text-center font-bold text-3xl">Status Page</h1>
            <a href="<?php echo ROOTURL;?>/statuses/create" class="px-3 py-2 bg-blue-600 text-white font-semibold">Add New</a>
        </div>

        <div class="md:w-1/2 w-full m-5">
            <table class="w-full bg-white text-left">
                <thead class="bg-gray-200">
                    <th class="font-medium text-gray-900 px-6 py-4">No</th>
                    <th class="font-medium text-gray-900 px-6 py-4">Name</th>
                    <th class="font-medium text-gray-900 px-6 py-4">By</th>
                    <th class="font-medium text-gray-900 px-6 py-4">Created_At</th>
                    <th class="font-medium text-gray-900 px-6 py-4">Action</th>
                </thead>
                <tbody>
                    <?php foreach($datas['statuses'] as $status): ?>
                        <!-- we will validate if this user is the owner of this assets -->
                        <?php if($status['user_id'] === $_SESSION['user_id']): ?>
                            <tr class="shadow hover:bg-gray-200 transition-colors duration-300 ease-in-out">
                                <td class="font-normal flex px-6 py-4"><?php echo $status['statusid']; ?></td>
                                <td class="px-6 py-4"><?php echo $status['statusname']; ?></td>
                                <td class="px-6 py-4"><?php echo $status['name']; ?></td>
                                <td class="px-6 py-4"><?php echo date("Y M d", strtotime($status['created_at'])); ?></td>
                                <td class="px-6 py-4">
                                    <div class="inline-flex gap-4">
                                        <a href="<?php echo ROOTURL; ?>/statuses/edit/<?php echo $status['statusid']; ?>"><i class="fas fa-edit text-blue-500"></i></a>
                                        <!-- we need a form for delete so that it will check if post, it will delete or just get, it will show the index -->
                                        <div>
                                            <form action="<?php echo ROOTURL; ?>/statuses/delete/<?php echo $status['statusid']; ?>" method="POST">
                                                <button type="submit" name="submit"><i class="fa-regular fa-trash-can text-red-500"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>

    </section>
    
</body>
</html>

 


