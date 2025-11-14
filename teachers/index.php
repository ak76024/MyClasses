<?php 
include_once "checklogin.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teacher Dashboard</title>
  <link rel="shortcut icon" href="../assets/icon/favicon.ico" type="image/x-icon">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class'
    }
  </script>
</head>

<body class="bg-gray-100 flex flex-col md:flex-row min-h-screen">

<?php include_once "sidenav.php";?>

  <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6 bg-gray-200 dark:bg-[#000000b6]">
    <?php $page="DashBoard"; include_once "navbar.php";?>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
      <a href="student/?page=student" class="<?php echo $div1; ?>">
        <h3 class="<?php echo $h3; ?>">Total Students</h3>
        <p id="students" class="text-2xl font-bold text-gray-800 dark:text-white">0</p>
      </a>
      <div class="<?php echo $div1; ?>">
        <h3 class="<?php echo $h3; ?>">Active Classes</h3>
        <p id="classes" class="text-2xl font-bold text-gray-800 dark:text-white">0</p>
      </div>
      <div class="<?php echo $div1; ?>">
        <h3 class="<?php echo $h3; ?>">Pending Fees</h3>
        <p id="fees" class="text-2xl font-bold text-red-500">₹0</p>
      </div>
      <div class="<?php echo $div1; ?>">
        <h3 class="<?php echo $h3; ?>">Next Class</h3>
        <p id="nextClass" class="text-xl font-bold text-green-600">Today 6 PM</p>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow mb-6">
      <h3 class="text-lg dark:text-white font-semibold mb-4">Schedule</h3>
      <p class="text-gray-600 dark:text-gray-300">Upcoming classes will appear here.</p>
    </div>

    <div class="bg-white dark:bg-gray-800 dark:text-white p-6 rounded-lg shadow">
      <h3 class="text-lg font-semibold mb-4">Recent Activity</h3>
      <ul class="space-y-2 text-gray-700 dark:text-gray-300">
        <li>✅ Attendance marked for Class 10 Maths</li>
        <li>💰 Fee received from Ananya Singh</li>
        <li>📚 New student added: Rahul Sharma</li>
      </ul>
    </div>
  </main>
</body>
</html>