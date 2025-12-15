<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen flex items-center justify-center px-5">
    <div class="md:w-1/4 w-full bg-black rounded-xl flex flex-col space-y-16 overflow-hidden shadow-[5px_10px_3px_rgba(0,0,0,0.3)]">
        <div class="w-full flex items-center justify-center pt-16">
            <h1 class="text-white text-xl font-semibold">Sign up</h1>
        </div>

        <!-- form -->
        <div class="w-full border bg-white rounded-[100px_0px_0px_0px] px-10 py-10">
            <form action="<?php echo ROOTURL; ?>/users/register" method="POST">
                <div class="mb-3 flex flex-col">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-green-500 px-2 py-2 text-sm transition-colors" placeholder="Enter your name" value="<?php echo $datas['name']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['nameerr'] ?></span>
                </div>

                <div class="mb-3 flex flex-col">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-green-500 px-2 py-2 text-sm transition-colors" placeholder="Enter your email" value="<?php echo $datas['email']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['emailerr'] ?></span>
                </div>

                <div class="mb-3 flex flex-col">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-green-500 px-2 py-2 text-sm transition-colors" placeholder="Enter your password" value="<?php echo $datas['password']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['passworderr'] ?></span>
                </div>

                <div class="mb-6 flex flex-col">
                    <label for="cfmpassword">Confirm Password</label>
                    <input type="password" name="cfmpassword" id="cfmpassword" class="w-full border border-black focus:border-none focus:outline-none focus:ring-1 focus:ring-green-500 px-2 py-2 text-sm transition-colors" placeholder="Confirm your password" value="<?php echo $datas['cfmpassword']; ?>">
                    <span class="text-xs text-red-500"><?php echo $datas['cfmpassworderr'] ?></span>
                </div>

                <div class="w-full flex flex-col items-center space-y-1">
                    <button type="submit" class="w-full bg-green-500 text-white font-semibold text-normal py-2 hover:bg-green-600 transition-all duration-300">Submit</button>
                    <p class="text-sm font-thin">Already have an account? <a href="<?php echo ROOTURL; ?>/users/login" class="ms-1 text-blue-500 font-normal hover:underline transition-all duration-300">Login</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<!-- 

CREATE TABLE IF NOT EXISTS users(
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT now(),
    updated_at TIMESTAMP DEFAULT now() ON UPDATE now()
);

DESC users;

-->