<form action="" class="flex flex-col gap-4 items-center px-1 py-1">
    <div class="">
        <p class="lg:text-2xl sm:text-xl mb-1 font-bold text-red-950 ">Login <span class="text-red-900">Form</span></p>
    </div>

    <div>
        <label for="username" class="text-sm block text-red-950 mb-1">Username*</label>
        <input type="text" id="username"
            class="w-full px-3 py-1 border-2 shadow-xl -mt-1 border-red-950 rounded-lg focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />
    </div>

    <div>
        <label for="password" class="text-sm  block text-red-950  mb-1">Password*</label>

        <button type="button" id="togglePassword" class="toggle-button sm:ml-[100px] lg:ml-[170px] md:ml-[150px] text-red-950 text-sm">Show</button>

        <input type="password" id="password"
            class="w-full px-3 py-1 border shadow-xl rounded-lg -mt-1 border-2 border-red-950 focus:outline-none focus:ring-1 focus:shadow-lg focus:ring-red-950" />
    </div>

    <button type="submit"
        class="w-1/2 sm:w-full bg-red-900 text-white mt-3 py-2 rounded-lg hover:bg-red-950 focus:ring-2 focus:ring-red-900 transition">
        Login
    </button>


    <div class="">
        <div class="text-xs font-medium">
            <p>New to Prem Fitness Gym? <span class="text-red-950 font-bold hover:text-red-900"><a href="../pages/register.php">Sign Up</a></span></p>
            <div class="ml-12">
                <p class="items-center">Forget Password ?</p>
            </div>
        </div>
    </div>

</form>