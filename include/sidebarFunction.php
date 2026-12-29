<?php
function get_categories(): void
{
    global $mydb;
    $mydb->setQuery('SELECT * FROM tblcategory ORDER BY CATEGORY ASC');
    $cur = $mydb->loadResultList();

    foreach ($cur as $result) {
        echo '<ul><li><a href="' . e(web_root) . 'index.php?q=category&search=' . urlencode((string)$result->CATEGORY) . '">' . e($result->CATEGORY) . '</a></li></ul>';
    }
}
