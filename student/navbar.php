<?php 
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
session_start();
if(!isset($_SESSION["url"])){
    $_SESSION["url"] = $protocol . $host;
}
?>
<div class="flex justify-between items-center bg-white dark:bg-black dark:text-white p-4 rounded-lg shadow mb-6">
    <h2 class="text-xl font-bold"><?php echo $page; ?></h2>
    <div class="flex items-center gap-5">
        <button id="theme-Btn" class="shadow-lg text-lg dark:bg-gray-600 p-3 py-1 rounded-xl" title="Change Theme">☀️/🌑</button>
        <a href="<?php echo $_SESSION["url"]; ?>/classes/student/notification" class="text-gray-600 shadow-lg text-lg dark:bg-gray-600 p-3 py-1 rounded-xl">🔔</a>
        <div class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-400 flex items-center justify-center shadow-lg text-lg" title="Profile">👤</div>
    </div>
</div>
<script>
    $(document).ready(() => {
        if (localStorage.getItem("theme") === "dark") {
            $("html").addClass("dark");
        }
        $("#theme-Btn").click(() => {
            $("html").toggleClass("dark");

            const isDark = $("html").hasClass("dark");
            localStorage.setItem("theme", isDark ? "dark" : "light");
        });
    });
</script>
<script>
    const html = document.documentElement;
    if (!localStorage.getItem("theme")) {
        localStorage.setItem("theme", "dark");
    }
    if (localStorage.getItem("theme") === "dark") {
        html.classList.add("dark");
    } else {
        html.classList.remove("dark");
    }
</script>