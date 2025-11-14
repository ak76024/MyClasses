<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>Settings - Student Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' }
  </script>
</head>
<body class="flex bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 min-h-screen">

  <?php include '../sidenav.php'; ?>

  <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6">

    <?php $page = "Settings"; include '../navbar.php'; ?>

    <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6">
      <h3 class="text-lg font-bold mb-4">👤 Profile Settings</h3>
      <form class="space-y-4">
        <div>
          <label class="block mb-1 font-medium">Student ID</label>
          <input type="text" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" value="STU123456" disabled>
        </div>
        <div>
          <label class="block mb-1 font-medium">Full Name</label>
          <input type="text" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="Enter your name" value="John Doe">
        </div>
        <div>
          <label class="block mb-1 font-medium">Email</label>
          <input type="email" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="Enter your email" value="john@example.com">
        </div>
        <div>
          <label class="block mb-1 font-medium">Phone</label>
          <input type="tel" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="+91 9876543210">
        </div>
        <!-- button for change password -->
        <button class="px-4 py-2 bg-blue-600 text-white rounded-lg">Change Password</button>
      </form>
    </div>
    <div class="mt-6">
      <button class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
        💾 Save Changes
      </button>
    </div>
  </main>
</body>
</html>