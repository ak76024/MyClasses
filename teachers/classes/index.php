<?php 
include_once "../checklogin.php";
$modelInput ="w-full p-2 border border-gray-300 rounded text-black";
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>Classes - Teacher Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' }
  </script>
</head>
<body class="bg-gray-100 dark:bg-[#000000b6] flex min-h-screen text-gray-900 dark:text-gray-100">

  <?php include_once "../sidenav.php";?>
  <main class="flex-1 p-6 max-h-screen overflow-y-auto">

    <?php $page="Classes"; include_once "../navbar.php";?>

    <!-- model for add class -->
    <div class="fixed inset-0 flex items-center justify-center z-50 hidden" id="add-class-modal">
      <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
        <h2 class="text-xl font-bold mb-4">Add New Class</h2>
        <form id="add-class-form">
          <div class="mb-4">
            <label class="block mb-1">Class Name</label>
            <input type="text" class="<?php echo $modelInput; ?>" required>
          </div>
          <div class="mb-4">
            <label class="block mb-1">Schedule</label>
            <input type="text" class="<?php echo $modelInput; ?>" required>
          </div>
          <div class="mb-4">
            <label class="block mb-1">Number of Students</label>
            <input type="number" class="<?php echo $modelInput; ?>" required>
          </div>
          <div class="flex justify-end gap-2">
            <button type="button" class="px-4 py-2 bg-gray-600 rounded hover:text-black hover:bg-gray-400" onclick="document.getElementById('add-class-modal').classList.add('hidden')">Cancel</button>
            <button type="button" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Add Class</button>
          </div>
        </form>
      </div>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <!-- btn for add class -->
      <div class="flex items-center justify-center bg-white dark:bg-gray-800 p-6 rounded-lg shadow hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer" onclick="document.getElementById('add-class-modal').classList.remove('hidden')">
        <span class="text-4xl text-gray-400 dark:text-gray-500">＋</span>
      </div>
      
      <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-2">Class 10 - Mathematics</h3>
        <p class="text-gray-600 dark:text-gray-300 mb-2">📅 Mon, Wed, Fri - 6:00 PM</p>
        <p class="text-gray-600 dark:text-gray-300 mb-4">👨‍🎓 20 Students</p>
        <div class="flex gap-2">
          <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">📖 Details</button>
          <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✏️ Edit</button>
          <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑️ Delete</button>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-2">Class 9 - Science</h3>
        <p class="text-gray-600 dark:text-gray-300 mb-2">📅 Tue, Thu - 5:00 PM</p>
        <p class="text-gray-600 dark:text-gray-300 mb-4">👨‍🎓 18 Students</p>
        <div class="flex gap-2">
          <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">📖 Details</button>
          <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✏️ Edit</button>
          <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑️ Delete</button>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
        <h3 class="text-lg font-bold mb-2">Class 12 - English</h3>
        <p class="text-gray-600 dark:text-gray-300 mb-2">📅 Sat, Sun - 10:00 AM</p>
        <p class="text-gray-600 dark:text-gray-300 mb-4">👨‍🎓 15 Students</p>
        <div class="flex gap-2">
          <button class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">📖 Details</button>
          <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✏️ Edit</button>
          <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑️ Delete</button>
        </div>
      </div>

    </div>

  </main>
</body>
</html>