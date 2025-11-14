<?php
$input = "w-full p-3 rounded bg-gray-100 dark:bg-gray-700";
include_once "../checklogin.php";
include_once "../../assets/msg/msg.html";
?>
<!DOCTYPE html>
<html lang="en" class="dark">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>Settings - Teacher Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class'
    }
  </script>
  <style>
    input {
      font-weight: bold !important;
    }
  </style>
</head>

<body class="flex bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 min-h-screen">

  <?php include_once "../sidenav.php"; ?>

  <!-- Main Content -->
  <main class="flex-1 p-6 max-h-screen overflow-y-auto">

    <?php $page = "Settings";
    include_once "../navbar.php"; ?>

    <!-- Settings Form -->
    <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6 space-y-8">

      <!-- Profile Settings -->
      <section>
        <h3 class="text-lg font-semibold mb-4">👤 Profile Settings</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block mb-2">Full Name</label>
            <input type="text" id="aame" class="<?php echo $input; ?>" placeholder="Enter full name">
          </div>
          <div>
            <label class="block mb-2">Email</label>
            <input type="email" id="email" class="<?php echo $input; ?>" placeholder="Enter email">
          </div>
          <div>
            <label class="block mb-2">Phone</label>
            <input type="tel" id="phone" class="<?php echo $input; ?>" placeholder="Enter phone">
          </div>
        </div>
        <button onclick="saveProfile()" class="mt-4 disabled:bg-blue-800 disabled:cursor-not-allowed bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700"><div id="saveInfoLoader" class="loader"></div>💾 Save Profile</button>
      </section>

      <hr class="border-gray-300 dark:border-gray-700">

      <!-- Change Password -->
      <section>
        <h3 class="text-lg font-semibold mb-4">🔒 Change Password</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label class="block mb-2">Current Password</label>
            <input type="password" id="currentPassword" class="<?php echo $input; ?> password-field" placeholder="Enter current password">
          </div>
          <div>
            <label class="block mb-2">New Password</label>
            <input type="password" id="newPassword" class="<?php echo $input; ?> password-field" placeholder="Enter new password">
          </div>
          <div>
            <label class="block mb-2">Confirm Password</label>
            <input type="password" id="confirmPassword" class="<?php echo $input; ?> password-field" placeholder="Confirm new password">
          </div>
        </div>
        <label for="showPassword" class="m-4">Show Passwords</label>
        <input type="checkbox" id="showPassword" class="mt-4"><br>
        <button class="mt-4 bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700"><div id="updatePasswordLoader" class="loader"></div>✅ Update Password</button>
      </section>

      <hr class="border-gray-300 dark:border-gray-700">
    </div>
  </main>
</body>
<script>
  // toggle password visibility
  const showPasswordCheckbox = document.getElementById('showPassword');
  showPasswordCheckbox.addEventListener('change', function() {
    // Select inputs by a class instead of type
    const passwordFields = document.querySelectorAll('.password-field');

    passwordFields.forEach(field => {
      field.type = this.checked ? 'text' : 'password';
    });
  });

  async function loadData() {
    try{
      let response = await fetch('fetchData.php',
        {
          method: 'GET',
          headers: {
            'Content-Type': 'application/json'
          }
        }
      );
      let data = await response.json();
      if (data.status === 'success') {
        document.querySelector('input[placeholder="Enter full name"]').value = data.profile.name;
        document.querySelector('input[placeholder="Enter email"]').value = data.profile.email;
        document.querySelector('input[placeholder="Enter phone"]').value = data.profile.phoneNo;
      } else {
        showMessage('err', data.message);
      }
    } catch (error) {
      showMessage('err', 'An error occurred while fetching data.' + error.message);
    }
  }
  loadData();

  async function saveProfile() {
    let btn = event.target;
    let loader = document.getElementById('saveInfoLoader');
    btn.disabled = true;
    loader.style.display = 'inline-block';
    let name = document.getElementById('aame').value.trim();
    let email = document.getElementById('email').value.trim();
    let phone = document.getElementById('phone').value.trim();
    try{
      let response = await fetch('updateProfile.php',
        {
          method: 'PUT',
          headers: {
            'Content-Type': 'application/json'            
          },
          body: JSON.stringify({ name: name, email: email, phone: phone })
        }
      );
      let data = await response.json();
      if (data.status === 'success') {
        showMessage('suc', data.message);
        loadData();
      } else {
        showMessage('err', data.message);
      }
    } catch (error) {
      showMessage('err', error.message);
    } finally {
      btn.disabled = false;
      loader.style.display = 'none';
    }
  }
</script>
</html>