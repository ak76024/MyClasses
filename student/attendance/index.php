<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>Attendance - Student Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' }
  </script>
</head>
<body class="flex bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 min-h-screen">

  <?php include '../sidenav.php'; ?>

  <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6">

    <?php $page = "Attendance"; include '../navbar.php'; ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
      <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">📅 Total Classes</h3>
        <p class="text-2xl font-bold mt-2">40</p>
      </div>
      <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">✅ Attended</h3>
        <p class="text-2xl font-bold mt-2 text-green-500">36</p>
      </div>
      <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">❌ Missed</h3>
        <p class="text-2xl font-bold mt-2 text-red-500">4</p>
      </div>
      <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold">📊 Attendance %</h3>
        <p class="text-2xl font-bold mt-2 text-blue-500">90%</p>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6">
      <h3 class="text-lg font-bold mb-4">📑 Attendance Records</h3>
      <table class="w-full border-collapse">
        <thead>
          <tr class="bg-gray-200 dark:bg-gray-800">
            <th class="p-3 text-left">Date</th>
            <th class="p-3 text-left">Subject</th>
            <th class="p-3 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          <tr class="border-b border-gray-200 dark:border-gray-700">
            <td class="p-3">01 Sep 2025</td>
            <td class="p-3">Mathematics</td>
            <td class="p-3"><span class="bg-green-500 text-white px-2 py-1 rounded">Present</span></td>
          </tr>
          <tr class="border-b border-gray-200 dark:border-gray-700">
            <td class="p-3">02 Sep 2025</td>
            <td class="p-3">Computer Science</td>
            <td class="p-3"><span class="bg-red-500 text-white px-2 py-1 rounded">Absent</span></td>
          </tr>
          <tr class="border-b border-gray-200 dark:border-gray-700">
            <td class="p-3">03 Sep 2025</td>
            <td class="p-3">English</td>
            <td class="p-3"><span class="bg-yellow-500 text-white px-2 py-1 rounded">Late</span></td>
          </tr>
          <tr>
            <td class="p-3">04 Sep 2025</td>
            <td class="p-3">Science</td>
            <td class="p-3"><span class="bg-green-500 text-white px-2 py-1 rounded">Present</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>