<?php 
include_once "../checklogin.php";
?>
<!DOCTYPE html>
<html lang="en" class="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications - Teacher Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class'
    }
  </script>
</head>

<body class="bg-gray-100 flex flex-col md:flex-row min-h-screen">

  <!-- Sidebar -->
  <?php include_once "../sidenav.php"; ?>

  <!-- Main Content -->
  <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6 bg-gray-200 dark:bg-[#000000b6]">

    <?php $page = "DashBoard";
    include_once "../navbar.php"; ?>

    <!-- Notifications List -->
    <div id="notifications" class="space-y-4">

      <!-- Notification 1 -->
      <div class="p-4 bg-blue-50 dark:bg-gray-900 rounded-lg border-l-4 border-blue-600 relative">
        <div class="flex justify-between items-center">
          <h3 class="font-bold dark:text-white">New Student Registered</h3>
          <span class="text-sm font-semibold text-gray-500">2 hours ago</span>
        </div>
        <p class="text-gray-700 dark:text-gray-300 mt-1">Rahul Kumar has joined Class 10 - Mathematics.</p>
        <div class="my-2 lg:flex lg:items-center lg:gap-5">
          <input type="text" placeholder="Type your reply..." class="w-[80%] m-4 p-2 border border-gray-300 rounded dark:bg-gray-700 dark:text-white">
          <button class="text-white bg-blue-600 rounded px-4 py-2 hover:bg-blue-700">Reply</button>
          <button class="text-white bg-red-600 rounded px-4 py-2 hover:bg-red-700">Delete</button>
        </div>
      </div>
    </div>
  </main>
</body>

</html>