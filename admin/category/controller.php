<?php
require_once('../../include/initialize.php');
require_admin();

$action = (isset($_GET['action']) && $_GET['action'] !== '') ? (string)$_GET['action'] : '';

switch ($action) {
    case 'add':
        doInsert();
        break;
    case 'edit':
        doEdit();
        break;
    case 'delete':
        doDelete();
        break;
    default:
        redirect('index.php');
        break;
}

function doInsert(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $catName = trim((string)($_POST['CATEGORY'] ?? ''));
    if ($catName === '') {
        message('Category name is required!', 'error');
        redirect('index.php?view=add');
    }

    $category = new Category();
    if ($category->find_category(0, $catName) > 0) {
        message('Category already exists!', 'error');
        redirect('index.php?view=add');
    }

    $category->CATEGORY = $catName;
    $category->create();
    message('New [' . $catName . '] created successfully!', 'success');
    redirect('index.php');
}

function doEdit(): void
{
    if (!isset($_POST['save'])) {
        redirect('index.php');
    }

    $id = (int)($_POST['CATEGORYID'] ?? 0);
    $catName = trim((string)($_POST['CATEGORY'] ?? ''));
    if ($id <= 0 || $catName === '') {
        message('Category name is required!', 'error');
        redirect('index.php?view=edit&id=' . $id);
    }

    $category = new Category();
    $category->CATEGORY = $catName;
    $category->update($id);
    message('[' . $catName . '] has been updated!', 'success');
    redirect('index.php');
}

function doDelete(): void
{
    $id = (int)($_GET['id'] ?? 0);
    if ($id > 0) {
        $category = new Category();
        $category->delete($id);
        message('Category has been deleted!', 'info');
    }
    redirect('index.php');
}
