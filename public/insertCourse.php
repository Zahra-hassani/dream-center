<?php
include "connect.php";


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserting course</title>
    <link rel="stylesheet" href="../src/output.css">
</head>
 <body class="h-screen w-full flex justify-center flex-col gap-5 items-center">

    <form class="h-fit w-[40%] flex flex-col items-center rounded shadow-md p-3 mx-auto gap-4" action=<?php  echo $_SERVER["PHP_SELF"]  ?> method="post">
        <img src="./img/online-course.png" class="h-24 w-24 rounded-full animate-rotate shadow-md" alt="">
        <h1 class="pb-0.5 pt-2 font-bold text-center lg:text-4xl text-3xl">Dream educational center</h1>
        <p class="pb-4 pt-0.5 text-[22px] lg:text-xl md:text-[22px]">Experience high quality education</p>
        <input type="text" name="course" class="px-2 py-1 w-[80%] rounded shadow-xs outline-0 focus:border-b-2 focus:border-b-blue-500" placeholder="Enter the course name">
        <button class="px-6 py-1 rounded bg-sky-500 text-white text-lg font-bold">Save</button>
    </form>
</body>
</html>