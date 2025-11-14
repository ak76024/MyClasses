<?php 
include_once "assets/msg/msg.html";
$btn1 = "px-4 py-2 rounded-md text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed";
$btn2 ="w-full bg-blue-600 text-white py-2 rounded-md hover:bg-blue-700 transition";
$input ="w-full mt-1 px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500";

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
session_start();
if(!isset($_SESSION["url"])){
    $_SESSION["url"] = $protocol . $host;
}
$loginAttempts = $_SESSION['login_attempts'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="assets/icon/favicon.ico" type="image/x-icon">
  <title>Login | Student & Teacher</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 px-5 lg:p-0 flex items-center justify-center min-h-screen">
  <div class="bg-white shadow-lg rounded-lg w-full max-w-md p-8">
    <div class="mb-6">
      <h2 class="text-2xl font-bold text-center text-gray-800">Login</h2>
      <p class="text-center text-gray-500 text-sm">Select your role to login</p>
    </div>

    <!-- Tabs -->
    <div class="flex justify-center mb-4 space-x-4">
      <button onclick="showForm('student')" id="studentBtn" class="<?php echo $btn1; ?>">Student</button>
      <button onclick="showForm('teacher')" id="teacherBtn" class="<?php echo $btn1; ?>">Teacher</button>
    </div>

    <!-- Student Login Form -->
    <form id="studentForm" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Student Email</label>
        <input type="email" required id="studentEmail" class="<?php echo $input; ?>">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" id="studentPass" required class="<?php echo $input; ?> passwordfield">
      </div>
      <div class="flex items-center">
        <input type="checkbox" id="showPassword" class="mr-2 showpassword">
        <label for="showPassword" class="text-sm text-gray-600">Show Password</label>
      </div>
      <button type="button" onclick="loginStudent()" id="studentLoginBtn" class="<?php echo $btn2; ?>"><div class="loader"></div>Login as Student</button>
      <button type="button" onclick="location.href='registration'" class="<?php echo $btn2; ?>">New Student Registration</button>
    </form>
    
    <!-- Teacher Login Form -->
    <form id="teacherForm" class="space-y-4 hidden">
      <div>
        <label class="block text-sm font-medium text-gray-700">Teacher Email</label>
        <input type="email" required id="teacherEmail" class="<?php echo $input; ?>">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Password</label>
        <input type="password" required id="teacherPass" class="<?php echo $input; ?> passwordfield">
      </div>
      <div class="flex items-center">
        <input type="checkbox" id="showPasswordTeacher" class="mr-2 showpassword">
        <label for="showPasswordTeacher" class="text-sm text-gray-600">Show Password</label>
      </div>
      <button type="button" onclick="loginTeacher()" id="teacherLoginBtn" class="<?php echo $btn2; ?>"><div class="loader"></div>Login as Teacher</button>
    </form>
  </div>
  </body>
  <script>
    if(<?php echo $loginAttempts; ?> > 5){
      showMessage('err', 'Too many failed login attempts. Please try again after 10 minutes.');
      document.getElementById('studentLoginBtn').disabled = true;
      document.getElementById('teacherLoginBtn').disabled = true;
    }
    function showForm(role) {
      const studentForm = document.getElementById('studentForm');
      const teacherForm = document.getElementById('teacherForm');
      const studentBtn = document.getElementById('studentBtn');
      const teacherBtn = document.getElementById('teacherBtn');
      if (role === 'student') {
        studentForm.classList.remove('hidden');
        teacherForm.classList.add('hidden');
        studentBtn.classList.add('bg-blue-600', 'text-white');
        studentBtn.classList.remove('bg-blue-100', 'text-blue-600');
        teacherBtn.classList.add('border', 'text-blue-600');
        teacherBtn.classList.remove('bg-blue-600', 'text-white');
      } else {
        teacherForm.classList.remove('hidden');
        studentForm.classList.add('hidden');
        teacherBtn.classList.add('bg-blue-600', 'text-white');
        teacherBtn.classList.remove('bg-blue-100', 'text-blue-600');
        studentBtn.classList.add('border', 'text-blue-600');
        studentBtn.classList.remove('bg-blue-600', 'text-white');
      }
    }
    document.querySelectorAll('.showpassword').forEach(checkbox => {
      checkbox.addEventListener('change', function() {
        const form = this.closest('form');
        form.querySelectorAll('.passwordfield').forEach(input => {
          input.type = this.checked ? 'text' : 'password';
        });
      });
    });
    async function loginStudent() {
      let loginBtn= document.getElementById('studentLoginBtn');
      let teacherBtn = document.getElementById("teacherBtn");
      teacherBtn.disabled = true;
      loginBtn.disabled = true;
      let loader = document.querySelector('#studentForm .loader');
      loader.style.display = 'inline-block';
      let studentEmail = document.getElementById('studentEmail').value;
      let password = document.getElementById('studentPass').value;
      if(studentEmail === "" || password === "") {
        showMessage('err', 'Please fill all fields.');
        loader.style.display = 'none';
        loginBtn.disabled = false;
        teacherBtn.disabled = false;
        return;
      }
      try {
        let response = await fetch('student_login.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ email: studentEmail, password: password })
        });
        let result = await response.json();
        if(result.status === 'success') {
          showMessage('suc', 'Login successful! Redirecting...');
          setTimeout(() => {
            window.location.href = '/student';
          }, 2000);
        } else {
          showMessage('err', result.message || 'Login failed. Please try again.');
        }
      } catch (error) {
        showMessage('err', 'An error occurred. Please try again later.');
      } finally {
        loader.style.display = 'none';
        loginBtn.disabled = false;
        teacherBtn.disabled = false;
      }
    }

    async function loginTeacher() {
      let loginBtn= document.getElementById('teacherLoginBtn');
      let studentBtn = document.getElementById("studentBtn");
      let loader = document.querySelector('#teacherForm .loader');
      let teacherEmail = document.getElementById('teacherEmail').value;
      let teacherPass = document.getElementById('teacherPass').value;
      studentBtn.disabled = true;
      loginBtn.disabled = true;
      loader.style.display = 'inline-block';
      if(teacherEmail === "" || teacherPass === "") {
        showMessage('err', 'Please fill all fields.');
        loader.style.display = 'none';
        loginBtn.disabled = false;
        studentBtn.disabled = false;
        return;
      }
      try{
        let response = await fetch('teacher_login.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json'
          },
          body: JSON.stringify({ email: teacherEmail, password: teacherPass })
        });
        let result = await response.json();
        if(result.status === 'success') {
          showMessage('suc', 'Login successful! Redirecting...');
          setTimeout(() => {
            window.location.href = 'teachers';
          }, 2000);
        } else {
          showMessage('err', result.message || 'Login failed. Please try again.');
        }
      } catch (error) {
        showMessage('err', 'An error occurred. Please try again later.');
      } finally {
        loader.style.display = 'none';
        loginBtn.disabled = false;
        studentBtn.disabled = false;
      }
    }
  </script>
<?php 
if(isset($_GET['msg'])){
  $msg = htmlspecialchars($_GET['msg']);
  echo "<script>
    showMessage('err', '$msg');
  </script>";
}
?>
</html>