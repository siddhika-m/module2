<?php
/**
 * @file
 * Handles the CRUD operations of Todo app.
 */

require_once 'Database.php';

/***
 * Todo class handles the CRUD operations for the Todo app.
 */
class Todo {
  /**
   * PDO database connection object.
   * @var \PDO
   */
  protected PDO $pdo;

  /**
   * Stores Error.
   * @var string
   */
  protected string $error = "";
  
  /**
   * Connects with the db.
   */
  public function __construct(){
    $db = new Database();
    $this->pdo = $db->pdo;
  }

  /**
   * Clean user input.
   *
   * @param string $data
   *   Raw user input.
   *
   * @return string
   *   Sanitized string.
   */
  public function clean(string $data): string{

    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
  }

  /**
   * Function creates a task entry.
   * @return void
   */
  public function create(){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      $title = $this->clean($_POST['title']);
      $order = $_POST['order'];

      if(!preg_match("/^[a-zA-Z0-9\s]+$/", $title)){
        echo json_encode(['error' => 'Invalid title. Only letters, numbers, and spaces allowed.']);
        exit;
      }
      $att = "title";
      $check = $this->checkExists($att, $title);
      
      if($check == false){
        $sql = "INSERT INTO todo (title, display_order) VALUES (:title, :order)";
        $stmt =$this->pdo->prepare($sql);
        $result = $stmt->execute([
          ':title' => $title,
          ':order' => $order
        ]);
        if ($result) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['error' => 'Failed to save data.']);
        }
        exit;
      }else{
        echo json_encode(['error'=> 'Duplicate entries not allowed.']);
      }
    }
  } 

  /**
   * Checks if a task with the given attribute and value exists.
   * @param string $att - The attribute to check.
   * @param string $val - The value to check.
   * @return bool - True if the task exists, false otherwise.
   */
  public function checkExists($att, $val){
    $sql = "SELECT * FROM todo WHERE $att = :val";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
      'val'=> $val
    ]);
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC) ? :false;
    return $result;
  }

  /**
   * Function edits a task entry by id.
   * @return void
   */
  public function edit(){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      $id = $_POST['id'];
      $title = $_POST['title'];

      $sql = "UPDATE todo SET title = :title WHERE task_id = :id";
      $stmt =$this->pdo->prepare($sql);
      $result = $stmt->execute([
        ':title' => $title,
        ':id' => $id
      ]);
      if ($result) {
          echo json_encode(['status' => 'success']);
      } else {
          echo json_encode(['error' => 'Failed to edit title.']);
      }
      exit;
    }
  }

  /**
   * Toggles the completion status of a task.
   * @return void
   */
  public function toggle(){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      $task_id = $_POST['id'];
      $check_done = $_POST['check_done'];
      
      if($check_done === "Done") {
        $check = "Not Done";
        $status = "To do";
      } else {
      $check = "Done";
      $status = "Done";
      }
      
      $sql = "UPDATE todo SET check_done = :check_done, status = :status WHERE task_id = :task_id";
      $stmt =$this->pdo->prepare($sql);
      $result = $stmt->execute([
        ':check_done' => $check,
        ':status' => $status,
        ':task_id' => $task_id
      ]);
      if ($result) {
          echo json_encode(['status' => 'success']);
      } else {
          echo json_encode(['error' => 'Failed to update data.']);
      }
      exit;
    }
  }

  /**
   * Function deletes a task entry by id.
   * @return void
   */
  public function delete(){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
      $task_id = $_POST['id'];
      $att = "task_id";

      $check = $this->checkExists($att , $task_id);
      if($check != false){
      $sql = "DELETE FROM todo WHERE task_id = :task_id";
      $stmt =$this->pdo->prepare($sql);
      $result = $stmt->execute([
        ':task_id' => $task_id
      ]);
      if ($result) {
          echo json_encode(['status' => 'success']);
      } else {
          echo json_encode(['error' => 'Failed to delete data.']);
      }
      exit;
      }
      else{
          echo json_encode(['error' => 'Task doesnt exist.']);
      }
    }
  }

  /**
   * Function fetches all task entries.
   * @return void
   */
  public function fetchAll(){
    if($_SERVER['REQUEST_METHOD'] == 'POST' || $_SERVER['REQUEST_METHOD'] == 'GET'){

      $sql = "SELECT * FROM todo ORDER BY check_done DESC, display_order ASC";
      $stmt =$this->pdo->prepare($sql);
      $fetch = $stmt->execute();
      if ($fetch) {
        $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if(!empty($tasks)){
          $result = "";

          foreach ($tasks as $key => $task){
            $result .= "<tr data-id='{$task['task_id']}'>
                        <td>{$task['task_id']}</td>
                        <td>{$task['title']}</td>
                        <td>{$task['status']}</td>
                        <td>
                        <button
                        class='editbtn' data-id='{$task['task_id']}'>
                        Edit
                        </button>
                        </td>
                        <td>
                        <button
                        class='dbtn' data-id='{$task['task_id']}'>
                        Delete
                        </button>
                        </td>
                        <td>
                        <button
                        class='checkbtn' data-id='{$task['task_id']}' 
                        data-check='{$task['check_done']}'>
                        {$task['check_done']}
                        </button>
                        </td>
                        
                      </tr>";
          }

          echo json_encode(['status' => 'success', 'result' => $result]);
        }else {
          $result ="<tr><td colspan='6'>No results found.</td></tr>";
          echo json_encode(['status' => 'success', 'result' => $result]);
        }
      } else {
          $result ="<tr><td colspan='6'>Fetch error.</td></tr>";
          echo json_encode(['error' => 'Failed to fetch data.', 'result' => $result]);
      }
      exit;
    }
  }

  public function updateOrder() {
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order = $_POST['order'];
      $orderArray = explode(',', $order);

      $i = 1;
      foreach ($orderArray as $index => $taskId) {
          $sql = "UPDATE todo SET display_order = :order WHERE task_id = :task_id";
          $stmt = $this->pdo->prepare($sql);
          $stmt->execute([
              ':order' => $i,
              ':task_id' => $taskId
          ]);
          $i++;
      }

      echo json_encode(['status' => 'success']);
      exit;
    }
  }
}