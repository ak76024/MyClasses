<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../assets/icon/favicon.ico" type="image/x-icon">
    <title>Student Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
</head>

<body class="flex bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 min-h-screen">

    <?php include 'sidenav.php'; ?>
    
    <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6">
        <?php $page = "Welcome, Rahul Sharma 👋"; include 'navbar.php'; ?>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold">📚 Enrolled Classes</h3>
                <p class="text-2xl font-bold mt-2">5</p>
            </div>
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold">🗓️ Upcoming Class</h3>
                <p class="mt-2">Maths - Today 6 PM</p>
            </div>
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold">✅ Attendance</h3>
                <p class="text-2xl font-bold mt-2">92%</p>
            </div>
            <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold">💰 Fees Status</h3>
                <p class="mt-2 text-green-500 font-bold">Paid</p>
            </div>
        </div>

        <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold mb-4">My Classes</h3>
            <table class="w-full border-collapse">
                <thead class="bg-gray-100 dark:bg-gray-800">
                    <tr>
                        <th class="p-3 text-left">Class Day</th>
                        <th class="p-3 text-left">Subject</th>
                        <th class="p-3 text-left">Teacher</th>
                        <th class="p-3 text-left">Next Schedule</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b dark:border-gray-700">
                        <td class="p-3">Class 10</td>
                        <td class="p-3">Mathematics</td>
                        <td class="p-3">Ramesh Kumar</td>
                        <td class="p-3">Today 6 PM</td>
                    </tr>
                    <tr>
                        <td class="p-3">Class 9</td>
                        <td class="p-3">Science</td>
                        <td class="p-3">Ramesh Kumar</td>
                        <td class="p-3">Tomorrow 5 PM</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>
</body>
</html>