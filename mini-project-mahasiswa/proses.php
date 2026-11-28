<?php
$data = null;
$error = [];

$formInput = [
    "nama"     => "",
    "nim"      => "",
    "prodi"    => "",
    "semester" => "",
    "email"    => "",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama          = trim($_POST["nama"] ?? "");
    $nim           = trim($_POST["nim"] ?? "");
    $prodi         = trim($_POST["prodi"] ?? "");
    $semesterInput = trim((string)($_POST["semester"] ?? ""));
    $email         = trim($_POST["email"] ?? "");

    $formInput = [
        "nama"     => $nama,
        "nim"      => $nim,
        "prodi"    => $prodi,
        "semester" => $semesterInput,
        "email"    => $email,
    ];

    if ($nama === "") {
        $error[] = "Nama wajib diisi.";
    }

    if ($nim === "") {
        $error[] = "NIM wajib diisi.";
    } elseif (!ctype_digit($nim) || strlen($nim) !== 9) {
        $error[] = "NIM harus berupa angka dan terdiri dari tepat 9 digit.";
    }

    if ($prodi === "") {
        $error[] = "Program studi wajib diisi.";
    }
    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error[] = "Format email tidak valid.";
    }
    if (!ctype_digit($semesterInput) || (int)$semesterInput < 1 || (int)$semesterInput > 14) {
        $error[] = "Semester harus berupa angka 1-14.";
    }

    if (!$error) {
        $data = compact("nama", "nim", "prodi", "email");
        $data["semester"] = (int)$semesterInput;
    }
}