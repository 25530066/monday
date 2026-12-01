<?php

// Assignment: Final Project Part II
// Group: 3
// Author: Zihan Liu
// Student ID: 25529580
// Date: 2026-12-01
// Purpose: Temporarily test reading item data from XML.

// Load the shared functions and read data/items.xml.
require __DIR__ . "/includes/items.php";

$items = loadItems();

?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>XML 讀取測試</title>
</head>
<body>

    <!-- Display each item to check its text and image path. -->
    <h1>XML 讀取測試</h1>

    <?php foreach ($items->item as $item) { ?>

        <div>
            <h2><?php echo escapeHtml($item->title); ?></h2>

            <p>
                分類：
                <?php echo escapeHtml($item->category); ?>
            </p >

            <p><?php echo escapeHtml($item->description); ?></p >

            <img
                src="<?php echo escapeHtml($item->image); ?>"
                alt="<?php echo escapeHtml($item->title); ?>"
                width="200"
            >
        </div>

        <hr>

    <?php } ?>

</body>
</html>