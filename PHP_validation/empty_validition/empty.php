

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white w-full max-w-lg p-8 rounded-2xl shadow-lg">

        <h2 class="text-3xl font-bold text-center text-blue-600 mb-6">
            Registration Form
        </h2>

        <form action=" " method="POST"  class="space-y-5">

            <!-- Name -->
            <div>
                <label class="block mb-2 font-semibold">Full Name</label>
                <input 
                    type="text" 
                    name="name"
                    placeholder="Enter your name"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Email -->
            <div>
                <label class="block mb-2 font-semibold">Email Address</label>
                <input 
                    type="email" 
                    name="email"
                    placeholder="Enter your email"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Password -->
            <div>
                <label class="block mb-2 font-semibold">Password</label>
                <input 
                    type="password" 
                    name="password"
                    placeholder="Enter password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block mb-2 font-semibold">Confirm Password</label>
                <input 
                    type="password" 
                    name="confirm_password"
                    placeholder="Confirm password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Phone -->
            <div>
                <label class="block mb-2 font-semibold">Phone Number</label>
                <input 
                    type="text" 
                    name="phone"
                    placeholder="Enter phone number"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Age -->    
            <!-- <div>
                <label class="block mb-2 font-semibold">Age</label>
                <input 
                    type="number" 
                    name="age"
                    placeholder="Enter age"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div> -->

            <!-- Gender -->
            <!-- <div>
                <label class="block mb-2 font-semibold">Gender</label>

                <div class="flex gap-5 mt-2">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="gender" value="Male">
                        Male
                    </label>

                    <label class="flex items-center gap-2">
                        <input type="radio" name="gender" value="Female">
                        Female
                    </label>
                </div>
            </div> -->

            <!-- Course -->
            <!-- <div>
                <label class="block mb-2 font-semibold">Select Course</label>

                <select 
                    name="course"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">Choose Course</option>
                    <option>PHP</option>
                    <option>Laravel</option>
                    <option>React</option>
                    <option>Node JS</option>
                </select>
            </div> -->

            <!-- Address -->
            <!-- <div>
                <label class="block mb-2 font-semibold">Address</label>

                <textarea 
                    name="address"
                    rows="4"
                    placeholder="Enter address"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                ></textarea>
            </div> -->

            <!-- File Upload -->
            <!-- <div>
                <label class="block mb-2 font-semibold">Upload Image</label>

                <input 
                    type="file" 
                    name="image"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2"
                >
            </div> -->

            <!-- Checkbox -->
            <div class="flex items-center gap-2">
                <input type="checkbox" name="terms">
                <label>I agree to terms & conditions</label>
            </div>

            <!-- Submit Button -->
            <button 
                type="submit"
                name="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition duration-300"
            >
                Submit Form
            </button>

        </form>

    </div>

</body>
</html>