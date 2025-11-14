<?php 
include_once "../checklogin.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard</title>
    <link rel="shortcut icon" href="../../assets/icon/favicon.ico" type="image/x-icon">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
</head>

<body class="bg-gray-100 flex flex-col md:flex-row min-h-screen">

    <?php include_once "../sidenav.php";?>
    <main class="flex-1 pt-[8vh] max-h-screen overflow-y-auto p-6 md:pt-6 bg-gray-200 dark:bg-gray-700">
        <?php $page="Student"; include_once "../navbar.php";?>
        <div class="bg-white dark:bg-gray-900 p-6 rounded-lg shadow">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-lg dark:text-white font-semibold">Student List</h3>
                <a href="add_student.php?page=student" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 font-semibold">
                    + New Student
                </a>
            </div>
            <div class="mb-2">
                <input type="number" id="searchId"
                    class="p-5 py-2 border-2 border-gray-400 dark:border-gray-950 rounded-3xl dark:bg-gray-600 font-bold dark:text-white"
                    placeholder="Search Id">
                <input type="text" id="searchName"
                    class="p-5 py-2 border-2 border-gray-400 dark:border-gray-950 rounded-3xl dark:bg-gray-600 font-bold dark:text-white"
                    placeholder="Serach Name">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left dark:text-white border-collapse">
                    <thead class="bg-gray-200 dark:bg-gray-700">
                        <tr>
                            <th class="p-3">Id</th>
                            <th class="p-3">Name</th>
                            <th class="p-3">Class</th>
                            <th class="p-3">Subject</th>
                            <th class="p-3">Student Phone No</th>
                            <th class="p-3">Parents Phone No</th>
                            <th class="p-3">Fees Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="databody">
                        <tr class="border-b dark:border-gray-700">
                            <td class="p-3">1</td>
                            <td class="p-3">Rahul Sharma</td>
                            <td class="p-3">Class 10</td>
                            <td class="p-3">Mathematics</td>
                            <td class="p-3">12510</td>
                            <td class="p-3">455410</td>
                            <td class="p-3 text-green-600 font-semibold">Paid</td>
                            <td class="p-3 flex justify-center gap-2">
                                <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">✏️
                                    Edit</button>
                                <button class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">🗑️
                                    Delete</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
<script>
    $(document).ready(function () {
        $("#searchId").on("keyup",() => {
            let val = $("#searchId").val().toLowerCase();
            $("#databody tr").each(function () {
                let td = $(this).find("td").eq(0);
                if (td.length) {
                    let text = td.text().toLowerCase();
                    if (text.includes(val)) {
                        $(this).removeClass("hidden").addClass("table-row");
                    } else {
                        $(this).removeClass("table-row").addClass("hidden");
                    }
                }
            });
        });
        $("#searchName").on("keyup",() => {
            let val = $("#searchName").val().toLowerCase();
            $("#databody tr").each(function () {
                let td = $(this).find("td").eq(1);
                if (td.length) {
                    let text = td.text().toLowerCase();
                    if (text.includes(val)) {
                        $(this).removeClass("hidden").addClass("table-row");
                    } else {
                        $(this).removeClass("table-row").addClass("hidden");
                    }
                }
            });
        });
    });
</script>
</html>