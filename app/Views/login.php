<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AmandaForm</title>
    <link rel="stylesheet" href="<?=base_url('css/output.css') ?>">
    <link rel="stylesheet" href="<?= base_url("fonts/aws/css/all.css")?>">
</head>
<body class="mx-auto px-4 sm:px-6 md:px-8 lg:px-[5rem] bg-gray-100 min-h-screen flex justify-center items-center py-4">
    <div class="container w-full max-w-7xl flex flex-col lg:flex-row items-center justify-around bg-white py-6 sm:py-8 md:py-12 lg:py-[5rem] rounded-sm shadow-lg">
        <!-- Image Section - Hidden on mobile, visible on large screens -->
        <div class="gambar bg-white hidden lg:block">
            <img src="<?=base_url("img/loginpage.svg")?>" alt="Login Illustration" class="w-[550px]">
            <footer class="text-center text-sm text-gray-500 mt-4">powered by ITA5</footer>
        </div>
        
        <!-- Form Section -->
        <div class="form w-full lg:w-auto px-4 sm:px-0">
            <div class="flex gap-1 items-center w-full mx-auto justify-center mb-6 sm:mb-8">
                <img src="<?=base_url("img/logohitam.png")?>" alt="Logo" class="w-16 sm:w-20 block">
            </div>
            
            <div class="w-full sm:w-[400px] mx-auto p-4 sm:p-6 md:p-8 rounded-md border-1 border-gray-300">
                <form action="<?= base_url('auth/login') ?>" method="post">
                    <div class="mb-4 flex flex-col gap-2">
                        <label for="username" class="text-gray-700 text-sm sm:text-base">username</label>
                        <input type="text" id="username" name="username" class="w-full border-1 border-gray-300 p-2 sm:p-3 rounded-sm focus:outline-none focus:border-[#FFA15E] focus:shadow-outline bg-gray-50 text-sm sm:text-base" placeholder="Enter your Username" required>
                    </div>
                    <div class="mb-6 flex flex-col gap-2">
                        <label for="password" class="text-gray-700 text-sm sm:text-base">password</label>
                        <input type="password" id="password" name="password" class="w-full border-1 border-gray-300 p-2 sm:p-3 rounded-sm focus:outline-none focus:border-[#FFA15E] focus:shadow-outline bg-gray-50 text-sm sm:text-base" placeholder="Enter your Password" required>
                    </div>
                    <!-- <div class="mb-6 flex items-center">
                        <input type="checkbox" id="remember_me" name="remember_me" class="mr-2 h-4 w-4 text-[#FFA15E] focus:ring-[#FFA15E] border-gray-300 rounded">
                        <label for="remember_me" class="text-gray-700 text-sm sm:text-base">Remember me</label>
                    </div> -->

                    <div class="flex items-center justify-between">
                        <button type="submit" class="bg-[#FFA15E] cursor-pointer hover:bg-[#f7924b] text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline w-full border-1 border-white text-sm sm:text-base">
                            Login
                        </button>
                    </div>
                </form>
                <p class="text-center text-gray-400 text-xs sm:text-sm mt-4">
                    Don't have an account? <a href="<?= base_url('register') ?>" class="text-blue-500 hover:text-[#FFA15E]">Register here</a>
                </p>
            </div>
            
            <!-- Footer for mobile - visible only on small screens -->
            <footer class="text-center text-sm text-gray-500 mt-6 lg:hidden">powered by ITA5</footer>
        </div>
        
    </div>
    
    
</body>
</html>