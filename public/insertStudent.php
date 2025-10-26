<?php
include "connect.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student registering</title>
    <link rel="stylesheet" href="../src/output.css">
</head>
<body class="h-screen w-full flex justify-center flex-col gap-5 items-center">
    <form class="h-fit w-[40%] flex flex-col items-center rounded shadow-md p-3 mx-auto gap-3" action=<?php  echo $_SERVER['PHP_SELF']  ?> method="post">
        <img src="./img/online-student.gif" class="h-24 w-24 rounded-full" alt="">
        <h1 class="font-bold text-2xl lg:text-4xl md:text-3xl py-3">Student registration</h1>
        <input type="text" name="name" placeholder="Student name"  class="px-3 py-1 outline-0 focus:border-b-blue-500 focus:border-b-2 shadow-xs w-full rounded" >
        <input type="text" name="lastName" placeholder="Last name" class="px-3 py-1 outline-0 focus:border-b-blue-500 focus:border-b-2 shadow-xs w-full rounded" >
        <div class="flex justify-between items-center flex-wrap gap-4 w-full p-2">
            <input type="text" name="add_pro" placeholder="Province" class="px-3 py-1 outline-0 focus:border-b-blue-500 focus:border-b-2 w-[45%] shadow-xs rounded">
            <input type="text" name="add_dis" placeholder="District" class="px-3 py-1 outline-0 focus:border-b-blue-500 focus:border-b-2 w-[45%] shadow-xs rounded">
            <input type="text" name="add_town" placeholder="Town" class="px-3 py-1 outline-0 focus:border-b-blue-500 focus:border-b-2 w-[45%] shadow-xs rounded">
            <input type="text" name="add_vill" placeholder="Village" class="px-3 py-1 outline-0 focus:border-b-blue-500 focus:border-b-2 w-[45%] shadow-xs rounded">
        </div>
        <button class="px-6 py-1 font-bold text-lg bg-blue-500 text-white rounded">Save</button>
    </form>
</body>
</html>