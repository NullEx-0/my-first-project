<?php

$conn = mysqli_connect('localhost', 'project_user', 'root123', 'qalqabid_bot');

if (!$conn) {
    echo 'Error: ' . mysqli_connect_error();
}
