<?php 
include_once "../checklogin.php";
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>Attendance - Teacher Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' }
  </script>
</head>
<body class="flex bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 min-h-screen">

  <?php include_once "../sidenav.php";?>

  <main class="flex-1 p-6 max-h-screen overflow-y-auto">

    <?php $page="Attendance"; include_once "../navbar.php";?>

    <div class="bg-white dark:bg-gray-900 rounded-lg shadow overflow-x-auto">
      <div class="p-4 flex justify-between items-center">
        <span class="font-semibold text-lg">Mark Attendance</span>
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
          💾 Save Attendance
        </button>
      </div>
      <table class="w-full border-collapse">
        <thead class="bg-gray-100 dark:bg-gray-700">
          <tr>
            <th class="p-3 text-left">Roll No</th>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Class</th>
            <th class="p-3 text-left">Date</th>
            <th class="p-3 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b dark:border-gray-700">
            <td class="p-3">01</td>
            <td class="p-3">Rahul Sharma</td>
            <td class="p-3">Class 10</td>
            <td class="p-3">13 Sept 2025</td>
            <td class="p-3">
              <select class="bg-gray-200 dark:bg-gray-700 p-2 rounded">
                <option>Present</option>
                <option>Absent</option>
                <option>Leave</option>
              </select>
            </td>
          </tr>
          <tr class="border-b dark:border-gray-700">
            <td class="p-3">02</td>
            <td class="p-3">Ananya Singh</td>
            <td class="p-3">Class 10</td>
            <td class="p-3">13 Sept 2025</td>
            <td class="p-3">
              <select class="bg-gray-200 dark:bg-gray-700 p-2 rounded">
                <option>Present</option>
                <option>Absent</option>
                <option>Leave</option>
              </select>
            </td>
          </tr>
          <tr>
            <td class="p-3">03</td>
            <td class="p-3">Rohit Verma</td>
            <td class="p-3">Class 10</td>
            <td class="p-3">13 Sept 2025</td>
            <td class="p-3">
              <select class="bg-gray-200 dark:bg-gray-700 p-2 rounded">
                <option>Present</option>
                <option>Absent</option>
                <option>Leave</option>
              </select>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>