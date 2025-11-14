<?php
$sideBarbtn = "hover:bg-gray-700 p-2 rounded cursor-pointer block";
$div1 = "bg-white p-6 rounded-lg shadow text-center dark:bg-black dark:text-white";
$h3 = "text-lg font-semibold mb-2";
if (!isset($_GET["page"])) {
    $page = "dashboard";
} else {
    $page = $_GET["page"];
}
function activeClass($expectedPage, $currentPage){
    echo $expectedPage === $currentPage ? " !bg-gray-700" : "";
}

$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
session_start();
if(!isset($_SESSION["url"])){
    $_SESSION["url"] = $protocol . $host;
}
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<button class="menu-toggle-btn text-3xl absolute top-2 m-5 md:hidden dark:text-white">☰</button>
<aside id="sidebar" class="md:w-64 w-[80vw] h-[100vh] top-0 md:static bg-gray-900 text-white p-6 hidden md:block">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl mt-10 md:mt-0 font-bold mb-8">Student Panel</h2>
        <h2 class="text-2xl font-bold mb-8 menu-toggle-btn md:hidden">X</h2>
    </div>
    <div class="space-y-4">
        <a href="<?php echo $_SESSION["url"]; ?>/classes/student/?page=dashboard" class="<?php echo $sideBarbtn; activeClass("dashboard", $page); ?>">🏠 Dashboard</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/student/myClasses/?page=myClasses" class="<?php echo $sideBarbtn; activeClass("myClasses", $page); ?>">📚 My Classes</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/student/attendance/?page=attendance" class="<?php echo $sideBarbtn; activeClass("attendance", $page); ?>">✅ Attendance</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/student/fees/?page=fees" class="<?php echo $sideBarbtn; activeClass("fees", $page); ?>">💰 Fees</a>        
        <a href="<?php echo $_SESSION["url"]; ?>/classes/student/settings/?page=settings" class="<?php echo $sideBarbtn; activeClass("settings", $page); ?>">⚙️ Settings</a>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/logout.php" class="<?php echo $sideBarbtn; ?>">🚪 Logout</a>
    </div>
</aside>
<script>
    $(document).ready(function() {
        $('.menu-toggle-btn').click(function() {
            $('#sidebar').toggleClass('hidden');
        });
    });
</script>