<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Wish</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="w-full h-screen flex items-center justify-center px-5">
        <div class="md:w-1/3 w-full bg-gray-200 p-10 rounded-2xl flex flex-col space-y-5">

            <a href="<?php echo ROOTURL; ?>/wishes" class="text-sm font-semibold"><i class="fa-solid fa-arrow-left me-1"></i>Back</a>

            <h1 class="font-bold text-xl">Edit Wish</h1>

            <form action="<?php echo ROOTURL; ?>/wishes/edit/<?php echo $datas['id']; ?>" method="POST">

                <div class="mb-3 flex flex-col">
                    <label for="title" class="text-sm">Title</label>
                    <input type="text" name="title" id="title" class="w-full border-2 border-gray-300 rounded-lg focus:outline-none px-2 py-2 text-xs transition-colors" placeholder="e.g, run a marathon" value="<?php echo $datas['title']; ?>" >
                    <span class="text-xs text-red-500"><?php echo $datas['titleerr']; ?></span>
                </div>

                <!-- status -->
                <div class="mb-3 flex flex-col">
                    <label for="status_id" class="text-sm">Status</label>
                    <select name="status_id" id="status_id" class="w-full border-2 border-gray-300 rounded-lg focus:outline-none px-2 py-2 text-xs transition-colors">
                        <!-- we will fetch from status model -->
                        <option selected disabled>Choose Status</option>
                        <?php foreach($datas['statuses'] as $status):?>
                            <option value="<?php echo $status['statusid']; ?>" 
                            <?php if($status['statusid'] == $datas['status_id']): ?>
                                selected
                            <?php endif; ?>
                            ><?php echo $status['statusname']; ?></option>
                        <?php endforeach;?>
                    </select>
                    <span class="text-xs text-red-500"><?php echo $datas['status_iderr'] ?></span>
                </div>

                <div class="mb-3 flex flex-col">
                    <label for="details" class="text-sm">Details (Optional)</label>
                    <textarea name="details" id="details" class="rounded-lg border-2 border-gray-300 focus:outline-none px-2 py-1 text-xs" rows="6"><?php echo $datas['details']; ?></textarea>
                </div>

                <div class="w-full">
                    <button type="submit" class="w-full bg-violet-500 rounded-lg text-white font-semibold text-sm py-2 hover:bg-violet-600 transition-all duration-300">Update Wish</button>
                </div>

            </form>

            <div class="text-center">
                <form action="<?php echo ROOTURL; ?>/wishes/delete/<?php echo $datas['id']; ?>" method="POST" class="m-0 p-0">
                    <button type="submit" name="submit" class="text-sm font-semibold text-red-500">Delete this wish</i></button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>