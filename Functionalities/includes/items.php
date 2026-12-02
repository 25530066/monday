<?php

// Assignment: Final Project Part II
// Group: 3
// Author: Zihan Liu
// Student ID: 25529580
// Date: 2026-12-01
// Purpose: Share item data functions between the website pages.


// Read data/items.xml and return its root element.
// Input: None.
// Output: An XML object containing all item nodes.
function loadItems()
{
    // Find the data file relative to this PHP file.
    $filePath = __DIR__ . "/../data/items.xml";

    // Stop if the XML file does not exist.
    if (file_exists($filePath) === false) {
        exit("The item data file was not found.");
    }

    // Keep XML error details out of the web page.
    $previousSetting = libxml_use_internal_errors(true);

    // Read the XML file without allowing network access.
    $items = simplexml_load_file($filePath, "SimpleXMLElement", LIBXML_NONET);

    // Clear collected errors and restore the previous setting.
    libxml_clear_errors();
    libxml_use_internal_errors($previousSetting);

    // Stop if the XML file could not be loaded.
    if ($items === false) {
        exit("The item data file could not be read.");
    }

    return $items;
}


// Find an item by checking the id inside each item node.
// Input: The loaded XML object and the requested ID.
// Output: The matching item, or null when no item matches.
function findItemById($items, $id)
{
    foreach ($items->item as $item) {
        $itemId = (string) $item->id;
        $requestedId = (string) $id;

        if ($itemId === $requestedId) {
            return $item;
        }
    }

    return null;
}


// Escape special characters before displaying text in HTML.
// Input: A text value.
// Output: Text that can be safely inserted into HTML.
function escapeHtml($value)
{
    $text = (string) $value;
    $safeText = htmlspecialchars($text, ENT_QUOTES, "UTF-8");

    return $safeText;
}