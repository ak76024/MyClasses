<?php 
include_once "../checklogin.php";
include_once "../../assets/msg/msg.html";
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
  <title>Add New Student - Teacher Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' }
  </script>
</head>
<body class="flex bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 min-h-screen">
  <?php include_once "../sidenav.php";?>

  <!-- Main Content -->
  <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6">

    <?php $page="Add Student"; include '../navbar.php'; ?>

    <!-- Add Student Form -->
    <div class="bg-white dark:bg-gray-900 rounded-lg shadow p-6">
      <h3 class="text-lg font-bold mb-4">👨‍🎓 Student Information</h3>
      <form class="space-y-4">
        
        <!-- Full Name -->
        <div>
          <label class="block mb-1 font-medium">Full Name</label>
          <input id="name" type="text" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="Enter student's full name">
        </div>

        <!-- Email -->
        <div>
          <label class="block mb-1 font-medium">Email</label>
          <input id="email" type="email" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="student@example.com">
        </div>

        <!-- Phone -->
        <div>
          <label class="block mb-1 font-medium">Phone Number</label>
          <input id="phNo" type="number" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="+91 9876543210">
        </div>
        <div>
          <label class="block mb-1 font-medium">Password</label>
          <input id="password" type="text" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="Enter password for student">
        </div>

        <!-- Class & Roll Number -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block mb-1 font-medium">Class</label>
            <input id="class" type="number" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600" placeholder="e.g. 10th Grade">
          </div>
          <div>
            <label class="block mb-1 font-medium">Medium</label>
            <select id="medium" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600">
              <option value="0">Select Medium</option>
              <option value="Eng">English</option>
              <option value="Hin">Hindi</option>
            </select>
          </div>
        </div>

        <!-- Gender -->
        <div>
          <label class="block mb-1 font-medium">Gender</label>
          <select id="gender" class="w-full p-2 border rounded dark:bg-gray-700 dark:border-gray-600">
            <option value="0">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
          </select>
        </div>
        <!-- Buttons -->
        <div class="flex gap-4 mt-4">
          <button type="button" id="addStudentBtn" onclick="addStudent()" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"><div class="loader"></div> + Add Student</button>
          <button type="reset" class="px-6 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600">❌ Reset</button>
        </div>
      </form>
    </div>
  </main>
</body>
<script>
  async function addStudent(){
    let loader = document.querySelector(".loader");
    let addStudentBtn = document.getElementById("addStudentBtn");
    loader.style.display = "inline-block";
    addStudentBtn.disabled = true;
    let name = document.getElementById('name').value;
    let email = document.getElementById('email').value;
    let phNo = document.getElementById('phNo').value;
    let studentClass = document.getElementById('class').value;
    let medium = document.getElementById('medium').value;
    let gender = document.getElementById('gender').value;
    let password = document.getElementById('password').value;
    if(name === "" || email === "" || phNo === "" || studentClass === "" || medium === "" || password === ""){
      showMessage("err","All fields are required!");
      loader.style.display = "none";
      addStudentBtn.disabled = false;
      return;
    }else if(gender === "0"){
      showMessage("err","Please select a gender!");
      loader.style.display = "none";
      addStudentBtn.disabled = false;
      return;
    }else if(name.length < 3){
      showMessage("err","Name should be at least 3 characters long!");
      loader.style.display = "none";
      addStudentBtn.disabled = false;
      return;
    }else if(phNo.length < 10){
      showMessage("err","Please enter a valid phone number!");
      loader.style.display = "none";
      addStudentBtn.disabled = false;
      return;
    }
    try {
      let response = await fetch("add_student_api.php",{
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          name: name,
          email: email,
          phNo: phNo,
          class: studentClass,
          medium: medium,
          gender: gender,
          password: password
        })
      });
      let result = await response.json();
      if(result.status === "success"){
        showMessage("suc", result.message);
        document.querySelector("form").reset();
      }else{
        showMessage("err", result.message);
      }
    } catch (error) {
      showMessage("err","An error occurred. Please try again.");
    } finally {
      loader.style.display = "none";
      addStudentBtn.disabled = false;
    }
  }
</script>
</html> 