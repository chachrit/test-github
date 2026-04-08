<?php
// functions.php

$file = 'data.json';

// ฟังก์ชันสำหรับอ่านข้อมูล
function getAllData() {
    global $file;
    if (!file_exists($file)) {
        return [];
    }
    $json = file_get_contents($file);
    return json_decode($json, true) ?: [];
}

// ฟังก์ชันสำหรับเพิ่มข้อมูลใหม่
function addData($title, $amount, $type) {
    global $file;

    // 1. ตรวจสอบข้อมูล (Validation Logic)
    if (empty(trim($title))) {
        return "กรุณากรอกชื่อรายการ";
    }
    if (!is_numeric($amount) || $amount <= 0) {
        return "จำนวนเงินต้องเป็นตัวเลขที่มากกว่า 0";
    }
    $data = getAllData();   
    $data[] = [
        'title' => $title,
        'amount' => (float)$amount,
        'type' => $type,
        'date' => date('Y-m-d H:i:s') // แถม: เก็บวันที่บันทึกด้วย
    ];
    saveToFile($data);
    return true; // ส่งค่า true กลับไปบอกว่าสำเร็จ
}

// ฟังก์ชันสำหรับลบข้อมูล
function deleteData($index) {
    $data = getAllData();
    if (isset($data[$index])) {
        unset($data[$index]);
        saveToFile(array_values($data)); // array_values เพื่อให้เลข Index เรียงใหม่
    }
}

// ฟังก์ชันภายในสำหรับเซฟลงไฟล์
function saveToFile($data) {
    global $file;
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}