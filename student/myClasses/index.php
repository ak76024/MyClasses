<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>My Classes - Student Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' }
  </script>
</head>
<body class="flex bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 min-h-screen">

  <?php include '../sidenav.php'; ?>
  
  <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6">
      
    <?php $page = "My Classes"; include '../navbar.php'; ?>

    <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6">
      <h3 class="text-lg font-semibold mb-4">Enrolled Classes</h3>
      <table class="w-full border-collapse">
        <thead class="bg-gray-100 dark:bg-gray-800">
          <tr>
            <th class="p-3 text-left">Class</th>
            <th class="p-3 text-left">Subject</th>
            <th class="p-3 text-left">Teacher</th>
            <th class="p-3 text-left">Next Schedule</th>
            <th class="p-3 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b dark:border-gray-700">
            <td class="p-3">Class 10</td>
            <td class="p-3">Mathematics</td>
            <td class="p-3">Ramesh Kumar</td>
            <td class="p-3">Today 6 PM</td>
            <td class="p-3"><span class="text-green-500 font-semibold">Active</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
