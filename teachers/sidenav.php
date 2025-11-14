<?php
$sideBarbtn = "hover:bg-gray-700 p-2 rounded cursor-pointer block";
$div1 = "bg-white p-6 rounded-lg shadow text-center dark:bg-gray-900 dark:text-white";
$h3 = "text-lg font-semibold mb-2";
if (!isset($_GET["page"])) {
    $page = "dashboard";
} else {
    $page = $_GET["page"];
}
function activeClass($expectedPage, $currentPage){
    echo $expectedPage === $currentPage ? " !bg-gray-700" : "";
}
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<button class="menu-toggle-btn text-3xl absolute m-5 md:hidden focus:outline-none dark:text-white">☰</button>
<aside id="sidebar" class="md:w-64 w-[80vw] h-[100vh] top-0 md:static bg-gray-900 text-white p-6 hidden md:block">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl mt-10 md:mt-0 font-bold mb-8">Teacher Panel</h2>
        <h2 class="text-2xl font-bold mb-8 menu-toggle-btn md:hidden">X</h2>
    </div>
    <div class="space-y-4">
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/?page=dashboard" class="<?php echo $sideBarbtn; activeClass("dashboard", $page); ?>">🏠 Dashboard</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/student/?page=student" class="<?php echo $sideBarbtn; activeClass("student", $page); ?>">👨‍🎓 Students</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/classes/?page=classes" class="<?php echo $sideBarbtn; activeClass("classes", $page); ?>">📚 Classes</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/schedule/?page=schedule" class="<?php echo $sideBarbtn; activeClass("schedule", $page); ?>">🗓️ Schedule</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/attendance/?page=attendance" class="<?php echo $sideBarbtn; activeClass("attendance", $page); ?>">✅ Attendance</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/payments/?page=payments" class="<?php echo $sideBarbtn; activeClass("payments", $page); ?>">💰 Payments</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/reports/?page=reports" class="<?php echo $sideBarbtn; activeClass("reports", $page); ?>">📊 Reports</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/teachers/settings/?page=settings" class="<?php echo $sideBarbtn; activeClass("settings", $page); ?>">⚙️ Settings</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/logout.php" class="<?php echo $sideBarbtn; activeClass("logout", $page); ?>">🚪 Logout</a>
    </div>
</aside>
<script>
    $(document).ready(function() {
        $('.menu-toggle-btn').click(function() {
            $('#sidebar').toggleClass('hidden');
        });
    });
</script>