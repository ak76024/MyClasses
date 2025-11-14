<?php 
include_once "../checklogin.php";
?>
<!DOCTYPE html>
<html lang="en" class="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>Schedule - Teacher Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class'
    }
  </script>
</head>

<body class="flex bg-gray-100 dark:bg-[#000000b6] text-gray-900 dark:text-gray-100 min-h-screen">

  <?php include_once "../sidenav.php"; ?>

  <main class="flex-1 p-6 max-h-screen overflow-y-auto">

    <?php $page = "Schedule"; include_once "../navbar.php"; ?>

    <div class="bg-white dark:bg-gray-900 rounded-lg shadow overflow-x-auto">
      <div class="p-4 flex justify-between items-center">
        <span class="font-semibold text-lg">Weekly Schedule</span>
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
          ➕ Add Schedule
        </button>
      </div>
      <table class="w-full border-collapse">
        <thead class="bg-gray-100 dark:bg-gray-700">
          <tr>
            <th class="p-3 text-left">Day</th>
            <th class="p-3 text-left">Time</th>
            <th class="p-3 text-left">Class</th>
            <th class="p-3 text-left">Subject</th>
            <th class="p-3 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b dark:border-gray-700">
            <td class="p-3">Monday</td>
            <td class="p-3">6:00 PM</td>
            <td class="p-3">Class 10</td>
            <td class="p-3">Mathematics</td>
            <td class="p-3 flex gap-2">
              <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✏️ Edit</button>
              <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑️ Delete</button>
            </td>
          </tr>
          <tr class="border-b dark:border-gray-700">
            <td class="p-3">Tuesday</td>
            <td class="p-3">5:00 PM</td>
            <td class="p-3">Class 9</td>
            <td class="p-3">Science</td>
            <td class="p-3 flex gap-2">
              <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✏️ Edit</button>
              <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑️ Delete</button>
            </td>
          </tr>
          <tr>
            <td class="p-3">Saturday</td>
            <td class="p-3">10:00 AM</td>
            <td class="p-3">Class 12</td>
            <td class="p-3">English</td>
            <td class="p-3 flex gap-2">
              <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✏️ Edit</button>
              <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑️ Delete</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</body>

</html>