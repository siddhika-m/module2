<?php
/**
 * @file
 * Main entry point for the Todo application. Routes requests to appropriate handlers based on the URI.
 */
require_once __DIR__ . '/classes/Todo.php';

// Parse and clean up the URI
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = rtrim($uri, '/');

if ($uri === '') {
    $uri = '/';
}

/**
 * Route the request to the appropriate controller method based on the URI.
 */
switch ($uri) {
  case '/create':
    header('Content-Type: application/json');
    $controller = new Todo();
    $controller->create();
    exit;

  case '/edit':
    header('Content-Type: application/json');
    $controller = new Todo();
    $controller->edit();
    exit;

  case '/toggle':
    header('Content-Type: application/json');
    $controller = new Todo();
    $controller->toggle();
    exit;

  case '/delete':
    header('Content-Type: application/json');
    $controller = new Todo();
    $controller->delete();
    exit;

  case '/fetch':
    header('Content-Type: application/json');
    $controller = new Todo();
    $controller->fetchAll();
    exit; 

  case '/update-order':
    header('Content-Type: application/json');
    $controller = new Todo();
    $controller->updateOrder();
    exit;

}
?>

<!--  Main entry point for the Todo application. -->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Todo App</title>
  <link rel="stylesheet" href="/css/style.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="/js/todo.js"></script>
  <script src="/js/drag.js"></script>
</head>

<body>
  <div class="container">

    <h1>Your Todo list</h1>

    <div class="crud">

      <!-- Create task form -->
      <form action="" method="" id="createform">

        <h2>Create new task</h2>
        <span id="create-res"></span>

        <label for="title">Title of the task</label>
        <input type="text" name="title" id="create-title" required>

        <button id="submit" type="submit">Add</button>

        <span id="create-error"></span>
      </form>

      <!-- Edit task title form -->
      <form action="" method="" id="editform" style="display:none;">
        <h2>Edit task</h2>

        <label for="title">Title of the task</label>
        <input type="text" name="title" id="edit-title" required>

        <button id="edit-submit" type="submit">Edit</button>

        <span id="edit-error"></span>
      </form>

    </div>

    <!-- Status messages for edit, delete, and toggle operations -->
    <span id="delete-res" class="delete-error check-res check-error edit-res"></span>

    <!-- Table to display fetched tasks -->
    <table id="fetchedData">
      <thead>
        <tr>
          <th>Task ID</th>
          <th>Task Title</th>
          <th>Status</th>
          <th>Edit</th>
          <th>Delete</th>
          <th>Mark as Done</th>
        </tr>
      </thead>
      <tbody class="fetch-body">
        <!-- Fetched tasks will be dynamically inserted here -->

      </tbody>
    </table>
    <span id="fetch-error"></span>

  </div>
</body>

</html>